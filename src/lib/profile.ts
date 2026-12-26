import { createClient } from '@/lib/supabase/server';
import { createServiceClient } from '@/lib/supabase/server';
import { isServiceRoleConfigured } from '@/lib/supabase/env';
import type { Profile } from '@/types/database';

export async function getProfileByUserId(userId: string): Promise<Profile | null> {
  if (isServiceRoleConfigured()) {
    const supabase = await createServiceClient();
    const { data: profile } = await supabase
      .from('profiles')
      .select('*')
      .eq('id', userId)
      .maybeSingle();
    return (profile as Profile) ?? null;
  }

  const supabase = await createClient();
  const { data: profile } = await supabase
    .from('profiles')
    .select('*')
    .eq('id', userId)
    .maybeSingle();
  return (profile as Profile) ?? null;
}
