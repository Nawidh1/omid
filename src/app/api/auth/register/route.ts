import { NextResponse } from 'next/server';
import type { User } from '@supabase/supabase-js';
import { requireServiceRoleApi } from '@/lib/api-guard';
import { createServiceClient } from '@/lib/supabase/server';

function isEmailTakenError(message: string): boolean {
  const m = message.toLowerCase();
  return (
    m.includes('already been registered') ||
    m.includes('already registered') ||
    m.includes('user already registered')
  );
}

function isDuplicateEmailError(message: string): boolean {
  const m = message.toLowerCase();
  return m.includes('duplicate') && m.includes('email');
}

function mapRegisterError(message: string): string {
  const m = message.toLowerCase();
  if (isEmailTakenError(message)) {
    return 'Dit e-mailadres is al geregistreerd. Probeer in te loggen.';
  }
  if (m.includes('password') || m.includes('weak')) {
    return 'Wachtwoord voldoet niet aan de eisen (minimaal 6 tekens).';
  }
  if (m.includes('invalid') && m.includes('email')) {
    return 'Ongeldig e-mailadres.';
  }
  if (m.includes('rate limit')) {
    return 'Te veel pogingen. Wacht even en probeer het opnieuw.';
  }
  return `Registreren mislukt: ${message}`;
}

async function findUserByEmail(
  supabase: Awaited<ReturnType<typeof createServiceClient>>,
  email: string
): Promise<User | null> {
  let page = 1;
  while (page <= 10) {
    const { data, error } = await supabase.auth.admin.listUsers({ page, perPage: 100 });
    if (error || !data.users.length) return null;
    const user = data.users.find((u) => u.email?.toLowerCase() === email) ?? null;
    if (user) return user;
    if (data.users.length < 100) return null;
    page += 1;
  }
  return null;
}

async function ensureProfile(
  supabase: Awaited<ReturnType<typeof createServiceClient>>,
  userId: string,
  email: string,
  first_name: string,
  last_name: string,
  phone: string
) {
  const { error: profileError } = await supabase.from('profiles').upsert(
    {
      id: userId,
      email,
      first_name,
      last_name,
      phone: phone || null,
      role: 'customer',
      is_active: true,
    },
    { onConflict: 'id' }
  );

  if (!profileError) return null;

  if (isDuplicateEmailError(profileError.message)) {
    const { data: conflict } = await supabase
      .from('profiles')
      .select('id')
      .eq('email', email)
      .maybeSingle();

    if (conflict && conflict.id !== userId) {
      await supabase.from('profiles').delete().eq('id', conflict.id);
      const { error: retryError } = await supabase.from('profiles').upsert(
        {
          id: userId,
          email,
          first_name,
          last_name,
          phone: phone || null,
          role: 'customer',
          is_active: true,
        },
        { onConflict: 'id' }
      );
      if (!retryError) return null;
      return retryError.message;
    }
  }

  return profileError.message;
}

export async function POST(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;

  let body: {
    first_name?: string;
    last_name?: string;
    email?: string;
    phone?: string;
    password?: string;
    confirm_password?: string;
  };

  try {
    body = await request.json();
  } catch {
    return NextResponse.json({ error: 'Ongeldige aanvraag.' }, { status: 400 });
  }

  const first_name = body.first_name?.trim() ?? '';
  const last_name = body.last_name?.trim() ?? '';
  const email = body.email?.trim().toLowerCase() ?? '';
  const phone = body.phone?.trim() ?? '';
  const password = body.password ?? '';
  const confirm_password = body.confirm_password ?? '';

  if (!first_name || !last_name || !email || !password) {
    return NextResponse.json({ error: 'Vul alle verplichte velden in.' }, { status: 400 });
  }
  if (password !== confirm_password) {
    return NextResponse.json({ error: 'Wachtwoorden komen niet overeen.' }, { status: 400 });
  }
  if (password.length < 6) {
    return NextResponse.json({ error: 'Wachtwoord moet minimaal 6 karakters bevatten.' }, { status: 400 });
  }

  const supabase = await createServiceClient();

  const { data, error } = await supabase.auth.admin.createUser({
    email,
    password,
    email_confirm: true,
    user_metadata: { first_name, last_name, phone },
  });

  if (!error) {
    const profileError = await ensureProfile(supabase, data.user.id, email, first_name, last_name, phone);
    if (profileError) {
      console.error('Profile upsert after register failed:', profileError);
      return NextResponse.json(
        { error: 'Account aangemaakt maar profiel kon niet worden opgeslagen. Neem contact op met de beheerder.' },
        { status: 500 }
      );
    }
    return NextResponse.json({ success: true });
  }

  if (!isEmailTakenError(error.message)) {
    return NextResponse.json({ error: mapRegisterError(error.message) }, { status: 400 });
  }

  const existingUser = await findUserByEmail(supabase, email);
  if (!existingUser) {
    return NextResponse.json({ error: mapRegisterError(error.message) }, { status: 400 });
  }

  const { data: existingProfile } = await supabase
    .from('profiles')
    .select('id')
    .eq('id', existingUser.id)
    .maybeSingle();

  if (existingProfile) {
    return NextResponse.json(
      {
        error: 'Dit e-mailadres is al geregistreerd. Ga naar Inloggen en gebruik uw wachtwoord.',
        code: 'email_taken',
      },
      { status: 409 }
    );
  }

  const { error: updateError } = await supabase.auth.admin.updateUserById(existingUser.id, {
    password,
    email_confirm: true,
    user_metadata: { first_name, last_name, phone },
  });

  if (updateError) {
    return NextResponse.json({ error: mapRegisterError(updateError.message) }, { status: 400 });
  }

  const profileError = await ensureProfile(
    supabase,
    existingUser.id,
    email,
    first_name,
    last_name,
    phone
  );

  if (profileError) {
    console.error('Profile repair after register failed:', profileError);
    return NextResponse.json(
      { error: 'Account bestaat maar profiel kon niet worden aangemaakt. Neem contact op met de beheerder.' },
      { status: 500 }
    );
  }

  return NextResponse.json({
    success: true,
    repaired: true,
    message: 'Account voltooid! U kunt nu inloggen.',
  });
}
