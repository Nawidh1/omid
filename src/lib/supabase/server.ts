import { createServerClient } from '@supabase/ssr';
import { cookies } from 'next/headers';
import { getSupabaseEnv, isSupabaseConfigured, missingSupabaseEnvMessage } from '@/lib/supabase/env';

export async function createClient() {
  if (!isSupabaseConfigured()) {
    throw new Error(missingSupabaseEnvMessage());
  }

  const { url, anonKey } = getSupabaseEnv();
  const cookieStore = await cookies();

  return createServerClient(url, anonKey, {
    cookies: {
      getAll() {
        return cookieStore.getAll();
      },
      setAll(cookiesToSet: { name: string; value: string; options?: Record<string, unknown> }[]) {
        try {
          cookiesToSet.forEach(({ name, value, options }) =>
            cookieStore.set(name, value, options)
          );
        } catch {
          // Server Component — ignore
        }
      },
    },
  });
}

export async function createServiceClient() {
  if (!isSupabaseConfigured()) {
    throw new Error(missingSupabaseEnvMessage());
  }

  const { url, serviceRoleKey } = getSupabaseEnv();
  if (!serviceRoleKey || serviceRoleKey === 'your-service-role-key') {
    throw new Error(
      'SUPABASE_SERVICE_ROLE_KEY is not set in .env.local (required for server-side writes).'
    );
  }

  const { createClient } = await import('@supabase/supabase-js');
  return createClient(url, serviceRoleKey);
}
