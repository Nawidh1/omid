import { NextResponse } from 'next/server';
import { createClient } from '@/lib/supabase/server';
import { requireSupabaseApi } from '@/lib/api-guard';

export async function GET() {
  const guard = requireSupabaseApi();
  if (guard) return guard;

  const supabase = await createClient();
  const { data, error } = await supabase
    .from('services')
    .select('*')
    .order('created_at', { ascending: false });

  if (error) return NextResponse.json([], { status: 200 });
  return NextResponse.json(data);
}
