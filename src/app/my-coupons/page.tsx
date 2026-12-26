import { redirect } from 'next/navigation';
import SiteLayout from '@/components/SiteLayout';
import AccountShell from '@/components/account/AccountShell';
import AccountSectionTitle from '@/components/account/AccountSectionTitle';
import { requireAuth } from '@/lib/auth';
import { createClient } from '@/lib/supabase/server';
import { getLoyaltyProgress } from '@/lib/utils';
import type { Voucher } from '@/types/database';

function couponStatus(v: Voucher) {
  if (v.redeemed_at) return 'Ingewisseld';
  if (v.is_active) return 'Actief';
  return 'Inactief';
}

export default async function MyCouponsPage() {
  const session = await requireAuth();
  if (!session) redirect('/auth');

  const supabase = await createClient();
  const { count } = await supabase
    .from('reservations')
    .select('*', { count: 'exact', head: true })
    .eq('user_id', session.profile.id)
    .neq('status', 'cancelled');

  const { data: vouchers } = await supabase
    .from('vouchers')
    .select('*')
    .or(`user_id.eq.${session.profile.id},email.ilike.${session.profile.email}`)
    .order('issued_at', { ascending: false });

  const list = (vouchers ?? []) as Voucher[];
  const progress = getLoyaltyProgress(count ?? 0);

  return (
    <SiteLayout currentPage="coupons">
      <AccountShell
        active="coupons"
        icon="fa-ticket-alt"
        title="Mijn Coupons"
        description="Je loyalty-voortgang en beschikbare kortingscodes."
      >
        <div className="account-content-card account-content-card--highlight">
          <h2 className="account-content-card-title">
            <i className="fas fa-star" aria-hidden="true" />
            Loyaliteitsvoortgang
          </h2>
          <p className="account-content-card-text">
            {progress.totalVisits} bezoek{progress.totalVisits === 1 ? '' : 'en'} — nog{' '}
            <strong>{progress.visitsNeeded}</strong> tot je volgende beloning
          </p>
          <div className="account-progress-track">
            <div
              className="account-progress-fill"
              style={{ width: `${progress.progressPercentage}%` }}
              role="progressbar"
              aria-valuenow={progress.progressPercentage}
              aria-valuemin={0}
              aria-valuemax={100}
            />
          </div>
        </div>

        {!list.length ? (
          <div className="account-empty">
            <i className="fas fa-ticket-alt d-block" aria-hidden="true" />
            <p>U heeft nog geen coupons. Na elke 5e bezoek ontvang je een beloning.</p>
          </div>
        ) : (
          <>
            <AccountSectionTitle icon="fa-ticket-alt">Jouw coupons</AccountSectionTitle>
            <div className="row g-3">
            {list.map((v) => (
              <div className="col-md-6" key={v.id}>
                <article className="account-coupon-card">
                  <code className="account-coupon-code">{v.code}</code>
                  <p className="account-coupon-discount">{v.discount_percentage}% korting</p>
                  <p className="account-coupon-status mb-0">
                    {couponStatus(v)}
                    {v.expires_at && !v.redeemed_at && (
                      <> · verloopt {new Date(v.expires_at).toLocaleDateString('nl-NL')}</>
                    )}
                  </p>
                </article>
              </div>
            ))}
            </div>
          </>
        )}
      </AccountShell>
    </SiteLayout>
  );
}
