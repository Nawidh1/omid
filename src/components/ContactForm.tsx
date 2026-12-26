'use client';

import { useState } from 'react';

export default function ContactForm() {
  const [message, setMessage] = useState<{ type: 'success' | 'error'; text: string } | null>(null);
  const [loading, setLoading] = useState(false);

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = e.currentTarget;
    if (!form.checkValidity()) { form.classList.add('was-validated'); return; }

    setLoading(true);
    const formData = new FormData(form);
    const body = Object.fromEntries(formData.entries());

    try {
      const res = await fetch('/api/contact', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body),
      });
      const data = await res.json();
      if (res.ok) {
        setMessage({ type: 'success', text: data.message });
        form.reset();
        form.classList.remove('was-validated');
      } else {
        setMessage({ type: 'error', text: data.error });
      }
    } catch {
      setMessage({ type: 'error', text: 'Er is een fout opgetreden.' });
    } finally {
      setLoading(false);
    }
  }

  return (
    <>
      <h4 className="modern-section-title mb-4">Stuur ons een bericht</h4>
      {message && (
        <div className={`alert alert-${message.type === 'success' ? 'success' : 'danger'} mb-4`}>{message.text}</div>
      )}
      <form className="needs-validation no-loading" noValidate onSubmit={handleSubmit}>
        <div className="row g-4">
          <div className="col-md-6">
            <label className="modern-form-label" htmlFor="name">Naam</label>
            <input type="text" className="modern-form-control" id="name" name="name" required />
          </div>
          <div className="col-md-6">
            <label className="modern-form-label" htmlFor="email">E-mail</label>
            <input type="email" className="modern-form-control" id="email" name="email" required />
          </div>
          <div className="col-12">
            <label className="modern-form-label" htmlFor="subject">Onderwerp</label>
            <input type="text" className="modern-form-control" id="subject" name="subject" required />
          </div>
          <div className="col-12">
            <label className="modern-form-label" htmlFor="message">Bericht</label>
            <textarea className="modern-form-control" id="message" name="message" rows={5} required />
          </div>
          <div className="col-12">
            <button type="submit" className="modern-button" disabled={loading}>
              <span>{loading ? 'Bezig...' : 'Versturen'}</span>
              <i className="fas fa-paper-plane ms-2" />
            </button>
          </div>
        </div>
      </form>
    </>
  );
}
