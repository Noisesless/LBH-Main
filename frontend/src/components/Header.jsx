import React from 'react';

const Header = ({ onLoginClick }) => {
  return (
    <header className="bg-slate-950/90 backdrop-blur-md fixed w-full top-0 z-50 border-b border-amber-600/20 shadow-xl transition-all duration-300">
      <div className="max-w-7xl mx-auto px-4 md:px-8 h-16 md:h-20 flex justify-between items-center">
        <div className="flex items-center gap-3">
          <img src="/logo lbh.jpeg" alt="Logo LBH Punggawa Keadilan" width="48" height="48" className="h-10 w-10 md:h-12 md:w-12 rounded-full object-cover" />
          <div>
            <p className="text-sm md:text-lg font-bold text-amber-400 tracking-tight leading-tight">PUNGGAWA KEADILAN</p>
            <p className="text-[9px] md:text-[10px] text-amber-500/80 tracking-widest uppercase font-semibold">Pro Justitia</p>
          </div>
        </div>
        <nav className="hidden md:flex items-center gap-7 font-medium text-slate-300 text-sm">
          <a href="#home" className="hover:text-amber-400 transition-colors">Beranda</a>
          <a href="#layanan" className="hover:text-amber-400 transition-colors">Layanan</a>
          <a href="#tim" className="hover:text-amber-400 transition-colors">Tim Kami</a>
          <a href="#legalitas" className="hover:text-amber-400 transition-colors">Legalitas</a>
          <a href="#artikel" className="hover:text-amber-400 transition-colors">Artikel</a>
          <a href="#galeri" className="hover:text-amber-400 transition-colors">Galeri</a>
        </nav>
        <button
          onClick={onLoginClick}
          className="relative group overflow-hidden bg-gradient-to-r from-amber-600 to-amber-500 hover:from-amber-500 hover:to-amber-400 text-slate-950 font-bold px-4 py-2 md:px-5 md:py-2.5 rounded-lg text-xs md:text-sm shadow-lg shadow-amber-900/30 hover:shadow-amber-500/30 transition-all duration-200"
        >
          Masuk Portal
        </button>
      </div>
    </header>
  );
};

export default Header;
