import React, { useState, useEffect } from 'react';
import { Home, LayoutGrid, User, Settings, Menu, X, PanelLeftClose, PanelLeftOpen } from 'lucide-react';
import { AiCenterLogoMark } from './AiCenterLogo';
import { AppRoute } from '../types/product';

interface SidebarProps {
  route: AppRoute;
  onNavigate: (path: string) => void;
  onOpenAccount: () => void;
  onOpenSettings: () => void;
  activeAccountOpen: boolean;
  activeSettingsOpen: boolean;
}

const SIDEBAR_TEXTURE_STYLE: React.CSSProperties = {
  backgroundColor: '#0C4688',
  backgroundImage:
    'radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px), linear-gradient(180deg, rgba(15, 82, 155, 0.95) 0%, rgba(10, 58, 114, 1) 100%)',
  backgroundSize: '20px 20px, 100% 100%',
};

export const Sidebar: React.FC<SidebarProps> = ({
  route,
  onNavigate,
  onOpenAccount,
  onOpenSettings,
  activeAccountOpen,
  activeSettingsOpen,
}) => {
  const [collapsed, setCollapsed] = useState(false);
  const [mobileDrawerOpen, setMobileDrawerOpen] = useState(false);

  useEffect(() => {
    const handleEsc = (e: KeyboardEvent) => {
      if (e.key === 'Escape') setMobileDrawerOpen(false);
    };
    document.addEventListener('keydown', handleEsc);
    return () => document.removeEventListener('keydown', handleEsc);
  }, []);

  const isHome = route.page === 'home';
  const isProducts = route.page === 'catalog' || route.page === 'detail';

  const handleNav = (path: string) => {
    setMobileDrawerOpen(false);
    onNavigate(path);
  };

  const navItemClass = (active: boolean) =>
    `w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all whitespace-nowrap cursor-pointer ${
      active
        ? 'bg-white text-[#0F529B] shadow-sm ring-1 ring-[#FFCA28]'
        : 'text-blue-100 hover:bg-white/12 hover:text-white'
    }`;

  const renderMenuContent = (isCompact: boolean, isMobile = false) => (
    <div
      style={SIDEBAR_TEXTURE_STYLE}
      className="flex flex-col h-full justify-between text-white"
    >
      <div>
        {/* Brand Header with UCIC AI Center Official Logo */}
        <div
          className={`h-16 px-4 bg-white flex items-center border-b-2 border-[#FFCA28] ${
            isCompact ? 'justify-center px-2' : 'justify-between gap-2'
          }`}
        >
          <a
            href="/"
            onClick={(e) => {
              e.preventDefault();
              handleNav('/');
            }}
            className="flex items-center min-w-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0F529B] rounded"
          >
            {isCompact ? (
              <AiCenterLogoMark variant="icon" className="w-9 h-9" />
            ) : (
              <AiCenterLogoMark variant="full" className="h-9 w-auto max-w-[180px]" />
            )}
          </a>

          {isMobile && (
            <button
              type="button"
              onClick={() => setMobileDrawerOpen(false)}
              aria-label="Tutup menu"
              className="p-2 rounded-lg text-[#0F529B] hover:bg-[#EFF6FF] cursor-pointer"
            >
              <X className="w-5 h-5" />
            </button>
          )}
        </div>

        {/* 4 Core Features: Beranda, Produk, Akun, Pengaturan */}
        <nav aria-label="Navigasi Sidebar" className="p-3 space-y-1.5">
          <a
            href="/"
            onClick={(e) => {
              e.preventDefault();
              handleNav('/');
            }}
            title="Beranda"
            className={`${navItemClass(isHome)} ${isCompact ? 'justify-center px-0' : ''}`}
          >
            <Home className="w-4.5 h-4.5 shrink-0" />
            {!isCompact && <span>Beranda</span>}
          </a>

          <a
            href="/produk"
            onClick={(e) => {
              e.preventDefault();
              handleNav('/produk');
            }}
            title="Produk"
            className={`${navItemClass(isProducts)} ${isCompact ? 'justify-center px-0' : ''}`}
          >
            <LayoutGrid className="w-4.5 h-4.5 shrink-0" />
            {!isCompact && <span>Produk</span>}
          </a>

          <div className="my-3 border-t border-white/10" aria-hidden="true" />

          <button
            type="button"
            onClick={() => {
              setMobileDrawerOpen(false);
              onOpenAccount();
            }}
            title="Akun"
            className={`${navItemClass(activeAccountOpen)} ${isCompact ? 'justify-center px-0' : ''}`}
          >
            <User className="w-4.5 h-4.5 shrink-0" />
            {!isCompact && <span>Akun</span>}
          </button>

          <button
            type="button"
            onClick={() => {
              setMobileDrawerOpen(false);
              onOpenSettings();
            }}
            title="Pengaturan"
            className={`${navItemClass(activeSettingsOpen)} ${isCompact ? 'justify-center px-0' : ''}`}
          >
            <Settings className="w-4.5 h-4.5 shrink-0" />
            {!isCompact && <span>Pengaturan</span>}
          </button>
        </nav>
      </div>

      {/* Desktop Collapse Toggle */}
      {!isMobile && (
        <div className="p-3 border-t border-white/10">
          <button
            type="button"
            onClick={() => setCollapsed((c) => !c)}
            aria-label={collapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'}
            title={collapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'}
            className={`w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-colors cursor-pointer ${
              isCompact ? 'justify-center px-0' : ''
            }`}
          >
            {collapsed ? (
              <PanelLeftOpen className="w-4 h-4 shrink-0" />
            ) : (
              <>
                <PanelLeftClose className="w-4 h-4 shrink-0" />
                <span>Ciutkan Menu</span>
              </>
            )}
          </button>
        </div>
      )}
    </div>
  );

  return (
    <>
      {/* Mobile Compact Header (< lg) */}
      <header className="lg:hidden sticky top-0 z-40 w-full bg-white border-b-2 border-[#FFCA28] h-14 px-4 flex items-center justify-between text-[#0F529B]">
        <a
          href="/"
          onClick={(e) => {
            e.preventDefault();
            handleNav('/');
          }}
          className="flex items-center"
        >
          <AiCenterLogoMark variant="full" className="h-8 w-auto max-w-[165px]" />
        </a>

        <button
          type="button"
          onClick={() => setMobileDrawerOpen(true)}
          aria-label="Buka menu sidebar"
          className="p-2 rounded-lg text-[#0F529B] hover:bg-[#EFF6FF] transition-colors cursor-pointer"
        >
          <Menu className="w-5 h-5" />
        </button>
      </header>

      {/* Mobile Slide-Over Sidebar Drawer */}
      {mobileDrawerOpen && (
        <div
          className="lg:hidden fixed inset-0 z-50 bg-[#0B1E30]/60 backdrop-blur-xs flex"
          onClick={() => setMobileDrawerOpen(false)}
        >
          <aside
            className="w-64 max-w-[80vw] h-full border-r border-white/10 shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            {renderMenuContent(false, true)}
          </aside>
        </div>
      )}

      {/* Desktop Sticky Sidebar (>= lg) */}
      <aside
        className={`hidden lg:block shrink-0 border-r border-[#0A3A72] sticky top-0 h-screen transition-[width] duration-200 ${
          collapsed ? 'w-[72px]' : 'w-60'
        }`}
      >
        {renderMenuContent(collapsed, false)}
      </aside>
    </>
  );
};
