import React, { useMemo, useState } from 'react';
import {
  Search,
  X,
  BrainCircuit,
  LineChart,
  Radio,
  Bot,
  AppWindow,
  Gamepad2,
  ChevronLeft,
  ChevronRight,
  RotateCcw,
  ArrowRight,
} from 'lucide-react';
import { CATEGORY_DEFINITIONS, DEVELOPMENT_STATUS_META, PRODUCTS_DATA } from '../data/products';
import { DevelopmentStatus, ProductCategory } from '../types/product';
import { StatusBadge } from '../components/StatusBadge';

interface CatalogPageProps {
  onSelectProduct: (slug: string) => void;
  showProductId: boolean;
  compactCards: boolean;
}

type FeedFilter = 'all' | 'top' | 'new';
type SortOrder = 'newest' | 'name-asc' | 'featured';

const ITEMS_PER_PAGE = 6;

const formatTableDate = (dateStr: string | null, fallback: string): string => {
  if (!dateStr) return fallback;
  const d = new Date(dateStr);
  if (Number.isNaN(d.getTime())) return dateStr;
  return d.toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  });
};

const CATEGORY_ICONS: Record<ProductCategory, React.ReactNode> = {
  AI: <BrainCircuit className="w-5 h-5" />,
  'Machine Learning': <LineChart className="w-5 h-5" />,
  AIoT: <Radio className="w-5 h-5" />,
  Robotika: <Bot className="w-5 h-5" />,
  'Software & Applications': <AppWindow className="w-5 h-5" />,
  'Interactive Media & Games': <Gamepad2 className="w-5 h-5" />,
};

export const CatalogPage: React.FC<CatalogPageProps> = ({
  onSelectProduct,
  showProductId,
  compactCards,
}) => {
  const [searchQuery, setSearchQuery] = useState('');
  const [feedFilter, setFeedFilter] = useState<FeedFilter>('all');
  const [selectedCategory, setSelectedCategory] = useState<ProductCategory | 'all'>('all');
  const [selectedStatus, setSelectedStatus] = useState<DevelopmentStatus | 'all'>('all');
  const [sortOrder, setSortOrder] = useState<SortOrder>('newest');
  const [currentPage, setCurrentPage] = useState(1);

  const categoryCounts = useMemo(() => {
    const counts: Record<ProductCategory, number> = {
      AI: 0,
      'Machine Learning': 0,
      AIoT: 0,
      Robotika: 0,
      'Software & Applications': 0,
      'Interactive Media & Games': 0,
    };
    PRODUCTS_DATA.forEach((p) => {
      counts[p.category] += 1;
    });
    return counts;
  }, []);

  const filteredProducts = useMemo(() => {
    const q = searchQuery.trim().toLowerCase();

    let list = PRODUCTS_DATA.filter((product) => {
      if (feedFilter === 'top' && !product.is_featured) return false;
      if (selectedCategory !== 'all' && product.category !== selectedCategory) return false;
      if (selectedStatus !== 'all' && product.development_status !== selectedStatus) return false;

      if (q) {
        const matchesName = product.name.toLowerCase().includes(q);
        const matchesCat = product.category.toLowerCase().includes(q);
        const matchesTech = product.description.technologies.some((t) =>
          t.toLowerCase().includes(q)
        );
        const matchesStatus = product.development_status.toLowerCase().includes(q);
        const matchesDesc = product.short_description.toLowerCase().includes(q);
        const matchesEngineer = product.engineer.toLowerCase().includes(q);
        return (
          matchesName ||
          matchesCat ||
          matchesTech ||
          matchesStatus ||
          matchesDesc ||
          matchesEngineer
        );
      }

      return true;
    });

    // Apply ordering
    list = [...list].sort((a, b) => {
      if (feedFilter === 'new' || sortOrder === 'newest') {
        return new Date(b.published_at).getTime() - new Date(a.published_at).getTime();
      }
      if (sortOrder === 'name-asc') {
        return a.name.localeCompare(b.name);
      }
      if (sortOrder === 'featured') {
        if (a.is_featured !== b.is_featured) return a.is_featured ? -1 : 1;
        return new Date(b.published_at).getTime() - new Date(a.published_at).getTime();
      }
      return 0;
    });

    return list;
  }, [searchQuery, feedFilter, selectedCategory, selectedStatus, sortOrder]);

  const totalPages = Math.max(1, Math.ceil(filteredProducts.length / ITEMS_PER_PAGE));
  const safePage = Math.min(currentPage, totalPages);
  const paginatedProducts = filteredProducts.slice(
    (safePage - 1) * ITEMS_PER_PAGE,
    safePage * ITEMS_PER_PAGE
  );

  const resetFilters = () => {
    setSearchQuery('');
    setFeedFilter('all');
    setSelectedCategory('all');
    setSelectedStatus('all');
    setSortOrder('newest');
    setCurrentPage(1);
  };

  const hasActiveFilters =
    searchQuery.trim() !== '' ||
    feedFilter !== 'all' ||
    selectedCategory !== 'all' ||
    selectedStatus !== 'all';

  return (
    <main className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
      {/* SEARCH BAR & FILTER PRODUK (TOP / NEW) */}
      <section className="space-y-6">
        <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
          <div className="relative flex-1 max-w-xl">
            <Search
              className="w-4.5 h-4.5 text-[#7B8794] absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"
              aria-hidden="true"
            />
            <input
              type="text"
              value={searchQuery}
              onChange={(e) => {
                setSearchQuery(e.target.value);
                setCurrentPage(1);
              }}
              placeholder="Search for products..."
              aria-label="Search for products"
              className="w-full h-11 pl-11 pr-10 rounded-lg bg-[#F4F6F8] border border-[#E2E8F0] text-sm text-[#202A35] placeholder:text-[#7B8794] focus:bg-white focus:outline-none focus:border-[#2878D0] focus:ring-2 focus:ring-[#2878D0]/15 transition-all"
            />
            {searchQuery && (
              <button
                type="button"
                onClick={() => {
                  setSearchQuery('');
                  setCurrentPage(1);
                }}
                aria-label="Hapus pencarian"
                className="absolute right-3 top-1/2 -translate-y-1/2 p-1 rounded text-[#7B8794] hover:text-[#102A43] cursor-pointer"
              >
                <X className="w-4 h-4" />
              </button>
            )}
          </div>

          {/* Filter Tabs: ALL / TOP PRODUCTS / NEW PRODUCTS */}
          <div
            role="tablist"
            aria-label="Filter Produk Utama"
            className="inline-flex items-center p-1 rounded-lg bg-[#F4F6F8] border border-[#E2E8F0] self-start lg:self-auto"
          >
            <button
              type="button"
              role="tab"
              aria-selected={feedFilter === 'all'}
              onClick={() => {
                setFeedFilter('all');
                setCurrentPage(1);
              }}
              className={`px-3.5 py-2 rounded-md text-xs font-semibold whitespace-nowrap transition-colors cursor-pointer ${
                feedFilter === 'all'
                  ? 'bg-white text-[#102A43] shadow-xs'
                  : 'text-[#7B8794] hover:text-[#102A43]'
              }`}
            >
              ALL PRODUCTS
            </button>
            <button
              type="button"
              role="tab"
              aria-selected={feedFilter === 'top'}
              onClick={() => {
                setFeedFilter('top');
                setCurrentPage(1);
              }}
              className={`px-3.5 py-2 rounded-md text-xs font-semibold whitespace-nowrap transition-colors cursor-pointer ${
                feedFilter === 'top'
                  ? 'bg-[#102A43] text-white shadow-xs'
                  : 'text-[#7B8794] hover:text-[#102A43]'
              }`}
            >
              TOP PRODUCTS
            </button>
            <button
              type="button"
              role="tab"
              aria-selected={feedFilter === 'new'}
              onClick={() => {
                setFeedFilter('new');
                setSortOrder('newest');
                setCurrentPage(1);
              }}
              className={`px-3.5 py-2 rounded-md text-xs font-semibold whitespace-nowrap transition-colors cursor-pointer ${
                feedFilter === 'new'
                  ? 'bg-[#2878D0] text-white shadow-xs'
                  : 'text-[#7B8794] hover:text-[#102A43]'
              }`}
            >
              NEW PRODUCTS
            </button>
          </div>
        </div>

        {/* D. KATEGORI PRODUK */}
        <div>
          <div className="flex items-center justify-between mb-3">
            <h2 className="text-sm font-semibold text-[#102A43]">Kategori Produk</h2>
            {selectedCategory !== 'all' && (
              <button
                type="button"
                onClick={() => {
                  setSelectedCategory('all');
                  setCurrentPage(1);
                }}
                className="text-xs font-semibold text-[#2878D0] hover:text-[#102A43] cursor-pointer"
              >
                Tampilkan Semua Kategori
              </button>
            )}
          </div>

          <div className="grid grid-cols-2 lg:grid-cols-4 gap-3">
            {CATEGORY_DEFINITIONS.map((cat) => {
              const isSelected = selectedCategory === cat.id;
              return (
                <button
                  key={cat.id}
                  type="button"
                  onClick={() => {
                    setSelectedCategory((prev) => (prev === cat.id ? 'all' : cat.id));
                    setCurrentPage(1);
                  }}
                  aria-pressed={isSelected}
                  className={`px-4 py-3.5 rounded-xl border transition-all cursor-pointer flex items-center justify-between gap-3 ${
                    isSelected
                      ? 'bg-[#102A43] border-[#102A43] text-white shadow-sm ring-1 ring-[#FBBF24]/50'
                      : 'bg-white border-[#E2E8F0] text-[#202A35] hover:border-[#2878D0]/60 hover:bg-[#F8FAFC]'
                  }`}
                >
                  <div className="flex items-center gap-2.5 min-w-0">
                    <div
                      className={`p-2 rounded-lg shrink-0 ${
                        isSelected ? 'bg-white/10 text-[#FBBF24]' : 'bg-[#EFF6FF] text-[#2878D0]'
                      }`}
                    >
                      {CATEGORY_ICONS[cat.id]}
                    </div>
                    <span
                      className={`text-sm font-bold truncate ${
                        isSelected ? 'text-white' : 'text-[#102A43]'
                      }`}
                    >
                      {cat.name}
                    </span>
                  </div>
                  <span
                    className={`text-xs font-mono-tabular font-semibold shrink-0 ${
                      isSelected ? 'text-[#FBBF24]' : 'text-[#7B8794]'
                    }`}
                  >
                    {categoryCounts[cat.id]}
                  </span>
                </button>
              );
            })}
          </div>
        </div>

        {/* Status Filter + Sort Controls */}
        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-[#E2E8F0]">
          <div className="flex flex-wrap items-center gap-3">
            <label className="inline-flex items-center gap-2 text-xs font-medium text-[#7B8794]">
              <span>Status:</span>
              <select
                value={selectedStatus}
                onChange={(e) => {
                  setSelectedStatus(e.target.value as DevelopmentStatus | 'all');
                  setCurrentPage(1);
                }}
                className="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs font-semibold text-[#102A43] focus:outline-none focus:border-[#2878D0] cursor-pointer"
              >
                <option value="all">Semua Status</option>
                {(Object.keys(DEVELOPMENT_STATUS_META) as DevelopmentStatus[]).map((st) => (
                  <option key={st} value={st}>
                    {DEVELOPMENT_STATUS_META[st].label}
                  </option>
                ))}
              </select>
            </label>

            <label className="inline-flex items-center gap-2 text-xs font-medium text-[#7B8794]">
              <span>Urutkan:</span>
              <select
                value={sortOrder}
                onChange={(e) => {
                  setSortOrder(e.target.value as SortOrder);
                  setCurrentPage(1);
                }}
                className="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs font-semibold text-[#102A43] focus:outline-none focus:border-[#2878D0] cursor-pointer"
              >
                <option value="newest">Terbaru</option>
                <option value="featured">Produk Unggulan</option>
                <option value="name-asc">Nama (A–Z)</option>
              </select>
            </label>

            {hasActiveFilters && (
              <button
                type="button"
                onClick={resetFilters}
                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-[#2878D0] hover:bg-[#F4F6F8] transition-colors cursor-pointer"
              >
                <RotateCcw className="w-3.5 h-3.5" />
                <span>Reset Filter</span>
              </button>
            )}
          </div>

          <p className="text-xs font-mono-tabular text-[#7B8794]">
            Menampilkan {paginatedProducts.length} dari {filteredProducts.length} produk
          </p>
        </div>
      </section>

      {/* E. DAFTAR PRODUK */}
      <section className="mt-8">
        {paginatedProducts.length > 0 ? (
          <>
            <div className="border border-[#E2E8F0] rounded-xl overflow-hidden bg-white">
              <div className="overflow-x-auto">
                <table className="w-full min-w-[820px] text-left text-xs sm:text-[13px] border-collapse">
                  <thead className="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                    <tr className="divide-x divide-[#E2E8F0]">
                      <th
                        scope="col"
                        className="w-[25%] px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-[#64748B]"
                      >
                        Produk
                      </th>
                      <th
                        scope="col"
                        className="w-[13%] px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-[#64748B]"
                      >
                        Kategori
                      </th>
                      <th
                        scope="col"
                        className="w-[13%] px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-[#64748B]"
                      >
                        Tanggal Pembuatan
                      </th>
                      <th
                        scope="col"
                        className="w-[13%] px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-[#64748B]"
                      >
                        Tanggal Selesai
                      </th>
                      <th
                        scope="col"
                        className="w-[26%] px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-[#64748B]"
                      >
                        Keterangan Pengembangan
                      </th>
                      <th
                        scope="col"
                        className="w-[10%] px-4 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-[#64748B]"
                      >
                        Detail
                      </th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-[#E2E8F0]">
                    {paginatedProducts.map((product) => (
                      <tr
                        key={product.id}
                        onClick={() => onSelectProduct(product.slug)}
                        onKeyDown={(e) => {
                          if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            onSelectProduct(product.slug);
                          }
                        }}
                        tabIndex={0}
                        role="button"
                        aria-label={`Lihat detail ${product.name}`}
                        className="group divide-x divide-[#E2E8F0] bg-white hover:bg-[#F8FAFC] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-[#2878D0]"
                      >
                        <td className={`px-4 ${compactCards ? 'py-2.5' : 'py-3.5'} align-top`}>
                          <div className="font-semibold text-[#102A43] group-hover:text-[#2878D0] transition-colors">
                            {product.name}
                          </div>
                          {showProductId && (
                            <div className="mt-0.5 font-mono-tabular text-[11px] text-[#7B8794]">
                              {product.product_id}
                            </div>
                          )}
                          {!compactCards && (
                            <p className="mt-1 text-xs text-[#64748B] leading-relaxed line-clamp-2">
                              {product.short_description}
                            </p>
                          )}
                        </td>

                        <td className={`px-4 ${compactCards ? 'py-2.5' : 'py-3.5'} align-top whitespace-nowrap`}>
                          <span className="font-semibold text-[#2878D0]">
                            {product.category}
                          </span>
                        </td>

                        <td className={`px-4 ${compactCards ? 'py-2.5' : 'py-3.5'} align-top whitespace-nowrap font-mono-tabular text-[#102A43]`}>
                          {formatTableDate(product.created_at, '-')}
                        </td>

                        <td className={`px-4 ${compactCards ? 'py-2.5' : 'py-3.5'} align-top whitespace-nowrap font-mono-tabular`}>
                          <span className={product.development_end_date ? 'text-[#102A43]' : 'text-[#7B8794]'}>
                            {formatTableDate(product.development_end_date, 'Belum selesai')}
                          </span>
                        </td>

                        <td className={`px-4 ${compactCards ? 'py-2.5' : 'py-3.5'} align-top`}>
                          <StatusBadge status={product.development_status} />
                          <p className="mt-1.5 text-xs text-[#1E293B] leading-relaxed line-clamp-2">
                            {product.development_progress_note}
                          </p>
                        </td>

                        <td className={`px-4 ${compactCards ? 'py-2.5' : 'py-3.5'} align-top text-right whitespace-nowrap`}>
                          <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#102A43] group-hover:text-[#2878D0] transition-colors">
                            <span>Detail</span>
                            <ArrowRight className="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" />
                          </span>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>

            {/* Pagination */}
            {totalPages > 1 && (
              <nav
                aria-label="Navigasi Halaman Katalog"
                className="mt-12 pt-6 border-t border-[#E2E8F0] flex items-center justify-between gap-4"
              >
                <button
                  type="button"
                  disabled={safePage <= 1}
                  onClick={() => {
                    setCurrentPage((p) => Math.max(1, p - 1));
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                  }}
                  className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-[#102A43] hover:bg-[#F4F6F8] disabled:opacity-40 disabled:pointer-events-none cursor-pointer"
                >
                  <ChevronLeft className="w-4 h-4" />
                  <span>Sebelumnya</span>
                </button>

                <div className="flex items-center gap-1.5">
                  {Array.from({ length: totalPages }, (_, i) => i + 1).map((pageNum) => (
                    <button
                      key={pageNum}
                      type="button"
                      onClick={() => {
                        setCurrentPage(pageNum);
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                      }}
                      aria-current={safePage === pageNum ? 'page' : undefined}
                      className={`w-9 h-9 rounded-lg text-xs font-mono-tabular font-semibold transition-colors cursor-pointer ${
                        safePage === pageNum
                          ? 'bg-[#102A43] text-white'
                          : 'text-[#202A35] hover:bg-[#F4F6F8] border border-[#E2E8F0]'
                      }`}
                    >
                      {pageNum}
                    </button>
                  ))}
                </div>

                <button
                  type="button"
                  disabled={safePage >= totalPages}
                  onClick={() => {
                    setCurrentPage((p) => Math.min(totalPages, p + 1));
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                  }}
                  className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-[#102A43] hover:bg-[#F4F6F8] disabled:opacity-40 disabled:pointer-events-none cursor-pointer"
                >
                  <span>Berikutnya</span>
                  <ChevronRight className="w-4 h-4" />
                </button>
              </nav>
            )}
          </>
        ) : (
          <div className="bg-[#F4F6F8] border border-[#E2E8F0] rounded-xl py-16 px-6 text-center">
            <p className="text-lg font-semibold text-[#102A43]">No products found.</p>
            <p className="text-sm text-[#7B8794] mt-1.5">
              Tidak ada produk yang sesuai dengan kombinasi pencarian, kategori, atau status yang dipilih.
            </p>
            <button
              type="button"
              onClick={resetFilters}
              className="mt-5 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#102A43] text-white text-xs font-semibold hover:bg-[#2878D0] transition-colors cursor-pointer"
            >
              <RotateCcw className="w-3.5 h-3.5" />
              <span>Tampilkan Semua Produk</span>
            </button>
          </div>
        )}
      </section>
    </main>
  );
};
