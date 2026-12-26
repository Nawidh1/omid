import { NextResponse } from 'next/server';
import { createClient } from '@/lib/supabase/server';
import { requireSupabaseApi } from '@/lib/api-guard';

export async function PATCH(request: Request) {
  const guard = requireSupabaseApi();
  if (guard) return guard;

  const supabase = await createClient();
  const { data: { user } } = await supabase.auth.getUser();
  if (!user) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const { first_name, last_name, phone } = await request.json();
  const { error } = await supabase.from('profiles').update({
    first_name,
    last_name,
    phone,
    updated_at: new Date().toISOString(),
  }).eq('id', user.id);

  if (error) return NextResponse.json({ error: error.message }, { status: 500 });
  return NextResponse.json({ success: true });
}
