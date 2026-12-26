import nodemailer from 'nodemailer';
import {
  buildEmailLayout,
  emailAdminNotice,
  emailCouponBox,
  emailDetailRow,
  emailDetailsCard,
  emailMessageBox,
  escapeHtml,
  SITE_URL,
  statusBadge,
} from '@/lib/email-templates';

const FROM = process.env.EMAIL_FROM ?? 'KapperOmid <snhhaidari@gmail.com>';
const ADMIN = process.env.ADMIN_EMAIL ?? 'snhhaidari@gmail.com';

export type EmailDeliveryResult = {
  customer: boolean;
  admin: boolean;
};

export function isEmailConfigured() {
  return !!(
    process.env.SMTP_HOST &&
    process.env.SMTP_USER &&
    process.env.SMTP_PASS
  );
}

let transporter: nodemailer.Transporter | null = null;

function getTransporter() {
  if (!isEmailConfigured()) return null;
  if (!transporter) {
    transporter = nodemailer.createTransport({
      host: process.env.SMTP_HOST,
      port: Number(process.env.SMTP_PORT ?? 587),
      secure: process.env.SMTP_SECURE === 'true',
      auth: {
        user: process.env.SMTP_USER,
        pass: process.env.SMTP_PASS,
      },
    });
  }
  return transporter;
}

function emptyResult(): EmailDeliveryResult {
  return { customer: false, admin: false };
}

async function sendMail(params: {
  to: string[];
  subject: string;
  html: string;
  replyTo?: string;
}) {
  const transport = getTransporter();
  if (!transport) return false;

  try {
    await transport.sendMail({
      from: FROM,
      to: params.to.join(', '),
      subject: params.subject,
      html: params.html,
      replyTo: params.replyTo,
    });
    return true;
  } catch (error) {
    console.error('SMTP send failed:', error);
    return false;
  }
}

export function emailDeliveryNote(result: EmailDeliveryResult) {
  if (!isEmailConfigured()) {
    return ' E-mail is niet geconfigureerd (SMTP-instellingen ontbreken).';
  }
  if (result.customer && result.admin) {
    return ' Bevestigingsmails verstuurd naar klant en admin.';
  }
  if (result.customer) {
    return ' Mail naar klant verstuurd; admin-mail mislukt.';
  }
  if (result.admin) {
    return ' Admin-bevestiging verstuurd; klantmail mislukt.';
  }
  return ' Mails konden niet worden verstuurd.';
}

function reservationDetails(params: {
  service: string;
  date: string;
  time: string;
  phone?: string;
  name?: string;
  email?: string;
}) {
  const timeLabel = params.time.substring(0, 5);
  let rows = [
    emailDetailRow('✂️', 'Dienst', params.service),
    emailDetailRow('📅', 'Datum', params.date),
    emailDetailRow('🕐', 'Tijd', timeLabel),
  ];
  if (params.phone) rows.push(emailDetailRow('📞', 'Telefoon', params.phone));
  if (params.name) rows.push(emailDetailRow('👤', 'Klant', params.name));
  if (params.email) rows.push(emailDetailRow('✉️', 'E-mail', params.email));
  return emailDetailsCard(rows.join(''));
}

export async function sendReservationConfirmationEmail(params: {
  name: string;
  email: string;
  service: string;
  date: string;
  time: string;
  phone: string;
}): Promise<EmailDeliveryResult> {
  if (!isEmailConfigured()) return emptyResult();

  const customerHtml = buildEmailLayout({
    preheader: `Uw afspraak op ${params.date} is ontvangen`,
    eyebrow: 'Afspraak',
    title: 'Bedankt voor uw boeking!',
    body: `
      <p style="margin:0 0 12px;">Beste <strong>${escapeHtml(params.name)}</strong>,</p>
      <p style="margin:0 0 8px;">Uw afspraak is succesvol ontvangen. Wij bevestigen deze zo snel mogelijk.</p>
      ${statusBadge('Wachtend op bevestiging', 'gold')}
      ${reservationDetails(params)}
      <p style="margin:16px 0 0;">Tot ziens bij KapperOmid!</p>
    `,
    cta: { label: 'Bekijk mijn afspraken', href: `${SITE_URL}/my-reservations` },
  });

  const customer = await sendMail({
    to: [params.email],
    subject: `Afspraak ontvangen – ${params.date} ${params.time.substring(0, 5)}`,
    html: customerHtml,
  });

  const adminHtml = buildEmailLayout({
    variant: 'admin',
    preheader: `Nieuwe boeking van ${params.name}`,
    eyebrow: 'Nieuwe afspraak',
    title: 'Er is een nieuwe boeking binnen',
    body: `
      ${reservationDetails({ ...params, name: params.name, email: params.email })}
      ${emailAdminNotice('De ontvangstbevestiging is verstuurd naar de klant.')}
    `,
    cta: { label: 'Open admin panel', href: `${SITE_URL}/admin/reservations` },
  });

  const admin = await sendMail({
    to: [ADMIN],
    subject: `Nieuwe afspraak: ${params.name}`,
    html: adminHtml,
  });

  return { customer, admin };
}

export async function sendReservationStatusEmail(params: {
  name: string;
  email: string;
  service: string;
  date: string;
  time: string;
  status: 'confirmed' | 'cancelled';
  cancellation_reason?: string;
}): Promise<EmailDeliveryResult> {
  if (!isEmailConfigured()) return emptyResult();

  const timeLabel = params.time.substring(0, 5);

  if (params.status === 'confirmed') {
    const customerHtml = buildEmailLayout({
      preheader: `Uw afspraak op ${params.date} is bevestigd`,
      eyebrow: 'Afspraak bevestigd',
      title: 'Uw afspraak staat vast!',
      body: `
        <p style="margin:0 0 12px;">Beste <strong>${escapeHtml(params.name)}</strong>,</p>
        <p style="margin:0 0 8px;">Goed nieuws — uw afspraak is officieel bevestigd.</p>
        ${statusBadge('Bevestigd', 'success')}
        ${reservationDetails(params)}
        <p style="margin:16px 0 0;">Wij kijken ernaar uit u te verwelkomen!</p>
      `,
      cta: { label: 'Mijn afspraken', href: `${SITE_URL}/my-reservations` },
    });

    const customer = await sendMail({
      to: [params.email],
      subject: `Afspraak bevestigd – ${params.date} ${timeLabel}`,
      html: customerHtml,
    });

    const adminHtml = buildEmailLayout({
      variant: 'admin',
      title: 'Bevestigingsmail verstuurd',
      body: `
        <p style="margin:0 0 12px;">De bevestigingsmail is verstuurd naar <strong>${escapeHtml(params.email)}</strong>.</p>
        ${reservationDetails({ ...params, name: params.name, email: params.email })}
      `,
      cta: { label: 'Afspraken beheren', href: `${SITE_URL}/admin/reservations` },
    });

    const admin = await sendMail({
      to: [ADMIN],
      subject: `Bevestiging verstuurd: ${params.name}`,
      html: adminHtml,
    });

    return { customer, admin };
  }

  const reason = params.cancellation_reason?.trim() || 'Geen reden opgegeven';
  const customerHtml = buildEmailLayout({
    preheader: `Uw afspraak op ${params.date} is geannuleerd`,
    eyebrow: 'Afspraak geannuleerd',
    title: 'Uw afspraak is geannuleerd',
    body: `
      <p style="margin:0 0 12px;">Beste <strong>${escapeHtml(params.name)}</strong>,</p>
      <p style="margin:0 0 8px;">Uw afspraak is geannuleerd. Hieronder vindt u de details.</p>
      ${statusBadge('Geannuleerd', 'warning')}
      ${reservationDetails(params)}
      ${emailMessageBox(`<strong>Reden:</strong><br>${escapeHtml(reason)}`)}
      <p style="margin:16px 0 0;">Wilt u een nieuwe afspraak maken? Dat kan eenvoudig via onze website.</p>
    `,
    cta: { label: 'Nieuwe afspraak maken', href: `${SITE_URL}/reservation` },
  });

  const customer = await sendMail({
    to: [params.email],
    subject: `Afspraak geannuleerd – ${params.date} ${timeLabel}`,
    html: customerHtml,
  });

  const adminHtml = buildEmailLayout({
    variant: 'admin',
    title: 'Annuleringsmail verstuurd',
    body: `
      <p style="margin:0 0 12px;">De annuleringsmail is verstuurd naar <strong>${escapeHtml(params.email)}</strong>.</p>
      ${reservationDetails({ ...params, name: params.name, email: params.email })}
      ${emailMessageBox(`<strong>Reden:</strong><br>${escapeHtml(reason)}`)}
    `,
    cta: { label: 'Afspraken beheren', href: `${SITE_URL}/admin/reservations` },
  });

  const admin = await sendMail({
    to: [ADMIN],
    subject: `Annulering verstuurd: ${params.name}`,
    html: adminHtml,
  });

  return { customer, admin };
}

export async function sendCustomerCancellationEmails(params: {
  name: string;
  email: string;
  service: string;
  date: string;
  time: string;
  cancellation_reason: string;
}): Promise<EmailDeliveryResult> {
  if (!isEmailConfigured()) return emptyResult();

  const timeLabel = params.time.substring(0, 5);
  const reason = params.cancellation_reason.trim();

  const customerHtml = buildEmailLayout({
    preheader: 'Uw annulering is ontvangen',
    eyebrow: 'Annulering',
    title: 'Annulering bevestigd',
    body: `
      <p style="margin:0 0 12px;">Beste <strong>${escapeHtml(params.name)}</strong>,</p>
      <p style="margin:0 0 8px;">Wij hebben uw annulering ontvangen. Hieronder de details van de geannuleerde afspraak.</p>
      ${statusBadge('Geannuleerd', 'muted')}
      ${reservationDetails(params)}
      ${emailMessageBox(`<strong>Uw opgegeven reden:</strong><br>${escapeHtml(reason)}`)}
      <p style="margin:16px 0 0;">U bent altijd welkom om opnieuw een afspraak te boeken.</p>
    `,
    cta: { label: 'Nieuwe afspraak', href: `${SITE_URL}/reservation` },
  });

  const customer = await sendMail({
    to: [params.email],
    subject: `Annulering bevestigd – ${params.date} ${timeLabel}`,
    html: customerHtml,
  });

  const adminHtml = buildEmailLayout({
    variant: 'admin',
    title: 'Klant heeft afspraak geannuleerd',
    body: `
      ${reservationDetails({ ...params, name: params.name, email: params.email })}
      ${emailMessageBox(`<strong>Reden van klant:</strong><br>${escapeHtml(reason)}`)}
      ${emailAdminNotice('Een bevestigingsmail is verstuurd naar de klant.')}
    `,
    cta: { label: 'Bekijk afspraken', href: `${SITE_URL}/admin/reservations` },
  });

  const admin = await sendMail({
    to: [ADMIN],
    subject: `Klant heeft afspraak geannuleerd: ${params.name}`,
    html: adminHtml,
  });

  return { customer, admin };
}

export async function sendCouponNotificationEmail(params: {
  email: string;
  code: string;
  visitsRequired: number;
}): Promise<EmailDeliveryResult> {
  if (!isEmailConfigured()) return emptyResult();

  const customerHtml = buildEmailLayout({
    preheader: 'U heeft een gratis knipbeurt verdiend!',
    eyebrow: 'Loyaliteit beloning',
    title: 'Gefeliciteerd! 🎉',
    body: `
      <p style="margin:0 0 12px;">Na <strong>${params.visitsRequired} bezoeken</strong> heeft u een gratis knipbeurt verdiend. Gebruik onderstaande code bij uw volgende afspraak.</p>
      ${emailCouponBox(params.code, '100% korting op uw knipbeurt')}
      <p style="margin:0;">De code is ook te vinden onder <strong>Mijn Coupons</strong> in uw account.</p>
    `,
    cta: { label: 'Afspraak maken', href: `${SITE_URL}/reservation` },
  });

  const customer = await sendMail({
    to: [params.email],
    subject: 'Gratis knipbeurt coupon – KapperOmid',
    html: customerHtml,
  });

  const adminHtml = buildEmailLayout({
    variant: 'admin',
    title: 'Loyalty-coupon verstuurd',
    body: `
      <p style="margin:0 0 12px;">Een loyalty-coupon is automatisch aangemaakt en verstuurd.</p>
      ${emailCouponBox(params.code, `Verdiend na ${params.visitsRequired} bezoeken`)}
      ${emailDetailsCard([
        emailDetailRow('✉️', 'Klant', params.email),
        emailDetailRow('🏆', 'Mijlpaal', `${params.visitsRequired} bezoeken`),
      ].join(''))}
    `,
    cta: { label: 'Coupons beheren', href: `${SITE_URL}/admin/coupons` },
  });

  const admin = await sendMail({
    to: [ADMIN],
    subject: `Loyalty-coupon verstuurd naar ${params.email}`,
    html: adminHtml,
  });

  return { customer, admin };
}

export async function sendAdminGeneratedCouponEmail(params: {
  email: string;
  code: string;
  expiresAt: string;
}): Promise<EmailDeliveryResult> {
  if (!isEmailConfigured()) return emptyResult();

  const expiry = new Date(params.expiresAt).toLocaleDateString('nl-NL');

  const customerHtml = buildEmailLayout({
    preheader: 'U heeft een kortingscoupon ontvangen',
    eyebrow: 'Coupon',
    title: 'U heeft een coupon ontvangen',
    body: `
      <p style="margin:0 0 12px;">KapperOmid heeft een kortingscoupon voor u aangemaakt.</p>
      ${emailCouponBox(params.code, `Geldig tot ${expiry}`)}
      <p style="margin:0;">Voer de code in bij het maken van een afspraak.</p>
    `,
    cta: { label: 'Coupon gebruiken', href: `${SITE_URL}/reservation` },
  });

  const customer = await sendMail({
    to: [params.email],
    subject: 'Uw kortingscoupon – KapperOmid',
    html: customerHtml,
  });

  const adminHtml = buildEmailLayout({
    variant: 'admin',
    title: 'Coupon handmatig verstuurd',
    body: `
      <p style="margin:0 0 12px;">De coupon is verstuurd naar <strong>${escapeHtml(params.email)}</strong>.</p>
      ${emailCouponBox(params.code, `Verloopt op ${expiry}`)}
      ${emailAdminNotice('De klant heeft een e-mail ontvangen met de couponcode.')}
    `,
    cta: { label: 'Coupons beheren', href: `${SITE_URL}/admin/coupons` },
  });

  const admin = await sendMail({
    to: [ADMIN],
    subject: `Coupon verstuurd naar ${params.email}`,
    html: adminHtml,
  });

  return { customer, admin };
}

export async function sendContactNotificationEmail(params: {
  name: string;
  email: string;
  subject: string;
  message: string;
}): Promise<EmailDeliveryResult> {
  if (!isEmailConfigured()) return emptyResult();

  const safeMessage = escapeHtml(params.message).replace(/\n/g, '<br>');

  const adminHtml = buildEmailLayout({
    variant: 'admin',
    preheader: `Nieuw bericht van ${params.name}`,
    eyebrow: 'Contactformulier',
    title: 'Nieuw contactbericht',
    body: `
      ${emailDetailsCard([
        emailDetailRow('👤', 'Naam', params.name),
        emailDetailRow('✉️', 'E-mail', params.email),
        emailDetailRow('📋', 'Onderwerp', params.subject),
      ].join(''))}
      ${emailMessageBox(safeMessage)}
      <p style="margin:12px 0 0;font-size:13px;color:#64748b;">U kunt rechtstreeks antwoorden via de admin inbox.</p>
    `,
    cta: { label: 'Berichten openen', href: `${SITE_URL}/admin/messages` },
  });

  const admin = await sendMail({
    to: [ADMIN],
    replyTo: params.email,
    subject: `Contact: ${params.subject}`,
    html: adminHtml,
  });

  const customerHtml = buildEmailLayout({
    preheader: 'Wij hebben uw bericht ontvangen',
    eyebrow: 'Contact',
    title: 'Bedankt voor uw bericht',
    body: `
      <p style="margin:0 0 12px;">Beste <strong>${escapeHtml(params.name)}</strong>,</p>
      <p style="margin:0 0 12px;">Wij hebben uw bericht goed ontvangen en nemen zo snel mogelijk contact met u op.</p>
      ${emailDetailsCard(emailDetailRow('📋', 'Onderwerp', params.subject))}
      <p style="margin:16px 0 0;">Met vriendelijke groet,<br><strong>Het team van KapperOmid</strong></p>
    `,
    cta: { label: 'Bezoek onze website', href: SITE_URL },
  });

  const customer = await sendMail({
    to: [params.email],
    subject: 'We hebben uw bericht ontvangen – KapperOmid',
    html: customerHtml,
  });

  return { customer, admin };
}

export async function sendMessageReplyEmail(params: {
  to: string;
  name: string;
  subject: string;
  reply: string;
}): Promise<EmailDeliveryResult> {
  if (!isEmailConfigured()) return emptyResult();

  const safeReply = escapeHtml(params.reply).replace(/\n/g, '<br>');

  const customerHtml = buildEmailLayout({
    preheader: `Antwoord op: ${params.subject}`,
    eyebrow: 'Reactie van KapperOmid',
    title: `Re: ${params.subject}`,
    body: `
      <p style="margin:0 0 16px;">Beste <strong>${escapeHtml(params.name)}</strong>,</p>
      ${emailMessageBox(safeReply)}
      <p style="margin:16px 0 0;">Met vriendelijke groet,<br><strong>Het team van KapperOmid</strong></p>
    `,
    cta: { label: 'Neem contact op', href: `${SITE_URL}/contact` },
  });

  const customer = await sendMail({
    to: [params.to],
    subject: `Re: ${params.subject}`,
    html: customerHtml,
  });

  const adminHtml = buildEmailLayout({
    variant: 'admin',
    title: 'Antwoord verstuurd aan klant',
    body: `
      <p style="margin:0 0 12px;">Uw antwoord is verstuurd naar <strong>${escapeHtml(params.to)}</strong>.</p>
      ${emailDetailsCard(emailDetailRow('📋', 'Onderwerp', params.subject))}
      ${emailMessageBox(safeReply)}
    `,
    cta: { label: 'Inbox openen', href: `${SITE_URL}/admin/messages` },
  });

  const admin = await sendMail({
    to: [ADMIN],
    subject: `Antwoord verstuurd aan ${params.name}`,
    html: adminHtml,
  });

  return { customer, admin };
}

export function reservationSuccessMessage(emailResult: EmailDeliveryResult) {
  const base = 'Uw afspraak is succesvol geboekt!';
  if (!isEmailConfigured()) return base;
  if (emailResult.customer) {
    return `${base} U ontvangt een bevestiging per e-mail.`;
  }
  return base;
}
