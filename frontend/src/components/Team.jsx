import React, { useEffect, useState } from 'react';
import { Users } from '@phosphor-icons/react';
import { apiRequest, resolveMediaUrl } from '../lib/api';

const Team = () => {
  const [teams, setTeams] = useState([]);

  useEffect(() => {
    apiRequest('/api/public/teams', { skipAuth: true })
      .then(d => setTeams(d?.teams || []))
      .catch(() => setTeams([]));
  }, []);

  return (
    <section id="tim" className="py-24 bg-slate-950 px-0 relative overflow-hidden">
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom,rgba(217,119,6,0.08),transparent_60%)] pointer-events-none"></div>
      <div className="max-w-7xl mx-auto px-6 relative z-10">
        <div className="text-center mb-16">
          <div className="inline-block px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold tracking-[0.25em] uppercase mb-3">
            Struktur Organisasi
          </div>
          <h2 className="text-3xl md:text-5xl font-extrabold text-white font-serif tracking-tight">Tim Kami</h2>
          <div className="w-16 h-1 bg-gradient-to-r from-amber-600 to-amber-400 mx-auto mt-4 rounded-full"></div>
        </div>
      </div>

      {teams.length > 0 ? (
        <div className="marquee-container relative z-10">
          <div className="marquee-content">
            {[...teams, ...teams].map((t, idx) => (
              <div key={`${t.id}-${idx}`} className="team-card text-center group shrink-0">
                <div className="w-28 h-28 md:w-32 md:h-32 mx-auto rounded-full overflow-hidden border-2 border-amber-600/50 shadow-xl mb-4 group-hover:border-amber-400 group-hover:scale-105 transition-all duration-300">
                  <img
                    src={t.image ? resolveMediaUrl(t.image) : `https://ui-avatars.com/api/?name=${encodeURIComponent(t.name)}&background=1e293b&color=eab308&size=128`}
                    width="128"
                    height="128"
                    loading="lazy"
                    className="w-full h-full object-cover object-top"
                    alt={`${t.name} - ${t.position}`}
                  />
                </div>
                <h3 className="text-white font-bold text-sm tracking-wide">{t.name}</h3>
                <p className="text-amber-400 text-xs font-medium mt-1">{t.position}</p>
                {t.region && <p className="text-slate-400 text-[11px] mt-0.5">{t.region}</p>}
              </div>
            ))}
          </div>
        </div>
      ) : (
        <div className="text-center py-12 text-slate-500 relative z-10">
          <Users size={44} weight="duotone" className="mx-auto mb-3 opacity-40 text-amber-500" />
          <p className="text-sm">Data tim sedang dimuat...</p>
        </div>
      )}
    </section>
  );
};

export default Team;
