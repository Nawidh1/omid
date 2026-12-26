export default function AdminPageHeader({
  icon,
  title,
  description,
}: {
  icon: string;
  title: string;
  description: string;
}) {
  return (
    <div className="admin-page-header mb-4">
      <h1 className="admin-page-title mb-2">
        <i className={`fas ${icon}`} aria-hidden="true" /> {title}
      </h1>
      <p className="admin-page-description mb-0">{description}</p>
    </div>
  );
}
