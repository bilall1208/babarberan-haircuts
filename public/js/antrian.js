(function () {
  'use strict';

  var roots = [].slice.call(document.querySelectorAll('[data-antrian]'));
  if (!roots.length) return;

  var token = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function jam() {
    var d = new Date();
    return [d.getHours(), d.getMinutes(), d.getSeconds()].map(function (n) { return String(n).padStart(2, '0'); }).join(':');
  }

  // ---- suara (hanya layar publik, setelah tombol ditekan) ----
  var audio = null, soundOn = false;
  function beep() {
    if (!soundOn || !audio) return;
    [880, 660].forEach(function (f, i) {
      var t = audio.currentTime + i * 0.3;
      var o = audio.createOscillator(), g = audio.createGain();
      o.type = 'sine'; o.frequency.value = f;
      g.gain.setValueAtTime(0.0001, t);
      g.gain.exponentialRampToValueAtTime(0.3, t + 0.03);
      g.gain.exponentialRampToValueAtTime(0.0001, t + 0.28);
      o.connect(g); g.connect(audio.destination);
      o.start(t); o.stop(t + 0.3);
    });
  }

  roots.forEach(function (root) {
    var mode     = root.dataset.antrian;                 // admin | display | chip
    var url      = root.dataset.url;
    var base     = root.dataset.post;
    var interval = parseInt(root.dataset.interval, 10) || (mode === 'chip' ? 5000 : 2000);
    var info     = root.querySelector('[data-status-koneksi]');
    var pesanEl  = root.querySelector('[data-pesan]');

    var versi = null, lastCall = null, first = true, busy = false;

    function $(sel) { return root.querySelector(sel); }
    function setText(sel, v) { var el = $(sel); if (el && el.textContent !== String(v)) el.textContent = v; }

    function koneksi(ok) {
      if (!info) return;
      info.textContent = ok ? 'Terhubung · diperbarui ' + jam() : 'Terputus. Mencoba lagi…';
      info.classList.toggle('is-off', !ok);
    }

    function pesan(t, galat) {
      if (!pesanEl) return;
      pesanEl.textContent = t || '';
      pesanEl.classList.toggle('is-error', !!galat);
    }

    // ---- tampilan ----
    function renderAdmin(d) {
      setText('[data-sekarang]', d.sekarang || '—');
      setText('[data-jumlah-menunggu]', d.jumlah_menunggu);
      setText('[data-selesai]', d.selesai);

      $('[data-list-dilayani]').innerHTML = d.dilayani.length ? d.dilayani.map(function (a) {
        return '<div class="q-card q-card--live">' +
          '<div class="q-card__who"><strong>' + esc(a.kode) + '</strong><span>' + esc(a.nama || 'Tanpa nama') + '</span></div>' +
          '<div class="q-actions">' +
            '<button type="button" data-aksi="selesai" data-id="' + a.id + '">Selesai</button>' +
            '<button type="button" data-aksi="ulang" data-id="' + a.id + '">Panggil ulang</button>' +
            '<button type="button" data-aksi="lewati" data-id="' + a.id + '">Lewati</button>' +
          '</div></div>';
      }).join('') : '<p class="muted-12">Belum ada yang dilayani.</p>';

      $('[data-list-menunggu]').innerHTML = d.menunggu.length ? d.menunggu.map(function (a) {
        return '<div class="q-row">' +
          '<div class="q-card__who"><strong>' + esc(a.kode) + '</strong><span>' + esc(a.nama || 'Tanpa nama') + '</span></div>' +
          '<div class="q-actions"><button type="button" data-aksi="lewati" data-id="' + a.id + '">Lewati</button></div>' +
        '</div>';
      }).join('') : '<p class="muted-12">Tidak ada yang menunggu.</p>';
    }

    function renderDisplay(d) {
      var now = $('[data-now]');
      setText('[data-now]', d.sekarang || '—');
      setText('[data-now-note]', d.sekarang ? 'Silakan menuju kursi barber'
      : (d.jumlah_menunggu ? 'Menunggu panggilan berikutnya' : 'Belum ada antrian'));

      $('[data-list-dilayani]').innerHTML = d.dilayani.length
        ? d.dilayani.map(function (a) { return '<span class="q-chip q-chip--live">' + esc(a.kode) + '</span>'; }).join('')
        : '<span class="muted-12">—</span>';

      $('[data-list-menunggu]').innerHTML = d.menunggu.length
        ? d.menunggu.map(function (a) { return '<span class="q-chip">' + esc(a.kode) + '</span>'; }).join('')
        : '<span class="muted-12">Tidak ada yang menunggu</span>';

      setText('[data-lebih]', d.jumlah_menunggu > d.menunggu.length ? '+ ' + (d.jumlah_menunggu - d.menunggu.length) + ' lainnya' : '');
      setText('[data-jumlah]', d.jumlah_menunggu);
      setText('[data-selesai]', d.selesai);

      if (!first && d.panggilan && d.panggilan > (lastCall || 0)) {
        now.classList.remove('is-new');
        void now.offsetWidth;                       // ulangi animasi
        now.classList.add('is-new');
        beep();
      }
    }

    function renderChip(d) {
      setText('[data-chip-text]', (d.sekarang ? 'Dipanggil: ' + d.sekarang : 'Belum ada yang dilayani') + ' · ' + d.jumlah_menunggu + ' menunggu');
    }

    function terapkan(d) {
      versi = d.versi;
      if (mode === 'admin') renderAdmin(d);
      else if (mode === 'display') renderDisplay(d);
      else renderChip(d);
      lastCall = d.panggilan;
      first = false;
    }

    // ---- ambil data berkala ----
    function poll() {
      if (document.hidden || busy) return;

      fetch(url + (versi ? '?v=' + versi : ''), { headers: { 'Accept': 'application/json' }, cache: 'no-store' })
        .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
        .then(function (d) { koneksi(true); if (!d.sama) terapkan(d); })
        .catch(function () { koneksi(false); });
    }

    // ---- aksi staf (admin) ----
    function kirim(path, body) {
      if (busy) return;
      busy = true;
      root.classList.add('is-busy');

      fetch(path, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: body || null
      })
        .then(function (r) {
          if (r.status === 419 || r.status === 401) throw new Error('sesi');
          if (r.status === 422) return r.json().then(function (j) { throw new Error(Object.values(j.errors)[0][0]); });
          if (!r.ok) throw new Error('gagal');
          return r.json();
        })
        .then(function (d) { terapkan(d); pesan(d.pesan || ''); })
        .catch(function (e) {
          var t = e.message === 'sesi' ? 'Sesi habis. Muat ulang halaman lalu masuk lagi.'
                : e.message === 'gagal' ? 'Gagal menyimpan. Coba lagi.' : e.message;
          pesan(t, true);
        })
        .then(function () { busy = false; root.classList.remove('is-busy'); });
    }

    if (mode === 'admin') {
      root.addEventListener('click', function (e) {
        var b = e.target.closest('[data-aksi]');
        if (!b) return;
        var aksi = b.dataset.aksi;
        kirim(aksi === 'panggil' ? base + '/panggil' : base + '/' + b.dataset.id + '/' + aksi);
      });

      var form = $('[data-antrian-form]');
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        kirim(base, new FormData(form));
        form.reset();
      });
    }

    if (mode === 'display') {
      var sb = $('[data-sound]');
      if (sb) {
        sb.addEventListener('click', function () {
          if (!audio) audio = new (window.AudioContext || window.webkitAudioContext)();
          soundOn = !soundOn;
          if (soundOn) { audio.resume(); beep(); }
          sb.querySelector('span').textContent = soundOn ? 'Matikan suara' : 'Aktifkan suara';
        });
      }
    }

    // ---- mulai ----
    var awal = $('[data-antrian-awal]');
    if (awal) { try { terapkan(JSON.parse(awal.textContent)); koneksi(true); } catch (e) {} }
    else poll();

    setInterval(poll, interval);
    document.addEventListener('visibilitychange', function () { if (!document.hidden) poll(); });
  });
})();