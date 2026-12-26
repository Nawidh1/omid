import { NextResponse } from 'next/server';
import { createClient as createSupabaseClient } from '@supabase/supabase-js';
import { createClient } from '@/lib/supabase/server';
import { requireSupabaseApi } from '@/lib/api-guard';
import { getProfileByUserId } from '@/lib/profile';
import { getSupabaseEnv } from '@/lib/supabase/env';

async function resolveUserId(request: Request): Promise<string | null> {
  const authHeader = request.headers.get('Authorization');
  if (authHeader?.startsWith('Bearer ')) {
    const { url, anonKey } = getSupabaseEnv();
    const client = createSupabaseClient(url, anonKey, {
      auth: { autoRefreshToken: false, persistSession: false },
    });
    const { data: { user } } = await client.auth.getUser(authHeader.slice(7));
    return user?.id ?? null;
  }

  const supabase = await createClient();
  const { data: { user } } = await supabase.auth.getUser();
  return user?.id ?? null;
}

export async function GET(request: Request) {
  const guard = requireSupabaseApi();
  if (guard) return guard;

  const userId = await resolveUserId(request);
  if (!userId) {
    return NextResponse.json({ profile: null });
  }

  const profile = await getProfileByUserId(userId);
  return NextResponse.json({ profile });
}
