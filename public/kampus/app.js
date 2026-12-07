const app = document.getElementById('app');

function isPengelola() {
  const user = JSON.parse(localStorage.getItem('user') || 'null');
  return user && user.role === 'pengelola';
}

function dropdownStatusHtml(id, status) {
  if (!isPengelola()) return '';
  return `
    <select class="ubah-status" data-id="${id}" style="margin-bottom:12px">
      <option value="dilaporkan" ${status === 'dilaporkan' ? 'selected' : ''}>dilaporkan</option>
      <option value="diproses" ${status === 'diproses' ? 'selected' : ''}>diproses</option>
      <option value="selesai" ${status === 'selesai' ? 'selected' : ''}>selesai</option>
    </select>`;
}

function pasangEventUbahStatus() {
  document.querySelectorAll('.ubah-status').forEach(sel => {
    sel.onchange = async () => {
      try {
        await api.patch(`/laporan/${sel.dataset.id}/status`, { status: sel.value });
        alert('Status berhasil diperbarui');
        navigasi('laporan');
      } catch (e) {
        alert(e.message);
      }
    };
  });
}
const pages = {
  beranda: renderBeranda,
  laporan: renderLaporan,
  lapor: renderFormLapor,
  profil: renderProfil,
};

async function navigasi(page) {
  document.querySelectorAll('.bottom-nav button').forEach(b =>
    b.classList.toggle('active', b.dataset.page === page));
  try {
    await pages[page]();
  } catch (e) {
    app.innerHTML = `<div class="card">Gagal memuat: ${e.message}</div>`;
  }
}

document.querySelectorAll('.bottom-nav button').forEach(btn =>
  btn.addEventListener('click', () => navigasi(btn.dataset.page)));

async function renderBeranda() {
  const [dash, laporan] = await Promise.all([api.get('/dashboard'), api.get('/laporan')]);
  const statusHtml = Object.entries(dash.per_status).map(([s, n]) =>
    `<div class="stat"><span>${s}</span><strong>${n}</strong></div>`).join('');

  app.innerHTML = `
    <div class="card"><h3>Ringkasan Kondisi</h3>${statusHtml || '<p>Belum ada laporan.</p>'}</div>
    <h3 style="margin:12px 0 8px">Laporan Terbaru</h3>
    ${laporan.data.slice(0, 3).map(d => new Laporan(d).kartuHtml()).join('') || '<p>Kosong</p>'}`;
}

async function renderLaporan(filter = {}) {
  const gedungs = await api.get('/gedung');
  const query = new URLSearchParams(filter).toString();
  const res = await api.get('/laporan?' + query);

  app.innerHTML = `
    <select id="filterGedung">
      <option value="">Semua gedung</option>
      ${gedungs.map(g => `<option value="${g.id}">${g.nama}</option>`).join('')}
    </select>
    <select id="filterStatus">
      <option value="">Semua status</option>
      <option>dilaporkan</option><option>diproses</option><option>selesai</option>
    </select>
    <div id="daftar">
  ${res.data.map(d => new Laporan(d).kartuHtml() + dropdownStatusHtml(d.id, d.status)).join('') || '<p>Tidak ada laporan.</p>'}
</div>`;

pasangEventUbahStatus();

  const terapkan = () => renderLaporan({
    gedung_id: document.getElementById('filterGedung').value,
    status: document.getElementById('filterStatus').value,
  });
  document.getElementById('filterGedung').onchange = terapkan;
  document.getElementById('filterStatus').onchange = terapkan;
}

async function renderFormLapor() {
  if (!api.token) return renderLogin();

  const gedungs = await api.get('/gedung');
  app.innerHTML = `
    <div class="card">
      <h3>Lapor Kerusakan</h3>
      <select id="gedung"><option value="">Pilih gedung</option>
        ${gedungs.map(g => `<option value="${g.id}">${g.nama}</option>`).join('')}
      </select>
      <select id="fasilitas"><option value="">Pilih fasilitas</option></select>
      <select id="urgensi">
        <option value="rendah">Rendah</option>
        <option value="sedang" selected>Sedang</option>
        <option value="tinggi">Tinggi</option>
      </select>
      <textarea id="deskripsi" rows="4" placeholder="Jelaskan kerusakannya (minimal 10 karakter)"></textarea>
      <input type="file" id="foto" accept="image/*" capture="environment">
      <button class="primary" id="kirim">Kirim Laporan</button>
    </div>`;

  document.getElementById('gedung').onchange = async (e) => {
    const list = await api.get('/fasilitas?gedung_id=' + e.target.value);
    document.getElementById('fasilitas').innerHTML =
      '<option value="">Pilih fasilitas</option>' +
      list.map(f => `<option value="${f.id}">Lt.${f.lantai} - ${f.nama}</option>`).join('');
  };

  document.getElementById('kirim').onclick = async () => {
    const form = new FormData();
    form.append('fasilitas_id', document.getElementById('fasilitas').value);
    form.append('urgensi', document.getElementById('urgensi').value);
    form.append('deskripsi', document.getElementById('deskripsi').value);
    const foto = document.getElementById('foto').files[0];
    if (foto) form.append('foto', foto);

    try {
      await api.post('/laporan', form, true);
      alert('Laporan berhasil dikirim!');
      navigasi('laporan');
    } catch (e) {
      alert(e.message);
    }
  };
}

function renderLogin() {
  app.innerHTML = `
    <div class="card">
      <h3>Masuk</h3>
      <input id="email" type="email" placeholder="Email">
      <input id="password" type="password" placeholder="Password">
      <button class="primary" id="login">Masuk</button>
    </div>`;

  document.getElementById('login').onclick = async () => {
    try {
      const res = await api.post('/login', {
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
      });
      api.setToken(res.token);
      localStorage.setItem('user', JSON.stringify(res.user));
      navigasi('lapor');
    } catch (e) {
      alert(e.message);
    }
  };
}

function renderProfil() {
  const user = JSON.parse(localStorage.getItem('user') || 'null');
  app.innerHTML = user
    ? `<div class="card"><h3>${user.name}</h3><p>${user.role}</p>
       <button class="primary" id="logout">Keluar</button></div>`
    : `<div class="card"><p>Belum masuk.</p><button class="primary" id="masuk">Masuk</button></div>`;

  document.getElementById('masuk')?.addEventListener('click', renderLogin);
  document.getElementById('logout')?.addEventListener('click', async () => {
    await api.post('/logout', {}).catch(() => {});
    localStorage.clear();
    api.token = null;
    navigasi('beranda');
  });
}

navigasi('beranda');