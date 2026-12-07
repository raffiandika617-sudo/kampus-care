class Laporan {
  constructor(data) {
    this.id = data.id;
    this.deskripsi = data.deskripsi;
    this.urgensi = data.urgensi;
    this.status = data.status;
    this.foto = data.foto;
    this.tanggal = data.tanggal;
    this.fasilitas = data.fasilitas;
    this.pelapor = data.pelapor;
  }

  badgeHtml() {
    return `<span class="badge ${this.status}">${this.status}</span>`;
  }

  warnaUrgensi() {
    return { tinggi: '#dc2626', sedang: '#d97706', rendah: '#16a34a' }[this.urgensi];
  }

  kartuHtml() {
    return `
      <div class="card" data-id="${this.id}" style="border-left:4px solid ${this.warnaUrgensi()}">
        <strong>${this.fasilitas.nama}</strong> · Lt.${this.fasilitas.lantai}<br>
        <small>${this.fasilitas.gedung}</small>
        <p style="margin:8px 0">${this.deskripsi}</p>
        ${this.badgeHtml()} <small>${this.tanggal}</small>
      </div>`;
  }
}
