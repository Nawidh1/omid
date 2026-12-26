import Link from 'next/link';
import { redirect } from 'next/navigation';
import SiteLayout from '@/components/SiteLayout';
import AccountShell from '@/components/account/AccountShell';
import AccountSectionTitle from '@/components/account/AccountSectionTitle';
import { requireAuth } from '@/lib/auth';
import { createClient } from '@/lib/supabase/server';
import { formatTimeFromDb } from '@/lib/utils';
import AccountReservationCard from '@/components/account/AccountReservationCard';
import type { Reservation } from '@/types/database';

export default async function MyReservationsPage() {
  const session = await requireAuth();
  if (!session) redirect('/auth');

  if (session.profile.role === 'admin') {
    redirect('/admin/reservations');
  }

  const supabase = await createClient();
  const { data: reservations } = await supabase
    .from('reservations')
    .select('*')
    .eq('user_id', session.profile.id)
    .order('date', { ascending: false });

  const list = (reservations ?? []) as Reservation[];

  return (
    <SiteLayout currentPage="reservations">
      <AccountShell
        active="reservations"
        icon="fa-calendar-alt"
        title="Mijn Afspraken"
        description="Overzicht van je geplande en eerdere bezoeken."
      >
        {!list.length ? (
          <div className="account-empty">
            <i className="fas fa-calendar-times d-block" aria-hidden="true" />
            <p>U heeft nog geen afspraken.</p>
            <Link href="/reservation" className="account-btn-primary text-decoration-none">
              <i className="fas fa-plus-circle" aria-hidden="true" />
              Afspraak maken
            </Link>
          </div>
        ) : (
          <>
            <AccountSectionTitle icon="fa-calendar-alt">Overzicht afspraken</AccountSectionTitle>
            <div className="row g-3">
            {list.map((r) => (
              <div className="col-md-6" key={r.id}>
                <AccountReservationCard
                  reservation={{
                    id: r.id,
                    service: r.service,
                    dateLabel: `${r.date} · ${formatTimeFromDb(r.time)}`,
                    status: r.status,
                    notes: r.notes,
                    cancellation_reason: r.cancellation_reason,
                  }}
                />
              </div>
            ))}
            </div>
          </>
        )}
      </AccountShell>
    </SiteLayout>
  );
}
