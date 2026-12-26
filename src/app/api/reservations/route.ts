import { NextResponse } from 'next/server';
import { createClient, createServiceClient } from '@/lib/supabase/server';
import { requireServiceRoleApi } from '@/lib/api-guard';
import { formatTimeForDb, generateCouponCode, getDaySchedule } from '@/lib/utils';
import { sendCouponNotificationEmail, sendReservationConfirmationEmail, reservationSuccessMessage, emailDeliveryNote, sendCustomerCancellationEmails } from '@/lib/email';
import { findPendingReservation, PENDING_RESERVATION_MESSAGE } from '@/lib/reservations';
import { createVoucher, normalizeEmail } from '@/lib/vouchers';

async function generateUniqueCouponCode(supabase: Awaited<ReturnType<typeof createServiceClient>>) {
  for (let attempt = 0; attempt < 10; attempt++) {
    const code = generateCouponCode();
    const { data } = await supabase.from('vouchers').select('id').eq('code', code).maybeSingle();
    if (!data) return code;
  }
  return null;
}

export async function GET(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;

  const url = new URL(request.url);
  const emailParam = url.searchParams.get('email')?.trim() ?? '';

  const supabase = await createServiceClient();
  const authSupabase = await createClient();
  const { data: { user } } = await authSupabase.auth.getUser();

  const pending = await findPendingReservation(supabase, {
    userId: user?.id ?? null,
    email: emailParam || undefined,
  });

  return NextResponse.json({
    hasPending: !!pending,
    reservation: pending,
  });
}

export async function POST(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;

  try {
    const body = await request.json();
    const { name, email, phone, service, date, time, notes, voucher_code } = body;

    if (!name || !email || !phone || !service || !date || !time) {
      return NextResponse.json({ error: 'Alle verplichte velden moeten ingevuld zijn.' }, { status: 400 });
    }

    const schedule = getDaySchedule(date);
    if (schedule.closed) {
      return NextResponse.json({ error: 'Op zondag zijn wij gesloten. Kies een andere datum.' }, { status: 400 });
    }

    const formattedTime = formatTimeForDb(time);
    if (!formattedTime) {
      return NextResponse.json({ error: 'Ongeldige tijd.' }, { status: 400 });
    }

    const supabase = await createServiceClient();
    const authSupabase = await createClient();
    const { data: { user } } = await authSupabase.auth.getUser();
    const userId = user?.id ?? null;

    const pending = await findPendingReservation(supabase, { userId, email });
    if (pending) {
      return NextResponse.json({ error: PENDING_RESERVATION_MESSAGE }, { status: 409 });
    }

    const { data: serviceRow } = await supabase.from('services').select('price').eq('name', service).maybeSingle();
    const orderAmount = serviceRow ? Number(serviceRow.price) : 0;

    let couponId: number | null = null;
    if (voucher_code && userId) {
      const { data: coupon } = await supabase
        .from('vouchers')
        .select('*')
        .eq('code', voucher_code)
        .eq('user_id', userId)
        .eq('is_active', true)
        .is('redeemed_at', null)
        .maybeSingle();

      if (!coupon) {
        return NextResponse.json({ error: 'Ongeldige of verlopen couponcode.' }, { status: 400 });
      }
      if (coupon.expires_at && new Date(coupon.expires_at) < new Date()) {
        return NextResponse.json({ error: 'Ongeldige of verlopen couponcode.' }, { status: 400 });
      }
      if (orderAmount < Number(coupon.minimum_amount)) {
        return NextResponse.json({
          error: `Minimum bestelbedrag van €${Number(coupon.minimum_amount).toFixed(2)} vereist.`,
        }, { status: 400 });
      }
      couponId = coupon.id;
    }

    const { data: reservation, error } = await supabase
      .from('reservations')
      .insert({
        user_id: userId,
        name,
        email,
        phone,
        service,
        date,
        time: formattedTime,
        notes: notes || null,
        status: 'pending',
      })
      .select()
      .single();

    if (error) {
      if (error.code === '23505') {
        return NextResponse.json({ error: 'Sorry, dit tijdslot is niet meer beschikbaar. Kies een ander tijdstip.' }, { status: 409 });
      }
      return NextResponse.json({ error: 'Fout bij het maken van de afspraak.' }, { status: 500 });
    }

    if (couponId && reservation) {
      await supabase.from('vouchers').update({
        redeemed_at: new Date().toISOString(),
        redeemed_reservation_id: reservation.id,
        is_active: false,
      }).eq('id', couponId);
    }

    if (userId) {
      const { count } = await supabase
        .from('reservations')
        .select('*', { count: 'exact', head: true })
        .eq('user_id', userId)
        .neq('status', 'cancelled');

      const visitCount = count ?? 0;
      if (visitCount > 0 && visitCount % 5 === 0) {
        const { data: existingCoupon } = await supabase
          .from('vouchers')
          .select('id')
          .eq('user_id', userId)
          .eq('issued_for_count', visitCount)
          .eq('is_active', true)
          .maybeSingle();

        if (!existingCoupon) {
          const code = await generateUniqueCouponCode(supabase);
          if (code) {
            const expiresAt = new Date();
            expiresAt.setMonth(expiresAt.getMonth() + 6);
            const { error: voucherError } = await createVoucher(supabase, {
              email: normalizeEmail(email),
              code,
              user_id: userId,
              issued_for_count: visitCount,
              expires_at: expiresAt.toISOString(),
            });
            if (!voucherError) {
              await sendCouponNotificationEmail({ email, code, visitsRequired: visitCount });
            }
          }
        }
      }
    }

    const emailResult = await sendReservationConfirmationEmail({
      name,
      email,
      service,
      date,
      time: time.substring(0, 5),
      phone,
    });

    return NextResponse.json({ message: reservationSuccessMessage(emailResult) });
  } catch {
    return NextResponse.json({ error: 'Er is een fout opgetreden.' }, { status: 500 });
  }
}

export async function PATCH(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;

  try {
    const authSupabase = await createClient();
    const { data: { user } } = await authSupabase.auth.getUser();
    if (!user) {
      return NextResponse.json({ error: 'U moet ingelogd zijn.' }, { status: 401 });
    }

    const body = await request.json();
    const id = Number(body.id);
    const reason = typeof body.cancellation_reason === 'string' ? body.cancellation_reason.trim() : '';

    if (!id || Number.isNaN(id)) {
      return NextResponse.json({ error: 'Ongeldige afspraak.' }, { status: 400 });
    }
    if (!reason) {
      return NextResponse.json({ error: 'Geef een reden voor de annulering op.' }, { status: 400 });
    }
    if (reason.length > 500) {
      return NextResponse.json({ error: 'Reden is te lang (max. 500 tekens).' }, { status: 400 });
    }

    const supabase = await createServiceClient();
    const { data: reservation } = await supabase
      .from('reservations')
      .select('*')
      .eq('id', id)
      .eq('user_id', user.id)
      .maybeSingle();

    if (!reservation) {
      return NextResponse.json({ error: 'Afspraak niet gevonden.' }, { status: 404 });
    }
    if (reservation.status === 'cancelled') {
      return NextResponse.json({ error: 'Deze afspraak is al geannuleerd.' }, { status: 409 });
    }

    const { error } = await supabase
      .from('reservations')
      .update({ status: 'cancelled', cancellation_reason: reason })
      .eq('id', id)
      .eq('user_id', user.id);

    if (error) {
      return NextResponse.json({ error: 'Annuleren mislukt.' }, { status: 500 });
    }

    const emailResult = await sendCustomerCancellationEmails({
      name: reservation.name,
      email: reservation.email,
      service: reservation.service,
      date: reservation.date,
      time: reservation.time,
      cancellation_reason: reason,
    });

    return NextResponse.json({
      success: true,
      message: `Afspraak geannuleerd.${emailDeliveryNote(emailResult)}`,
    });
  } catch {
    return NextResponse.json({ error: 'Er is een fout opgetreden.' }, { status: 500 });
  }
}
