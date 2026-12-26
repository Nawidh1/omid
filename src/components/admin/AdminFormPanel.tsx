import type { ReactNode } from 'react';

export default function AdminFormPanel({
  icon,
  title,
  description,
  children,
  className = '',
  footer,
}: {
  icon: string;
  title: string;
  description?: string;
  children: ReactNode;
  className?: string;
  footer?: ReactNode;
}) {
  return (
    <div className={`gallery-upload-panel modern-card ${className}`.trim()}>
      <div className="gallery-upload-header">
        <div className="gallery-upload-header-icon">
          <i className={`fas ${icon}`} aria-hidden="true" />
        </div>
        <div>
          <h5>{title}</h5>
          {description && <p>{description}</p>}
        </div>
      </div>
      <div className="gallery-upload-body">{children}</div>
      {footer}
    </div>
  );
}
