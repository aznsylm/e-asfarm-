/* ==========================================================================
   E-Asfarm WhatsApp Consultation Widget (Fixed Phone, Exact Match, Filtered)
   ========================================================================== */

(function () {
  'use strict';

  const EXPERTS = {
    bidan: {
      name: 'Bidan: Silvia Rizki Syah Putri, S.Tr.Keb., M.Keb',
      phone: '6288233780554' // Fixed: removed leading 0 after 62
    },
    gizi: {
      name: 'Ahli Gizi: Wiji Indah Lestari, S.Gz., M.K.M',
      phone: '6282293679312'
    },
    farmasi: {
      name: 'Apoteker: apt. Nurul Kusumawardani, M.Farm',
      phone: '6281902808231'
    }
  };

  // Exact mapping: value -> { expert, categories }
  const SYMPTOM_MAP = {
    'Pilek':                   { expert: 'farmasi', cats: ['all'] },
    'Batuk':                   { expert: 'farmasi', cats: ['all'] },
    'Pusing':                  { expert: 'farmasi', cats: ['all'] },
    'Sariawan':                { expert: 'farmasi', cats: ['all'] },
    'Diare':                   { expert: 'farmasi', cats: ['all'] },
    'Sembelit':                { expert: 'farmasi', cats: ['all'] },
    'Mual':                    { expert: 'farmasi', cats: ['all'] },
    'Muntah':                  { expert: 'farmasi', cats: ['all'] },
    'Gatal':                   { expert: 'farmasi', cats: ['all'] },
    'Demam':                   { expert: 'farmasi', cats: ['all'] },
    'Dehidrasi':               { expert: 'gizi',    cats: ['all'] },
    'Tidak nafsu makan':       { expert: 'gizi',    cats: ['all'] },
    'Makanan sehat':           { expert: 'gizi',    cats: ['all'] },
    'Pola makan tidak teratur':{ expert: 'gizi',    cats: ['all'] },
    'Tinggi berat badan stabil':{ expert: 'gizi',   cats: ['balita', 'remaja'] },
    'Anak tidak mau makan':    { expert: 'gizi',    cats: ['balita'] },
    'Tekanan darah tinggi':    { expert: 'gizi',    cats: ['kehamilan', 'menyusui'] },
    'Makan setelah melahirkan':{ expert: 'gizi',    cats: ['kehamilan', 'menyusui'] },
    'Pusing kepala':           { expert: 'bidan',   cats: ['kehamilan', 'menyusui', 'remaja'] },
    'Anyang-anyangan':         { expert: 'bidan',   cats: ['kehamilan', 'menyusui'] },
    'Jantung berdebar':        { expert: 'bidan',   cats: ['kehamilan', 'remaja'] },
    'Lemas':                   { expert: 'bidan',   cats: ['all'] },
    'Kram':                    { expert: 'bidan',   cats: ['kehamilan', 'remaja'] },
    'Gerakan janin keras':     { expert: 'bidan',   cats: ['kehamilan'] },
    'Mual muntah berat':       { expert: 'bidan',   cats: ['kehamilan'] },
    'Flek darah':              { expert: 'bidan',   cats: ['kehamilan'] },
    'Janin kurang gerak':      { expert: 'bidan',   cats: ['kehamilan'] },
    'Persiapan persalinan':    { expert: 'bidan',   cats: ['kehamilan'] }
  };

  const NEED_MAP = {
    'Obat habis':              'farmasi',
    'Dosis obat':              'farmasi',
    'Anak susah minum obat':   'farmasi',
    'Fungsi obat':             'farmasi',
    'Efek samping obat':       'farmasi',
    'Obat tidak cocok':        'farmasi',
    'Beli obat bingung':       'farmasi',
    'Obat untuk ibu menyusui': 'farmasi',
    'Susu formula':            'bidan',
    'Cara menyimpan ASI':      'bidan',
    'Makanan untuk ASI':       'gizi'
  };

  function getCategoryKey(categoryValue) {
    const v = (categoryValue || '').toLowerCase();
    if (v.includes('balita') || v.includes('anak')) return 'balita';
    if (v.includes('kehamilan')) return 'kehamilan';
    if (v.includes('menyusui')) return 'menyusui';
    if (v.includes('remaja')) return 'remaja';
    return 'all';
  }

  function determineExpert(symptoms, needs, categoryValue) {
    const scores = { bidan: 0, gizi: 0, farmasi: 0 };

    symptoms.forEach((s) => {
      const rule = SYMPTOM_MAP[s];
      if (rule) scores[rule.expert] += 1;
    });
    needs.forEach((n) => {
      const exp = NEED_MAP[n];
      if (exp) scores[exp] += 1;
    });

    const max = Math.max(scores.bidan, scores.gizi, scores.farmasi);
    const catKey = getCategoryKey(categoryValue);

    // Priority tie-breaking
    if (scores.bidan === max && scores.gizi === max) {
      return catKey === 'balita' ? EXPERTS.gizi : EXPERTS.bidan;
    }
    if (scores.bidan === max) return EXPERTS.bidan;
    if (scores.gizi === max) return EXPERTS.gizi;
    return EXPERTS.farmasi;
  }

  document.addEventListener('DOMContentLoaded', function () {
    const backdrop = document.getElementById('waBackdrop');
    const openBtns = document.querySelectorAll('[data-open-wa]');
    const closeBtn = document.getElementById('waCloseBtn');
    const form = document.getElementById('whatsappForm');
    const errorBox = document.getElementById('waErrorBox');
    const summaryPane = document.getElementById('waSummaryPane');

    if (!backdrop || !form) return;

    let currentStep = 1;

    function showError(msg) {
      if (!errorBox) return;
      if (!msg) {
        errorBox.classList.add('d-none');
        errorBox.textContent = '';
      } else {
        errorBox.textContent = msg;
        errorBox.classList.remove('d-none');
      }
    }

    function setStep(step) {
      currentStep = step;
      showError('');
      form.querySelectorAll('.wa-step-pane').forEach((p) => p.classList.remove('active'));
      const activePane = document.getElementById('waStep' + step);
      if (activePane) activePane.classList.add('active');
      if (summaryPane) summaryPane.classList.add('d-none');
      form.classList.remove('d-none');

      document.querySelectorAll('[data-wa-bar]').forEach((bar) => {
        const idx = parseInt(bar.dataset.waBar, 10);
        bar.classList.toggle('active', idx <= step);
      });
    }

    function filterSymptomsByCategory() {
      const catKey = getCategoryKey(document.getElementById('waCategory')?.value);
      form.querySelectorAll('[data-symptom-item]').forEach((el) => {
        const val = el.dataset.symptomItem;
        const rule = SYMPTOM_MAP[val];
        const allowed = !rule || rule.cats.includes('all') || rule.cats.includes(catKey);
        el.classList.toggle('d-none', !allowed);
        if (!allowed) {
          const cb = el.querySelector('input[type="checkbox"]');
          if (cb) cb.checked = false;
        }
      });
    }

    function openModal() {
      backdrop.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }

    function closeModal() {
      backdrop.classList.remove('is-open');
      document.body.style.overflow = '';
      form.reset();
      setStep(1);
    }

    openBtns.forEach((btn) => btn.addEventListener('click', (e) => {
      e.preventDefault();
      openModal();
    }));

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) closeModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && backdrop.classList.contains('is-open')) closeModal();
    });

    // Prevent premature Enter submit on Steps 1-3
    form.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && currentStep < 4) {
        e.preventDefault();
      }
    });

    // Step navigation buttons
    form.addEventListener('click', (e) => {
      const nextBtn = e.target.closest('[data-wa-next]');
      const prevBtn = e.target.closest('[data-wa-prev]');

      if (prevBtn) {
        setStep(parseInt(prevBtn.dataset.waPrev, 10));
        return;
      }

      if (nextBtn) {
        const target = parseInt(nextBtn.dataset.waNext, 10);
        if (target === 2) {
          const name = document.getElementById('waFullName')?.value.trim();
          const age = document.getElementById('waAge')?.value.trim();
          const gender = document.getElementById('waGender')?.value;
          if (!name || !age || !gender) {
            showError('Mohon lengkapi nama, usia, dan jenis kelamin.');
            return;
          }
        }
        if (target === 3) {
          const cat = document.getElementById('waCategory')?.value;
          if (!cat) {
            showError('Mohon pilih kategori konsultasi.');
            return;
          }
          filterSymptomsByCategory();
        }
        if (target === 4) {
          const checked = form.querySelectorAll('input[name="keluhan"]:checked');
          if (checked.length === 0) {
            showError('Pilih minimal 1 keluhan.');
            return;
          }
        }
        setStep(target);
      }
    });

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const kebutuhanChecked = Array.from(form.querySelectorAll('input[name="kebutuhan"]:checked')).map((c) => c.value);
      if (kebutuhanChecked.length === 0) {
        showError('Pilih minimal 1 kebutuhan konsultasi.');
        return;
      }

      const fullName = document.getElementById('waFullName').value.trim();
      const age = document.getElementById('waAge').value.trim();
      const gender = document.getElementById('waGender').value;
      const category = document.getElementById('waCategory').value;
      const keluhanChecked = Array.from(form.querySelectorAll('input[name="keluhan"]:checked')).map((c) => c.value);
      const additional = document.getElementById('waAdditional')?.value.trim() || '';

      const expert = determineExpert(keluhanChecked, kebutuhanChecked, category);

      let message = `*Konsultasi Kesehatan E-Asfarm*\n\n`;
      message += `*Identitas*\nNama: ${fullName}\nUsia: ${age} tahun\nJenis Kelamin: ${gender}\nKategori: ${category}\n\n`;
      message += `*Keluhan*\n${keluhanChecked.join(', ')}\n\n`;
      message += `*Kebutuhan*\n${kebutuhanChecked.join(', ')}\n`;
      if (additional) {
        message += `\n*Pesan Tambahan*\n${additional}\n`;
      }
      message += `\n_Diarahkan ke: ${expert.name}_`;

      const waUrl = `https://wa.me/${expert.phone}?text=${encodeURIComponent(message)}`;

      // Show clean summary screen with direct WhatsApp button (mobile popup-blocker safe)
      if (summaryPane) {
        document.getElementById('waExpertName').textContent = expert.name;
        document.getElementById('waDirectLink').setAttribute('href', waUrl);
        form.classList.add('d-none');
        summaryPane.classList.remove('d-none');
      } else {
        window.open(waUrl, '_blank', 'noopener');
      }
    });

    const resetBtn = document.getElementById('waResetBtn');
    if (resetBtn) {
      resetBtn.addEventListener('click', () => {
        form.reset();
        setStep(1);
      });
    }
  });
})();
