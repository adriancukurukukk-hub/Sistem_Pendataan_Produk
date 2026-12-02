import React from 'react';
import { ArrowRight } from 'lucide-react';
import { Product } from '../types/product';
import { ProductMediaVisual } from './ProductMediaVisual';
import { StatusBadge } from './StatusBadge';

interface ProductCardProps {
  product: Product;
  onSelect: (slug: string) => void;
  actionLabel?: string;
  showProductId?: boolean;
  compact?: boolean;
}

const formatCardDate = (dateStr: string | null, fallback: string): string => {
  if (!dateStr) return fallback;
  const d = new Date(dateStr);
  if (Number.isNaN(d.getTime())) return dateStr;
  return d.toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  });
};

export const ProductCard: React.FC<ProductCardProps> = ({
  product,
  onSelect,
  actionLabel = 'View Details',
  showProductId = true,
  compact = false,
}) => {
  return (
    <article
      onClick={() => onSelect(product.slug)}
      onKeyDown={(e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          onSelect(product.slug);
        }
      }}
      tabIndex={0}
      role="button"
      aria-label={`${product.name} — ${actionLabel}`}
      className="group flex flex-col bg-white border border-[#E2E8F0] rounded-xl overflow-hidden transition-all duration-200 hover:border-[#2878D0]/50 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2878D0] cursor-pointer"
    >
      <div className="border-b border-[#E2E8F0]">
        <ProductMediaVisual
          image={product.image}
          plateType={product.plateType}
          alt={product.name}
          aspectClass={compact ? 'aspect-[4/3]' : 'aspect-[16/10]'}
        />
      </div>

      <div className={`flex-1 flex flex-col ${compact ? 'p-4' : 'p-5'}`}>
        {/* Kategori & ID Produk */}
        <div className="flex items-center justify-between gap-2 text-xs text-[#7B8794] mb-1.5">
          <span className="font-semibold text-[#2878D0] truncate">
            {compact ? product.category : `Kategori: ${product.category}`}
          </span>
          {showProductId && (
            <span className="font-mono-tabular text-[11px] shrink-0">{product.product_id}</span>
          )}
        </div>

        <h3 className="text-[17px] font-semibold text-[#102A43] leading-snug group-hover:text-[#2878D0] transition-colors">
          {product.name}
        </h3>

        {!compact && (
          <>
            <p className="mt-2 text-xs sm:text-[13px] text-[#7B8794] leading-relaxed line-clamp-2">
              {product.short_description}
            </p>

            {/* Tanggal Pembuatan/Selesai & Keterangan Pengembangan */}
            <div className="mt-3.5 pt-3 border-t border-[#E2E8F0] space-y-3">
              <div className="grid grid-cols-2 gap-3 text-[11px]">
                <div className="min-w-0">
                  <span className="block font-medium text-[#7B8794]">Tanggal Pembuatan</span>
                  <span className="mt-0.5 block font-mono-tabular font-semibold text-[#102A43] truncate">
                    {formatCardDate(product.created_at, '-')}
                  </span>
                </div>
                <div className="min-w-0">
                  <span className="block font-medium text-[#7B8794]">Tanggal Selesai</span>
                  <span className="mt-0.5 block font-mono-tabular font-semibold text-[#102A43] truncate">
                    {formatCardDate(product.development_end_date, 'Belum selesai')}
                  </span>
                </div>
              </div>

              <div className="rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] p-2.5 space-y-1.5">
                <div className="flex items-center justify-between gap-2">
                  <span className="text-[11px] font-semibold text-[#64748B]">
                    Pengembangan
                  </span>
                  <StatusBadge status={product.development_status} />
                </div>
                <p className="text-xs text-[#202A35] leading-relaxed line-clamp-2">
                  {product.development_progress_note}
                </p>
              </div>
            </div>
          </>
        )}

        <div className="mt-auto pt-3.5 flex items-center justify-between gap-3 border-t border-[#F4F6F8]">
          {compact ? (
            <StatusBadge status={product.development_status} />
          ) : (
            <span className="text-[11px] font-medium text-[#7B8794]">
              Detail lengkap di halaman produk
            </span>
          )}

          <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#102A43] group-hover:text-[#2878D0] transition-colors whitespace-nowrap shrink-0 ml-auto">
            <span>{actionLabel}</span>
            <ArrowRight className="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" />
          </span>
        </div>
      </div>
    </article>
  );
};
