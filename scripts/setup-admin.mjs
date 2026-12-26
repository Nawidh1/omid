/**
 * One-time admin account setup (uses SUPABASE_SERVICE_ROLE_KEY from .env.local)
 * Usage: node scripts/setup-admin.mjs
 */
import { readFileSync } from 'fs';
import { resolve, dirname } from 'path';
import { fileURLToPath } from 'url';
import { createClient } from '@supabase/supabase-js';

const __dirname = dirname(fileURLToPath(import.meta.url));
const root = resolve(__dirname, '..');

const ADMIN_EMAIL = 'snhhaidari@gmail.com';
const ADMIN_PASSWORD = 'admin123';

function loadEnvLocal() {
  const envPath = resolve(root, '.env.local');
  const content = readFileSync(envPath, 'utf8');
  const env = {};
  for (const line of content.split('\n')) {
    const trimmed = line.trim();
    if (!trimmed || trimmed.startsWith('#')) continue;
    const eq = trimmed.indexOf('=');
    if (eq === -1) continue;
    env[trimmed.slice(0, eq).trim()] = trimmed.slice(eq + 1).trim();
  }
  return env;
}

async function main() {
  const env = loadEnvLocal();
  const url = env.NEXT_PUBLIC_SUPABASE_URL;
  const serviceKey = env.SUPABASE_SERVICE_ROLE_KEY;

  if (!url || !serviceKey) {
    console.error('Missing NEXT_PUBLIC_SUPABASE_URL or SUPABASE_SERVICE_ROLE_KEY in .env.local');
    process.exit(1);
  }

  const supabase = createClient(url, serviceKey, {
    auth: { autoRefreshToken: false, persistSession: false },
  });

  const { data: listData, error: listError } = await supabase.auth.admin.listUsers();
  if (listError) {
    console.error('Could not list users:', listError.message);
    process.exit(1);
  }

  let userId = listData.users.find((u) => u.email?.toLowerCase() === ADMIN_EMAIL.toLowerCase())?.id;

  if (userId) {
    const { error } = await supabase.auth.admin.updateUserById(userId, {
      password: ADMIN_PASSWORD,
      email_confirm: true,
    });
    if (error) {
      console.error('Could not update user password:', error.message);
      process.exit(1);
    }
    console.log('Existing user updated — password set to admin123');
  } else {
    const { data, error } = await supabase.auth.admin.createUser({
      email: ADMIN_EMAIL,
      password: ADMIN_PASSWORD,
      email_confirm: true,
      user_metadata: { first_name: 'Admin', last_name: 'KapperOmid' },
    });
    if (error) {
      console.error('Could not create user:', error.message);
      process.exit(1);
    }
    userId = data.user.id;
    console.log('New admin user created');
  }

  const { data: profile } = await supabase
    .from('profiles')
    .select('id')
    .eq('id', userId)
    .maybeSingle();

  if (!profile) {
    const { error } = await supabase.from('profiles').insert({
      id: userId,
      email: ADMIN_EMAIL,
      first_name: 'Admin',
      last_name: 'KapperOmid',
      phone: '',
      role: 'admin',
      is_active: true,
    });
    if (error) {
      console.error('Could not create profile:', error.message);
      process.exit(1);
    }
    console.log('Profile created with admin role');
  } else {
    const { error } = await supabase
      .from('profiles')
      .update({ role: 'admin', is_active: true, email: ADMIN_EMAIL })
      .eq('id', userId);
    if (error) {
      console.error('Could not update profile:', error.message);
      process.exit(1);
    }
    console.log('Profile updated to admin');
  }

  console.log('\nDone! Log in at /auth with:');
  console.log('  Email:    ', ADMIN_EMAIL);
  console.log('  Password: ', ADMIN_PASSWORD);
  console.log('  Admin:    /admin/dashboard');
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
