-- Fix RLS infinite recursion on profiles (run once in Supabase SQL Editor)

CREATE OR REPLACE FUNCTION public.is_admin()
RETURNS BOOLEAN
LANGUAGE sql
SECURITY DEFINER
STABLE
SET search_path = public
AS $$
  SELECT EXISTS (
    SELECT 1 FROM public.profiles
    WHERE id = auth.uid() AND role = 'admin' AND is_active = true
  );
$$;

DROP POLICY IF EXISTS "Admins can view all profiles" ON profiles;
DROP POLICY IF EXISTS "Admins can update all profiles" ON profiles;
DROP POLICY IF EXISTS "Admins can manage services" ON services;
DROP POLICY IF EXISTS "Users can view own reservations" ON reservations;
DROP POLICY IF EXISTS "Admins can update reservations" ON reservations;
DROP POLICY IF EXISTS "Admins can delete reservations" ON reservations;
DROP POLICY IF EXISTS "Admins can manage messages" ON contact_messages;
DROP POLICY IF EXISTS "Users can view own vouchers" ON vouchers;
DROP POLICY IF EXISTS "Admins can manage vouchers" ON vouchers;

CREATE POLICY "Admins can view all profiles" ON profiles FOR SELECT USING (public.is_admin());
CREATE POLICY "Admins can update all profiles" ON profiles FOR UPDATE USING (public.is_admin());

CREATE POLICY "Admins can manage services" ON services FOR ALL USING (public.is_admin());

CREATE POLICY "Users can view own reservations" ON reservations FOR SELECT USING (
  user_id = auth.uid() OR public.is_admin()
);
CREATE POLICY "Admins can update reservations" ON reservations FOR UPDATE USING (public.is_admin());
CREATE POLICY "Admins can delete reservations" ON reservations FOR DELETE USING (public.is_admin());

CREATE POLICY "Admins can manage messages" ON contact_messages FOR ALL USING (public.is_admin());

CREATE POLICY "Users can view own vouchers" ON vouchers FOR SELECT USING (
  user_id = auth.uid()
  OR lower(trim(email)) = lower(trim((SELECT email FROM public.profiles WHERE id = auth.uid())))
  OR public.is_admin()
);
CREATE POLICY "Admins can manage vouchers" ON vouchers FOR ALL USING (public.is_admin());
