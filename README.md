# KapperOmid

Dutch barbershop website built with **Next.js**, **TypeScript**, **Supabase**, and deployed on **Vercel**.

## Stack

- **Frontend:** Next.js 15 (App Router), React, Bootstrap 5, original CSS preserved
- **Backend:** Supabase (PostgreSQL, Auth, RLS)
- **Deployment:** Vercel

## Setup

### 1. Install dependencies

```bash
npm install
```

### 2. Configure Supabase

1. Create a project at [supabase.com](https://supabase.com)
2. Run the SQL in `supabase/schema.sql` in the Supabase SQL Editor
3. Copy `.env.example` to `.env.local` and fill in your keys
4. (Optional) Add `RESEND_API_KEY` for email notifications
5. If upgrading an existing Supabase project, also run `supabase/migrations/002_security_fixes.sql`

### 3. Create admin user

1. Register via `/auth` on the site
2. Run `supabase/admin_setup.sql` in Supabase SQL Editor (replace `jouw@email.com` with your email)

Or manually:

```sql
UPDATE profiles SET role = 'admin' WHERE email = 'your@email.com';
```

### 4. Run locally

```bash
npm run dev
```

Open [http://localhost:3000](http://localhost:3000)

## Deploy to Vercel

1. Push to GitHub
2. Import project in [Vercel](https://vercel.com)
3. Add environment variables from `.env.example`
4. Deploy

## Project structure

```
src/
  app/           # Pages & API routes
  components/    # React components
  lib/           # Supabase, auth, utils
public/
  css/           # Original design stylesheets
  images/        # Static images
supabase/
  schema.sql     # Database schema
```
