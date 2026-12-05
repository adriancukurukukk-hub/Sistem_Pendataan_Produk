import React, { useMemo } from 'react';
import { ArrowRight } from 'lucide-react';
import { PRODUCTS_DATA } from '../data/products';
import { AiCenterHeroEmblem } from '../components/AiCenterLogo';
import { ProductCard } from '../components/ProductCard';

interface HomePageProps {
  onSelectProduct: (slug: string) => void;
  onNavigateCatalog: () => void;
  showProductId: boolean;
  compactCards: boolean;
}

export const HomePage: React.FC<HomePageProps> = ({
  onSelectProduct,
  onNavigateCatalog,
  showProductId,
}) => {
  const featuredProducts = useMemo(
    () => PRODUCTS_DATA.filter((p) => p.is_featured).slice(0, 6),
    []
  );

  return (
    <main>
      {/* HERO SECTION */}
      <section className="bg-white border-b border-[#E2E8F0]">
        <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            {/* Sisi Kiri */}
            <div className="lg:col-span-7 space-y-4">
              <div className="space-y-2">
                <div className="h-1 w-12 bg-[#FFCA28] rounded-sm" aria-hidden="true" />
                <h1
                  className="font-bold tracking-tight text-[#0F529B] leading-[1.1]"
                  style={{ fontSize: 'clamp(1.875rem, 3.2vw, 2.75rem)', textWrap: 'balance' }}
                >
                  UCIC AI CENTER
                </h1>
                <p className="text-base sm:text-lg font-semibold text-[#2878D0] tracking-tight">
                  Innovation. Intelligence. Technology.
                </p>
              </div>

              <p className="text-sm sm:text-base text-[#7B8794] leading-relaxed max-w-xl">
                Discover innovative products, research, and technological developments created by AI Center.
              </p>

              <div className="pt-1 flex flex-wrap items-center gap-3">
                <button
                  type="button"
                  onClick={onNavigateCatalog}
                  className="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#0F529B] text-white text-sm font-semibold hover:bg-[#1967C2] transition-colors cursor-pointer"
                >
                  <span>Jelajahi Katalog Produk</span>
                  <ArrowRight className="w-4 h-4 text-[#FFCA28]" />
                </button>
                <a
                  href="#products"
                  className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-sm font-semibold text-[#0F529B] hover:border-[#0F529B] hover:bg-[#EFF6FF] transition-colors"
                >
                  Lihat Produk
                </a>
              </div>
            </div>

            {/* Sisi Kanan */}
            <div className="lg:col-span-5 flex justify-center lg:justify-end">
              <AiCenterHeroEmblem />
            </div>
          </div>
        </div>
      </section>

      {/* PRODUCTS */}
      <section id="products" className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div className="flex items-center justify-between gap-4 mb-6 pb-3 border-b border-[#E2E8F0]">
          <div className="flex items-center gap-2.5">
            <span className="w-2 h-5 bg-[#FFCA28] rounded-xs" aria-hidden="true" />
            <h2 className="text-xl sm:text-2xl font-bold tracking-tight text-[#0F529B]">
              PRODUCTS
            </h2>
          </div>
          <button
            type="button"
            onClick={onNavigateCatalog}
            className="inline-flex items-center gap-1.5 text-sm font-semibold text-[#2878D0] hover:text-[#102A43] transition-colors whitespace-nowrap shrink-0 cursor-pointer"
          >
            <span>Lihat Semua</span>
            <ArrowRight className="w-4 h-4" />
          </button>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
          {featuredProducts.map((product) => (
            <ProductCard
              key={product.id}
              product={product}
              onSelect={onSelectProduct}
              actionLabel="View Details"
              showProductId={showProductId}
              compact={true}
            />
          ))}
        </div>
      </section>
    </main>
  );
};
