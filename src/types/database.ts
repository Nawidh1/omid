export type Profile = {
  id: string;
  email: string;
  first_name: string;
  last_name: string;
  phone: string | null;
  role: 'admin' | 'customer';
  is_active: boolean;
};

export type Service = {
  id: number;
  name: string;
  description: string | null;
  price: number;
  duration: number;
  image_url: string | null;
  created_at: string;
};

export type Reservation = {
  id: number;
  user_id: string | null;
  name: string;
  email: string;
  phone: string;
  service: string;
  date: string;
  time: string;
  notes: string | null;
  status: 'pending' | 'confirmed' | 'cancelled';
  cancellation_reason: string | null;
  created_at: string;
};

export type ContactMessage = {
  id: number;
  name: string;
  email: string;
  subject: string;
  message: string;
  status: 'unread' | 'read' | 'replied';
  created_at: string;
};

export type Voucher = {
  id: number;
  user_id: string | null;
  email: string;
  code: string;
  issued_for_count: number;
  discount_percentage: number;
  minimum_amount: number;
  issued_at: string;
  expires_at: string | null;
  is_active: boolean;
  redeemed_at: string | null;
  redeemed_reservation_id: number | null;
};

export type GalleryItem = {
  id: number;
  image_url: string;
  caption: string;
  sort_order: number;
  is_active: boolean;
  created_at: string;
};

export type SiteSettings = {
  id: number;
  brand_name: string;
  tagline: string;
  address: string;
  email: string;
  phone: string | null;
  hours_weekday: string;
  hours_saturday: string;
  hours_sunday: string;
  social_snapchat: string | null;
  social_instagram: string | null;
  social_tiktok: string | null;
  footer_service_1_label: string;
  footer_service_1_href: string;
  footer_service_2_label: string;
  footer_service_2_href: string;
  footer_service_3_label: string;
  footer_service_3_href: string;
  footer_service_4_label: string;
  footer_service_4_href: string;
  copyright_text: string;
  updated_at: string;
};
