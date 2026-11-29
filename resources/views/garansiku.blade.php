<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Garansiku.Id</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">
<style>
  :root {
    --navy: #272343;
    --white: #FFFFFF;
    --bg: #E3F6F5;
    --card: #BAE8E8;
    --red: #E63538;
    --orange: #D98A5A;
    --tan: #CFAE73;
    --green: #B3E87A;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { min-height: 100%; }
  body {
    font-family: 'Lato', sans-serif;
    background: var(--bg);
    color: #111;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  body.modal-open { overflow: hidden; }

  /* Header */
  header {
    background: var(--navy);
    color: var(--white);
    padding: 26px 77px;
    border-radius: 0 0 12px 12px;
    box-shadow: 0 6px 14px rgba(39, 35, 67, 0.25);
  }
  header h1 { font-size: 2.7rem; font-weight: 700; letter-spacing: .5px; }

  /* Layout utama */
  main { flex: 1; padding: 55px 45px 20px; }
  .panel {
    background: var(--white);
    border-radius: 14px;
    padding: 30px 31px 45px;
    box-shadow: 0 3px 10px rgba(39, 35, 67, 0.25);
  }
  .panel-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 40px;
  }
  .panel-top h2 { font-size: 2.1rem; font-weight: 400; }
  .section-title { font-size: 1.9rem; font-weight: 400; margin-bottom: 24px; }

  /* Tombol tambah barang */
  .btn-add {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    background: var(--navy);
    color: var(--white);
    border: none;
    border-radius: 8px;
    padding: 0 26px;
    height: 76px;
    font: 400 1.5rem 'Lato', sans-serif;
    cursor: pointer;
    box-shadow: 0 8px 14px rgba(39, 35, 67, 0.35);
    transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
    margin-right: -0px;
  }
  .btn-add .plus { font-size: 2.4rem; font-weight: 300; line-height: 1; }
  .btn-add:hover { background: #3a3562; transform: translateY(-2px); box-shadow: 0 11px 18px rgba(39, 35, 67, 0.4); }
  .btn-add:active { transform: translateY(1px); box-shadow: 0 3px 6px rgba(39, 35, 67, 0.35); }
  .btn-add:focus-visible { outline: 3px solid #7f78c4; outline-offset: 3px; }

  /* Grid kartu */
  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 26px;
    padding: 0 0 0 0;
  }
  .item {
    background: var(--card);
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 2px 8px rgba(39, 35, 67, 0.3);
    display: flex;
    flex-direction: column;
    min-height: 380px;
  }
  .badge {
    text-align: center;
    color: var(--white);
    font-size: 1.45rem;
    border-radius: 10px;
    padding: 6px 8px;
    border: 2px solid rgba(255, 255, 255, 0.55);
  }
  .badge.red { background: var(--red); }
  .badge.orange { background: var(--orange); }
  .badge.tan { background: var(--tan); color: #111; }
  .badge.green { background: var(--green); color: #111; }
  .badge.expired { background: #6b6880; }
  .item h3 { font-size: 1.55rem; margin: 14px 0 20px; word-break: break-word; }
  .item ul { list-style: none; font-size: 1.02rem; line-height: 1.8; flex: 1; word-break: break-word; }
  .btn-del {
    align-self: flex-end;
    margin-top: 10px;
    width: 68px;
    height: 48px;
    background: var(--red);
    border: 2px solid rgba(255, 255, 255, 0.6);
    border-radius: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform .15s ease, filter .15s ease;
  }
  .btn-del:hover { filter: brightness(.92); transform: scale(1.05); }
  .btn-del:focus-visible { outline: 3px solid var(--navy); outline-offset: 2px; }
  .btn-del svg { width: 24px; height: 24px; stroke: #fff; fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }

  .empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 50px 10px;
    color: #5b5878;
    font-size: 1.2rem;
  }

  footer { text-align: center; padding: 46px 20px 36px; font-size: 1.25rem; }

  /* Modal */
  .overlay {
    position: fixed;
    inset: 0;
    background: rgba(39, 35, 67, 0.55);
    display: none;
    justify-content: center;
    align-items: flex-start;
    overflow-y: auto;
    padding: 30px 16px;
    z-index: 100;
  }
  .overlay.show { display: flex; }
  .modal {
    position: relative;
    background: var(--white);
    width: 100%;
    max-width: 633px;
    border-radius: 14px;
    padding: 22px 37px 26px;
    box-shadow: 0 6px 22px rgba(39, 35, 67, 0.45);
    animation: pop .2s ease;
  }
  @keyframes pop { from { opacity: 0; transform: translateY(-12px) scale(.98); } to { opacity: 1; transform: none; } }
  .modal h2 { text-align: center; font-size: 2.1rem; font-weight: 400; margin-bottom: 14px; }
  .btn-close {
    position: absolute;
    top: 12px;
    right: 18px;
    width: 40px;
    height: 38px;
    background: #F53B3B;
    color: #fff;
    border: none;
    border-radius: 8px;
    font: 700 1.1rem 'Lato', sans-serif;
    cursor: pointer;
  }
  .btn-close:hover { filter: brightness(.92); }
  .field { margin-bottom: 8px; }
  .field label { display: block; font-size: 1.3rem; margin-bottom: 6px; }
  .control {
    width: 100%;
    height: 66px;
    background: var(--bg);
    border: 2px solid transparent;
    border-radius: 8px;
    box-shadow: 0 3px 8px rgba(39, 35, 67, 0.25);
    padding: 0 24px;
    font: 400 1.4rem 'Lato', sans-serif;
    color: #111;
    outline: none;
    transition: border-color .15s ease;
  }
  .control::placeholder { color: #6e7b7b; }
  .control:focus { border-color: var(--navy); }
  .control.invalid { border-color: var(--red); }
  .row { display: flex; gap: 12px; }
  .row .num { flex: 0 0 110px; text-align: center; padding: 0 10px; }
  .row .sel { flex: 1; appearance: none; -webkit-appearance: none; cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='10' viewBox='0 0 16 10'%3E%3Cpath d='M1 1l7 7 7-7' fill='none' stroke='%23272343' stroke-width='2'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 22px center;
  }
  .price-wrap { position: relative; }
  .price-wrap .prefix { position: absolute; left: 24px; top: 50%; transform: translateY(-50%); font-size: 1.4rem; color: #333; pointer-events: none; }
  .price-wrap .control { padding-left: 66px; }
  .error { color: var(--red); font-size: .95rem; min-height: 1.2em; margin-top: 4px; }
  .btn-save {
    width: 100%;
    height: 62px;
    margin-top: 14px;
    background: var(--navy);
    color: var(--white);
    border: none;
    border-radius: 10px;
    font: 400 1.5rem 'Lato', sans-serif;
    cursor: pointer;
    box-shadow: 0 3px 8px rgba(39, 35, 67, 0.35);
    transition: background .15s ease, transform .15s ease;
  }
  .btn-save:hover { background: #3a3562; }
  .btn-save:active { transform: translateY(1px); }

  /* Responsif */
  @media (max-width: 900px) {
    header { padding: 20px 28px; }
    header h1 { font-size: 2.2rem; }
    main { padding: 32px 20px 10px; }
    .panel { padding: 24px 20px 32px; }
  }
  @media (max-width: 600px) {
    header { padding: 16px 20px; }
    header h1 { font-size: 1.8rem; }
    main { padding: 22px 12px 6px; }
    .panel-top { margin-bottom: 26px; }
    .panel-top h2 { font-size: 1.6rem; }
    .section-title { font-size: 1.45rem; }
    .btn-add { height: 58px; font-size: 1.15rem; padding: 0 18px; width: 100%; justify-content: center; }
    .grid { grid-template-columns: 1fr; }
    .item { min-height: 0; }
    .modal { padding: 18px 18px 22px; }
    .modal h2 { font-size: 1.6rem; padding-right: 36px; text-align: left; }
    .field label { font-size: 1.1rem; }
    .control { height: 56px; font-size: 1.1rem; padding: 0 16px; }
    .price-wrap .prefix { font-size: 1.1rem; left: 16px; }
    .price-wrap .control { padding-left: 52px; }
    .row .num { flex-basis: 84px; }
    .btn-save { height: 54px; font-size: 1.25rem; }
  }

    /* Status memuat, galat, dan notifikasi */
  .spinner {
    display: inline-block;
    width: 22px;
    height: 22px;
    border: 3px solid rgba(39, 35, 67, 0.2);
    border-top-color: var(--navy);
    border-radius: 50%;
    animation: spin .8s linear infinite;
    vertical-align: middle;
    margin-right: 8px;
  }
  @keyframes spin { to { transform: rotate(360deg); } }
  .btn-retry {
    margin-top: 16px;
    background: var(--navy);
    color: var(--white);
    border: none;
    border-radius: 8px;
    padding: 12px 28px;
    font: 400 1.1rem 'Lato', sans-serif;
    cursor: pointer;
  }
  .btn-retry:hover { background: #3a3562; }
  .btn-save:disabled { opacity: .65; cursor: not-allowed; }
  .toast-wrap {
    position: fixed;
    right: 20px;
    bottom: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 200;
  }
  .toast {
    min-width: 240px;
    max-width: 360px;
    padding: 14px 18px;
    border-radius: 10px;
    color: var(--white);
    font-size: 1.05rem;
    box-shadow: 0 6px 16px rgba(39, 35, 67, 0.35);
    animation: pop .2s ease;
  }
  .toast.success { background: var(--navy); }
  .toast.error { background: var(--red); }
  @media (max-width: 600px) {
    .toast-wrap { left: 12px; right: 12px; bottom: 12px; }
    .toast { max-width: none; }
  }
</style>
</head>
<body>

<header>
  <h1>Garansiku.Id</h1>
</header>

<main>
  <section class="panel">
    <div class="panel-top">
      <h2>Garansi anda</h2>
      <button type="button" class="btn-add" id="openModal" aria-haspopup="dialog">
        <span class="plus" aria-hidden="true">+</span>
        <span>Tambah Barang</span>
      </button>
    </div>

    <h3 class="section-title">Barang Anda</h3>
    <div class="grid" id="itemGrid" aria-live="polite"></div>
  </section>
</main>

<footer>Garansiku.Id</footer>
<div class="toast-wrap" id="toastWrap" aria-live="polite"></div>

<!-- Pop up tambah barang -->
<div class="overlay" id="overlay">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <button type="button" class="btn-close" id="closeModal" aria-label="Tutup">x</button>
    <h2 id="modalTitle">tambah barang</h2>

    <form id="itemForm" novalidate>
      <div class="field">
        <label for="nama">nama barang</label>
        <input class="control" type="text" id="nama" placeholder="masukan nama barang" maxlength="60" autocomplete="off">
        <div class="error" data-for="nama"></div>
      </div>

      <div class="field">
        <label for="tanggal">tanggal pembelian</label>
        <input class="control" type="text" id="tanggal" placeholder="DD/MM/YY" inputmode="numeric" maxlength="10" autocomplete="off">
        <div class="error" data-for="tanggal"></div>
      </div>

      <div class="field">
        <label for="garansiJumlah">garansi</label>
        <div class="row">
          <input class="control num" type="number" id="garansiJumlah" min="1" max="999" value="2" inputmode="numeric">
          <select class="control sel" id="garansiSatuan" aria-label="Satuan garansi">
            <option value="bulan">bulan</option>
            <option value="tahun" selected>tahun</option>
          </select>
        </div>
        <div class="error" data-for="garansi"></div>
      </div>

      <div class="field">
        <label for="harga">harga</label>
        <div class="price-wrap">
          <span class="prefix">Rp</span>
          <input class="control" type="text" id="harga" placeholder="0" inputmode="numeric" autocomplete="off">
        </div>
        <div class="error" data-for="harga"></div>
      </div>

      <div class="field">
        <label for="tempat">tempat membeli</label>
        <input class="control" type="text" id="tempat" placeholder="dimana anda membeli" maxlength="80" autocomplete="off">
        <div class="error" data-for="tempat"></div>
      </div>

      <div class="field">
        <label for="jenis">jenis barang</label>
        <input class="control" type="text" id="jenis" placeholder="apa jenis barangnya? contoh:elektronik" maxlength="40" autocomplete="off">
        <div class="error" data-for="jenis"></div>
      </div>

      <button type="submit" class="btn-save">tambah dan simpan</button>
    </form>
  </div>
</div>

<script>
(function () {
  'use strict';

  var API_URL = '/api/barang';

  var grid = document.getElementById('itemGrid');
  var overlay = document.getElementById('overlay');
  var form = document.getElementById('itemForm');
  var openBtn = document.getElementById('openModal');
  var closeBtn = document.getElementById('closeModal');
  var saveBtn = form.querySelector('.btn-save');
  var toastWrap = document.getElementById('toastWrap');

  var fields = {
    nama: document.getElementById('nama'),
    tanggal: document.getElementById('tanggal'),
    jumlah: document.getElementById('garansiJumlah'),
    satuan: document.getElementById('garansiSatuan'),
    harga: document.getElementById('harga'),
    tempat: document.getElementById('tempat'),
    jenis: document.getElementById('jenis')
  };

  var items = [];

  /* ---------- Utilitas tanggal ---------- */
  function pad(n) { return n < 10 ? '0' + n : '' + n; }

  function toISO(d) {
    return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
  }
  function fromISO(s) {
    var p = s.split('-');
    return new Date(+p[0], +p[1] - 1, +p[2]);
  }
  function formatDate(d) {
    return pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + '/' + d.getFullYear();
  }
  function parseDDMMYY(str) {
    var m = /^(\d{2})\/(\d{2})\/(\d{2}|\d{4})$/.exec(str.trim());
    if (!m) return null;
    var day = +m[1], month = +m[2], year = +m[3];
    if (m[3].length === 2) year += 2000;
    var d = new Date(year, month - 1, day);
    if (d.getFullYear() !== year || d.getMonth() !== month - 1 || d.getDate() !== day) return null;
    return d;
  }

  /* ---------- Utilitas harga ---------- */
  function formatRupiah(n) {
    return 'Rp ' + Number(n).toLocaleString('id-ID') + ',00';
  }
  function digitsOnly(s) { return s.replace(/\D/g, ''); }

  /* ---------- Utilitas tampilan ---------- */
  function el(tag, cls, text) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (text !== undefined) e.textContent = text;
    return e;
  }

  function showToast(message, type) {
    var t = el('div', 'toast ' + (type || 'success'), message);
    t.setAttribute('role', 'status');
    toastWrap.appendChild(t);
    setTimeout(function () {
      if (t.parentNode) t.parentNode.removeChild(t);
    }, 4000);
  }

  var PESAN_SERVER_MATI = 'Server tidak dapat dihubungi. Pastikan aplikasi berjalan, lalu coba lagi.';

  /* ---------- Komunikasi dengan REST API (Fetch API) ---------- */
  function apiRequest(method, url, body) {
    var options = { method: method, headers: { 'Accept': 'application/json' } };
    if (body !== undefined) {
      options.headers['Content-Type'] = 'application/json';
      options.body = JSON.stringify(body);
    }
    return fetch(url, options).then(function (res) {
      return res.json().catch(function () { return null; }).then(function (json) {
        return { ok: res.ok, status: res.status, json: json };
      });
    });
  }

  function pesanServer(result, fallback) {
    return (result.json && result.json.message) ? result.json.message : fallback;
  }

  /* ---------- Render ---------- */
  function badgeInfo(it) {
    var kode = it.status_garansi ? it.status_garansi.kode : '';
    var peta = {
      expired: 'expired',
      hari_ini: 'red',
      merah: 'red',
      oranye: 'orange',
      kuning: 'tan',
      hijau: 'green'
    };
    var cls = peta[kode] || 'green';
    var text;
    if (it.sisa_hari < 0) text = 'sudah expired';
    else if (it.sisa_hari === 0) text = 'hari ini expired';
    else text = it.sisa_hari + ' hari expired';
    return { cls: cls, text: text };
  }

  function showLoading() {
    grid.innerHTML = '';
    var box = el('div', 'empty');
    box.appendChild(el('span', 'spinner'));
    box.appendChild(document.createTextNode(' Memuat data garansi...'));
    grid.appendChild(box);
  }

  function showError(message) {
    grid.innerHTML = '';
    var box = el('div', 'empty');
    box.appendChild(el('p', '', message));
    var retry = el('button', 'btn-retry', 'Coba lagi');
    retry.type = 'button';
    retry.addEventListener('click', loadItems);
    box.appendChild(retry);
    grid.appendChild(box);
  }

  function render() {
    grid.innerHTML = '';
    if (!items.length) {
      grid.appendChild(el('p', 'empty', 'Belum ada barang. Klik "Tambah Barang" untuk menambahkan garansi pertama Anda.'));
      return;
    }
    items.forEach(function (it) {
      var b = badgeInfo(it);

      var card = el('article', 'item');
      card.appendChild(el('div', 'badge ' + b.cls, b.text));
      card.appendChild(el('h3', '', it.nama_barang));

      var ul = el('ul');
      [
        'Dibeli tanggal : ' + formatDate(fromISO(it.tanggal_pembelian)),
        'garansi : ' + it.masa_garansi + ' ' + it.satuan_garansi,
        'expire : ' + formatDate(fromISO(it.tanggal_expire)),
        'harga : ' + formatRupiah(it.harga),
        'tempat : ' + it.tempat_pembelian,
        'jenis : ' + it.jenis_barang
      ].forEach(function (line) { ul.appendChild(el('li', '', line)); });
      card.appendChild(ul);

      var del = el('button', 'btn-del');
      del.type = 'button';
      del.title = 'Hapus Barang';
      del.setAttribute('aria-label', 'Hapus barang ' + it.nama_barang);
      del.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16"/><path d="M9 7V4.5h6V7"/><path d="M6 7l1 13h10l1-13"/><path d="M10 11v6M14 11v6"/></svg>';
      del.addEventListener('click', function () {
        if (confirm('Hapus "' + it.nama_barang + '" dari daftar garansi?')) {
          deleteItem(it);
        }
      });
      card.appendChild(del);
      grid.appendChild(card);
    });
  }

  /* ---------- Operasi data ke server ---------- */
  function loadItems() {
    showLoading();
    apiRequest('GET', API_URL).then(function (r) {
      if (r.ok && r.json && Array.isArray(r.json.data)) {
        items = r.json.data;
        render();
      } else {
        showError(pesanServer(r, 'Gagal mengambil data dari server.'));
      }
    }).catch(function () {
      showError(PESAN_SERVER_MATI);
    });
  }

  function deleteItem(it) {
    apiRequest('DELETE', API_URL + '/' + it.id).then(function (r) {
      if (r.ok) {
        showToast(pesanServer(r, 'Barang berhasil dihapus'), 'success');
      } else if (r.status === 404) {
        showToast(pesanServer(r, 'Barang tidak ditemukan'), 'error');
      } else {
        showToast(pesanServer(r, 'Gagal menghapus barang'), 'error');
      }
      loadItems();
    }).catch(function () {
      showToast(PESAN_SERVER_MATI, 'error');
    });
  }

  /* ---------- Modal ---------- */
  function openModal() {
    overlay.classList.add('show');
    document.body.classList.add('modal-open');
    setTimeout(function () { fields.nama.focus(); }, 50);
  }
  function closeModal() {
    overlay.classList.remove('show');
    document.body.classList.remove('modal-open');
    openBtn.focus();
  }
  function resetForm() {
    form.reset();
    fields.jumlah.value = 2;
    fields.satuan.value = 'tahun';
    clearErrors();
  }
  function clearErrors() {
    Array.prototype.forEach.call(form.querySelectorAll('.error'), function (e) { e.textContent = ''; });
    Array.prototype.forEach.call(form.querySelectorAll('.invalid'), function (e) { e.classList.remove('invalid'); });
  }
  function setError(key, msg, input) {
    var box = form.querySelector('.error[data-for="' + key + '"]');
    if (box) box.textContent = msg;
    if (input) input.classList.add('invalid');
  }
  function setSaving(sedangMenyimpan) {
    saveBtn.disabled = sedangMenyimpan;
    saveBtn.textContent = sedangMenyimpan ? 'menyimpan...' : 'tambah dan simpan';
  }

  openBtn.addEventListener('click', function () { resetForm(); openModal(); });
  closeBtn.addEventListener('click', closeModal);
  overlay.addEventListener('mousedown', function (e) { if (e.target === overlay) closeModal(); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && overlay.classList.contains('show')) closeModal();
  });

  /* ---------- Input otomatis ---------- */
  // Tanggal DD/MM/YY - sisipkan "/" otomatis
  fields.tanggal.addEventListener('input', function () {
    var d = digitsOnly(this.value).slice(0, 8);
    var out = d;
    if (d.length > 4) out = d.slice(0, 2) + '/' + d.slice(2, 4) + '/' + d.slice(4);
    else if (d.length > 2) out = d.slice(0, 2) + '/' + d.slice(2);
    this.value = out;
  });

  // Harga - format ribuan otomatis
  fields.harga.addEventListener('input', function () {
    var d = digitsOnly(this.value).replace(/^0+(?=\d)/, '').slice(0, 13);
    this.value = d ? Number(d).toLocaleString('id-ID') : '';
  });

  Object.keys(fields).forEach(function (k) {
    fields[k].addEventListener('input', function () { this.classList.remove('invalid'); });
  });

  /* ---------- Menampilkan error validasi dari server (422) ---------- */
  function tampilkanErrorServer(errors) {
    var peta = {
      nama_barang: ['nama', fields.nama],
      tanggal_pembelian: ['tanggal', fields.tanggal],
      masa_garansi: ['garansi', fields.jumlah],
      satuan_garansi: ['garansi', fields.satuan],
      harga: ['harga', fields.harga],
      tempat_pembelian: ['tempat', fields.tempat],
      jenis_barang: ['jenis', fields.jenis]
    };
    Object.keys(errors).forEach(function (kolom) {
      if (peta[kolom]) setError(peta[kolom][0], errors[kolom][0], peta[kolom][1]);
    });
  }

  /* ---------- Submit ---------- */
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearErrors();
    var ok = true;

    var nama = fields.nama.value.trim();
    var tempat = fields.tempat.value.trim();
    var jenis = fields.jenis.value.trim();
    var jumlah = parseInt(fields.jumlah.value, 10);
    var harga = parseInt(digitsOnly(fields.harga.value) || '0', 10);
    var beli = parseDDMMYY(fields.tanggal.value);

    if (!nama) { setError('nama', 'Nama barang wajib diisi.', fields.nama); ok = false; }
    if (!fields.tanggal.value.trim()) {
      setError('tanggal', 'Tanggal pembelian wajib diisi.', fields.tanggal); ok = false;
    } else if (!beli) {
      setError('tanggal', 'Format tanggal harus DD/MM/YY, contoh 12/12/24.', fields.tanggal); ok = false;
    }
    if (!jumlah || jumlah < 1) { setError('garansi', 'Masukkan lama garansi minimal 1.', fields.jumlah); ok = false; }
    if (!harga || harga < 1) { setError('harga', 'Harga wajib diisi.', fields.harga); ok = false; }
    if (!tempat) { setError('tempat', 'Tempat membeli wajib diisi.', fields.tempat); ok = false; }
    if (!jenis) { setError('jenis', 'Jenis barang wajib diisi.', fields.jenis); ok = false; }
    if (!ok) return;

    var payload = {
      nama_barang: nama,
      tanggal_pembelian: toISO(beli),
      masa_garansi: jumlah,
      satuan_garansi: fields.satuan.value,
      harga: harga,
      tempat_pembelian: tempat,
      jenis_barang: jenis
    };

    setSaving(true);
    apiRequest('POST', API_URL, payload).then(function (r) {
      if (r.status === 201) {
        showToast(pesanServer(r, 'Barang berhasil ditambahkan'), 'success');
        closeModal();
        loadItems();
      } else if (r.status === 422 && r.json && r.json.errors) {
        tampilkanErrorServer(r.json.errors);
      } else {
        showToast(pesanServer(r, 'Terjadi kesalahan pada server.'), 'error');
      }
    }).catch(function () {
      showToast(PESAN_SERVER_MATI, 'error');
    }).then(function () {
      setSaving(false);
    });
  });

  loadItems();
})();
</script>
</body>
</html>
