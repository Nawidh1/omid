export default function DisplayLayout({ children }: { children: React.ReactNode }) {
  return (
    <>
      <link rel="stylesheet" href="/css/display.css" />
      {children}
    </>
  );
}
