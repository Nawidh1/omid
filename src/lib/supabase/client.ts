import { createBrowserClient } from '@supabase/ssr';
import { getSupabaseEnv, isSupabaseConfigured, missingSupabaseEnvMessage } from '@/lib/supabase/env';

export function createClient() {
  if (!isSupabaseConfigured()) {
    throw new Error(missingSupabaseEnvMessage());
  }

  const { url, anonKey } = getSupabaseEnv();
  return createBrowserClient(url, anonKey);
}
