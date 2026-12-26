import type { createServiceClient } from '@/lib/supabase/server';

type ServiceSupabase = Awaited<ReturnType<typeof createServiceClient>>;

export type PendingReservationInfo = {
  id: number;
  date: string;
  time: string;
  service: string;
  status: string;
};

export async function findPendingReservation(
  supabase: ServiceSupabase,
  { userId, email }: { userId: string | null; email?: string }
): Promise<PendingReservationInfo | null> {
  const normalizedEmail = email?.trim().toLowerCase();

  if (userId) {
    const { data } = await supabase
      .from('reservations')
      .select('id, date, time, service, status')
      .eq('user_id', userId)
      .eq('status', 'pending')
      .order('created_at', { ascending: false })
      .limit(1)
      .maybeSingle();
    if (data) return data as PendingReservationInfo;
  }

  if (normalizedEmail) {
    const { data } = await supabase
      .from('reservations')
      .select('id, date, time, service, status')
      .ilike('email', normalizedEmail)
      .eq('status', 'pending')
      .order('created_at', { ascending: false })
      .limit(1)
      .maybeSingle();
    if (data) return data as PendingReservationInfo;
  }

  return null;
}

export const PENDING_RESERVATION_MESSAGE =
  'U heeft al een openstaande afspraak. Wacht tot deze is bevestigd door KapperOmid voordat u een nieuwe afspraak maakt.';
