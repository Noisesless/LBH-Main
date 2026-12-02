import React, { useEffect, useState } from 'react';
import { CalendarBlank, Newspaper, ArrowRight, X } from '@phosphor-icons/react';
import { apiRequest, resolveMediaUrl } from '../lib/api';

const Artikel = () => {
  const [articles, setArticles] = useState([]);
  const [activeArticle, setActiveArticle] = useState(null);

  useEffect(() => {
    apiRequest('/api/public/articles', { skipAuth: true })
      .then(d => setArticles(d?.articles || []))
      .catch(() => setArticles([]));
  }, []);

  return (
    <section id="artikel" className="py-24 px-4 md:px-8 bg-slate-50">
      <div className="max-w-7xl mx-auto">
        <div className="text-center mb-16">
          <div className="inline-block px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-700 text-xs font-bold tracking-[0.25em] uppercase mb-3">
            Berita & Wawasan
          </div>
          <h2 className="text-3xl md:text-5xl font-extrabold text-slate-900 font-serif tracking-tight">Artikel Hukum</h2>
          <div className="w-16 h-1 bg-gradient-to-r from-amber-600 to-amber-400 mx-auto mt-4 rounded-full"></div>
        </div>
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
          {articles.length > 0 ? (
            articles.map(art => (
              <div
                key={art.id}
                onClick={() => setActiveArticle(art)}
                className="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/80 flex flex-col text-left group hover:-translate-y-1 hover:border-amber-500/30 cursor-pointer"
              >
                <div className="h-52 bg-slate-950 overflow-hidden relative">
                  <img
                    src={art.image ? resolveMediaUrl(art.image) : '/artikel/artikel-pidana.jpg'}
                    width="400"
                    height="208"
                    loading="lazy"
                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    alt={art.title}
                  />
                  <div className="absolute top-3 left-3">
                    <span className="bg-slate-950/80 backdrop-blur-sm text-amber-400 text-[10px] font-bold px-3 py-1 rounded-full tracking-wider uppercase border border-amber-500/30">
                      {art.category}
                    </span>
                  </div>
                </div>
                <div className="p-6 flex-1 flex flex-col justify-between">
                  <div>
                    <h3 className="text-lg font-bold mb-2.5 text-slate-900 leading-snug group-hover:text-amber-700 transition-colors font-serif">
                      {art.title}
                    </h3>
                    <p className="text-slate-600 text-sm leading-relaxed line-clamp-3">
                      {art.content}
                    </p>
                  </div>
                  <div className="mt-5 pt-4 border-t border-slate-100 flex justify-between items-center text-xs">
                    <span className="text-slate-400 font-medium flex items-center gap-1.5">
                      <CalendarBlank size={16} weight="regular" /> {art.created_at}
                    </span>
                    <span className="text-amber-600 font-bold hover:underline flex items-center gap-1 group/btn">
                      <span>Baca</span>
                      <ArrowRight size={14} weight="bold" className="group-hover/btn:translate-x-0.5 transition-transform" />
                    </span>
                  </div>
                </div>
              </div>
            ))
          ) : (
            <div className="col-span-3 text-center py-16 text-slate-400">
              <Newspaper size={44} weight="duotone" className="mx-auto mb-3 text-slate-400" />
              Artikel akan segera hadir.
            </div>
          )}
        </div>
      </div>

      {activeArticle && (
        <div className="fixed inset-0 z-[120] bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4" onClick={() => setActiveArticle(null)}>
          <div className="bg-white w-full max-w-2xl rounded-2xl overflow-hidden shadow-2xl max-h-[90vh] flex flex-col" onClick={e => e.stopPropagation()}>
            <div className="relative h-56 bg-slate-900 shrink-0">
              <img
                src={activeArticle.image ? resolveMediaUrl(activeArticle.image) : '/artikel/artikel-pidana.jpg'}
                alt={activeArticle.title}
                className="w-full h-full object-cover"
              />
              <button
                onClick={() => setActiveArticle(null)}
                className="absolute top-4 right-4 bg-slate-950/80 text-white w-9 h-9 rounded-full flex items-center justify-center hover:bg-slate-900 transition"
                aria-label="Tutup Artikel"
              >
                <X size={18} weight="bold" />
              </button>
              <span className="absolute bottom-4 left-6 bg-slate-950/85 text-amber-400 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider border border-amber-500/30">
                {activeArticle.category}
              </span>
            </div>
            <div className="p-6 md:p-8 overflow-y-auto">
              <h3 className="text-2xl font-bold text-slate-900 font-serif mb-2">{activeArticle.title}</h3>
              <p className="text-xs text-slate-400 mb-5 flex items-center gap-1.5">
                <CalendarBlank size={14} weight="regular" /> {activeArticle.created_at}
              </p>
              <p className="text-slate-700 text-sm md:text-base leading-relaxed whitespace-pre-line">
                {activeArticle.content}
              </p>
            </div>
          </div>
        </div>
      )}
    </section>
  );
};

export default Artikel;
