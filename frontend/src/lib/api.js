const API_BASE = (import.meta.env.VITE_API_URL || '').replace(/\/+$/, '');

export function getToken() {
  try {
    return localStorage.getItem('lbh_token') || '';
  } catch {
    return '';
  }
}

export function setAuthSession(token, user) {
  localStorage.setItem('lbh_token', token);
  localStorage.setItem('lbh_user', JSON.stringify(user));
}

export function clearAuthSession() {
  localStorage.removeItem('lbh_token');
  localStorage.removeItem('lbh_user');
}

export function resolveMediaUrl(path) {
  if (!path || typeof path !== 'string') return '';
  const trimmed = path.trim();
  if (/^(javascript|vbscript|data):/i.test(trimmed)) {
    return '';
  }
  if (/^https?:\/\//i.test(trimmed) || trimmed.startsWith('blob:')) {
    return trimmed;
  }
  const clean = trimmed.replace(/^\/+/, '');
  return `${API_BASE}/${clean}`;
}

export async function apiRequest(path, options = {}) {
  const { method = 'GET', body, headers = {}, skipAuth = false } = options;
  const isFormData = typeof FormData !== 'undefined' && body instanceof FormData;

  const finalHeaders = {
    Accept: 'application/json',
    ...headers,
  };

  if (!isFormData && body !== undefined && !finalHeaders['Content-Type']) {
    finalHeaders['Content-Type'] = 'application/json';
  }

  if (!skipAuth) {
    const token = getToken();
    if (token) {
      finalHeaders.Authorization = `Bearer ${token}`;
    }
  }

  const response = await fetch(`${API_BASE}${path}`, {
    method,
    headers: finalHeaders,
    body: isFormData ? body : body !== undefined ? JSON.stringify(body) : undefined,
  });

  const text = await response.text();
  let data = null;
  try {
    data = text ? JSON.parse(text) : null;
  } catch {
    data = null;
  }

  if (!response.ok) {
    if (response.status === 401 && !skipAuth) {
      clearAuthSession();
    }
    const validationMsg = data?.errors
      ? Object.values(data.errors).flat().join(' ')
      : null;
    const err = new Error(validationMsg || data?.message || `Permintaan gagal (${response.status}).`);
    err.status = response.status;
    throw err;
  }

  return data;
}

export async function downloadProtectedFile(path, filename = 'dokumen') {
  const token = getToken();
  const response = await fetch(`${API_BASE}${path}`, {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });

  if (!response.ok) {
    let msg = 'Gagal mengunduh berkas.';
    try {
      const errData = await response.json();
      if (errData?.message) msg = errData.message;
    } catch {
      // ignore non-json
    }
    throw new Error(msg);
  }

  const blob = await response.blob();
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}
