import React, { useEffect, useState } from 'react';
import Header from './components/Header';
import Hero from './components/Hero';
import Services from './components/Services';
import Team from './components/Team';
import Legalitas from './components/Legalitas';
import Artikel from './components/Artikel';
import Galeri from './components/Galeri';
import { VisiMisi, KontakCTA, Footer } from './components/Sections';
import LoginModal from './components/LoginModal';
import Dashboard from './components/Dashboard';
import { House, Scales, Users, ShieldCheck, Newspaper, Image as ImageIcon, MapPin, Phone } from '@phosphor-icons/react';
import { apiRequest, clearAuthSession, getToken } from './lib/api';

const BottomNavItem = ({ href, label, icon, active }) => (
  <a
    href={href}
    className={`flex-1 flex flex-col items-center justify-center gap-0.5 py-2 px-1 transition-all duration-150 ${
      active ? 'text-amber-400' : 'text-slate-400 hover:text-amber-300'
    }`}
  >
    {icon}
    <span className="text-[10px] font-semibold tracking-wide leading-tight">{label}</span>
  </a>
);

const BottomNav = () => {
  return (
    <nav className="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-slate-950/98 backdrop-blur-md border-t border-amber-600/20 shadow-[0_-4px_20px_rgba(0,0,0,0.5)]">
      <div className="flex items-stretch justify-between px-1 pb-[calc(env(safe-area-inset-bottom,0px)+2px)] pt-1">
        <BottomNavItem href="#home" label="Beranda" icon={<House size={22} weight="regular" />} />
        <BottomNavItem href="#layanan" label="Layanan" icon={<Scales size={22} weight="regular" />} />
        <BottomNavItem href="#tim" label="Tim" icon={<Users size={22} weight="regular" />} />
        <BottomNavItem href="#legalitas" label="Legal" icon={<ShieldCheck size={22} weight="regular" />} />
        <BottomNavItem href="#artikel" label="Artikel" icon={<Newspaper size={22} weight="regular" />} />
        <BottomNavItem href="#galeri" label="Galeri" icon={<ImageIcon size={22} weight="regular" />} />
      </div>
    </nav>
  );
};

function App() {
  const [showLogin, setShowLogin] = useState(false);
  const [currentUser, setCurrentUser] = useState(() => {
    try {
      const token = getToken();
      const raw = localStorage.getItem('lbh_user');
      return token && raw ? JSON.parse(raw) : null;
    } catch {
      return null;
    }
  });

  useEffect(() => {
    const token = getToken();
    if (!token) {
      return;
    }

    apiRequest('/api/me')
      .then(res => {
        if (res?.user) {
          setCurrentUser(res.user);
          localStorage.setItem('lbh_user', JSON.stringify(res.user));
        }
      })
      .catch(() => {
        clearAuthSession();
        setCurrentUser(null);
      });
  }, []);

  const handleLoginSuccess = (user) => {
    setCurrentUser(user);
  };

  const handleLogout = async () => {
    try {
      if (getToken()) {
        await apiRequest('/api/logout', { method: 'POST' });
      }
    } catch {
      // ignore logout error on expired token
    } finally {
      clearAuthSession();
      setCurrentUser(null);
    }
  };

  if (currentUser) {
    return <Dashboard user={currentUser} onLogout={handleLogout} />;
  }

  return (
    <div className="min-h-screen bg-white flex flex-col font-sans pt-16 md:pt-20 pb-24 md:pb-0">
      <Header onLoginClick={() => setShowLogin(true)} />
      <Hero />

      <section className="bg-slate-900 py-6 md:py-10 border-y border-amber-600/20">
        <div className="max-w-7xl mx-auto px-3 md:px-6 grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 text-center">
          <div className="p-2 md:p-4">
            <div className="flex items-center justify-center gap-2 text-2xl md:text-3xl font-bold text-amber-400 mb-0.5 md:mb-1">
              <MapPin size={24} weight="duotone" className="text-amber-400" />
              <span>2</span>
            </div>
            <div className="text-gray-400 text-[10px] md:text-xs uppercase tracking-wider font-medium">Kantor Wilayah</div>
            <div className="text-gray-500 text-[10px] md:text-[11px] mt-0.5 md:mt-1">Purbalingga & Lampung</div>
          </div>
          <div className="p-2 md:p-4">
            <div className="flex items-center justify-center gap-2 text-2xl md:text-3xl font-bold text-amber-400 mb-0.5 md:mb-1">
              <Users size={24} weight="duotone" className="text-amber-400" />
              <span>10+</span>
            </div>
            <div className="text-gray-400 text-[10px] md:text-xs uppercase tracking-wider font-medium">Tenaga Hukum</div>
            <div className="text-gray-500 text-[10px] md:text-[11px] mt-0.5 md:mt-1">Profesional & Berdedikasi</div>
          </div>
          <div className="p-2 md:p-4">
            <div className="flex items-center justify-center gap-2 text-2xl md:text-3xl font-bold text-amber-400 mb-0.5 md:mb-1">
              <Scales size={24} weight="duotone" className="text-amber-400" />
              <span>9</span>
            </div>
            <div className="text-gray-400 text-[10px] md:text-xs uppercase tracking-wider font-medium">Layanan Hukum</div>
            <div className="text-gray-500 text-[10px] md:text-[11px] mt-0.5 md:mt-1">Pidana, Perdata & Lainnya</div>
          </div>
          <div className="p-2 md:p-4">
            <div className="flex items-center justify-center gap-2 text-2xl md:text-3xl font-bold text-amber-400 mb-0.5 md:mb-1">
              <Phone size={24} weight="duotone" className="text-amber-400" />
              <span>24/7</span>
            </div>
            <div className="text-gray-400 text-[10px] md:text-xs uppercase tracking-wider font-medium">Konsultasi</div>
            <div className="text-gray-500 text-[10px] md:text-[11px] mt-0.5 md:mt-1">Siap Melayani Anda</div>
          </div>
        </div>
      </section>

      <Services />
      <Team />
      <Legalitas />
      <Artikel />
      <Galeri />
      <VisiMisi />
      <KontakCTA />
      <Footer />

      <BottomNav />
      <LoginModal show={showLogin} onClose={() => setShowLogin(false)} onLoginSuccess={handleLoginSuccess} />
    </div>
  );
}

export default App;
