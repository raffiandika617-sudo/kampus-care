const API_BASE = '/api';

class ApiClient {
  constructor(baseUrl) {
    this.baseUrl = baseUrl;
    this.token = localStorage.getItem('token');
  }

  setToken(token) {
    this.token = token;
    localStorage.setItem('token', token);
  }

  async request(method, path, body = null, isForm = false) {
    const headers = { Accept: 'application/json' };
    if (this.token) headers.Authorization = `Bearer ${this.token}`;
    if (body && !isForm) headers['Content-Type'] = 'application/json';

    const res = await fetch(this.baseUrl + path, {
      method,
      headers,
      body: body ? (isForm ? body : JSON.stringify(body)) : null,
    });

    const data = await res.json();
    if (!res.ok) throw new Error(data.message || 'Terjadi kesalahan');
    return data;
  }

  get(path)           { return this.request('GET', path); }
  post(path, body, f) { return this.request('POST', path, body, f); }
  patch(path, body)   { return this.request('PATCH', path, body); }
}

const api = new ApiClient(API_BASE);
