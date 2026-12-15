// ===== Menu hamburger =====
(function () {
  var bar = document.getElementById('topbar');
  var tombol = document.getElementById('menu-tombol');
  var nav = document.getElementById('menu-nav');
  if (!bar || !tombol || !nav) return;

  function atur(buka) {
    bar.classList.toggle('buka', buka);
    tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
    tombol.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
  }
  tombol.addEventListener('click', function () { atur(!bar.classList.contains('buka')); });
  nav.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { atur(false); }); });
  document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape') { atur(false); tombol.focus(); } });
  document.addEventListener('click', function (ev) { if (!bar.contains(ev.target)) atur(false); });
  window.addEventListener('resize', function () { if (window.innerWidth > 720) atur(false); });
})();

// ===== Hitung perkiraan total di form cucian =====
var tipe = document.getElementById('tipe');
if (tipe) {
  var jumlah = document.getElementById('jumlah');
  var tambahan = document.getElementById('tambahan');
  var totalEl = document.getElementById('total');
  var labelJumlah = document.getElementById('label-jumlah');

  function hitung() {
    var o = tipe.options[tipe.selectedIndex];
    var harga = parseInt(o.dataset.harga || 0, 10);
    var tbh = parseInt(tambahan.options[tambahan.selectedIndex].dataset.harga || 0, 10);
    var qty = parseInt(jumlah.value || 0, 10);
    labelJumlah.textContent = o.dataset.kat === 'Ambal' ? 'Ukuran (m²)' : 'Jumlah motor';
    var total = harga * qty + (harga ? tbh : 0);
    totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
  }
  [tipe, jumlah, tambahan].forEach(function (el) { el.addEventListener('input', hitung); });
  hitung();
}

// ===== Konfirmasi hapus =====
document.querySelectorAll('a.hapus').forEach(function (link) {
  link.addEventListener('click', function (ev) {
    if (!confirm('Hapus "' + link.dataset.nama + '"? Data tidak bisa dikembalikan.')) ev.preventDefault();
  });
});

// ===== Validasi form =====
var form = document.getElementById('form-cucian');
if (form) {
  form.addEventListener('submit', function (ev) {
    var kosong = Array.from(form.querySelectorAll('[required]')).filter(function (el) { return el.value.trim() === ''; });
    form.querySelectorAll('.salah').forEach(function (el) { el.classList.remove('salah'); });
    if (kosong.length) {
      ev.preventDefault();
      kosong.forEach(function (el) { el.classList.add('salah'); });
      kosong[0].focus();
    }
  });
}

// ===== Notifikasi hilang otomatis =====
var notif = document.querySelector('.notif:not(.galat):not([data-tetap])');
if (notif) setTimeout(function () { notif.style.display = 'none'; }, 4000);
