'use client';

import { useCallback, useEffect, useRef, useState } from 'react';
import Link from 'next/link';
import { formatTimeFromDb } from '@/lib/utils';

type DisplayReservation = {
  id: number;
  name: string;
  phone: string;
  service: string;
  date: string;
  time: string;
  status: 'pending' | 'confirmed' | 'cancelled';
  notes: string | null;
  created_at: string;
};

type DisplaySettings = {
  includePending: boolean;
  includeConfirmed: boolean;
  soundEnabled: boolean;
};

type NewAlert = {
  id: number;
  name: string;
  when: string;
  service: string;
};

const REFRESH_MS = 30_000;
const SETTINGS_KEY = 'kapperomid-display-settings';

const defaultSettings: DisplaySettings = {
  includePending: true,
  includeConfirmed: true,
  soundEnabled: true,
};

function loadSettings(): DisplaySettings {
  if (typeof window === 'undefined') return defaultSettings;
  try {
    const raw = localStorage.getItem(SETTINGS_KEY);
    if (!raw) return defaultSettings;
    return { ...defaultSettings, ...JSON.parse(raw) };
  } catch {
    return defaultSettings;
  }
}

function saveSettings(settings: DisplaySettings) {
  localStorage.setItem(SETTINGS_KEY, JSON.stringify(settings));
}

function playNotificationSound() {
  try {
    const ctx = new AudioContext();
    const now = ctx.currentTime;

    const playTone = (freq: number, start: number, duration: number) => {
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.type = 'sine';
      osc.frequency.value = freq;
      gain.gain.setValueAtTime(0.0001, start);
      gain.gain.exponentialRampToValueAtTime(0.25, start + 0.02);
      gain.gain.exponentialRampToValueAtTime(0.0001, start + duration);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start(start);
      osc.stop(start + duration);
    };

    playTone(880, now, 0.15);
    playTone(1108.73, now + 0.12, 0.2);
    setTimeout(() => void ctx.close(), 500);
  } catch {
    // Audio blocked or unavailable — visual alert still shows
  }
}

function statusLabel(status: string) {
  if (status === 'pending') return 'Wachtend';
  if (status === 'confirmed') return 'Bevestigd';
  return status;
}

function formatDayLabel(date: string, today: string) {
  const d = new Date(`${date}T12:00:00`);
  const tomorrow = new Date(`${today}T12:00:00`);
  tomorrow.setDate(tomorrow.getDate() + 1);
  const tomorrowStr = tomorrow.toISOString().split('T')[0];

  if (date === today) return 'Vandaag';
  if (date === tomorrowStr) return 'Morgen';

  return d.toLocaleDateString('nl-NL', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
  });
}

function formatHeaderDate(date: string) {
  return new Date(`${date}T12:00:00`).toLocaleDateString('nl-NL', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  });
}

function formatWhenLabel(date: string, time: string, today: string) {
  const timeLabel = formatTimeFromDb(time);
  if (date === today) return timeLabel;
  return `${formatDayLabel(date, today)} ${timeLabel}`;
}

function groupByDate(reservations: DisplayReservation[]) {
  const groups: { date: string; items: DisplayReservation[] }[] = [];
  for (const r of reservations) {
    const last = groups[groups.length - 1];
    if (last?.date === r.date) {
      last.items.push(r);
    } else {
      groups.push({ date: r.date, items: [r] });
    }
  }
  return groups;
}

function reservationMinutes(date: string, time: string) {
  const [h, m] = formatTimeFromDb(time).split(':').map(Number);
  const d = new Date(`${date}T12:00:00`);
  d.setHours(h, m, 0, 0);
  return d.getTime();
}

function isUpcoming(date: string, time: string, now: Date) {
  return reservationMinutes(date, time) >= now.getTime();
}

function findNextReservation(reservations: DisplayReservation[], now: Date) {
  return reservations.find((r) => isUpcoming(r.date, r.time, now)) ?? null;
}

export default function ShopDisplayBoard() {
  const [reservations, setReservations] = useState<DisplayReservation[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [lastUpdated, setLastUpdated] = useState<Date | null>(null);
  const [clock, setClock] = useState(() => new Date());
  const [settings, setSettings] = useState<DisplaySettings>(defaultSettings);
  const [settingsOpen, setSettingsOpen] = useState(false);
  const [newAlerts, setNewAlerts] = useState<NewAlert[]>([]);
  const [highlightIds, setHighlightIds] = useState<Set<number>>(new Set());

  const knownIdsRef = useRef<Set<number> | null>(null);
  const isFirstLoadRef = useRef(true);

  useEffect(() => {
    setSettings(loadSettings());
    document.body.classList.remove('admin-page');
    document.body.classList.add('display-board-page');
    return () => {
      document.body.classList.remove('display-board-page');
      document.body.classList.add('admin-page');
    };
  }, []);

  useEffect(() => {
    const timer = setInterval(() => setClock(new Date()), 1000);
    return () => clearInterval(timer);
  }, []);

  const updateSettings = useCallback((patch: Partial<DisplaySettings>) => {
    setSettings((prev) => {
      const next = { ...prev, ...patch };
      saveSettings(next);
      return next;
    });
    knownIdsRef.current = null;
    isFirstLoadRef.current = true;
  }, []);

  const fetchReservations = useCallback(async () => {
    const params = new URLSearchParams({
      includePending: String(settings.includePending),
      includeConfirmed: String(settings.includeConfirmed),
    });

    try {
      const res = await fetch(`/api/admin/display?${params}`, { cache: 'no-store' });
      const data = await res.json();

      if (!res.ok) {
        setError(data.error ?? 'Kon afspraken niet laden.');
        return;
      }

      setError('');
      const list = (data.reservations ?? []) as DisplayReservation[];
      const currentIds = new Set(list.map((r) => r.id));

      if (!isFirstLoadRef.current && knownIdsRef.current) {
        const fresh = list.filter((r) => !knownIdsRef.current!.has(r.id));
        if (fresh.length > 0) {
          const alerts: NewAlert[] = fresh.map((r) => ({
            id: r.id,
            name: r.name,
            when: formatWhenLabel(r.date, r.time, new Date().toISOString().split('T')[0]),
            service: r.service,
          }));
          setNewAlerts((prev) => [...alerts, ...prev].slice(0, 3));
          setHighlightIds((prev) => {
            const next = new Set(prev);
            fresh.forEach((r) => next.add(r.id));
            return next;
          });
          if (settings.soundEnabled) playNotificationSound();
          setTimeout(() => {
            setHighlightIds((prev) => {
              const next = new Set(prev);
              fresh.forEach((r) => next.delete(r.id));
              return next;
            });
          }, 12_000);
        }
      }

      knownIdsRef.current = currentIds;
      isFirstLoadRef.current = false;
      setReservations(list);
      setLastUpdated(new Date());
    } catch {
      setError('Verbinding mislukt. Opnieuw proberen…');
    } finally {
      setLoading(false);
    }
  }, [settings.includePending, settings.includeConfirmed, settings.soundEnabled]);

  useEffect(() => {
    void fetchReservations();
    const timer = setInterval(() => void fetchReservations(), REFRESH_MS);
    return () => clearInterval(timer);
  }, [fetchReservations]);

  useEffect(() => {
    if (newAlerts.length === 0) return;
    const timer = setTimeout(() => setNewAlerts((prev) => prev.slice(0, -1)), 8000);
    return () => clearTimeout(timer);
  }, [newAlerts]);

  const today = new Date().toISOString().split('T')[0];
  const nextClient = findNextReservation(reservations, clock);
  const grouped = groupByDate(reservations);
  const timeLabel = clock.toLocaleTimeString('nl-NL', { hour: '2-digit', minute: '2-digit', second: '2-digit' });

  return (
    <div className="display-board">
      <header className="display-board-header">
        <div className="display-board-brand">
          <img src="/images/omid.jpeg" alt="KapperOmid" className="display-board-logo" />
          <div>
            <h1 className="display-board-title">KapperOmid</h1>
            <p className="display-board-date">{formatHeaderDate(today)}</p>
          </div>
        </div>

        <div className="display-board-clock-wrap">
          <div className="display-board-clock">{timeLabel}</div>
          {lastUpdated && (
            <div className="display-board-sync">
              <span className="display-board-live-dot" aria-hidden="true" />
              Live · {lastUpdated.toLocaleTimeString('nl-NL', { hour: '2-digit', minute: '2-digit' })}
            </div>
          )}
        </div>

        <div className="display-board-actions">
          <button
            type="button"
            className="display-board-icon-btn"
            onClick={() => setSettingsOpen((v) => !v)}
            aria-label="Instellingen"
            aria-expanded={settingsOpen}
          >
            <i className="fas fa-cog" aria-hidden="true" />
          </button>
          <Link href="/admin/dashboard" className="display-board-icon-btn" aria-label="Terug naar admin">
            <i className="fas fa-times" aria-hidden="true" />
          </Link>
        </div>
      </header>

      {settingsOpen && (
        <div className="display-board-settings">
          <label className="display-board-setting">
            <input
              type="checkbox"
              checked={settings.includePending}
              onChange={(e) => updateSettings({ includePending: e.target.checked })}
            />
            Wachtende afspraken tonen
          </label>
          <label className="display-board-setting">
            <input
              type="checkbox"
              checked={settings.includeConfirmed}
              onChange={(e) => updateSettings({ includeConfirmed: e.target.checked })}
            />
            Bevestigde afspraken tonen
          </label>
          <label className="display-board-setting">
            <input
              type="checkbox"
              checked={settings.soundEnabled}
              onChange={(e) => updateSettings({ soundEnabled: e.target.checked })}
            />
            Geluid bij nieuwe afspraak
          </label>
        </div>
      )}

      {newAlerts.length > 0 && (
        <div className="display-board-alerts" role="status" aria-live="polite">
          {newAlerts.map((alert) => (
            <div key={alert.id} className="display-board-alert">
              <i className="fas fa-bell" aria-hidden="true" />
              <span>
                <strong>Nieuwe afspraak</strong> — {alert.name} · {alert.when} · {alert.service}
              </span>
            </div>
          ))}
        </div>
      )}

      {error && (
        <div className="display-board-error">
          <i className="fas fa-exclamation-triangle" aria-hidden="true" /> {error}
        </div>
      )}

      <main className="display-board-main">
        {nextClient && (
          <section className="display-board-next">
            <span className="display-board-next-label">Volgende klant</span>
            <div className="display-board-next-body">
              <div className="display-board-next-when">
                {nextClient.date !== today && (
                  <span className="display-board-next-date">{formatDayLabel(nextClient.date, today)}</span>
                )}
                <span className="display-board-next-time">{formatTimeFromDb(nextClient.time)}</span>
              </div>
              <div>
                <strong className="display-board-next-name">{nextClient.name}</strong>
                <span className="display-board-next-service">{nextClient.service}</span>
              </div>
              <span className={`display-board-status display-board-status--${nextClient.status}`}>
                {statusLabel(nextClient.status)}
              </span>
            </div>
          </section>
        )}

        <section className="display-board-list-section">
          <div className="display-board-list-header">
            <h2>Komende afspraken ({reservations.length})</h2>
            <button type="button" className="display-board-refresh-btn" onClick={() => void fetchReservations()}>
              <i className="fas fa-sync-alt" aria-hidden="true" /> Vernieuwen
            </button>
          </div>

          {loading && reservations.length === 0 ? (
            <div className="display-board-empty">
              <i className="fas fa-spinner fa-spin" aria-hidden="true" />
              <p>Afspraken laden…</p>
            </div>
          ) : reservations.length === 0 ? (
            <div className="display-board-empty">
              <i className="fas fa-calendar-check" aria-hidden="true" />
              <p>Geen komende afspraken</p>
            </div>
          ) : (
            <div className="display-board-days">
              {grouped.map((group) => (
                <section key={group.date} className="display-board-day-group">
                  <h3 className="display-board-day-title">
                    {formatDayLabel(group.date, today)}
                    <span className="display-board-day-count">({group.items.length})</span>
                  </h3>
                  <ul className="display-board-list">
                    {group.items.map((r) => {
                      const isNext = nextClient?.id === r.id;
                      const isPast = !isUpcoming(r.date, r.time, clock);
                      const isNew = highlightIds.has(r.id);

                      return (
                        <li
                          key={r.id}
                          className={[
                            'display-board-item',
                            isNext ? 'is-next' : '',
                            isPast ? 'is-past' : '',
                            isNew ? 'is-new' : '',
                          ].filter(Boolean).join(' ')}
                        >
                          <div className="display-board-item-time">{formatTimeFromDb(r.time)}</div>
                          <div className="display-board-item-body">
                            <strong className="display-board-item-name">{r.name}</strong>
                            <span className="display-board-item-service">{r.service}</span>
                            {r.phone && (
                              <span className="display-board-item-phone">
                                <i className="fas fa-phone" aria-hidden="true" /> {r.phone}
                              </span>
                            )}
                            {r.notes && <span className="display-board-item-notes">{r.notes}</span>}
                          </div>
                          <span className={`display-board-status display-board-status--${r.status}`}>
                            {statusLabel(r.status)}
                          </span>
                        </li>
                      );
                    })}
                  </ul>
                </section>
              ))}
            </div>
          )}
        </section>
      </main>
    </div>
  );
}
