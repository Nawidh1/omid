import { createServerClient } from '@supabase/ssr';
import { createClient } from '@supabase/supabase-js';
import { NextResponse, type NextRequest } from 'next/server';
import { getSupabaseEnv, isSupabaseConfigured, isServiceRoleConfigured } from '@/lib/supabase/env';

export async function updateSession(request: NextRequest) {
  if (!isSupabaseConfigured()) {
    return NextResponse.next({ request });
  }

  const { url, anonKey } = getSupabaseEnv();
  let supabaseResponse = NextResponse.next({ request });

  const supabase = createServerClient(url, anonKey, {
    cookies: {
      getAll() {
        return request.cookies.getAll();
      },
      setAll(cookiesToSet: { name: string; value: string; options?: Record<string, unknown> }[]) {
        cookiesToSet.forEach(({ name, value }) => request.cookies.set(name, value));
        supabaseResponse = NextResponse.next({ request });
        cookiesToSet.forEach(({ name, value, options }) =>
          supabaseResponse.cookies.set(name, value, options)
        );
      },
    },
  });

  const { data: { user } } = await supabase.auth.getUser();

  if (request.nextUrl.pathname.startsWith('/admin')) {
    if (!user) {
      return NextResponse.redirect(new URL('/auth', request.url));
    }

    const { url, serviceRoleKey } = getSupabaseEnv();
    let profile: { role: string; is_active: boolean } | null = null;

    if (isServiceRoleConfigured()) {
      const service = createClient(url, serviceRoleKey, {
        auth: { autoRefreshToken: false, persistSession: false },
      });
      const { data } = await service
        .from('profiles')
        .select('role, is_active')
        .eq('id', user.id)
        .maybeSingle();
      profile = data;
    } else {
      const { data } = await supabase
        .from('profiles')
        .select('role, is_active')
        .eq('id', user.id)
        .maybeSingle();
      profile = data;
    }

    if (!profile || profile.role !== 'admin' || !profile.is_active) {
      const redirectUrl = user
        ? new URL('/auth?error=not_admin', request.url)
        : new URL('/auth', request.url);
      return NextResponse.redirect(redirectUrl);
    }
  }

  return supabaseResponse;
}
