import React, { useEffect, useState } from 'react';
import { X } from '@phosphor-icons/react';
import { apiRequest, resolveMediaUrl } from '../lib/api';

const Galeri = () => {
  const [gallery, setGallery] = useState([]);
  const [selectedImg, setSelectedImg] = useState(null);

  useEffect(() => {
    apiRequest('/api/public/gallery', { skipAuth: true })
      .then(d => setGallery(d?.gallery || []))
      .catch(() => setGallery([]));
  }, []);

  return (
    <section id="galeri" className="py-20 bg-white px-6">
      <div className="max-w-7xl mx-auto">
        <div className="text-center mb-14">
          <p className="text-yellow-600 text-xs font-bold tracking-[0.3em] uppercase mb-2">Dokumentasi</p>
          <h2 className="text-4xl font-bold text-slate-800 font-serif">Galeri Kegiatan</h2>
          <div className="w-20 h-1 bg-yellow-600 mx-auto mt-5"></div>
        </div>
        <div className="grid grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[256px]">
          {gallery.map((g, idx) => (
            <div
              key={g.id}
              onClick={() => setSelectedImg(g)}
              className={`rounded-lg overflow-hidden shadow-md hover:shadow-xl transition cursor-pointer ${g.css_class || ''}`}
            >
              <img
                src={resolveMediaUrl(g.image)}
                width="400"
                height="256"
                loading="lazy"
                className="w-full h-full object-cover hover:scale-105 transition duration-500"
                alt={g.caption || `Dokumentasi kegiatan advokasi LBH Punggawa Keadilan ${idx + 1}`}
              />
            </div>
          ))}
        </div>
      </div>

      {selectedImg && (
        <div className="fixed inset-0 z-[120] bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4" onClick={() => setSelectedImg(null)}>
          <div className="relative max-w-3xl max-h-[90vh] bg-white rounded-2xl overflow-hidden shadow-2xl p-2" onClick={e => e.stopPropagation()}>
            <button onClick={() => setSelectedImg(null)} className="absolute top-4 right-4 bg-slate-900/80 text-white w-9 h-9 rounded-full flex items-center justify-center hover:bg-slate-900 transition" aria-label="Tutup">
              <X size={18} weight="bold" />
            </button>
            <img src={resolveMediaUrl(selectedImg.image)} alt={selectedImg.caption || 'Galeri Kegiatan'} className="w-full h-auto max-h-[82vh] object-contain rounded-xl" />
            {selectedImg.caption && <p className="text-center text-sm text-slate-700 py-2 px-4 font-medium">{selectedImg.caption}</p>}
          </div>
        </div>
      )}
    </section>
  );
};

export default Galeri;
