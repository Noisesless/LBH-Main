import React, { useEffect, useState } from 'react';
import { CalendarBlank, Newspaper, ArrowRight } from '@phosphor-icons/react';

const Artikel = () => {
  const [articles, setArticles] = useState([]);

  useEffect(() => {
    fetch('/data.json')
      .then(r => r.json())
      .then(d => setArticles(d.articles || []))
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
                className="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/80 flex flex-col text-left group hover:-translate-y-1 hover:border-amber-500/30"
              >
                <div className="h-52 bg-slate-100 overflow-hidden relative">
                  <img
                    src={art.image ? '/' + art.image.replace(/^\/+/, '') : '/law2.jpg'}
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
                    <h4 className="text-lg font-bold mb-2.5 text-slate-900 leading-snug group-hover:text-amber-700 transition-colors font-serif">
                      {art.title}
                    </h4>
                    <p className="text-slate-600 text-sm leading-relaxed line-clamp-3">
                      {art.content}
                    </p>
                  </div>
                  <div className="mt-5 pt-4 border-t border-slate-100 flex justify-between items-center text-xs">
                    <span className="text-slate-400 font-medium flex items-center gap-1.5">
                      <CalendarBlank size={16} weight="regular" /> {art.created_at}
                    </span>
                    <span className="text-amber-600 font-bold hover:underline cursor-pointer flex items-center gap-1 group/btn">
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
    </section>
  );
};

export default Artikel;
