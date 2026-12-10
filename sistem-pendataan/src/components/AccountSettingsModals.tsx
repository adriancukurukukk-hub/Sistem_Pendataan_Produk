import React from 'react';
import { X, Building2, UserCheck, Check, SlidersHorizontal, Database } from 'lucide-react';
import { DEVELOPMENT_STATUS_META } from '../data/products';

interface AccountModalProps {
  tab: 'profile' | 'institution' | null;
  onChangeTab: (tab: 'profile' | 'institution') => void;
  onClose: () => void;
}

export const AccountModal: React.FC<AccountModalProps> = ({ tab, onChangeTab, onClose }) => {
  if (!tab) return null;

  return (
    <div
      className="fixed inset-0 z-50 bg-[#102A43]/60 backdrop-blur-xs flex items-center justify-center p-4"
      role="dialog"
      aria-modal="true"
      onClick={onClose}
    >
      <div
        className="w-full max-w-lg bg-white rounded-xl border border-[#E2E8F0] shadow-xl overflow-hidden"
        onClick={(e) => e.stopPropagation()}
      >
        <div className="flex items-center justify-between px-6 py-4 border-b border-[#E2E8F0]">
          <div className="flex items-center gap-2.5">
            {tab === 'profile' ? (
              <UserCheck className="w-5 h-5 text-[#2878D0]" />
            ) : (
              <Building2 className="w-5 h-5 text-[#2878D0]" />
            )}
            <h2 className="text-base font-bold text-[#102A43]">Akun & Identitas</h2>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Tutup modal"
            className="p-1.5 rounded-lg text-[#7B8794] hover:text-[#102A43] hover:bg-[#F4F6F8] cursor-pointer"
          >
            <X className="w-4 h-4" />
          </button>
        </div>

        {/* Tab Switcher */}
        <div className="px-6 pt-4">
          <div className="inline-flex p-1 rounded-lg bg-[#F4F6F8] border border-[#E2E8F0]">
            <button
              type="button"
              onClick={() => onChangeTab('profile')}
              className={`px-3 py-1.5 rounded-md text-xs font-semibold transition-colors cursor-pointer ${
                tab === 'profile'
                  ? 'bg-white text-[#102A43] shadow-xs'
                  : 'text-[#7B8794] hover:text-[#102A43]'
              }`}
            >
              Profil Peneliti & Kurator
            </button>
            <button
              type="button"
              onClick={() => onChangeTab('institution')}
              className={`px-3 py-1.5 rounded-md text-xs font-semibold transition-colors cursor-pointer ${
                tab === 'institution'
                  ? 'bg-white text-[#102A43] shadow-xs'
                  : 'text-[#7B8794] hover:text-[#102A43]'
              }`}
            >
              Afiliasi AI Center
            </button>
          </div>
        </div>

        <div className="p-6 space-y-5 text-sm">
          {tab === 'profile' ? (
            <>
              <div className="flex items-center gap-4 p-4 rounded-lg bg-[#F4F6F8]">
                <div className="w-12 h-12 rounded-lg bg-[#102A43] text-white font-bold flex items-center justify-center text-base shrink-0">
                  AC
                </div>
                <div>
                  <p className="font-semibold text-[#102A43]">Tim Kurasi Showcase AI Center</p>
                  <p className="text-xs text-[#7B8794]">Akses Publik · Katalog Riset & Inovasi Resmi</p>
                </div>
              </div>
              <dl className="divide-y divide-[#F4F6F8]">
                <div className="py-2.5 flex justify-between gap-4">
                  <dt className="text-[#7B8794]">Peran Portal</dt>
                  <dd className="font-medium text-[#202A35]">Digital Product Showcase</dd>
                </div>
                <div className="py-2.5 flex justify-between gap-4">
                  <dt className="text-[#7B8794]">Divisi Pengelola</dt>
                  <dd className="font-medium text-[#202A35]">Direktorat Riset & Hilirisasi</dd>
                </div>
                <div className="py-2.5 flex justify-between gap-4">
                  <dt className="text-[#7B8794]">Kontak Kurator</dt>
                  <dd className="font-medium text-[#202A35]">showcase@aicenter.ac.id</dd>
                </div>
              </dl>
            </>
          ) : (
            <>
              <p className="text-[#202A35] leading-relaxed">
                <strong>AI Center</strong> adalah pusat riset terpadu di bawah naungan Universitas Teknologi Nusantara yang berfokus pada pengembangan solusi kecerdasan buatan, machine learning, AIoT, dan sistem robotika terapan.
              </p>
              <dl className="divide-y divide-[#F4F6F8]">
                <div className="py-2.5 flex justify-between gap-4">
                  <dt className="text-[#7B8794]">Institusi Induk</dt>
                  <dd className="font-medium text-[#202A35] text-right">Universitas Teknologi Nusantara</dd>
                </div>
                <div className="py-2.5 flex justify-between gap-4">
                  <dt className="text-[#7B8794]">Klaster Laboratorium</dt>
                  <dd className="font-medium text-[#202A35] text-right">4 Laboratorium Terpadu</dd>
                </div>
                <div className="py-2.5 flex justify-between gap-4">
                  <dt className="text-[#7B8794]">Lokasi</dt>
                  <dd className="font-medium text-[#202A35] text-right">Gedung Riset & Inovasi Lt. 3</dd>
                </div>
              </dl>
            </>
          )}
        </div>

        <div className="px-6 py-3.5 bg-[#F4F6F8] border-t border-[#E2E8F0] flex justify-end">
          <button
            type="button"
            onClick={onClose}
            className="px-4 py-2 rounded-lg bg-[#102A43] text-white text-xs font-semibold hover:bg-[#2878D0] transition-colors cursor-pointer"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  );
};

interface SettingsModalProps {
  tab: 'display' | 'schema' | null;
  onChangeTab: (tab: 'display' | 'schema') => void;
  onClose: () => void;
  showProductId: boolean;
  onToggleProductId: () => void;
  compactCards: boolean;
  onToggleCompactCards: () => void;
}

export const SettingsModal: React.FC<SettingsModalProps> = ({
  tab,
  onChangeTab,
  onClose,
  showProductId,
  onToggleProductId,
  compactCards,
  onToggleCompactCards,
}) => {
  if (!tab) return null;

  return (
    <div
      className="fixed inset-0 z-50 bg-[#102A43]/60 backdrop-blur-xs flex items-center justify-center p-4"
      role="dialog"
      aria-modal="true"
      onClick={onClose}
    >
      <div
        className="w-full max-w-xl bg-white rounded-xl border border-[#E2E8F0] shadow-xl overflow-hidden"
        onClick={(e) => e.stopPropagation()}
      >
        <div className="flex items-center justify-between px-6 py-4 border-b border-[#E2E8F0]">
          <div className="flex items-center gap-2.5">
            {tab === 'display' ? (
              <SlidersHorizontal className="w-5 h-5 text-[#2878D0]" />
            ) : (
              <Database className="w-5 h-5 text-[#2878D0]" />
            )}
            <h2 className="text-base font-bold text-[#102A43]">Pengaturan</h2>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Tutup modal"
            className="p-1.5 rounded-lg text-[#7B8794] hover:text-[#102A43] hover:bg-[#F4F6F8] cursor-pointer"
          >
            <X className="w-4 h-4" />
          </button>
        </div>

        {/* Tab Switcher */}
        <div className="px-6 pt-4">
          <div className="inline-flex p-1 rounded-lg bg-[#F4F6F8] border border-[#E2E8F0]">
            <button
              type="button"
              onClick={() => onChangeTab('display')}
              className={`px-3 py-1.5 rounded-md text-xs font-semibold transition-colors cursor-pointer ${
                tab === 'display'
                  ? 'bg-white text-[#102A43] shadow-xs'
                  : 'text-[#7B8794] hover:text-[#102A43]'
              }`}
            >
              Preferensi Tampilan
            </button>
            <button
              type="button"
              onClick={() => onChangeTab('schema')}
              className={`px-3 py-1.5 rounded-md text-xs font-semibold transition-colors cursor-pointer ${
                tab === 'schema'
                  ? 'bg-white text-[#102A43] shadow-xs'
                  : 'text-[#7B8794] hover:text-[#102A43]'
              }`}
            >
              Struktur Data & Skema
            </button>
          </div>
        </div>

        <div className="p-6 space-y-5 text-sm">
          {tab === 'display' ? (
            <div className="space-y-4">
              <div className="flex items-center justify-between gap-4 p-4 rounded-lg border border-[#E2E8F0]">
                <div>
                  <p className="font-semibold text-[#102A43]">Tampilkan Kode ID Produk</p>
                  <p className="text-xs text-[#7B8794] mt-0.5">
                    Menampilkan nomor registrasi seperti AIC-2025-001 pada kartu katalog.
                  </p>
                </div>
                <button
                  type="button"
                  onClick={onToggleProductId}
                  className={`px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer flex items-center gap-1.5 ${
                    showProductId
                      ? 'bg-[#2878D0] text-white border-[#2878D0]'
                      : 'bg-[#F4F6F8] text-[#202A35] border-[#E2E8F0]'
                  }`}
                >
                  {showProductId && <Check className="w-3.5 h-3.5" />}
                  <span>{showProductId ? 'Aktif' : 'Nonaktif'}</span>
                </button>
              </div>

              <div className="flex items-center justify-between gap-4 p-4 rounded-lg border border-[#E2E8F0]">
                <div>
                  <p className="font-semibold text-[#102A43]">Mode Kartu Ringkas</p>
                  <p className="text-xs text-[#7B8794] mt-0.5">
                    Menyembunyikan ringkasan deskripsi di grid kartu agar katalog lebih padat.
                  </p>
                </div>
                <button
                  type="button"
                  onClick={onToggleCompactCards}
                  className={`px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer flex items-center gap-1.5 ${
                    compactCards
                      ? 'bg-[#2878D0] text-white border-[#2878D0]'
                      : 'bg-[#F4F6F8] text-[#202A35] border-[#E2E8F0]'
                  }`}
                >
                  {compactCards && <Check className="w-3.5 h-3.5" />}
                  <span>{compactCards ? 'Ringkas' : 'Standar'}</span>
                </button>
              </div>

              <div className="pt-2">
                <p className="text-xs font-semibold text-[#102A43] mb-2.5">
                  Referensi Status Pengembangan
                </p>
                <div className="grid grid-cols-2 gap-2 text-xs">
                  {Object.values(DEVELOPMENT_STATUS_META).map((item) => (
                    <div key={item.label} className="flex items-center gap-2 text-[#202A35]">
                      <span className={`w-2.5 h-2.5 rounded-sm ${item.dotClass}`} />
                      <span>{item.labelId}</span>
                    </div>
                  ))}
                </div>
              </div>
            </div>
          ) : (
            <div className="space-y-4">
              <p className="text-[#202A35] leading-relaxed">
                Seluruh entitas produk pada showcase ini distrukturkan mengikuti skema relasional tabel{' '}
                <code className="font-mono-tabular text-xs bg-[#F4F6F8] px-1.5 py-0.5 rounded">products</code>{' '}
                dengan rute standar <code className="font-mono-tabular text-xs bg-[#F4F6F8] px-1.5 py-0.5 rounded">/</code>,{' '}
                <code className="font-mono-tabular text-xs bg-[#F4F6F8] px-1.5 py-0.5 rounded">/produk</code>, dan{' '}
                <code className="font-mono-tabular text-xs bg-[#F4F6F8] px-1.5 py-0.5 rounded">/produk/&#123;slug&#125;</code>.
              </p>
              <div className="p-4 rounded-lg bg-[#F4F6F8] border border-[#E2E8F0] font-mono-tabular text-xs text-[#102A43] space-y-1 max-h-56 overflow-y-auto">
                <div>id · product_id · name · slug · category</div>
                <div>short_description · description · main_function · working_principle</div>
                <div>image · video_url · development_team · responsible_team · affiliation</div>
                <div>development_start_date · development_end_date · engineer</div>
                <div>haki_status · haki_number · haki_type · haki_holder · haki_date</div>
                <div>development_status · funding_source · asset_ownership · asset_owner</div>
                <div>is_featured · published_at · created_at · updated_at</div>
              </div>
            </div>
          )}
        </div>

        <div className="px-6 py-3.5 bg-[#F4F6F8] border-t border-[#E2E8F0] flex justify-end">
          <button
            type="button"
            onClick={onClose}
            className="px-4 py-2 rounded-lg bg-[#102A43] text-white text-xs font-semibold hover:bg-[#2878D0] transition-colors cursor-pointer"
          >
            Selesai
          </button>
        </div>
      </div>
    </div>
  );
};
