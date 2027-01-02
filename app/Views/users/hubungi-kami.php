<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('styles') ?>
<style>
.hk-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 0.75rem;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
}
.hk-card:hover {
    border-color: rgba(14, 122, 230, 0.35);
    box-shadow: 0 6px 20px rgba(19, 37, 58, 0.06);
}
.hk-avatar-photo {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #EAF3FE;
    flex-shrink: 0;
}
.hk-avatar-initial {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #EAF3FE;
    color: #0E7AE6;
    font-weight: 700;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.hk-role-pill {
    display: inline-block;
    font-size: 0.75rem;
    font-weight: 600;
    color: #0E7AE6;
    background: #EAF3FE;
    padding: 0.2rem 0.6rem;
    border-radius: 99px;
}
.hk-wa-btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    font-weight: 600;
    border-radius: 0.55rem;
}
.hk-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.75rem;
}
.hk-info-tile {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 0.6rem;
    padding: 0.75rem 0.9rem;
}
@media (max-width: 767.98px) {
    .hk-avatar-photo {
        width: 72px;
        height: 72px;
    }
    .hk-info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$waKlinis = $apotekerList['klinis'] ?? [
    'nama'  => 'apt. Nurul Kusumawardani, M.Farm',
    'nomor' => '6281902808231',
];
$waEtno = $apotekerList['etnomedisin'] ?? [
    'nama'  => 'apt. Emelda, M.Farm',
    'nomor' => '6285752334536',
];

$fmtLocal = static function (string $num): string {
    $digits = preg_replace('/[^0-9]/', '', $num) ?? '';
    if (str_starts_with($digits, '62')) {
        $digits = '0' . substr($digits, 2);
    }
    if (strlen($digits) >= 10) {
        return substr($digits, 0, 4) . '-' . substr($digits, 4, 4) . '-' . substr($digits, 8);
    }
    return $digits;
};

$toWaNumber = static function (string $num): string {
    $digits = preg_replace('/[^0-9]/', '', $num) ?? '';
    if (str_starts_with($digits, '0')) {
        return '62' . substr($digits, 1);
    }
    return $digits;
};

$namaPasien = trim((string) ($displayName ?? ''));
$sapaNama   = $namaPasien !== '' ? "Saya {$namaPasien}" : 'Saya pengguna E-Asfarm';

$waUrlKlinis = 'https://wa.me/' . $toWaNumber((string) $waKlinis['nomor']) . '?text=' . rawurlencode(
    "Halo {$waKlinis['nama']}, {$sapaNama} dari layanan E-Asfarm. Saya ingin berkonsultasi mengenai penggunaan obat untuk keluarga."
);
$waUrlEtno = 'https://wa.me/' . $toWaNumber((string) $waEtno['nomor']) . '?text=' . rawurlencode(
    "Halo {$waEtno['nama']}, {$sapaNama} dari layanan E-Asfarm. Saya ingin berkonsultasi mengenai perawatan tradisional dan herbal untuk keluarga."
);
?>

<!-- Pengantar Ringkas -->
<div class="mb-3">
    <p class="text-muted small mb-0">
        Pilih kontak di bawah untuk berkonsultasi langsung melalui WhatsApp dengan Apoteker E-Asfarm atau Admin Padukuhan Anda.
    </p>
</div>

<!-- Bagian 1: Kontak Apoteker E-Asfarm (2 Kontak Utama) -->
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-semibold text-dark mb-0">Konsultasi Apoteker E-Asfarm</h6>
        <span class="small text-muted">Gratis &amp; Rahasia</span>
    </div>

    <div class="row g-3">
        <!-- Apoteker 1: Klinis -->
        <div class="col-md-6">
            <div class="hk-card h-100 p-3 p-sm-4 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="<?= base_url('assets/images/frontend-pages/Nurul.webp') ?>"
                         alt="<?= esc($waKlinis['nama']) ?>"
                         loading="lazy" decoding="async"
                         class="hk-avatar-photo">
                    <div class="min-w-0">
                        <span class="hk-role-pill mb-1">Apoteker Klinis</span>
                        <h5 class="fw-bold text-dark mb-1 fs-6"><?= esc($waKlinis['nama']) ?></h5>
                        <div class="small text-muted"><?= esc($fmtLocal((string) $waKlinis['nomor'])) ?></div>
                    </div>
                </div>
                <div>
                    <p class="small text-muted mb-3">
                        Konsultasi dosis obat apotek/dokter, aturan minum, dan keamanan obat keluarga.
                    </p>
                    <a href="<?= esc($waUrlKlinis, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success w-100 hk-wa-btn">
                        <i class="bi bi-whatsapp"></i> Chat via WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <!-- Apoteker 2: Etnomedisin -->
        <div class="col-md-6">
            <div class="hk-card h-100 p-3 p-sm-4 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="<?= base_url('assets/images/frontend-pages/Emelda.webp') ?>"
                         alt="<?= esc($waEtno['nama']) ?>"
                         loading="lazy" decoding="async"
                         class="hk-avatar-photo">
                    <div class="min-w-0">
                        <span class="hk-role-pill mb-1">Apoteker Etnomedisin</span>
                        <h5 class="fw-bold text-dark mb-1 fs-6"><?= esc($waEtno['nama']) ?></h5>
                        <div class="small text-muted"><?= esc($fmtLocal((string) $waEtno['nomor'])) ?></div>
                    </div>
                </div>
                <div>
                    <p class="small text-muted mb-3">
                        Konsultasi pemanfaatan herbal, obat tradisional, dan perawatan pendukung di rumah.
                    </p>
                    <a href="<?= esc($waUrlEtno, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success w-100 hk-wa-btn">
                        <i class="bi bi-whatsapp"></i> Chat via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bagian 2: Kontak Admin Padukuhan Pasien -->
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-semibold text-dark mb-0">
            Admin Padukuhan<?= ! empty($padukuhanName) ? ' — ' . esc($padukuhanName) : '' ?>
        </h6>
        <span class="small text-muted">Pendamping Wilayah</span>
    </div>

    <?php if (! empty($adminContacts)): ?>
        <div class="hk-card p-3 p-sm-4">
            <?php foreach ($adminContacts as $idx => $admin): ?>
                <?php
                    $admName  = trim((string) ($admin['full_name'] ?: $admin['username']));
                    $admPhone = trim((string) ($admin['phone_number'] ?? ''));
                    $admWaNum = $toWaNumber($admPhone);
                    $admWaUrl = $admWaNum !== ''
                        ? 'https://wa.me/' . $admWaNum . '?text=' . rawurlencode("Halo {$admName}, {$sapaNama} dari Padukuhan " . ($padukuhanName ?: '') . ". Saya ingin menanyakan informasi terkait layanan E-Asfarm.")
                        : '';
                ?>
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 <?= $idx < count($adminContacts) - 1 ? 'pb-3 mb-3 border-bottom' : '' ?>">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <div class="hk-avatar-initial"><?= esc(strtoupper(substr($admName, 0, 2))) ?></div>
                        <div class="min-w-0">
                            <div class="fw-semibold text-dark text-truncate"><?= esc($admName) ?></div>
                            <div class="small text-muted">
                                Admin Padukuhan <?= esc($padukuhanName ?: '') ?>
                                <?php if ($admPhone !== ''): ?>
                                    · <?= esc($fmtLocal($admPhone)) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if ($admWaUrl !== ''): ?>
                        <a href="<?= esc($admWaUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success btn-sm hk-wa-btn px-3 flex-shrink-0">
                            <i class="bi bi-whatsapp"></i> Hubungi Admin
                        </a>
                    <?php else: ?>
                        <span class="small text-muted">Nomor belum tersedia</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php elseif (empty($hasPadukuhan)): ?>
        <div class="hk-card p-3 p-sm-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <div class="fw-semibold text-dark small mb-1">Padukuhan belum dipilih</div>
                <div class="small text-muted">Pilih Padukuhan di profil Anda agar nomor kontak Admin Padukuhan setempat muncul di sini.</div>
            </div>
            <a href="<?= base_url('pengguna/profil') ?>" class="btn btn-primary btn-sm flex-shrink-0">Pilih di Profil</a>
        </div>
    <?php else: ?>
        <div class="hk-card p-3 p-sm-4">
            <div class="small text-muted">Kontak Admin untuk Padukuhan <strong><?= esc($padukuhanName) ?></strong> belum terdaftar saat ini. Silakan hubungi Apoteker E-Asfarm di atas.</div>
        </div>
    <?php endif; ?>
</div>

<!-- Bagian 3: Informasi Layanan Ringkas -->
<div class="hk-card p-3 p-sm-4">
    <h6 class="fw-semibold text-dark mb-3">Informasi Layanan</h6>
    <div class="hk-info-grid">
        <div class="hk-info-tile">
            <div class="small fw-semibold text-dark mb-1">Jam Layanan</div>
            <div class="small text-muted">Hari kerja (Senin – Jumat), waktu respons maksimal 1×24 jam.</div>
        </div>
        <div class="hk-info-tile">
            <div class="small fw-semibold text-dark mb-1">Kondisi Darurat</div>
            <div class="small text-muted">Segera kunjungi Puskesmas, IGD, atau fasilitas kesehatan terdekat.</div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
