/**
 * Creates gallery_items + site_settings tables via direct Postgres connection.
 *
 * Add to .env.local (Supabase → Project Settings → Database):
 *   SUPABASE_DB_PASSWORD=your-database-password
 *
 * Usage: npm run setup:gallery
 */
import { readFileSync } from 'fs';
import { resolve, dirname } from 'path';
import { fileURLToPath } from 'url';
import pg from 'pg';

const __dirname = dirname(fileURLToPath(import.meta.url));
const root = resolve(__dirname, '..');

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

function projectRefFromUrl(url) {
  const m = url.match(/https:\/\/([^.]+)\.supabase\.co/);
  return m?.[1] ?? null;
}

async function main() {
  const env = loadEnvLocal();
  const url = env.NEXT_PUBLIC_SUPABASE_URL;
  const dbPassword = env.SUPABASE_DB_PASSWORD;
  const dbUrl = env.SUPABASE_DB_URL;

  let connectionString = dbUrl;
  if (!connectionString) {
    const ref = projectRefFromUrl(url ?? '');
    if (!ref || !dbPassword) {
      console.error(`
Missing database connection.

Option A — SQL Editor (easiest):
  1. Open: https://supabase.com/dashboard/project/opgvidrczscnteyewxav/sql/new
  2. Copy all of: supabase/gallery_setup.sql
  3. Click Run

Option B — this script:
  Add to .env.local:
    SUPABASE_DB_PASSWORD=your-db-password
  (Password: Supabase → Project Settings → Database → Database password)
  Then run: npm run setup:gallery
`);
      process.exit(1);
    }
    connectionString = `postgresql://postgres:${encodeURIComponent(dbPassword)}@db.${ref}.supabase.co:5432/postgres`;
  }

  const sqlPath = resolve(root, 'supabase', 'gallery_setup.sql');
  const sql = readFileSync(sqlPath, 'utf8');

  const client = new pg.Client({ connectionString, ssl: { rejectUnauthorized: false } });
  await client.connect();
  try {
    await client.query(sql);
    console.log('OK — gallery_items and site_settings tables created.');
    console.log('Refresh /admin/gallery and try uploading again.');
  } finally {
    await client.end();
  }
}

main().catch((err) => {
  console.error('Setup failed:', err.message);
  console.error('\nUse supabase/gallery_setup.sql in the SQL Editor instead.');
  process.exit(1);
});
