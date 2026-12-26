import { NextResponse } from 'next/server';
import { createServiceClient } from '@/lib/supabase/server';
import { requireServiceRoleApi } from '@/lib/api-guard';
import { getAvailableTimeSlots, formatTimeFromDb, getDaySchedule } from '@/lib/utils';

export async function GET(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;

  const { searchParams } = new URL(request.url);
  const date = searchParams.get('date');

  if (!date || !/^\d{4}-\d{2}-\d{2}$/.test(date)) {
    return NextResponse.json({ error: 'Invalid date format' }, { status: 400 });
  }

  if (getDaySchedule(date).closed) {
    return NextResponse.json([]);
  }

  const supabase = await createServiceClient();
  const { data: booked } = await supabase
    .from('reservations')
    .select('time')
    .eq('date', date)
    .neq('status', 'cancelled');

  const bookedSlots = (booked ?? []).map((r) => formatTimeFromDb(r.time as string));
  return NextResponse.json(getAvailableTimeSlots(date, bookedSlots));
}
