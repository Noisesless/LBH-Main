import React from 'react';
import {
  ChatTeardropText,
  Scales,
  FileText,
  Megaphone,
  Handshake,
  Tree,
  GraduationCap,
  ShieldCheck,
  HeartBreak,
} from '@phosphor-icons/react';

const services = [
  { icon: ChatTeardropText, title: 'Konsultasi Hukum Segala Perkara', desc: 'Layanan konsultasi hukum komprehensif untuk semua jenis permasalahan hukum yang Anda hadapi.' },
  { icon: Scales, title: 'Pendampingan & Pembelaan', desc: 'Pendampingan dan pembelaan di semua tingkat pengadilan, mulai dari PN hingga MA.' },
  { icon: FileText, title: 'Penyusunan Dokumen Hukum', desc: 'Surat Kuasa, Perjanjian, Somasi, Akta, dan dokumen hukum lainnya yang Anda butuhkan.' },
  { icon: Megaphone, title: 'Pengaduan & Laporan', desc: 'Pengaduan dan laporan ke Kepolisian, Kejaksaan, dan instansi terkait lainnya.' },
  { icon: Handshake, title: 'Penyelesaian Sengketa', desc: 'Mediasi, Negosiasi, dan Arbitrase sebagai alternatif penyelesaian sengketa di luar pengadilan.' },
  { icon: Tree, title: 'Hukum Agraria & SDA', desc: 'Bantuan hukum bidang agraria, pertanahan, dan sumber daya alam.' },
  { icon: GraduationCap, title: 'Pendidikan & Penyuluhan Hukum', desc: 'Sosialisasi dan penyuluhan hukum ke masyarakat agar sadar, paham, dan mampu menggunakan hak hukumnya.' },
  { icon: ShieldCheck, title: 'Pendampingan Khusus', desc: 'Masyarakat tidak mampu, mantan narapidana, dan kelompok rentan lainnya.' },
  { icon: HeartBreak, title: 'Gugatan Perceraian & Konseling', desc: 'Penanganan kasus perceraian, hak asuh anak, dan konseling keluarga secara profesional.' },
];

const Services = () => {
  return (
    <section id="layanan" className="py-24 bg-slate-50 px-4 md:px-8">
      <div className="max-w-7xl mx-auto">
        <div className="text-center mb-16">
          <div className="inline-block px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-700 text-xs font-bold tracking-[0.25em] uppercase mb-3">
            Pelayanan Hukum
          </div>
          <h2 className="text-3xl md:text-5xl font-extrabold text-slate-900 font-serif tracking-tight">Layanan Kami</h2>
          <div className="w-16 h-1 bg-gradient-to-r from-amber-600 to-amber-400 mx-auto mt-4 rounded-full"></div>
        </div>
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
          {services.map((s, i) => {
            const IconComponent = s.icon;
            return (
              <div
                key={i}
                className="bg-white p-7 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 hover:border-amber-500/40 transition-all duration-300 group flex flex-col justify-between"
              >
                <div>
                  <div className="w-14 h-14 bg-amber-50 text-amber-700 flex items-center justify-center rounded-xl text-2xl mb-5 group-hover:bg-amber-600 group-hover:text-white transition-all duration-300 shadow-sm">
                    <IconComponent size={28} weight="duotone" />
                  </div>
                  <h4 className="text-lg font-bold text-slate-900 mb-2.5 group-hover:text-amber-700 transition-colors">
                    {s.title}
                  </h4>
                  <p className="text-slate-600 text-sm leading-relaxed font-normal">
                    {s.desc}
                  </p>
                </div>
                <div className="mt-5 pt-4 border-t border-slate-100 flex items-center text-amber-600 text-xs font-bold gap-1 group-hover:gap-2 transition-all">
                  <span>Konsultasikan</span>
                  <span>&rarr;</span>
                </div>
              </div>
            );
          })}
        </div>
      </div>
    </section>
  );
};

export default Services;
