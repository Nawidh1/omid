-- Admin toegang instellen (run in Supabase SQL Editor)
-- Vervang 'snhhaidari@gmail.com' indien je een ander admin-account gebruikt.

-- 1) Ontbrekende profielen aanmaken voor bestaande auth-users
INSERT INTO public.profiles (id, email, first_name, last_name, phone, role)
SELECT
  u.id,
  u.email,
  COALESCE(u.raw_user_meta_data->>'first_name', ''),
  COALESCE(u.raw_user_meta_data->>'last_name', ''),
  COALESCE(u.raw_user_meta_data->>'phone', ''),
  'customer'
FROM auth.users u
WHERE NOT EXISTS (SELECT 1 FROM public.profiles p WHERE p.id = u.id);

-- 2) Zorg dat signup-trigger actief is voor nieuwe accounts
DROP TRIGGER IF EXISTS on_auth_user_created ON auth.users;
CREATE TRIGGER on_auth_user_created
  AFTER INSERT ON auth.users
  FOR EACH ROW EXECUTE FUNCTION public.handle_new_user();

-- 3) Account admin maken (PAS E-MAIL AAN)
UPDATE public.profiles
SET role = 'admin', is_active = true
WHERE email = 'snhhaidari@gmail.com';

-- 4) Controleer resultaat
SELECT id, email, role, is_active FROM public.profiles ORDER BY created_at DESC;
