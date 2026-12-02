import React, { useState } from 'react';
import { Certificate, SealCheck, Buildings, MagnifyingGlassPlus, X } from '@phosphor-icons/react';

const legalitasCards = [
  { icon: Certificate, title: 'Akta Notaris', line1: 'Notaris Deni Nurhayati, S.H., M.Kn.', line2: 'No. 03 Tanggal 22 Desember 2022' },
  { icon: SealCheck, title: 'SK Menkumham', line1: 'No. AHU-0000128-AH.01.22', line2: 'Tahun 2023' },
  { icon: Buildings, title: 'Legal Standing', line1: 'UU No. 16 Tahun 2011 (Bantuan Hukum)', line2: 'UU No. 18 Tahun 2003 (Advokat)' },
];

const legalImages = [
  '/legalitas/WhatsApp Image 2026-09-21 at 19.11.59 (2).jpeg',
  '/legalitas/WhatsApp Image 2026-09-21 at 19.11.59 (1).jpeg',
  '/legalitas/WhatsApp Image 2026-09-21 at 19.11.59.jpeg',
  '/legalitas/WhatsApp Image 2026-09-21 at 19.12.02.jpeg',
];

const Legalitas = () => {
  const [selectedImg, setSelectedImg] = useState(null);

  return (
    <section id="legalitas" className="py-24 bg-white px-4 md:px-8">
      <div className="max-w-7xl mx-auto">
        <div className="text-center mb-16">
          <div className="inline-block px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-700 text-xs font-bold tracking-[0.25em] uppercase mb-3">
            Terdaftar & Resmi
          </div>
          <h2 className="text-3xl md:text-5xl font-extrabold text-slate-900 font-serif tracking-tight">Legalitas Kami</h2>
          <div className="w-16 h-1 bg-gradient-to-r from-amber-600 to-amber-400 mx-auto mt-4 rounded-full"></div>
        </div>
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 mb-14">
          {legalitasCards.map((c, i) => {
            const Icon = c.icon;
            return (
              <div key={i} className="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 p-8 rounded-2xl text-center shadow-xl border border-amber-600/25 hover:border-amber-500/50 transition-all duration-300">
                <div className="w-16 h-16 bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center rounded-2xl text-3xl mb-5 mx-auto shadow-inner">
                  <Icon size={32} weight="duotone" />
                </div>
                <h3 className="text-xl font-bold text-amber-300 mb-2 font-serif">{c.title}</h3>
                <p className="text-slate-300 text-sm leading-relaxed">{c.line1}</p>
                <p className="text-amber-400/80 text-xs font-medium mt-1">{c.line2}</p>
              </div>
            );
          })}
        </div>
        <div className="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
          {legalImages.map((src, i) => (
            <div
              key={i}
              onClick={() => setSelectedImg(src)}
              className="rounded-xl overflow-hidden shadow-md hover:shadow-2xl border border-slate-200 transition-all duration-300 cursor-pointer group relative"
            >
              <img src={src} width="400" height="208" loading="lazy" className="w-full h-52 object-cover object-top group-hover:scale-105 transition-transform duration-500" alt={`Dokumen Legalitas Resmi LBH Punggawa Keadilan ${i + 1}`} />
              <div className="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/40 transition-colors flex items-center justify-center">
                <span className="opacity-0 group-hover:opacity-100 bg-amber-500 text-slate-950 font-bold text-xs px-3 py-1.5 rounded-lg transition-opacity duration-200 shadow-lg flex items-center gap-1.5">
                  <MagnifyingGlassPlus size={16} weight="bold" /> Perbesar
                </span>
              </div>
            </div>
          ))}
        </div>
      </div>

      {selectedImg && (
        <div className="fixed inset-0 z-[120] bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4" onClick={() => setSelectedImg(null)}>
          <div className="relative max-w-3xl max-h-[90vh] bg-white rounded-2xl overflow-hidden shadow-2xl p-2" onClick={e => e.stopPropagation()}>
            <button onClick={() => setSelectedImg(null)} className="absolute top-4 right-4 bg-slate-900/80 text-white w-9 h-9 rounded-full flex items-center justify-center hover:bg-slate-900 transition">
              <X size={18} weight="bold" />
            </button>
            <img src={selectedImg} alt="Preview Dokumen" className="w-full h-auto max-h-[82vh] object-contain rounded-xl" />
          </div>
        </div>
      )}
    </section>
  );
};

export default Legalitas;
