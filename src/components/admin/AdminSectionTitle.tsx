export default function AdminSectionTitle({
  icon,
  children,
}: {
  icon: string;
  children: React.ReactNode;
}) {
  return (
    <h6 className="gallery-section-title">
      <i className={`fas ${icon}`} aria-hidden="true" />
      {children}
    </h6>
  );
}
