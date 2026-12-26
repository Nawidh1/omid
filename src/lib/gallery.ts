import { createServiceClient } from '@/lib/supabase/server';
import type { GalleryItem } from '@/types/database';

const DEFAULT_CAPTIONS = [
  'Skin fade • Strak en modern',
  'Classic cut • Tijdloos & net',
  'Crop • Textuur & volume',
  'Pompadour • Volumineus',
  'Low fade • Subtiel',
  'Mid fade • Clean lines',
  'Buzz cut • Fris & kort',
  'Quiff • Natural lift',
];

export function getDefaultGalleryItems(): GalleryItem[] {
  return DEFAULT_CAPTIONS.map((caption, i) => ({
    id: -(i + 1),
    image_url: '/images/hero.JPG',
    caption,
    sort_order: i + 1,
    is_active: true,
    created_at: new Date().toISOString(),
  }));
}

export async function getGalleryItems(activeOnly = true): Promise<GalleryItem[]> {
  try {
    const supabase = await createServiceClient();
    let query = supabase.from('gallery_items').select('*').order('sort_order', { ascending: true });
    if (activeOnly) query = query.eq('is_active', true);
    const { data, error } = await query;
    if (!error && data && data.length > 0) return data as GalleryItem[];
  } catch {
    // Tables may not exist yet
  }
  return activeOnly ? getDefaultGalleryItems() : [];
}
