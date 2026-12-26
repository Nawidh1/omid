import type { ReactNode } from 'react';

export default function AccountSectionTitle({
  icon,
  children,
}: {
  icon: string;
  children: ReactNode;
}) {
  return (
    <h2 className="account-section-title">
      <i className={`fas ${icon}`} aria-hidden="true" />
      {children}
    </h2>
  );
}
