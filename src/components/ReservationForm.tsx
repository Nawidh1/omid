'use client';

import { useEffect, useState, useCallback } from 'react';
import { useSearchParams } from 'next/navigation';
import Link from 'next/link';
import { t } from '@/lib/i18n';
import { formatTimeFromDb } from '@/lib/utils';
import type { Service } from '@/types/database';
import type { PendingReservationInfo } from '@/lib/reservations';
import { PENDING_RESERVATION_MESSAGE } from '@/lib/reservations';

export default function ReservationForm() {
  const searchParams = useSearchParams();
  const [services, setServices] = useState<Service[]>([]);
  const [timeSlots, setTimeSlots] = useState<string[]>([]);
  const [message, setMessage] = useState<{ type: 'success' | 'error'; text: string } | null>(null);
  const [userData, setUserData] = useState<{ name: string; email: string; phone: string } | null>(null);
  const [loading, setLoading] = useState(false);
  const [pendingReservation, setPendingReservation] = useState<PendingReservationInfo | null>(null);
  const [checkingPending, setCheckingPending] = useState(true);

  const checkPending = useCallback(async (email?: string) => {
    setCheckingPending(true);
    try {
      const params = email?.trim() ? `?email=${encodeURIComponent(email.trim())}` : '';
      const res = await fetch(`/api/reservations${params}`);
      const data = await res.json();
      setPendingReservation(data.hasPending ? data.reservation : null);
    } catch {
      setPendingReservation(null);
    } finally {
      setCheckingPending(false);
    }
  }, []);

  useEffect(() => {
    fetch('/api/services').then((r) => r.json()).then(setServices).catch(() => setServices([]));
    fetch('/api/auth/profile').then((r) => r.json()).then((data) => {
      if (data.profile) {
        setUserData({
          name: `${data.profile.first_name} ${data.profile.last_name}`.trim(),
          email: data.profile.email,
          phone: data.profile.phone || '',
        });
        checkPending(data.profile.email);
      } else {
        checkPending();
      }
    }).catch(() => { checkPending(); });

    const success = searchParams.get('success');
    const error = searchParams.get('error');
    if (success) setMessage({ type: 'success', text: decodeURIComponent(success) });
    if (error) setMessage({ type: 'error', text: decodeURIComponent(error) });
  }, [searchParams, checkPending]);

  useEffect(() => {
    const serviceParam = searchParams.get('service');
    if (serviceParam && services.length) {
      const select = document.getElementById('service') as HTMLSelectElement;
      if (!select) return;
      const match = Array.from(select.options).find(
        (o) => o.value.toLowerCase() === serviceParam.toLowerCase() ||
          o.value.toLowerCase().includes(serviceParam.toLowerCase())
      );
      if (match) select.value = match.value;
    }
  }, [searchParams, services]);

  async function updateAvailableTimeSlots(date: string) {
    if (!date) return;
    const res = await fetch(`/api/availability?date=${date}`);
    const slots = await res.json();
    setTimeSlots(Array.isArray(slots) ? slots : []);
  }

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    if (pendingReservation) {
      setMessage({ type: 'error', text: PENDING_RESERVATION_MESSAGE });
      return;
    }
    const form = e.currentTarget;
    if (!form.checkValidity()) { form.classList.add('was-validated'); return; }

    setLoading(true);
    const formData = new FormData(form);
    const body = Object.fromEntries(formData.entries());

    try {
      const res = await fetch('/api/reservations', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body),
      });
      const data = await res.json();
      if (res.ok) {
        window.location.href = `/reservation?success=${encodeURIComponent(data.message)}`;
      } else {
        setMessage({ type: 'error', text: data.error || 'Er is een fout opgetreden.' });
      }
    } catch {
      setMessage({ type: 'error', text: 'Er is een fout opgetreden. Probeer het later opnieuw.' });
    } finally {
      setLoading(false);
    }
  }

  const today = new Date().toISOString().split('T')[0];
  const formDisabled = checkingPending || !!pendingReservation;

  return (
    <div className="reservation-container py-4">
      <div className="styled-header text-center py-5 mb-5">
        <div className="header-icon mb-3"><i className="fas fa-calendar-alt" /></div>
        <h1 className="styled-title mb-3">Afspraak Maken</h1>
        <p className="styled-subtitle mb-4">Plan uw bezoek bij KapperOmid</p>
        <div className="header-ornament">
          <div className="ornament-line" /><div className="ornament-diamond" /><div className="ornament-line" />
        </div>
      </div>

      <div className="row justify-content-center">
        <div className="col-lg-12">
          <div className="modern-form-container">
            {message?.type === 'success' && <div className="modern-alert modern-alert-success">{message.text}</div>}
            {message?.type === 'error' && <div className="modern-alert modern-alert-danger">{message.text}</div>}
            {userData && !pendingReservation && (
              <div className="alert alert-info mb-4">
                <i className="fas fa-info-circle me-2" />
                <strong>Welkom terug!</strong> Uw gegevens zijn automatisch ingevuld.
              </div>
            )}
            {pendingReservation && (
              <div className="modern-alert modern-alert-warning mb-4">
                <i className="fas fa-clock me-2" />
                <strong>Openstaande afspraak</strong>
                <p className="mb-2 mt-2">{PENDING_RESERVATION_MESSAGE}</p>
                <p className="mb-2">
                  <strong>{pendingReservation.service}</strong> — {pendingReservation.date} om{' '}
                  {formatTimeFromDb(pendingReservation.time)}
                </p>
                {userData && (
                  <Link href="/my-reservations" className="btn btn-sm btn-outline-dark">
                    Bekijk mijn afspraken
                  </Link>
                )}
              </div>
            )}
            <form className="needs-validation no-loading" noValidate onSubmit={handleSubmit}>
              <fieldset disabled={formDisabled} style={{ border: 'none', margin: 0, padding: 0 }}>
              <div className="row g-4">
                <div className="col-md-6">
                  <label className="modern-form-label" htmlFor="name">{t('res_name')}</label>
                  <input type="text" className="modern-form-control" id="name" name="name" defaultValue={userData?.name} required />
                </div>
                <div className="col-md-6">
                  <label className="modern-form-label" htmlFor="email">{t('res_email')}</label>
                  <input type="email" className="modern-form-control" id="email" name="email" defaultValue={userData?.email} required
                    onBlur={(e) => { if (!userData) checkPending(e.target.value); }} />
                </div>
                <div className="col-md-6">
                  <label className="modern-form-label" htmlFor="phone">{t('res_phone')}</label>
                  <input type="tel" className="modern-form-control" id="phone" name="phone" defaultValue={userData?.phone} required />
                </div>
                <div className="col-md-6">
                  <label className="modern-form-label" htmlFor="service">{t('res_service')}</label>
                  <select className="modern-form-control" id="service" name="service" required defaultValue="">
                    <option value="" disabled>{t('res_select_service')}</option>
                    {services.map((s) => (
                      <option key={s.id} value={s.name}>{s.name} - €{Number(s.price).toFixed(2)}</option>
                    ))}
                  </select>
                </div>
                <div className="col-md-6">
                  <label className="modern-form-label" htmlFor="date">{t('res_date')}</label>
                  <input type="date" className="modern-form-control" id="date" name="date" min={today} required
                    onChange={(e) => updateAvailableTimeSlots(e.target.value)} />
                </div>
                <div className="col-md-6">
                  <label className="modern-form-label" htmlFor="time">{t('res_time')}</label>
                  <select className="modern-form-control" id="time" name="time" required defaultValue="">
                    <option value="" disabled>{t('res_select_time')}</option>
                    {timeSlots.map((slot) => <option key={slot} value={slot}>{slot}</option>)}
                  </select>
                </div>
                <div className="col-12">
                  <label className="modern-form-label" htmlFor="notes">{t('res_notes')}</label>
                  <textarea className="modern-form-control" id="notes" name="notes" rows={3} />
                </div>
                <div className="col-md-6">
                  <label className="modern-form-label" htmlFor="voucher_code">Voucher code (optioneel)</label>
                  <input type="text" className="modern-form-control" id="voucher_code" name="voucher_code" placeholder="Voer uw kortingscode in" />
                </div>
                <div className="col-12">
                  <button type="submit" className="modern-button" disabled={loading}>
                    <span>{loading ? 'Bezig...' : t('res_submit')}</span>
                    <i className="fas fa-calendar-check ms-2" />
                  </button>
                </div>
              </div>
              </fieldset>
            </form>
          </div>
        </div>
      </div>
    </div>
  );
}
