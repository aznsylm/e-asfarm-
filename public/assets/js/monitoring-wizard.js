let currentStep = 1;
const totalSteps = 7;

function changeStep(direction) {
    const currentStepEl = document.getElementById(`step${currentStep}`);
    if (direction === 1 && !validateStep(currentStep)) {
        return;
    }

    currentStepEl.classList.remove('active');
    currentStep += direction;

    const nextStepEl = document.getElementById(`step${currentStep}`);
    nextStepEl.classList.add('active');

    updateProgress();
    updateButtons();
}

function validateStep(step) {
    const stepEl = document.getElementById(`step${step}`);
    const inputs = stepEl.querySelectorAll('input[required], select[required], textarea[required]');

    for (let input of inputs) {
        if (input.type === 'radio') {
            const radioGroup = stepEl.querySelectorAll(`input[name="${input.name}"]`);
            let checked = false;
            radioGroup.forEach(radio => {
                if (radio.checked) checked = true;
            });
            if (!checked) {
                if (typeof window.showToast === 'function') {
                    window.showToast('warning', 'Mohon pilih salah satu opsi wajib terlebih dahulu.');
                }
                return false;
            }
            continue;
        }

        if (!input.value || (typeof input.checkValidity === 'function' && !input.checkValidity())) {
            if (typeof window.showToast === 'function') {
                window.showToast('warning', 'Mohon lengkapi semua data wajib dengan format yang benar.');
            }
            input.focus();
            return false;
        }
    }
    return true;
}

function updateProgress() {
    const progress = (currentStep / totalSteps) * 100;
    const progressBar = document.getElementById('wizardProgress');
    if (progressBar) {
        progressBar.style.width = progress + '%';
        progressBar.textContent = `Tahap ${currentStep} dari ${totalSteps}`;
    }
}

function updateButtons() {
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');

    if (prevBtn) prevBtn.style.display = currentStep === 1 ? 'none' : 'inline-block';
    if (nextBtn) nextBtn.style.display = currentStep === totalSteps ? 'none' : 'inline-block';
    if (submitBtn) submitBtn.style.display = currentStep === totalSteps ? 'inline-block' : 'none';
}

function toggleEtnomedisin(show) {
    const form = document.getElementById('etnomedisinForm');
    if (form) form.style.display = show ? 'block' : 'none';
}

function toggleLainnyaRiwayat(checkbox) {
    const input = document.getElementById('riwayatLainnya');
    if (input) input.style.display = checkbox.checked ? 'block' : 'none';
}

function toggleLainnyaObat(checkbox) {
    const input = document.getElementById('obatLainnya');
    if (input) input.style.display = checkbox.checked ? 'block' : 'none';
}

function toggleLainnyaTujuan(checkbox) {
    const input = document.getElementById('tujuanLainnya');
    if (input) input.style.display = checkbox.checked ? 'block' : 'none';
}
