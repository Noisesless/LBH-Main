import React from 'react';
import { WhatsappLogo, ArrowRight } from '@phosphor-icons/react';

const Hero = () => {
  return (
    <section id="home" className="relative pt-20 flex items-center justify-center min-h-[100dvh] overflow-hidden">
      <div className="absolute inset-0 z-0">
        <img src="/galeri/WhatsApp Image 2026-09-21 at 19.12.05 (2).jpeg" width="1600" height="900" fetchPriority="high" className="w-full h-full object-cover scale-105" alt="Kantor Sekretariat LBH Punggawa Keadilan" />
        <div className="absolute inset-0 bg-gradient-to-b from-slate-950/95 via-slate-900/85 to-slate-950/98"></div>
        <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(217,119,6,0.12),transparent_70%)] pointer-events-none"></div>
      </div>
      <div className="relative z-10 text-center px-4 md:px-6 max-w-4xl mx-auto text-white">
        <div className="mb-6 flex justify-center">
          <img src="/logo lbh.jpeg" alt="Logo LBH Punggawa Keadilan" width="112" height="112" className="h-24 w-24 md:h-28 md:w-28 rounded-full object-cover" />
        </div>
        <div className="inline-block px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-300 text-xs font-bold tracking-[0.25em] uppercase mb-6">
          Lembaga Bantuan Hukum
        </div>
        <h1 className="text-4xl sm:text-6xl md:text-7xl font-extrabold mb-3 font-serif tracking-tight leading-tight text-white">
          PUNGGAWA KEADILAN
        </h1>
        <p className="text-xl md:text-2xl text-amber-400 italic mb-6 font-serif tracking-wide">Pro Justitia</p>
        <p className="text-base md:text-lg text-slate-300 mb-10 max-w-2xl mx-auto leading-relaxed font-light">
          &ldquo;Pembela Rakyat, Penegak Keadilan&rdquo; &mdash; Memberikan layanan bantuan hukum yang independen, profesional, dan terpercaya bagi seluruh lapisan masyarakat.
        </p>
        <div className="flex flex-col sm:flex-row justify-center gap-4">
          <a
            href="https://wa.me/628820003620210"
            target="_blank"
            rel="noreferrer"
            className="flex items-center justify-center gap-2.5 bg-emerald-600 hover:bg-emerald-500 text-white px-7 py-3.5 rounded-xl font-bold shadow-lg shadow-emerald-900/40 hover:shadow-emerald-600/40 transition-all duration-200 text-base group"
          >
            <WhatsappLogo size={22} weight="fill" className="group-hover:scale-110 transition-transform" />
            <span>Konsultasi Gratis</span>
          </a>
          <a
            href="#layanan"
            className="flex items-center justify-center gap-2 bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/40 text-amber-300 px-7 py-3.5 rounded-xl font-bold backdrop-blur-sm transition-all duration-200 text-base group"
          >
            <span>Layanan Kami</span>
            <ArrowRight size={18} weight="bold" className="group-hover:translate-x-1 transition-transform" />
          </a>
        </div>
      </div>
    </section>
  );
};

export default Hero;
