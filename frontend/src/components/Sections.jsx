import React from 'react';
import { Eye, Target, Phone, WhatsappLogo, Envelope, MapPin, FacebookLogo, InstagramLogo, TiktokLogo } from '@phosphor-icons/react';

const VisiMisi = () => {
  const misi = [
    { no: 1, bold: 'Bantuan Hukum Merata:', text: 'Memberikan layanan bantuan hukum secara cuma-cuma bagi masyarakat kurang mampu, petani, nelayan, dan kelompok rentan.' },
    { no: 2, bold: 'Pengawasan Sosial:', text: 'Melaksanakan fungsi kontrol sosial terhadap penyelenggaraan negara dan pelayanan publik.' },
    { no: 3, bold: 'Pendidikan Hukum Masyarakat:', text: 'Melakukan sosialisasi dan penyuluhan agar masyarakat sadar dan mampu menggunakan hak hukumnya.' },
    { no: 4, bold: 'Penegakan Hukum Berkeadilan:', text: 'Melakukan penelitian, pengkajian, dan advokasi kebijakan guna meluruskan ketimpangan hukum.' },
  ];

  return (
    <section className="py-24 bg-slate-950 px-4 md:px-8 relative overflow-hidden">
      <div className="absolute inset-0 opacity-5">
        <img src="/galeri/WhatsApp Image 2026-09-21 at 19.12.05 (2).jpeg" className="w-full h-full object-cover" alt="" />
      </div>
      <div className="max-w-5xl mx-auto relative z-10">
        <div className="text-center mb-16">
          <div className="inline-block px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold tracking-[0.25em] uppercase mb-3">
            Tujuan Kami
          </div>
          <h2 className="text-3xl md:text-5xl font-extrabold text-white font-serif tracking-tight">Visi & Misi</h2>
          <div className="w-16 h-1 bg-gradient-to-r from-amber-600 to-amber-400 mx-auto mt-4 rounded-full"></div>
        </div>
        <div className="bg-slate-900/80 backdrop-blur-sm border border-amber-700/25 rounded-2xl p-8 md:p-10 mb-8 shadow-xl">
          <h3 className="text-amber-400 font-bold text-xl mb-4 flex items-center gap-2.5 font-serif">
            <Eye size={24} weight="duotone" className="text-amber-400" />
            <span>Visi</span>
          </h3>
          <p className="text-slate-300 leading-relaxed font-light text-base md:text-lg">Menjadi Lembaga Bantuan Hukum yang independen, profesional, dan terpercaya sebagai benteng perlindungan hukum bagi seluruh lapisan masyarakat, guna mewujudkan keadilan sejati, supremasi hukum, dan kesejahteraan bersama di seluruh wilayah Negara Kesatuan Republik Indonesia.</p>
        </div>
        <div className="bg-slate-900/80 backdrop-blur-sm border border-amber-700/25 rounded-2xl p-8 md:p-10 shadow-xl">
          <h3 className="text-amber-400 font-bold text-xl mb-5 flex items-center gap-2.5 font-serif">
            <Target size={24} weight="duotone" className="text-amber-400" />
            <span>Misi</span>
          </h3>
          <div className="space-y-4 text-slate-300 text-sm md:text-base leading-relaxed">
            {misi.map(m => (
              <div key={m.no} className="flex gap-3.5 items-start">
                <span className="bg-gradient-to-br from-amber-500 to-amber-600 text-slate-950 w-6 h-6 flex items-center justify-center rounded-full text-xs font-extrabold shrink-0 mt-0.5 shadow-sm">{m.no}</span>
                <p><strong className="text-amber-300 mr-1.5 font-semibold">{m.bold}</strong>{m.text}</p>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
};

const KontakCTA = () => {
  return (
    <section id="kontak" className="py-24 px-4 md:px-8 bg-gradient-to-r from-amber-600 via-amber-500 to-amber-600 relative overflow-hidden">
      <div className="max-w-4xl mx-auto text-center text-slate-950 relative z-10">
        <h2 className="text-3xl md:text-5xl font-extrabold mb-4 font-serif tracking-tight">Butuh Bantuan Hukum?</h2>
        <p className="text-lg md:text-xl text-slate-900/85 mb-10 leading-relaxed max-w-2xl mx-auto font-medium">Jangan hadapi permasalahan hukum sendirian. Hubungi kami sekarang untuk mendapatkan konsultasi hukum terpercaya.</p>
        <div className="flex flex-col md:flex-row justify-center items-center gap-4">
          <a href="tel:+6208820003620210" className="flex items-center gap-2.5 bg-slate-950 text-amber-400 px-7 py-4 rounded-xl font-bold hover:bg-slate-900 transition-all shadow-xl text-base w-full md:w-auto justify-center group">
            <Phone size={20} weight="fill" className="group-hover:scale-110 transition-transform" />
            <span>0882 003 620 210</span>
          </a>
          <a href="https://wa.me/6208137876191" target="_blank" rel="noreferrer" className="flex items-center gap-2.5 bg-emerald-600 text-white px-7 py-4 rounded-xl font-bold hover:bg-emerald-500 transition-all shadow-xl text-base w-full md:w-auto justify-center group">
            <WhatsappLogo size={22} weight="fill" className="group-hover:scale-110 transition-transform" />
            <span>0813 7876 1915</span>
          </a>
          <a href="mailto:lbhpungawakeadilan.eka@gmail.com" className="flex items-center gap-2.5 bg-white text-slate-950 px-7 py-4 rounded-xl font-bold hover:bg-slate-100 transition-all shadow-xl text-base w-full md:w-auto justify-center group">
            <Envelope size={20} weight="fill" className="group-hover:scale-110 transition-transform" />
            <span>Email Kami</span>
          </a>
        </div>
      </div>
    </section>
  );
};

const Footer = () => {
  return (
    <footer className="bg-slate-950 pt-16 pb-8 px-4 md:px-8 text-slate-400 border-t border-slate-900">
      <div className="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 mb-12">
        <div>
          <div className="flex items-center gap-3 mb-5">
            <img src="/logo lbh.jpeg" alt="Logo LBH Punggawa Keadilan" width="44" height="44" loading="lazy" className="h-11 w-11 rounded-full object-cover" />
            <div>
              <h2 className="text-lg font-bold text-amber-400 font-serif">Punggawa Keadilan</h2>
              <p className="text-[10px] text-amber-500/80 uppercase font-semibold tracking-wider">Pro Justitia</p>
            </div>
          </div>
          <p className="text-sm leading-relaxed mb-5 text-slate-400">Pembela Rakyat, Penegak Keadilan. Mendedikasikan ilmu dan integritas untuk memberikan bantuan hukum berkualitas bagi seluruh lapisan masyarakat.</p>
          <div className="flex gap-3">
            <a href="#kontak" className="w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-400 hover:text-slate-950 hover:bg-amber-500 hover:border-amber-500 transition-all" aria-label="Facebook" title="Facebook">
              <FacebookLogo size={18} weight="fill" />
            </a>
            <a href="#kontak" className="w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-400 hover:text-slate-950 hover:bg-amber-500 hover:border-amber-500 transition-all" aria-label="Instagram" title="Instagram">
              <InstagramLogo size={18} weight="fill" />
            </a>
            <a href="#kontak" className="w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-400 hover:text-slate-950 hover:bg-amber-500 hover:border-amber-500 transition-all" aria-label="TikTok" title="TikTok">
              <TiktokLogo size={18} weight="fill" />
            </a>
          </div>
        </div>
        <div>
          <h3 className="text-amber-400 font-bold mb-5 text-sm uppercase tracking-wider">Sekretariat Pusat</h3>
          <ul className="space-y-3.5 text-sm">
            <li className="flex items-start gap-2.5">
              <MapPin size={18} weight="fill" className="text-amber-500 shrink-0 mt-0.5" />
              <span>Jl. Amarta Raya Blok D4 No. 2<br/>Bojanegara, Padamara<br/>Purbalingga - Jawa Tengah 53372</span>
            </li>
            <li className="flex items-center gap-2.5">
              <Phone size={18} weight="fill" className="text-amber-500 shrink-0" />
              <span>085732101212</span>
            </li>
            <li className="flex items-center gap-2.5">
              <Envelope size={18} weight="fill" className="text-amber-500 shrink-0" />
              <span>lbhpungawakeadilan.eka@gmail.com</span>
            </li>
          </ul>
        </div>
        <div>
          <h3 className="text-amber-400 font-bold mb-5 text-sm uppercase tracking-wider">Kantor Cabang Lampung</h3>
          <ul className="space-y-3 text-sm">
            <li className="flex items-start gap-2.5">
              <MapPin size={18} weight="fill" className="text-amber-500 shrink-0 mt-0.5" />
              <span>Jl. Wan Abdul Rahman Perum Villa Jasmin Blok B No.2 LK.II, RT 005/RW 000<br/>Kel. Sumber Agung, Kec. Kemiling<br/>Kota Bandar Lampung</span>
            </li>
          </ul>
          <h3 className="text-amber-400 font-bold mb-3 mt-6 text-sm uppercase tracking-wider">Korwil II OKU Raya</h3>
          <ul className="text-sm">
            <li className="flex items-start gap-2.5">
              <MapPin size={18} weight="fill" className="text-amber-500 shrink-0 mt-0.5" />
              <span>Jln. Raya Rasuan Ruko Cempaka Indah<br/>Desa Lubuk Harjo, Kab. OKU Timur</span>
            </li>
          </ul>
        </div>
      </div>
      <div className="border-t border-slate-900 pt-6 text-center text-xs text-slate-500">
        <p>&copy; 2026 LBH Punggawa Keadilan - Pro Justitia. Hak Cipta Dilindungi Undang-Undang.</p>
        <p className="text-slate-600 mt-1">Direktur: Ganjar Gesang Nugroho, S.H.</p>
      </div>
    </footer>
  );
};

export { VisiMisi, KontakCTA, Footer };
