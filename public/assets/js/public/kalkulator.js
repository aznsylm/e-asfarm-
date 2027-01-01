/* ==========================================================================
   Kalkulator Kesehatan Mandiri (HPL Kehamilan & IMT Kemenkes RI)
   ========================================================================== */

(function () {
  'use strict';

  const MONTHS_ID = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];

  function formatDateId(d) {
    return `${d.getDate()} ${MONTHS_ID[d.getMonth()]} ${d.getFullYear()}`;
  }

  document.addEventListener('DOMContentLoaded', function () {
    // Tab Switching
    const tabs = document.getElementById('calcTabs');
    if (tabs) {
      tabs.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-calc-tab]');
        if (!btn) return;
        const target = btn.dataset.calcTab;
        tabs.querySelectorAll('.filter-pill').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('[data-calc-pane]').forEach((pane) => {
          pane.classList.toggle('d-none', pane.dataset.calcPane !== target);
        });
      });
    }

    // 1. Kalkulator HPL (Naegele + siklus)
    const hplForm = document.getElementById('hplForm');
    if (hplForm) {
      hplForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const errBox = document.getElementById('hplError');
        const hphtVal = document.getElementById('hphtInput').value;
        const cycle = parseInt(document.getElementById('cycleInput').value, 10) || 28;

        errBox.classList.add('d-none');

        if (!hphtVal) {
          errBox.textContent = 'Silakan pilih tanggal HPHT terlebih dahulu.';
          errBox.classList.remove('d-none');
          return;
        }
        if (cycle < 21 || cycle > 35) {
          errBox.textContent = 'Panjang siklus haid harus antara 21 hingga 35 hari.';
          errBox.classList.remove('d-none');
          return;
        }

        const hpht = new Date(hphtVal + 'T00:00:00');
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const diffDays = Math.floor((today - hpht) / 86400000);
        if (diffDays < 0) {
          errBox.textContent = 'Tanggal HPHT tidak boleh di masa depan.';
          errBox.classList.remove('d-none');
          return;
        }
        if (diffDays > 294) {
          errBox.textContent = 'Tanggal HPHT lebih dari 42 minggu yang lalu. Periksa kembali tanggal yang dimasukkan.';
          errBox.classList.remove('d-none');
          return;
        }

        const hpl = new Date(hpht);
        hpl.setDate(hpl.getDate() + 280 + (cycle - 28));

        const weeks = Math.floor(diffDays / 7);
        const days = diffDays % 7;
        const pct = Math.min(100, Math.round((diffDays / 280) * 100));

        let trimester = 'Trimester 1 (0–13 minggu)';
        let advice = 'Fokus pada konsumsi asam folat, pemantauan mual muntah, pemeriksaan kehamilan awal (K1), dan hindari obat tanpa anjuran tenaga kesehatan.';
        if (weeks >= 14 && weeks <= 27) {
          trimester = 'Trimester 2 (14–27 minggu)';
          advice = 'Rutin pantau tekanan darah, berat badan, LILA, serta konsumsi Tablet Tambah Darah (TTD) setiap hari untuk mencegah anemia.';
        } else if (weeks >= 28) {
          trimester = 'Trimester 3 (28–40 minggu)';
          advice = 'Pantau gerakan janin harian, siapkan rencana tempat dan penolong persalinan, serta kenali tanda bahaya kehamilan (flek darah, bengkak hebat, pusing berat).';
        }

        document.getElementById('hplTrimesterBadge').textContent = trimester;
        document.getElementById('hplDateOut').textContent = formatDateId(hpl);
        document.getElementById('hplAgeOut').textContent = `${weeks} minggu ${days} hari`;
        document.getElementById('hplPercentOut').textContent = `${pct}%`;
        document.getElementById('hplProgressBar').style.width = `${pct}%`;
        document.getElementById('hplAdviceOut').textContent = advice;

        document.getElementById('hplEmpty').classList.add('d-none');
        document.getElementById('hplResult').classList.remove('d-none');
      });
    }

    // 2. Kalkulator IMT (Standar Kemenkes RI)
    const imtForm = document.getElementById('imtForm');
    if (imtForm) {
      imtForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const errBox = document.getElementById('imtError');
        const bb = parseFloat(document.getElementById('bbInput').value);
        const tb = parseFloat(document.getElementById('tbInput').value);

        errBox.classList.add('d-none');

        if (!bb || !tb || bb < 15 || bb > 250 || tb < 80 || tb > 230) {
          errBox.textContent = 'Masukkan berat badan (15–250 kg) dan tinggi badan (80–230 cm) yang valid.';
          errBox.classList.remove('d-none');
          return;
        }

        const tbM = tb / 100;
        const imt = bb / (tbM * tbM);
        const imtFixed = imt.toFixed(1).replace('.', ',');

        let label = 'Normal';
        let advice = 'Status gizi Anda berada dalam rentang normal. Pertahankan pola makan bergizi seimbang, cukup minum air putih, dan aktivitas fisik rutin.';
        if (imt < 17.0) {
          label = 'Kurus Tingkat Berat';
          advice = 'Berat badan jauh di bawah ideal. Disarankan menambah asupan protein dan energi bergizi serta berkonsultasi dengan Ahli Gizi.';
        } else if (imt < 18.5) {
          label = 'Kurus Tingkat Ringan';
          advice = 'Berat badan sedikit di bawah ideal. Tingkatkan frekuensi makan bergizi seimbang dan pantau berat badan berkala.';
        } else if (imt > 27.0) {
          label = 'Gemuk Tingkat Berat (Obesitas)';
          advice = 'Disarankan mengatur porsi makan tinggi serat, membatasi gula dan gorengan, rutin bergerak, serta berkonsultasi dengan Ahli Gizi.';
        } else if (imt > 25.0) {
          label = 'Gemuk Tingkat Ringan';
          advice = 'Berat badan sedikit di atas ideal. Perbanyak sayur, buah, dan aktivitas fisik harian minimal 30 menit.';
        }

        const barPct = Math.min(100, Math.max(8, Math.round(((imt - 12) / 22) * 100)));

        document.getElementById('imtCatBadge').textContent = label;
        document.getElementById('imtValueOut').textContent = imtFixed;
        document.getElementById('imtAdviceOut').textContent = advice;
        document.getElementById('imtBar').style.width = `${barPct}%`;

        document.getElementById('imtEmpty').classList.add('d-none');
        document.getElementById('imtResult').classList.remove('d-none');
      });
    }
  });
})();
