import React, { useCallback, useEffect, useState } from 'react';
import { User, Lock, WarningCircle, X, SpinnerGap, Eye, EyeSlash, ArrowsClockwise, ShieldCheck } from '@phosphor-icons/react';
import { apiRequest, setAuthSession } from '../lib/api';

const LoginModalForm = ({ onClose, onLoginSuccess }) => {
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [captcha, setCaptcha] = useState({ id: '', image: '' });
  const [captchaCode, setCaptchaCode] = useState('');
  const [captchaLoading, setCaptchaLoading] = useState(false);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);

  const loadCaptcha = useCallback(async () => {
    setCaptchaLoading(true);
    try {
      const res = await apiRequest('/api/captcha', { skipAuth: true });
      if (res?.captcha_id && res?.image) {
        setCaptcha({ id: res.captcha_id, image: res.image });
      }
    } catch {
      setError('Gagal memuat kode verifikasi.');
    } finally {
      setCaptchaLoading(false);
    }
  }, []);

  useEffect(() => {
    let active = true;
    apiRequest('/api/captcha', { skipAuth: true })
      .then(res => {
        if (active && res?.captcha_id && res?.image) {
          setCaptcha({ id: res.captcha_id, image: res.image });
        }
      })
      .catch(() => {
        if (active) setError('Gagal memuat kode verifikasi.');
      });
    return () => {
      active = false;
    };
  }, []);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    try {
      const data = await apiRequest('/api/login', {
        method: 'POST',
        body: {
          username,
          password,
          captcha_id: captcha.id,
          captcha_code: captchaCode.trim(),
        },
        skipAuth: true,
      });

      if (data?.token && data?.user) {
        setAuthSession(data.token, data.user);
        if (onLoginSuccess) onLoginSuccess(data.user);
        onClose();
      } else {
        setError('Respons login tidak valid.');
        loadCaptcha();
      }
    } catch (err) {
      setError(err.message || 'Gagal terhubung ke server.');
      setCaptchaCode('');
      loadCaptcha();
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="fixed inset-0 z-[100] bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
      <div className="bg-white w-full max-w-md p-7 md:p-8 rounded-3xl shadow-2xl relative border border-slate-100 max-h-[92vh] overflow-y-auto">
        <button onClick={onClose} className="absolute top-5 right-5 text-slate-400 hover:text-slate-600 text-lg w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center transition" aria-label="Tutup">
          <X size={18} weight="bold" />
        </button>
        <div className="text-center mb-7 mt-1">
          <div className="mb-4 flex justify-center">
            <img src="/logo lbh.jpeg" alt="Logo LBH PK" width="80" height="80" className="h-20 w-20 rounded-full object-cover" />
          </div>
          <h2 className="text-2xl font-bold text-slate-900 font-serif">PUNGGAWA KEADILAN</h2>
          <p className="text-[10px] text-amber-600 font-bold tracking-[0.2em] uppercase mt-1">Pro Justitia</p>
          <p className="text-slate-500 text-xs mt-2">Portal Sistem Manajemen Kantor Hukum</p>
        </div>

        <form onSubmit={handleSubmit}>
          <div className="mb-4">
            <label className="block text-sm font-medium text-slate-700 mb-1.5">Username</label>
            <div className="relative">
              <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                <User size={18} weight="regular" />
              </span>
              <input
                type="text"
                value={username}
                onChange={e => setUsername(e.target.value)}
                className="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm transition"
                placeholder="Username"
                autoComplete="username"
                required
              />
            </div>
          </div>

          <div className="mb-4">
            <label className="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
            <div className="relative">
              <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                <Lock size={18} weight="regular" />
              </span>
              <input
                type={showPassword ? 'text' : 'password'}
                value={password}
                onChange={e => setPassword(e.target.value)}
                className="w-full pl-10 pr-11 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm transition"
                placeholder="Password"
                autoComplete="current-password"
                required
              />
              <button
                type="button"
                onClick={() => setShowPassword(v => !v)}
                className="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition"
                aria-label={showPassword ? 'Sembunyikan password' : 'Tampilkan password'}
                title={showPassword ? 'Sembunyikan password' : 'Tampilkan password'}
              >
                {showPassword ? <EyeSlash size={18} weight="regular" /> : <Eye size={18} weight="regular" />}
              </button>
            </div>
          </div>

          <div className="mb-5">
            <label className="block text-sm font-medium text-slate-700 mb-1.5">Kode Verifikasi</label>
            <div className="flex items-center gap-2 mb-2.5">
              <div className="flex-1 h-[52px] bg-slate-950 rounded-xl overflow-hidden flex items-center justify-center border border-slate-200 select-none">
                {captcha.image ? (
                  <img
                    src={captcha.image}
                    alt="Kode Verifikasi"
                    className="h-full w-full object-contain pointer-events-none select-none"
                    draggable={false}
                  />
                ) : (
                  <span className="text-xs text-slate-400">Memuat kode...</span>
                )}
              </div>
              <button
                type="button"
                onClick={loadCaptcha}
                disabled={captchaLoading}
                className="h-[52px] w-12 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 hover:text-slate-900 flex items-center justify-center transition disabled:opacity-50 shrink-0"
                title="Muat ulang kode verifikasi"
                aria-label="Muat ulang kode verifikasi"
              >
                <ArrowsClockwise size={18} weight="bold" className={captchaLoading ? 'animate-spin' : ''} />
              </button>
            </div>
            <div className="relative">
              <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                <ShieldCheck size={18} weight="regular" />
              </span>
              <input
                type="text"
                value={captchaCode}
                onChange={e => setCaptchaCode(e.target.value.toUpperCase())}
                maxLength={6}
                className="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm uppercase tracking-[0.2em] font-mono transition"
                placeholder="Ketik 5 huruf/angka"
                autoComplete="off"
                spellCheck={false}
                required
              />
            </div>
          </div>

          {error && (
            <div className="mb-4 p-3 bg-red-50 text-red-600 text-xs rounded-xl flex items-center gap-2 border border-red-100">
              <WarningCircle size={18} weight="fill" className="shrink-0" />
              <span>{error}</span>
            </div>
          )}

          <button
            type="submit"
            disabled={loading || !captcha.id}
            className="w-full bg-slate-950 text-amber-400 py-3 rounded-xl font-bold text-base shadow-lg shadow-slate-900/30 hover:bg-slate-900 transition disabled:opacity-60 flex items-center justify-center gap-2"
          >
            {loading ? (
              <>
                <SpinnerGap size={20} className="animate-spin" />
                <span>Memproses...</span>
              </>
            ) : (
              'Masuk Sistem'
            )}
          </button>
        </form>
      </div>
    </div>
  );
};

const LoginModal = ({ show, onClose, onLoginSuccess }) => {
  if (!show) return null;
  return <LoginModalForm onClose={onClose} onLoginSuccess={onLoginSuccess} />;
};

export default LoginModal;
