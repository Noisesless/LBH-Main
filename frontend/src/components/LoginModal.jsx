import React, { useState } from 'react';
import { User, Lock, WarningCircle, X, SpinnerGap } from '@phosphor-icons/react';

const LoginModal = ({ show, onClose, onLoginSuccess }) => {
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);

  if (!show) return null;

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    try {
      const res = await fetch('/data.json');
      const data = await res.json();
      const user = (data.users || []).find(u => u.username === username && u.password === password);

      if (user) {
        localStorage.setItem('lbh_user', JSON.stringify(user));
        if (onLoginSuccess) onLoginSuccess(user);
        onClose();
      } else {
        setError('Username atau password salah.');
      }
    } catch {
      setError('Gagal terhubung ke server.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="fixed inset-0 z-[100] bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
      <div className="bg-white w-full max-w-md p-8 rounded-3xl shadow-2xl relative border border-slate-100">
        <button onClick={onClose} className="absolute top-5 right-5 text-slate-400 hover:text-slate-600 text-lg w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center transition">
          <X size={18} weight="bold" />
        </button>
        <div className="text-center mb-8 mt-1">
          <div className="mb-4 flex justify-center">
            <img src="/logo lbh.jpeg" alt="Logo LBH PK" className="h-20 w-20 rounded-full object-cover" />
          </div>
          <h1 className="text-2xl font-bold text-slate-900 font-serif">PUNGGAWA KEADILAN</h1>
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
                required
              />
            </div>
          </div>

          <div className="mb-6">
            <label className="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
            <div className="relative">
              <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                <Lock size={18} weight="regular" />
              </span>
              <input
                type="password"
                value={password}
                onChange={e => setPassword(e.target.value)}
                className="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none text-sm transition"
                placeholder="Password"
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
            disabled={loading}
            className="w-full bg-slate-950 text-amber-400 py-3 rounded-xl font-bold text-base shadow-lg shadow-slate-900/30 hover:bg-slate-900 transition disabled:opacity-60 flex items-center justify-center gap-2"
          >
            {loading ? (
              <>
                <SpinnerGap size={20} className="animate-spin" />
                <span>Memproses...</span>
              </>
            ) : (
              <span>Masuk Portal</span>
            )}
          </button>
        </form>

        <div className="mt-6 text-center text-xs text-gray-400">
          <p>Demo Credentials:</p>
          <p>Admin: admin / admin123</p>
          <p>Lawyer: lawyer1 / password123</p>
          <p>Client: client1 / client123</p>
        </div>
      </div>
    </div>
  );
};

export default LoginModal;
