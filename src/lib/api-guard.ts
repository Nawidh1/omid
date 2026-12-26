import { NextResponse } from 'next/server';
import { isServiceRoleConfigured, isSupabaseConfigured, missingServiceRoleMessage, missingSupabaseEnvMessage } from '@/lib/supabase/env';

export function supabaseUnavailableResponse() {
  return NextResponse.json({ error: missingSupabaseEnvMessage() }, { status: 503 });
}

export function serviceRoleUnavailableResponse() {
  return NextResponse.json({ error: missingServiceRoleMessage() }, { status: 503 });
}

export function requireSupabaseApi() {
  if (!isSupabaseConfigured()) return supabaseUnavailableResponse();
  return null;
}

export function requireServiceRoleApi() {
  if (!isSupabaseConfigured()) return supabaseUnavailableResponse();
  if (!isServiceRoleConfigured()) return serviceRoleUnavailableResponse();
  return null;
}
