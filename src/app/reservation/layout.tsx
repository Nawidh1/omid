export default function ReservationLayout({ children }: { children: React.ReactNode }) {
  return (
    <>
      <link rel="stylesheet" href="/css/reservation.css" />
      {children}
    </>
  );
}
