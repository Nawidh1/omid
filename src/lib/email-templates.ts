const SITE_URL = process.env.NEXT_PUBLIC_SITE_URL ?? 'http://localhost:3000';
const LOGO_URL = `${SITE_URL}/images/logo.jpeg`;

export function escapeHtml(text: string) {
  return text
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

type EmailLayoutOptions = {
  preheader?: string;
  title: string;
  eyebrow?: string;
  body: string;
  variant?: 'customer' | 'admin';
  cta?: { label: string; href: string };
};

function statusBadge(label: string, tone: 'gold' | 'success' | 'warning' | 'muted') {
  const colors: Record<string, { bg: string; text: string; border: string }> = {
    gold: { bg: '#fffbeb', text: '#92400e', border: '#fde68a' },
    success: { bg: '#ecfdf5', text: '#065f46', border: '#6ee7b7' },
    warning: { bg: '#fef3c7', text: '#92400e', border: '#fcd34d' },
    muted: { bg: '#f3f4f6', text: '#6b7280', border: '#e5e7eb' },
  };
  const c = colors[tone];
  return `
    <span style="display:inline-block;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;background:${c.bg};color:${c.text};border:1px solid ${c.border};">
      ${escapeHtml(label)}
    </span>
  `;
}

export function emailDetailRow(icon: string, label: string, value: string) {
  return `
    <tr>
      <td style="padding:10px 0;border-bottom:1px solid #e8dfd3;">
        <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
          <tr>
            <td width="28" style="font-size:14px;color:#a0896e;vertical-align:top;">${icon}</td>
            <td style="font-size:13px;color:#64748b;vertical-align:top;width:90px;">${escapeHtml(label)}</td>
            <td style="font-size:14px;color:#1e293b;font-weight:600;vertical-align:top;">${escapeHtml(value)}</td>
          </tr>
        </table>
      </td>
    </tr>
  `;
}

export function emailDetailsCard(rows: string) {
  return `
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#fff;border:1px solid #d4c4b0;border-radius:12px;margin:20px 0;">
      <tr>
        <td style="padding:16px 20px;">
          <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
            ${rows}
          </table>
        </td>
      </tr>
    </table>
  `;
}

export function emailCouponBox(code: string, subtitle?: string) {
  return `
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin:24px 0;">
      <tr>
        <td align="center" style="background:linear-gradient(135deg,#1a1a1a,#3d3d3d);border-radius:14px;padding:24px;border:2px solid #ffd700;">
          <p style="margin:0 0 8px;font-size:12px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:#ffd700;">Uw couponcode</p>
          <p style="margin:0;font-size:28px;font-weight:800;letter-spacing:0.12em;color:#ffffff;font-family:monospace;">${escapeHtml(code)}</p>
          ${subtitle ? `<p style="margin:12px 0 0;font-size:13px;color:rgba(255,255,255,0.8);">${escapeHtml(subtitle)}</p>` : ''}
        </td>
      </tr>
    </table>
  `;
}

export function emailMessageBox(content: string) {
  return `
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin:16px 0;">
      <tr>
        <td style="background:#fff;border-left:4px solid #b8860b;border-radius:0 10px 10px 0;padding:16px 18px;font-size:14px;line-height:1.6;color:#1e293b;">
          ${content}
        </td>
      </tr>
    </table>
  `;
}

export function emailAdminNotice(text: string) {
  return `
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin:16px 0;">
      <tr>
        <td style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:12px 16px;font-size:13px;color:#1e40af;">
          ℹ️ ${escapeHtml(text)}
        </td>
      </tr>
    </table>
  `;
}

export function buildEmailLayout(options: EmailLayoutOptions) {
  const isAdmin = options.variant === 'admin';
  const preheader = options.preheader ?? options.title;
  const headerAccent = isAdmin ? '#a0896e' : '#ffd700';

  const ctaBlock = options.cta
    ? `
      <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin:28px 0 8px;">
        <tr>
          <td align="center">
            <a href="${escapeHtml(options.cta.href)}" style="display:inline-block;background:linear-gradient(135deg,#5c4a3a,#4a3b30);color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:14px 28px;border-radius:10px;letter-spacing:0.02em;">
              ${escapeHtml(options.cta.label)}
            </a>
          </td>
        </tr>
      </table>
    `
    : '';

  return `<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="color-scheme" content="light" />
  <title>${escapeHtml(options.title)}</title>
</head>
<body style="margin:0;padding:0;background:#e8dfd3;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;-webkit-font-smoothing:antialiased;">
  <div style="display:none;max-height:0;overflow:hidden;opacity:0;">${escapeHtml(preheader)}</div>
  <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#e8dfd3;padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:560px;">
          <!-- Header -->
          <tr>
            <td style="background:linear-gradient(135deg,#1a1a1a 0%,#2d2d2d 100%);border-radius:16px 16px 0 0;padding:28px 32px;text-align:center;border-bottom:3px solid ${headerAccent};">
              <img src="${LOGO_URL}" alt="KapperOmid" width="64" height="64" style="display:block;margin:0 auto 12px;border-radius:12px;border:2px solid rgba(255,215,0,0.4);" />
              <p style="margin:0;font-size:22px;font-weight:800;color:#ffd700;letter-spacing:0.04em;">KapperOmid</p>
              <p style="margin:6px 0 0;font-size:12px;color:rgba(255,255,255,0.65);letter-spacing:0.08em;text-transform:uppercase;">${isAdmin ? 'Admin notificatie' : 'Premium Barbershop'}</p>
            </td>
          </tr>
          <!-- Body -->
          <tr>
            <td style="background:#f0e9df;padding:32px;border-left:1px solid #d4c4b0;border-right:1px solid #d4c4b0;">
              ${options.eyebrow ? `<p style="margin:0 0 8px;font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:#a0896e;">${escapeHtml(options.eyebrow)}</p>` : ''}
              <h1 style="margin:0 0 16px;font-size:22px;font-weight:800;color:#1a1a1a;line-height:1.3;">${escapeHtml(options.title)}</h1>
              <div style="font-size:15px;line-height:1.65;color:#475569;">
                ${options.body}
              </div>
              ${ctaBlock}
            </td>
          </tr>
          <!-- Footer -->
          <tr>
            <td style="background:#1a1a1a;border-radius:0 0 16px 16px;padding:20px 32px;text-align:center;border-top:2px solid rgba(255,215,0,0.25);">
              <p style="margin:0 0 6px;font-size:13px;color:#ffd700;font-weight:600;">KapperOmid</p>
              <p style="margin:0;font-size:12px;color:rgba(255,255,255,0.55);">
                <a href="${SITE_URL}" style="color:#a0896e;text-decoration:none;">${SITE_URL.replace(/^https?:\/\//, '')}</a>
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>`;
}

export { statusBadge, SITE_URL };
