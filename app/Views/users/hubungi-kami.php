<?= $this->extend('layouts/user_layout') ?>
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
    return str_starts_with($digits, '62') ? '0' . substr($digits, 2) : $digits;
};
?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header" style="background:#13253A;color:#fff;">
                <h3 class="card-title"><i class="bi bi-telephone mr-2"></i>Hubungi Tenaga Ahli E-Asfarm</h3>
            </div>
            <div class="card-body">
                <p class="text-muted mb-0">Jika Anda memiliki pertanyaan atau membutuhkan konsultasi kesehatan, silakan hubungi tenaga ahli kami melalui kontak WhatsApp di bawah ini.</p>
            </div>
        </div>
    </div>
</div>

<?php if (isset($adminContacts) && ! empty($adminContacts)): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header" style="background:#13253A;color:#fff;">
                <h3 class="card-title">Admin Padukuhan <?= esc($padukuhanName) ?></h3>
            </div>
            <div class="card-body">
                <?php foreach ($adminContacts as $admin): ?>
                <div class="row align-items-center <?= $admin !== end($adminContacts) ? 'mb-3 pb-3 border-bottom' : '' ?>">
                    <div class="col-md-8 col-12 mb-2 mb-md-0">
                        <h5 class="font-weight-bold mb-1"><?= esc($admin['full_name'] ?: $admin['username']) ?></h5>
                        <p class="text-muted mb-0"><?= esc($admin['phone_number']) ?></p>
                    </div>
                    <div class="col-md-4 col-12 text-md-right">
                        <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $admin['phone_number'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-block">
                            <i class="bi bi-whatsapp mr-1"></i> Hubungi Admin
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="card h-100">
            <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                    <img src="<?= base_url('assets/images/frontend-pages/Nurul.webp') ?>" alt="<?= esc($waKlinis['nama']) ?>" loading="lazy" decoding="async" class="rounded-circle mb-3" style="width:130px;height:130px;object-fit:cover;">
                    <h5 class="font-weight-bold"><?= esc($waKlinis['nama']) ?></h5>
                    <p class="text-muted mb-2">Apoteker Klinis</p>
                    <p class="text-muted small mb-3"><i class="bi bi-telephone mr-1"></i><?= esc($fmtLocal($waKlinis['nomor'])) ?></p>
                </div>
                <a href="https://wa.me/<?= esc($waKlinis['nomor']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-block">
                    <i class="bi bi-whatsapp mr-1"></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="card h-100">
            <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                    <img src="<?= base_url('assets/images/frontend-pages/Emelda.webp') ?>" alt="<?= esc($waEtno['nama']) ?>" loading="lazy" decoding="async" class="rounded-circle mb-3" style="width:130px;height:130px;object-fit:cover;">
                    <h5 class="font-weight-bold"><?= esc($waEtno['nama']) ?></h5>
                    <p class="text-muted mb-2">Apoteker Bidang Etnomedisin</p>
                    <p class="text-muted small mb-3"><i class="bi bi-telephone mr-1"></i><?= esc($fmtLocal($waEtno['nomor'])) ?></p>
                </div>
                <a href="https://wa.me/<?= esc($waEtno['nomor']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-block">
                    <i class="bi bi-whatsapp mr-1"></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="card h-100">
            <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                    <img src="<?= base_url('assets/images/frontend-pages/Eliza.webp') ?>" alt="apt. Eliza Dwinta" loading="lazy" decoding="async" class="rounded-circle mb-3" style="width:130px;height:130px;object-fit:cover;">
                    <h5 class="font-weight-bold">apt. Eliza Dwinta, M.Pharm.Sci</h5>
                    <p class="text-muted mb-2">Apoteker Bidang Kesehatan Mental</p>
                    <p class="text-muted small mb-3"><i class="bi bi-telephone mr-1"></i>082226351616</p>
                </div>
                <a href="https://wa.me/6282226351616" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-block">
                    <i class="bi bi-whatsapp mr-1"></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="card h-100">
            <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                    <img src="<?= base_url('assets/images/frontend-pages/Silvia.webp') ?>" alt="Silvia Rizki Syah Putri" loading="lazy" decoding="async" class="rounded-circle mb-3" style="width:130px;height:130px;object-fit:cover;">
                    <h5 class="font-weight-bold">Silvia Rizki Syah Putri, S.Tr.Keb., M.Keb</h5>
                    <p class="text-muted mb-2">Bidan</p>
                    <p class="text-muted small mb-3"><i class="bi bi-telephone mr-1"></i>088233780554</p>
                </div>
                <a href="https://wa.me/6288233780554" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-block">
                    <i class="bi bi-whatsapp mr-1"></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="card h-100">
            <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                    <img src="<?= base_url('assets/images/frontend-pages/Adelia.webp') ?>" alt="Adelia Kholila Putri" loading="lazy" decoding="async" class="rounded-circle mb-3" style="width:130px;height:130px;object-fit:cover;">
                    <h5 class="font-weight-bold">Adelia Kholila Putri, S.Keb</h5>
                    <p class="text-muted mb-2">Bidan</p>
                    <p class="text-muted small mb-3"><i class="bi bi-telephone mr-1"></i>081297161149</p>
                </div>
                <a href="https://wa.me/6281297161149" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-block">
                    <i class="bi bi-whatsapp mr-1"></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12 mb-3">
        <div class="card h-100">
            <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                    <img src="<?= base_url('assets/images/frontend-pages/Indah.webp') ?>" alt="Wiji Indah Lestari" loading="lazy" decoding="async" class="rounded-circle mb-3" style="width:130px;height:130px;object-fit:cover;">
                    <h5 class="font-weight-bold">Wiji Indah Lestari, S.Gz., M.K.M</h5>
                    <p class="text-muted mb-2">Ahli Gizi</p>
                    <p class="text-muted small mb-3"><i class="bi bi-telephone mr-1"></i>082293679312</p>
                </div>
                <a href="https://wa.me/6282293679312" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-block">
                    <i class="bi bi-whatsapp mr-1"></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="alert alert-info">
            <h5><i class="bi bi-info-circle mr-1"></i> Informasi Layanan</h5>
            <ul class="mb-0">
                <li>Layanan konsultasi tersedia pada hari kerja (Senin - Jumat).</li>
                <li>Waktu respon maksimal 1x24 jam.</li>
                <li>Untuk kondisi darurat, segera hubungi fasilitas kesehatan terdekat.</li>
                <li>Konsultasi bersifat gratis dan rahasia.</li>
            </ul>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
