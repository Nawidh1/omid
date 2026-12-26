export default function ContactLayout({ children }: { children: React.ReactNode }) {
  return (
    <>
      <link rel="stylesheet" href="/css/contact.css" />
      {children}
    </>
  );
}
