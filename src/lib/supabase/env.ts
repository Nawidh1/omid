export function getSupabaseEnv() {
  return {
    url: process.env.NEXT_PUBLIC_SUPABASE_URL?.trim() ?? '',
    anonKey: process.env.NEXT_PUBLIC_SUPABASE_ANON_KEY?.trim() ?? '',
    serviceRoleKey: process.env.SUPABASE_SERVICE_ROLE_KEY?.trim() ?? '',
  };
}

export function isSupabaseConfigured() {
  const { url, anonKey } = getSupabaseEnv();
  if (!url || !anonKey) return false;
  if (url.includes('your-project') || anonKey === 'your-anon-key') return false;
  return url.startsWith('http');
}

export function isServiceRoleConfigured() {
  const { serviceRoleKey } = getSupabaseEnv();
  return isSupabaseConfigured() && !!serviceRoleKey && serviceRoleKey !== 'your-service-role-key';
}

export function missingSupabaseEnvMessage() {
  return (
    'Supabase is not configured. Copy .env.example to .env.local and set ' +
    'NEXT_PUBLIC_SUPABASE_URL and NEXT_PUBLIC_SUPABASE_ANON_KEY from ' +
    'https://supabase.com/dashboard/project/_/settings/api'
  );
}

export function missingServiceRoleMessage() {
  return 'SUPABASE_SERVICE_ROLE_KEY is not set in .env.local (required for server-side writes).';
}
