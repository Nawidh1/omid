import { Suspense } from 'react';
import SiteLayout from '@/components/SiteLayout';
import ReservationForm from '@/components/ReservationForm';

export default function ReservationPage() {
  return (
    <SiteLayout currentPage="reservation">
      <Suspense fallback={<div className="text-center py-5">Laden...</div>}>
        <ReservationForm />
      </Suspense>
    </SiteLayout>
  );
}
