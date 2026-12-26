-- Run once in Supabase SQL Editor (includes is_admin if missing)
-- Dashboard: https://supabase.com/dashboard/project/opgvidrczscnteyewxav/sql/new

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

CREATE TABLE IF NOT EXISTS gallery_items (
  id BIGSERIAL PRIMARY KEY,
  image_url TEXT NOT NULL,
  caption TEXT NOT NULL DEFAULT '',
  sort_order INT NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT true,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS site_settings (
  id INT PRIMARY KEY DEFAULT 1 CHECK (id = 1),
  brand_name TEXT NOT NULL DEFAULT 'KapperOmid',
  tagline TEXT NOT NULL DEFAULT 'KapperOmid Zit Je Altijd Goed',
  address TEXT NOT NULL DEFAULT 'Van der Peijlstraat 32, Terneuzen, Nederland',
  email TEXT NOT NULL DEFAULT 'info@kapperomid.nl',
  phone TEXT DEFAULT '',
  hours_weekday TEXT NOT NULL DEFAULT 'Ma - Vr: 9:00 - 19:00',
  hours_saturday TEXT NOT NULL DEFAULT 'Za: 9:00 - 18:00',
  hours_sunday TEXT NOT NULL DEFAULT 'Zo: Gesloten',
  social_snapchat TEXT DEFAULT '',
  social_instagram TEXT DEFAULT '',
  social_tiktok TEXT DEFAULT '',
  footer_service_1_label TEXT NOT NULL DEFAULT 'Knippen',
  footer_service_1_href TEXT NOT NULL DEFAULT '/services#service-haircut',
  footer_service_2_label TEXT NOT NULL DEFAULT 'Kleuren',
  footer_service_2_href TEXT NOT NULL DEFAULT '/services#service-hair-coloring',
  footer_service_3_label TEXT NOT NULL DEFAULT 'Styling',
  footer_service_3_href TEXT NOT NULL DEFAULT '/services#service-hair-styling',
  footer_service_4_label TEXT NOT NULL DEFAULT 'Behandeling',
  footer_service_4_href TEXT NOT NULL DEFAULT '/services#service-hair-treatment',
  copyright_text TEXT NOT NULL DEFAULT 'Alle rechten voorbehouden.',
  updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

ALTER TABLE gallery_items ENABLE ROW LEVEL SECURITY;
ALTER TABLE site_settings ENABLE ROW LEVEL SECURITY;

DROP POLICY IF EXISTS "Anyone can view active gallery items" ON gallery_items;
DROP POLICY IF EXISTS "Admins can manage gallery items" ON gallery_items;
DROP POLICY IF EXISTS "Anyone can view site settings" ON site_settings;
DROP POLICY IF EXISTS "Admins can update site settings" ON site_settings;

CREATE POLICY "Anyone can view active gallery items" ON gallery_items
  FOR SELECT USING (is_active = true OR public.is_admin());

CREATE POLICY "Admins can manage gallery items" ON gallery_items
  FOR ALL USING (public.is_admin());

CREATE POLICY "Anyone can view site settings" ON site_settings
  FOR SELECT USING (true);

CREATE POLICY "Admins can update site settings" ON site_settings
  FOR UPDATE USING (public.is_admin());

INSERT INTO site_settings (id) VALUES (1) ON CONFLICT (id) DO NOTHING;

INSERT INTO gallery_items (image_url, caption, sort_order)
SELECT v.image_url, v.caption, v.sort_order
FROM (VALUES
  ('/images/hero.JPG', 'Skin fade • Strak en modern', 1),
  ('/images/hero.JPG', 'Classic cut • Tijdloos & net', 2),
  ('/images/hero.JPG', 'Crop • Textuur & volume', 3),
  ('/images/hero.JPG', 'Pompadour • Volumineus', 4),
  ('/images/hero.JPG', 'Low fade • Subtiel', 5),
  ('/images/hero.JPG', 'Mid fade • Clean lines', 6),
  ('/images/hero.JPG', 'Buzz cut • Fris & kort', 7),
  ('/images/hero.JPG', 'Quiff • Natural lift', 8)
) AS v(image_url, caption, sort_order)
WHERE NOT EXISTS (SELECT 1 FROM gallery_items LIMIT 1);
