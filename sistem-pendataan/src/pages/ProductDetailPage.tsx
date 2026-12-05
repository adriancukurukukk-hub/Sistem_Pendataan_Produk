import React, { useState } from 'react';
import {
  ArrowLeft,
  ShieldCheck,
  Clock,
  AlertCircle,
  ChevronRight,
} from 'lucide-react';
import { Product } from '../types/product';
import { StatusBadge } from '../components/StatusBadge';
import { UnifiedMediaViewer } from '../components/UnifiedMediaViewer';
import { VideoDemoModal } from '../components/VideoDemoModal';
import { LightboxModal } from '../components/LightboxModal';

interface ProductDetailPageProps {
  product: Product | undefined;
  onNavigateHome: () => void;
  onNavigateCatalog: () => void;
}

const formatDateId = (dateStr: string | null): string => {
  if (!dateStr) return 'Belum selesai';
  const d = new Date(dateStr);
  if (Number.isNaN(d.getTime())) return dateStr;
  return d.toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  });
};

export const ProductDetailPage: React.FC<ProductDetailPageProps> = ({
  product,
  onNavigateHome,
  onNavigateCatalog,
}) => {
  const [activeGalleryIdx, setActiveGalleryIdx] = useState(0);
  const [videoModalOpen, setVideoModalOpen] = useState(false);
  const [lightboxOpen, setLightboxOpen] = useState(false);

  if (!product) {
    return (
      <main className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <h1 className="text-2xl font-bold text-[#102A43]">Produk tidak ditemukan</h1>
        <p className="mt-2 text-sm text-[#7B8794]">
          Data produk yang Anda cari tidak tersedia dalam katalog AI Center.
        </p>
        <button
          type="button"
          onClick={onNavigateCatalog}
          className="mt-6 inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#102A43] text-white text-sm font-semibold hover:bg-[#2878D0] transition-colors cursor-pointer"
        >
          <ArrowLeft className="w-4 h-4" />
          <span>Kembali ke Katalog Produk</span>
        </button>
      </main>
    );
  }

  const workingSteps = [
    { key: 'Input', value: product.working_principle.input },
    { key: 'Proses', value: product.working_principle.process },
    { key: 'Sistem', value: product.working_principle.system },
    { key: 'Output', value: product.working_principle.output },
    { key: 'Hasil Akhir', value: product.working_principle.final_result },
  ];

  const affiliationPartners = [
    ...product.affiliation.research_partners,
    ...product.affiliation.organizations,
  ].join(', ');

  return (
    <main className="bg-white">
      <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        {/* BAGIAN ATAS: Breadcrumb, Back Button, Title, Category, Status */}
        <div className="pb-5 border-b border-[#E2E8F0]">
          <div className="flex flex-wrap items-center justify-between gap-4 mb-4">
            <nav aria-label="Breadcrumb" className="flex items-center gap-2 text-xs sm:text-sm text-[#7B8794]">
              <a
                href="/"
                onClick={(e) => {
                  e.preventDefault();
                  onNavigateHome();
                }}
                className="hover:text-[#2878D0] transition-colors"
              >
                Beranda
              </a>
              <ChevronRight className="w-3.5 h-3.5 shrink-0" />
              <a
                href="/produk"
                onClick={(e) => {
                  e.preventDefault();
                  onNavigateCatalog();
                }}
                className="hover:text-[#2878D0] transition-colors"
              >
                Produk
              </a>
              <ChevronRight className="w-3.5 h-3.5 shrink-0" />
              <span className="font-medium text-[#102A43] truncate max-w-[220px] sm:max-w-none">
                {product.name}
              </span>
            </nav>

            <button
              type="button"
              onClick={onNavigateCatalog}
              className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-[#102A43] hover:bg-[#F4F6F8] transition-colors cursor-pointer"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              <span>Kembali</span>
            </button>
          </div>

          <div className="flex flex-col md:flex-row md:items-end justify-between gap-3">
            <div className="space-y-1">
              <div className="flex items-center gap-2.5 text-xs font-medium text-[#7B8794]">
                <span className="text-[#2878D0] font-semibold">{product.category}</span>
                <span aria-hidden="true">·</span>
                <span className="font-mono-tabular">{product.product_id}</span>
              </div>
              <h1
                className="text-2xl sm:text-3xl font-bold tracking-tight text-[#102A43]"
                style={{ textWrap: 'balance' }}
              >
                {product.name}
              </h1>
            </div>

            <div className="shrink-0">
              <StatusBadge status={product.development_status} showIndonesian />
            </div>
          </div>
        </div>

        {/* LAYOUT DUA KOLOM ATAS SEIMBANG: Kiri 5/12, Kanan 7/12 */}
        <div className="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
          {/* KOLOM KIRI — DOKUMENTASI, IDENTITAS, & AFILIASI */}
          <aside className="lg:col-span-5 space-y-5">
            {/* DOKUMENTASI PRODUK (Foto & Video dalam satu slider) */}
            <section className="space-y-2.5">
              <h2 className="text-xs font-bold uppercase tracking-wider text-[#102A43] pb-1.5 border-b border-[#E2E8F0]">
                Dokumentasi Produk
              </h2>

              <UnifiedMediaViewer
                product={product}
                onOpenPhotoLightbox={(idx) => {
                  setActiveGalleryIdx(idx);
                  setLightboxOpen(true);
                }}
                onOpenVideoModal={() => setVideoModalOpen(true)}
              />
            </section>

            {/* IDENTITAS PRODUK */}
            <section className="space-y-2.5">
              <h2 className="text-xs font-bold uppercase tracking-wider text-[#102A43] pb-1.5 border-b border-[#E2E8F0]">
                Identitas Produk
              </h2>
              <div className="border border-[#E2E8F0] rounded-xl overflow-hidden bg-white">
                <table className="w-full table-fixed text-left text-xs sm:text-[13px] border-collapse">
                  <colgroup>
                    <col className="w-28 sm:w-32" />
                    <col />
                  </colgroup>
                  <tbody className="divide-y divide-[#E2E8F0]">
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Nama
                      </th>
                      <td className="bg-white px-3.5 py-2 font-semibold text-[#102A43] break-words">
                        {product.name}
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Kode
                      </th>
                      <td className="bg-white px-3.5 py-2 font-mono-tabular font-medium text-[#102A43] break-words">
                        {product.product_id}
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Kategori
                      </th>
                      <td className="bg-white px-3.5 py-2 font-semibold text-[#2878D0] break-words">
                        {product.category}
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Publikasi
                      </th>
                      <td className="bg-white px-3.5 py-2 font-mono-tabular text-[#1E293B]">
                        {formatDateId(product.published_at)}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            {/* AFILIASI */}
            <section className="space-y-2.5">
              <h2 className="text-xs font-bold uppercase tracking-wider text-[#102A43] pb-1.5 border-b border-[#E2E8F0]">
                Afiliasi
              </h2>
              <div className="border border-[#E2E8F0] rounded-xl overflow-hidden bg-white">
                <table className="w-full table-fixed text-left text-xs sm:text-[13px] border-collapse">
                  <colgroup>
                    <col className="w-28 sm:w-32" />
                    <col />
                  </colgroup>
                  <tbody className="divide-y divide-[#E2E8F0]">
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Institusi
                      </th>
                      <td className="bg-white px-3.5 py-2 text-[#102A43] break-words">
                        <span className="font-semibold">{product.affiliation.institution}</span>
                        <span className="text-[#64748B]"> · {product.affiliation.university}</span>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Laboratorium
                      </th>
                      <td className="bg-white px-3.5 py-2 font-medium text-[#102A43] break-words">
                        {product.affiliation.laboratory}
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Mitra
                      </th>
                      <td className="bg-white px-3.5 py-2 text-[#1E293B] leading-relaxed break-words">
                        {affiliationPartners}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </aside>

          {/* KOLOM KANAN — DESKRIPSI PRODUK & STATUS PENGEMBANGAN */}
          <div className="lg:col-span-7 space-y-5">
            {/* DESKRIPSI PRODUK: Fungsi Utama (1 Paragraf) & Cara Kerja */}
            <section className="space-y-2.5">
              <h2 className="text-xs font-bold uppercase tracking-wider text-[#102A43] pb-1.5 border-b border-[#E2E8F0]">
                Deskripsi Produk
              </h2>

              <div className="border border-[#E2E8F0] rounded-xl overflow-hidden bg-white">
                {/* Fungsi Utama dalam 1 paragraf */}
                <div className="px-4 py-3.5 bg-white border-b border-[#E2E8F0]">
                  <h3 className="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                    Fungsi Utama
                  </h3>
                  <p className="mt-1 text-xs sm:text-[13px] text-[#1E293B] leading-relaxed">
                    {product.main_function_summary}
                  </p>
                </div>

                {/* Cara Kerja Produk */}
                <div className="px-4 py-2 bg-[#F8FAFC] border-b border-[#E2E8F0]">
                  <h3 className="text-[11px] font-bold uppercase tracking-wider text-[#102A43]">
                    Cara Kerja
                  </h3>
                </div>
                <table className="w-full table-fixed text-left text-xs sm:text-[13px] border-collapse">
                  <colgroup>
                    <col className="w-28 sm:w-36" />
                    <col />
                  </colgroup>
                  <tbody className="divide-y divide-[#E2E8F0]">
                    {workingSteps.map((step) => (
                      <tr key={step.key}>
                        <th
                          scope="row"
                          className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-4 py-2 font-semibold text-[#64748B] align-top"
                        >
                          {step.key}
                        </th>
                        <td className="bg-white px-4 py-2 text-[#1E293B] leading-relaxed break-words">
                          {step.value}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </section>

            {/* INFORMASI & STATUS PENGEMBANGAN */}
            <section className="space-y-2.5">
              <h2 className="text-xs font-bold uppercase tracking-wider text-[#102A43] pb-1.5 border-b border-[#E2E8F0]">
                Pengembangan
              </h2>
              <div className="border border-[#E2E8F0] rounded-xl overflow-hidden bg-white">
                <table className="w-full table-fixed text-left text-xs sm:text-[13px] border-collapse">
                  <colgroup>
                    <col className="w-28 sm:w-36" />
                    <col />
                  </colgroup>
                  <tbody className="divide-y divide-[#E2E8F0]">
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-4 py-2 font-semibold text-[#64748B] align-middle">
                        Status
                      </th>
                      <td className="bg-white px-4 py-2">
                        <StatusBadge status={product.development_status} showIndonesian />
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-4 py-2 font-semibold text-[#64748B] align-top">
                        Periode
                      </th>
                      <td className="bg-white px-4 py-2 font-mono-tabular text-[#102A43]">
                        {formatDateId(product.development_start_date)} — {formatDateId(product.development_end_date)}
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-4 py-2 font-semibold text-[#64748B] align-top">
                        Engineer Utama
                      </th>
                      <td className="bg-white px-4 py-2 font-semibold text-[#102A43] break-words">
                        {product.engineer}
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-4 py-2 font-semibold text-[#64748B] align-top">
                        Progres
                      </th>
                      <td className="bg-white px-4 py-2 text-[#1E293B] leading-relaxed break-words">
                        {product.development_progress_note}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </div>
        </div>

        {/* BAGIAN BAWAH RINGKAS — TIM, HAKI, PENDANAAN & ASET */}
        <div className="mt-6 pt-6 border-t border-[#E2E8F0]">
          <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            {/* TIM PENGEMBANG & PENANGGUNG JAWAB (Satu Tabel Ringkas) */}
            <section className="space-y-2.5">
              <h2 className="text-xs font-bold uppercase tracking-wider text-[#102A43] pb-1.5 border-b border-[#E2E8F0]">
                Tim &amp; Penanggung Jawab
              </h2>
              <div className="border border-[#E2E8F0] rounded-xl overflow-hidden bg-white">
                <table className="w-full table-fixed text-left text-xs sm:text-[13px] border-collapse">
                  <colgroup>
                    <col className="w-28 sm:w-32" />
                    <col />
                  </colgroup>
                  <tbody className="divide-y divide-[#E2E8F0]">
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Penanggung Jawab
                      </th>
                      <td className="bg-white px-3.5 py-2 break-words">
                        <div className="font-semibold text-[#102A43]">
                          {product.responsible_team.name}
                        </div>
                        <div className="text-xs text-[#64748B]">
                          {product.responsible_team.position} · {product.responsible_team.division}
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Tim Pengembang
                      </th>
                      <td className="bg-white px-3.5 py-2 space-y-1.5 break-words">
                        {product.development_team.members.map((m) => (
                          <div key={m.id} className="leading-snug">
                            <span className="font-semibold text-[#102A43]">{m.name}</span>
                            <span className="block text-xs text-[#2878D0]">{m.role}</span>
                          </div>
                        ))}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            {/* STATUS HAKI */}
            <section className="space-y-2.5">
              <h2 className="text-xs font-bold uppercase tracking-wider text-[#102A43] pb-1.5 border-b border-[#E2E8F0]">
                Status HAKI
              </h2>
              <div className="border border-[#E2E8F0] rounded-xl overflow-hidden bg-white">
                <table className="w-full table-fixed text-left text-xs sm:text-[13px] border-collapse">
                  <colgroup>
                    <col className="w-24 sm:w-28" />
                    <col />
                  </colgroup>
                  <tbody className="divide-y divide-[#E2E8F0]">
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Status
                      </th>
                      <td className="bg-white px-3.5 py-2">
                        <span className="inline-flex items-center gap-1.5 font-semibold text-[#102A43]">
                          {product.haki_status === 'Terverifikasi HAKI' && (
                            <ShieldCheck className="w-3.5 h-3.5 text-emerald-600 shrink-0" />
                          )}
                          {product.haki_status === 'Dalam proses pengajuan' && (
                            <Clock className="w-3.5 h-3.5 text-amber-600 shrink-0" />
                          )}
                          {product.haki_status === 'Belum memiliki HAKI' && (
                            <AlertCircle className="w-3.5 h-3.5 text-[#64748B] shrink-0" />
                          )}
                          <span>{product.haki_status}</span>
                        </span>
                      </td>
                    </tr>
                    {product.haki_status === 'Terverifikasi HAKI' ? (
                      <>
                        <tr>
                          <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                            Sertifikat
                          </th>
                          <td className="bg-white px-3.5 py-2 break-words">
                            <div className="font-mono-tabular font-medium text-[#102A43]">
                              {product.haki_number}
                            </div>
                            <div className="text-xs text-[#64748B]">{product.haki_type}</div>
                          </td>
                        </tr>
                        <tr>
                          <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                            Pemegang
                          </th>
                          <td className="bg-white px-3.5 py-2 text-[#1E293B] break-words">
                            <span>{product.haki_holder}</span>
                            <span className="block font-mono-tabular text-xs text-[#64748B]">
                              {formatDateId(product.haki_date)}
                            </span>
                          </td>
                        </tr>
                      </>
                    ) : (
                      <tr>
                        <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                          Keterangan
                        </th>
                        <td className="bg-white px-3.5 py-2 text-[#64748B] leading-relaxed">
                          {product.haki_status === 'Dalam proses pengajuan'
                            ? 'Sedang dalam proses verifikasi.'
                            : 'Belum terdaftar sertifikat HAKI.'}
                        </td>
                      </tr>
                    )}
                  </tbody>
                </table>
              </div>
            </section>

            {/* PENDANAAN & KEPEMILIKAN ASET */}
            <section className="space-y-2.5">
              <h2 className="text-xs font-bold uppercase tracking-wider text-[#102A43] pb-1.5 border-b border-[#E2E8F0]">
                Pendanaan &amp; Aset
              </h2>
              <div className="border border-[#E2E8F0] rounded-xl overflow-hidden bg-white">
                <table className="w-full table-fixed text-left text-xs sm:text-[13px] border-collapse">
                  <colgroup>
                    <col className="w-24 sm:w-28" />
                    <col />
                  </colgroup>
                  <tbody className="divide-y divide-[#E2E8F0]">
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Pendanaan
                      </th>
                      <td className="bg-white px-3.5 py-2 font-semibold text-[#102A43] break-words">
                        {product.funding_source}
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" className="bg-[#F8FAFC] border-r border-[#E2E8F0] px-3.5 py-2 font-semibold text-[#64748B] align-top">
                        Kepemilikan
                      </th>
                      <td className="bg-white px-3.5 py-2 text-[#1E293B] break-words">
                        <span className="font-semibold text-[#102A43]">{product.asset_ownership}</span>
                        <span className="block text-xs text-[#64748B]">{product.asset_owner}</span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </div>
        </div>
      </div>

      {/* Interactive Media Modals */}
      {videoModalOpen && (
        <VideoDemoModal product={product} onClose={() => setVideoModalOpen(false)} />
      )}
      {lightboxOpen && (
        <LightboxModal
          items={product.gallery}
          activeIndex={activeGalleryIdx}
          onChangeIndex={setActiveGalleryIdx}
          onClose={() => setLightboxOpen(false)}
        />
      )}
    </main>
  );
};
