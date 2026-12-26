import { createClient } from '@/lib/supabase/server';
import { isSupabaseConfigured } from '@/lib/supabase/env';
import { getProfileByUserId } from '@/lib/profile';
export async function getSessionUser() {
  if (!isSupabaseConfigured()) return null;

  const supabase = await createClient();
  const { data: { user } } = await supabase.auth.getUser();
  if (!user) return null;

  const profile = await getProfileByUserId(user.id);

  if (!profile || !profile.is_active) return null;

  return { user, profile };
}

export async function requireAuth() {
  const session = await getSessionUser();
  if (!session) return null;
  return session;
}

export async function requireAdmin() {
  const session = await getSessionUser();
  if (!session || session.profile.role !== 'admin') return null;
  return session;
}
