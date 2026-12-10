import React from 'react';
import { DEVELOPMENT_STATUS_META } from '../data/products';
import { DevelopmentStatus } from '../types/product';

interface StatusBadgeProps {
  status: DevelopmentStatus;
  showIndonesian?: boolean;
}

export const StatusBadge: React.FC<StatusBadgeProps> = ({ status, showIndonesian = false }) => {
  const meta = DEVELOPMENT_STATUS_META[status];

  return (
    <span
      className={`inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded border whitespace-nowrap shrink-0 ${meta.bgClass} ${meta.textClass} ${meta.borderClass}`}
    >
      <span className={`w-1.5 h-1.5 rounded-sm ${meta.dotClass}`} aria-hidden="true" />
      <span>{showIndonesian ? meta.labelId : meta.label}</span>
    </span>
  );
};
