import { useEffect, useState, useCallback } from 'react';
import { PRODUCTS_DATA } from './data/products';
import { AppRoute } from './types/product';
import { Sidebar } from './components/Sidebar';
import { Footer } from './components/Footer';
import { HomePage } from './pages/HomePage';
import { CatalogPage } from './pages/CatalogPage';
import { ProductDetailPage } from './pages/ProductDetailPage';
import { AccountModal, SettingsModal } from './components/AccountSettingsModals';

function parseRouteFromPath(pathname: string): AppRoute {
  const clean = pathname.replace(/\/+$/, '') || '/';
  if (clean === '/' || clean === '') {
    return { page: 'home' };
  }
  if (clean === '/produk') {
    return { page: 'catalog' };
  }
  if (clean.startsWith('/produk/')) {
    const slug = decodeURIComponent(clean.replace('/produk/', ''));
    return { page: 'detail', slug };
  }
  return { page: 'home' };
}

export default function App() {
  const [route, setRoute] = useState<AppRoute>(() =>
    parseRouteFromPath(window.location.pathname)
  );
  const [accountModalTab, setAccountModalTab] = useState<'profile' | 'institution' | null>(null);
  const [settingsModalTab, setSettingsModalTab] = useState<'display' | 'schema' | null>(null);

  // User-configurable display preferences from Settings
  const [showProductId, setShowProductId] = useState(true);
  const [compactCards, setCompactCards] = useState(false);

  const navigate = useCallback((path: string) => {
    const targetPath = path || '/';
    if (window.location.pathname !== targetPath) {
      window.history.pushState({}, '', targetPath);
    }
    setRoute(parseRouteFromPath(targetPath));
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }, []);

  useEffect(() => {
    const onPopState = () => {
      setRoute(parseRouteFromPath(window.location.pathname));
    };
    window.addEventListener('popstate', onPopState);
    return () => window.removeEventListener('popstate', onPopState);
  }, []);

  // Keep page <title> synchronized with current route
  useEffect(() => {
    if (route.page === 'home') {
      document.title = 'AI CENTER — Product Showcase';
    } else if (route.page === 'catalog') {
      document.title = 'Produk — AI CENTER';
    } else if (route.page === 'detail') {
      const prod = PRODUCTS_DATA.find((p) => p.slug === route.slug);
      document.title = prod ? `${prod.name} — AI CENTER` : 'Detail Produk — AI CENTER';
    }
  }, [route]);

  const activeProduct =
    route.page === 'detail'
      ? PRODUCTS_DATA.find((p) => p.slug === route.slug)
      : undefined;

  return (
    <div className="min-h-screen flex flex-col lg:flex-row bg-white text-[#202A35]">
      <Sidebar
        route={route}
        onNavigate={navigate}
        onOpenAccount={() => setAccountModalTab('profile')}
        onOpenSettings={() => setSettingsModalTab('display')}
        activeAccountOpen={accountModalTab !== null}
        activeSettingsOpen={settingsModalTab !== null}
      />

      <div className="flex-1 min-w-0 flex flex-col">
        <div className="flex-1">
          {route.page === 'home' && (
            <HomePage
              onSelectProduct={(slug) => navigate(`/produk/${slug}`)}
              onNavigateCatalog={() => navigate('/produk')}
              showProductId={showProductId}
              compactCards={compactCards}
            />
          )}

          {route.page === 'catalog' && (
            <CatalogPage
              onSelectProduct={(slug) => navigate(`/produk/${slug}`)}
              showProductId={showProductId}
              compactCards={compactCards}
            />
          )}

          {route.page === 'detail' && (
            <ProductDetailPage
              key={route.slug}
              product={activeProduct}
              onNavigateHome={() => navigate('/')}
              onNavigateCatalog={() => navigate('/produk')}
            />
          )}
        </div>

        <Footer onNavigate={navigate} />
      </div>

      <AccountModal
        tab={accountModalTab}
        onChangeTab={setAccountModalTab}
        onClose={() => setAccountModalTab(null)}
      />

      <SettingsModal
        tab={settingsModalTab}
        onChangeTab={setSettingsModalTab}
        onClose={() => setSettingsModalTab(null)}
        showProductId={showProductId}
        onToggleProductId={() => setShowProductId((v) => !v)}
        compactCards={compactCards}
        onToggleCompactCards={() => setCompactCards((v) => !v)}
      />
    </div>
  );
}
