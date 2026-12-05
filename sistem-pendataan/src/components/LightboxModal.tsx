import React, { useEffect } from 'react';
import { X, ChevronLeft, ChevronRight } from 'lucide-react';
import { GalleryItem } from '../types/product';
import { ProductMediaVisual } from './ProductMediaVisual';

interface LightboxModalProps {
  items: GalleryItem[];
  activeIndex: number;
  onChangeIndex: (idx: number) => void;
  onClose: () => void;
}

export const LightboxModal: React.FC<LightboxModalProps> = ({
  items,
  activeIndex,
  onChangeIndex,
  onClose,
}) => {
  const current = items[activeIndex];

  useEffect(() => {
    const handleKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') onClose();
      if (e.key === 'ArrowLeft') {
        onChangeIndex((activeIndex - 1 + items.length) % items.length);
      }
      if (e.key === 'ArrowRight') {
        onChangeIndex((activeIndex + 1) % items.length);
      }
    };
    document.addEventListener('keydown', handleKey);
    return () => document.removeEventListener('keydown', handleKey);
  }, [activeIndex, items.length, onChangeIndex, onClose]);

  if (!current) return null;

  return (
    <div
      className="fixed inset-0 z-50 bg-[#102A43]/85 backdrop-blur-xs flex items-center justify-center p-4"
      role="dialog"
      aria-modal="true"
      aria-label="Galeri Foto Produk"
      onClick={onClose}
    >
      <div
        className="w-full max-w-4xl bg-white rounded-xl border border-[#E2E8F0] overflow-hidden shadow-2xl"
        onClick={(e) => e.stopPropagation()}
      >
        <div className="flex items-center justify-between px-5 py-3.5 border-b border-[#E2E8F0]">
          <div>
            <h3 className="text-sm font-semibold text-[#102A43]">{current.title}</h3>
            <p className="text-xs text-[#7B8794]">{current.caption}</p>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Tutup galeri"
            className="p-2 rounded-lg text-[#7B8794] hover:text-[#102A43] hover:bg-[#F4F6F8] transition-colors cursor-pointer"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        <div className="relative bg-[#F4F6F8]">
          <ProductMediaVisual
            image={current.image}
            plateType={current.plateType}
            alt={current.title}
            aspectClass="aspect-[16/9]"
          />

          {items.length > 1 && (
            <>
              <button
                type="button"
                onClick={() => onChangeIndex((activeIndex - 1 + items.length) % items.length)}
                aria-label="Gambar sebelumnya"
                className="absolute left-3 top-1/2 -translate-y-1/2 p-2.5 rounded-lg bg-white/90 text-[#102A43] border border-[#E2E8F0] shadow hover:bg-white transition-colors cursor-pointer"
              >
                <ChevronLeft className="w-5 h-5" />
              </button>
              <button
                type="button"
                onClick={() => onChangeIndex((activeIndex + 1) % items.length)}
                aria-label="Gambar berikutnya"
                className="absolute right-3 top-1/2 -translate-y-1/2 p-2.5 rounded-lg bg-white/90 text-[#102A43] border border-[#E2E8F0] shadow hover:bg-white transition-colors cursor-pointer"
              >
                <ChevronRight className="w-5 h-5" />
              </button>
            </>
          )}
        </div>

        <div className="px-5 py-3 bg-white border-t border-[#E2E8F0] flex items-center justify-between text-xs text-[#7B8794]">
          <span className="font-mono-tabular">
            Item {activeIndex + 1} dari {items.length}
          </span>
          <span>Gunakan tombol panah kiri/kanan atau Escape untuk menutup</span>
        </div>
      </div>
    </div>
  );
};
