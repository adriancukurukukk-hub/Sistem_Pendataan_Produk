import React from 'react';
import { Mail, MapPin, Phone } from 'lucide-react';
import { AiCenterLogoMark } from './AiCenterLogo';

interface FooterProps {
  onNavigate: (path: string) => void;
}

export const Footer: React.FC<FooterProps> = ({ onNavigate }) => {
  return (
    <footer className="bg-[#F4F6F8] border-t border-[#E2E8F0] mt-20">
      <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div className="grid grid-cols-1 md:grid-cols-12 gap-10">
          {/* Brand & Short Description */}
          <div className="md:col-span-5 space-y-4">
            <div>
              <AiCenterLogoMark variant="full" className="h-9 w-auto" />
            </div>
            <p className="text-sm text-[#7B8794] leading-relaxed max-w-md">
              Pusat riset, inovasi, dan pengembangan teknologi terapan yang mendokumentasikan seluruh produk kecerdasan buatan, machine learning, AIoT, dan robotika secara terbuka bagi mitra akademik dan industri.
            </p>
            <p className="text-xs font-semibold text-[#0F529B] tracking-wide flex items-center gap-2">
              <span className="inline-block w-2 h-2 rounded-xs bg-[#FFCA28]" aria-hidden="true" />
              <span>Innovation. Intelligence. Technology.</span>
            </p>
          </div>

          {/* Navigasi */}
          <div className="md:col-span-3 space-y-3">
            <h3 className="text-sm font-semibold text-[#102A43]">Navigasi</h3>
            <ul className="space-y-2.5 text-sm">
              <li>
                <a
                  href="/"
                  onClick={(e) => {
                    e.preventDefault();
                    onNavigate('/');
                  }}
                  className="text-[#7B8794] hover:text-[#2878D0] transition-colors"
                >
                  Beranda
                </a>
              </li>
              <li>
                <a
                  href="/produk"
                  onClick={(e) => {
                    e.preventDefault();
                    onNavigate('/produk');
                  }}
                  className="text-[#7B8794] hover:text-[#2878D0] transition-colors"
                >
                  Produk
                </a>
              </li>
            </ul>
          </div>

          {/* Kontak Institusi */}
          <div className="md:col-span-4 space-y-3">
            <h3 className="text-sm font-semibold text-[#102A43]">Informasi Institusi</h3>
            <ul className="space-y-2.5 text-sm text-[#7B8794]">
              <li className="flex items-start gap-2.5">
                <MapPin className="w-4 h-4 text-[#2878D0] shrink-0 mt-0.5" />
                <span>Gedung Riset & Inovasi Lt. 3, Kampus Universitas Teknologi Nusantara</span>
              </li>
              <li className="flex items-center gap-2.5">
                <Mail className="w-4 h-4 text-[#2878D0] shrink-0" />
                <span>showcase@aicenter.ac.id</span>
              </li>
              <li className="flex items-center gap-2.5">
                <Phone className="w-4 h-4 text-[#2878D0] shrink-0" />
                <span className="font-mono-tabular">(021) 555-0194</span>
              </li>
            </ul>
          </div>
        </div>

        <div className="mt-10 pt-6 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#7B8794]">
          <p>© {new Date().getFullYear()} AI Center — Product Showcase. Seluruh hak cipta dilindungi.</p>
          <p>Pusat Riset & Pengembangan Teknologi AI Center</p>
        </div>
      </div>
    </footer>
  );
};
