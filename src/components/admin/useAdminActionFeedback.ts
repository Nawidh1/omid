'use client';

import { useEffect, useState } from 'react';

export function useAdminActionFeedback() {
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');

  useEffect(() => {
    if (!success) return;
    const t = setTimeout(() => setSuccess(''), 8000);
    return () => clearTimeout(t);
  }, [success]);

  function clearFeedback() {
    setError('');
    setSuccess('');
  }

  return { error, success, setError, setSuccess, clearFeedback };
}
