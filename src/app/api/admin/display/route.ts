import { NextResponse } from 'next/server';
import { requireAdmin } from '@/lib/auth';
import { requireServiceRoleApi } from '@/lib/api-guard';
import { createServiceClient } from '@/lib/supabase/server';

export async function GET(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;

  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const { searchParams } = new URL(request.url);
  const today = new Date().toISOString().split('T')[0];
  const fromDate = searchParams.get('from') ?? today;
  const includePending = searchParams.get('includePending') !== 'false';
  const includeConfirmed = searchParams.get('includeConfirmed') !== 'false';

  const statuses: Array<'pending' | 'confirmed'> = [];
  if (includePending) statuses.push('pending');
  if (includeConfirmed) statuses.push('confirmed');

  if (statuses.length === 0) {
    return NextResponse.json({ reservations: [], fromDate, serverTime: new Date().toISOString() });
  }

  const supabase = await createServiceClient();
  const { data, error } = await supabase
    .from('reservations')
    .select('id, name, phone, service, date, time, status, notes, created_at')
    .gte('date', fromDate)
    .in('status', statuses)
    .order('date', { ascending: true })
    .order('time', { ascending: true });

  if (error) return NextResponse.json({ error: error.message }, { status: 500 });

  return NextResponse.json({
    reservations: data ?? [],
    fromDate,
    serverTime: new Date().toISOString(),
  });
}
