import { createServiceClient } from '@/lib/supabase/server';
import type { SiteSettings } from '@/types/database';

export const DEFAULT_SITE_SETTINGS: SiteSettings = {
  id: 1,
  brand_name: 'KapperOmid',
  tagline: 'KapperOmid Zit Je Altijd Goed',
  address: 'Van der Peijlstraat 32, Terneuzen, Nederland',
  email: 'info@kapperomid.nl',
  phone: '',
  hours_weekday: 'Ma - Vr: 9:00 - 19:00',
  hours_saturday: 'Za: 9:00 - 18:00',
  hours_sunday: 'Zo: Gesloten',
  social_snapchat: '',
  social_instagram: '',
  social_tiktok: '',
  footer_service_1_label: 'Knippen',
  footer_service_1_href: '/services#service-haircut',
  footer_service_2_label: 'Kleuren',
  footer_service_2_href: '/services#service-hair-coloring',
  footer_service_3_label: 'Styling',
  footer_service_3_href: '/services#service-hair-styling',
  footer_service_4_label: 'Behandeling',
  footer_service_4_href: '/services#service-hair-treatment',
  copyright_text: 'Alle rechten voorbehouden.',
  updated_at: new Date().toISOString(),
};

export async function getSiteSettings(): Promise<SiteSettings> {
  try {
    const supabase = await createServiceClient();
    const { data, error } = await supabase.from('site_settings').select('*').eq('id', 1).single();
    if (!error && data) return data as SiteSettings;
  } catch {
    // Tables may not exist yet — use defaults
  }
  return DEFAULT_SITE_SETTINGS;
}
