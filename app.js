// Validasi form sisi client: semua form yang punya atribut data-validasi
document.querySelectorAll('form[data-validasi]').forEach(function (form) {
  form.addEventListener('submit', function (ev) {
    var kosong = null;
    form.querySelectorAll('[required]').forEach(function (el) {
      if (el.value.trim() === '') {
        el.classList.add('salah');
        if (!kosong) kosong = el;
      } else {
        el.classList.remove('salah');
      }
    });
    if (kosong) {
      ev.preventDefault();
      alert('Kolom wajib belum diisi!');
      kosong.focus();
    }
  });
});

// Hitung otomatis tanggal jatuh tempo (halaman peminjaman)
var lama = document.getElementById('lama');
var tempo = document.getElementById('tempo');
if (lama && tempo) {
  function hitungTempo() {
    var d = new Date();
    d.setDate(d.getDate() + (parseInt(lama.value) || 0));
    tempo.textContent = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
  }
  lama.addEventListener('input', hitungTempo);
  hitungTempo();
}

// Live search katalog buku (AJAX)
var inputCari = document.getElementById('cari');
if (inputCari) {
  var selKat = document.getElementById('kategori');
  var hasil = document.getElementById('hasil');
  var timer = null;
  function muatBuku() {
    var url = URL_CARI + '?q=' + encodeURIComponent(inputCari.value) + '&kategori=' + selKat.value;
    var xhr = new XMLHttpRequest();
    xhr.onload = function () { hasil.innerHTML = xhr.responseText; };
    xhr.open('GET', url);
    xhr.send();
  }
  inputCari.addEventListener('keyup', function () { clearTimeout(timer); timer = setTimeout(muatBuku, 250); });
  selKat.addEventListener('change', muatBuku);
  muatBuku();
}
