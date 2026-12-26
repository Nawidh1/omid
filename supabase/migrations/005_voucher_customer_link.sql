-- Let customers see vouchers tied to their email (not only user_id)
-- and backfill user_id from matching profiles.

UPDATE public.vouchers v
SET user_id = p.id
FROM public.profiles p
WHERE v.user_id IS NULL
  AND lower(trim(v.email)) = lower(trim(p.email));

DROP POLICY IF EXISTS "Users can view own vouchers" ON public.vouchers;

CREATE POLICY "Users can view own vouchers" ON public.vouchers FOR SELECT USING (
  user_id = auth.uid()
  OR lower(trim(email)) = lower(trim((SELECT email FROM public.profiles WHERE id = auth.uid())))
  OR public.is_admin()
);
