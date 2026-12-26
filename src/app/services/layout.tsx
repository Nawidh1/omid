export default function ServicesLayout({ children }: { children: React.ReactNode }) {
  return (
    <>
      <link rel="stylesheet" href="/css/services.css" />
      {children}
    </>
  );
}
