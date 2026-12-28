const $ = s => document.querySelector(s);

// Tandai menu halaman yang sedang dibuka
document.querySelectorAll('nav a:not(.merek)').forEach(a => {
  if (a.pathname === location.pathname) a.classList.add('aktif');
});

// Form pesanan: total otomatis, tombol +/-, validasi input
const tiket = $('#tiket'), jumlah = $('#jumlah');
if (tiket) {
  const hitung = () => {
    const harga = Number(tiket.selectedOptions[0]?.dataset.harga || 0);
    $('#total').textContent = 'Rp' + (harga * Number(jumlah.value)).toLocaleString('id-ID');
  };
  const wadah = document.createElement('div');
  wadah.className = 'stepper';
  jumlah.before(wadah);
  const tombol = (teks, arah, nama) => {
    const b = document.createElement('button');
    b.type = 'button';
    b.textContent = teks;
    b.setAttribute('aria-label', nama);
    b.onclick = () => { arah > 0 ? jumlah.stepUp() : jumlah.stepDown(); hitung(); };
    return b;
  };
  wadah.append(tombol('−', -1, 'Kurangi tiket'), jumlah, tombol('+', 1, 'Tambah tiket'));
  tiket.addEventListener('change', hitung);
  jumlah.addEventListener('input', hitung);
  hitung();

  $('[name=no_hp]').addEventListener('input', e => e.target.value = e.target.value.replace(/[^0-9+]/g, ''));
  if (location.pathname.endsWith('pesan.php')) {
    const h = new Date();
    $('[name=tanggal]').min = [h.getFullYear(), h.getMonth() + 1, h.getDate()].map(n => String(n).padStart(2, '0')).join('-');
  }
  // Cegah pesanan terkirim dua kali
  tiket.form.addEventListener('submit', () => tiket.form.querySelector('button:not([type=button])').disabled = true);
}

// Admin: pencarian dan saring status
const cari = $('#cari'), saring = $('#saring');
if (cari) {
  const baris = document.querySelectorAll('tr[data-status]');
  const terapkan = () => {
    let tampil = 0;
    baris.forEach(tr => {
      const data = [...tr.cells].slice(0, 3).map(td => td.textContent).join(' ').toLowerCase();
      tr.hidden = !(data.includes(cari.value.toLowerCase()) && (!saring.value || tr.dataset.status === saring.value));
      if (!tr.hidden) tampil++;
    });
    $('#kosong').hidden = tampil > 0 || !baris.length;
  };
  cari.addEventListener('input', terapkan);
  saring.addEventListener('change', terapkan);
}

// Admin: konfirmasi hapus
if ($('.hapus')) {
  const dialog = document.createElement('dialog');
  dialog.innerHTML = '<p></p><div><button type="button" class="batal">Batal</button><button type="button" class="ya">Hapus</button></div>';
  document.body.append(dialog);
  let form;
  document.querySelectorAll('.hapus').forEach(f => f.addEventListener('submit', e => {
    e.preventDefault();
    form = f;
    const sel = f.closest('tr').cells;
    dialog.querySelector('p').textContent = `Hapus pesanan ${sel[0].textContent} atas nama ${sel[1].textContent}?`;
    dialog.showModal();
  }));
  dialog.querySelector('.batal').onclick = () => dialog.close();
  dialog.querySelector('.ya').onclick = () => form.submit();
}
