import { NextResponse } from 'next/server';
import { requireAdmin } from '@/lib/auth';
import { createServiceClient } from '@/lib/supabase/server';
import { requireServiceRoleApi } from '@/lib/api-guard';
import { emailDeliveryNote, sendReservationStatusEmail } from '@/lib/email';

export async function PATCH(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const { id, status, cancellation_reason } = await request.json();

  if (status === 'cancelled') {
    const reason = typeof cancellation_reason === 'string' ? cancellation_reason.trim() : '';
    if (!reason) {
      return NextResponse.json({ error: 'Geef een reden voor de annulering op.' }, { status: 400 });
    }
    if (reason.length > 500) {
      return NextResponse.json({ error: 'Reden is te lang (max. 500 tekens).' }, { status: 400 });
    }
  }

  const supabase = await createServiceClient();

  const { data: reservation } = await supabase
    .from('reservations')
    .select('*')
    .eq('id', id)
    .maybeSingle();

  if (!reservation) {
    return NextResponse.json({ error: 'Afspraak niet gevonden.' }, { status: 404 });
  }

  const { error } = await supabase
    .from('reservations')
    .update({
      status,
      cancellation_reason: status === 'cancelled'
        ? (typeof cancellation_reason === 'string' ? cancellation_reason.trim() : null)
        : cancellation_reason ?? null,
    })
    .eq('id', id);

  if (error) return NextResponse.json({ error: error.message }, { status: 500 });

  let message = status === 'confirmed' ? 'Afspraak bevestigd.' : 'Afspraak geannuleerd.';

  if (status === 'confirmed' || status === 'cancelled') {
    const emailResult = await sendReservationStatusEmail({
      name: reservation.name,
      email: reservation.email,
      service: reservation.service,
      date: reservation.date,
      time: reservation.time,
      status,
      cancellation_reason: status === 'cancelled'
        ? (typeof cancellation_reason === 'string' ? cancellation_reason.trim() : undefined)
        : undefined,
    });
    message += emailDeliveryNote(emailResult);
  }

  return NextResponse.json({ success: true, message });
}

export async function DELETE(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const { id } = await request.json();
  const supabase = await createServiceClient();
  const { error } = await supabase.from('reservations').delete().eq('id', id);

  if (error) return NextResponse.json({ error: error.message }, { status: 500 });
  return NextResponse.json({ success: true });
}
