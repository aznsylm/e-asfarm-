<?= $this->extend('layouts/user_layout') ?>
<?= $this->section('content') ?>
<?php
$bulanId = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];
$formatTanggalId = static function (?string $tgl) use ($bulanId): string {
    if (! $tgl) {
        return '-';
    }
    $ts = strtotime($tgl);
    if (! $ts) {
        return $tgl;
    }
    return (int) date('j', $ts) . ' ' . $bulanId[(int) date('n', $ts)] . ' ' . date('Y', $ts);
};

$kotTotal  = max(1, (int) ($kotTotalModul ?? 12));
$kotLulus  = (int) ($kotLulusCount ?? 0);
$kotPersen = min(100, (int) round(($kotLulus / $kotTotal) * 100));
?>

<!-- Bagian 1: Sapaan Ringkas & Konteks Padukuhan -->
<div class="mb-3">
    <h1 class="mz-page-title mb-1">Halo, <?= esc($displayName ?? $user->username) ?></h1>
    <p class="text-muted small mb-0">
        <?php if (! empty($padukuhanName)): ?>
            Padukuhan <?= esc($padukuhanName) ?> · Pantau kelas dan riwayat kesehatan keluarga Anda di sini.
        <?php else: ?>
            Pantau kelas dan riwayat kesehatan keluarga Anda di sini.
        <?php endif; ?>
    </p>
</div>

<?php if (empty($padukuhanId)): ?>
<div class="mz-notice">
    <div>
        <strong>Padukuhan belum dipilih.</strong> Pilih Padukuhan di profil agar kader wilayah setempat dapat mendampingi Anda.
    </div>
    <a href="<?= base_url('pengguna/profil') ?>" class="btn btn-primary btn-sm">Lengkapi Profil</a>
</div>
<?php endif; ?>

<!-- Pengingat Kesehatan Klinis (Hanya Jika Ada) -->
<?php if (! empty($alerts)): ?>
<div class="mb-3 d-flex flex-column gap-2">
    <?php foreach ($alerts as $alert):
        $noticeClass = $alert['type'] === 'danger' ? 'mz-notice-danger' : ($alert['type'] === 'warning' ? 'mz-notice-warning' : '');
    ?>
    <div class="mz-notice <?= $noticeClass ?> mb-0">
        <div>
            <strong>Catatan Pemeriksaan:</strong> <?= esc($alert['message']) ?>
        </div>
        <a href="<?= base_url('pengguna/hubungi-kami') ?>" class="btn btn-light btn-sm border">Hubungi Kader</a>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Bagian 2: Kartu Utama Kelas Orang Tua + Kunjungan Terakhir / Konsultasi -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body d-flex flex-column justify-content-between gap-3">
                <?php if (! empty($kotProfil)): ?>
                    <div>
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <span class="mz-badge mz-badge-neutral">Kelas Orang Tua · <?= $kotTotal ?> Minggu</span>
                            <?php if (! empty($kotSertifikat)): ?>
                                <span class="mz-badge mz-badge-success">Lulus Sertifikat</span>
                            <?php endif; ?>
                        </div>
                        <h2 class="h5 mb-1">Progres Belajar Anda</h2>
                        <p class="text-muted small mb-3">
                            Anda telah menyelesaikan <strong><?= $kotLulus ?> dari <?= $kotTotal ?> minggu</strong> materi dan kuis singkat.
                        </p>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Capaian</span>
                            <strong><?= $kotPersen ?>%</strong>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 99px;">
                            <div class="progress-bar bg-primary" style="width: <?= $kotPersen ?>%;"></div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= base_url('pengguna/kelas-orang-tua') ?>" class="btn btn-primary btn-sm">Lanjutkan Belajar</a>
                        <?php if (! empty($kotSertifikat)): ?>
                            <a href="<?= base_url('pengguna/kelas-orang-tua/sertifikat/unduh') ?>" class="btn btn-outline-primary btn-sm">Unduh Sertifikat</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div>
                        <span class="mz-badge mz-badge-neutral mb-2">Program 12 Minggu</span>
                        <h2 class="h5 mb-1">Kelas Orang Tua E-Asfarm</h2>
                        <p class="text-muted small mb-0">
                            Ikuti panduan mingguan tumbuh kembang anak, penggunaan obat yang aman di rumah, dan konsultasi apoteker secara gratis.
                        </p>
                    </div>
                    <div>
                        <a href="<?= base_url('pengguna/kelas-orang-tua') ?>" class="btn btn-primary btn-sm">Mulai Kelas Orang Tua</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="mz-kpi-label">Kunjungan Monitoring Terakhir</div>
                    <div class="h5 mb-2"><?= $lastVisit ? esc($formatTanggalId($lastVisit)) : 'Belum ada catatan' ?></div>
                    <p class="text-muted small mb-0">
                        Butuh tanya keluhan kehamilan, balita, atau pemakaian obat? Hubungi kader Padukuhan atau apoteker E-Asfarm.
                    </p>
                </div>
                <a href="<?= base_url('pengguna/hubungi-kami') ?>" class="btn btn-outline-primary btn-sm w-100">Hubungi Kader &amp; Apoteker</a>
            </div>
        </div>
    </div>
</div>

<!-- Bagian 3: Ringkasan Riwayat Monitoring Kesehatan -->
<h2 class="h6 mb-3">Riwayat Monitoring Kesehatan</h2>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold">Ibu Hamil &amp; Menyusui</span>
                        <span class="mz-badge <?= $hasIbuHamil ? 'mz-badge-success' : 'mz-badge-neutral' ?>">
                            <?= $hasIbuHamil ? 'Tercatat' : 'Belum ada' ?>
                        </span>
                    </div>
                    <p class="text-muted small mb-0">
                        <?= $hasIbuHamil
                            ? 'Catatan pemeriksaan tekanan darah, berat badan, dan suplemen kehamilan.'
                            : 'Data akan muncul setelah pemeriksaan dicatat oleh kader wilayah Anda.' ?>
                    </p>
                </div>
                <?php if ($hasIbuHamil): ?>
                    <a href="<?= base_url('pengguna/monitoring') ?>" class="mz-kpi-link">Lihat Riwayat</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold">Balita &amp; Anak</span>
                        <span class="mz-badge <?= $hasBalita ? 'mz-badge-success' : 'mz-badge-neutral' ?>">
                            <?= $hasBalita ? 'Tercatat' : 'Belum ada' ?>
                        </span>
                    </div>
                    <p class="text-muted small mb-0">
                        <?= $hasBalita
                            ? 'Rekap berat badan, tinggi badan, status gizi, dan imunisasi anak.'
                            : 'Data akan muncul setelah pemeriksaan balita dicatat oleh kader.' ?>
                    </p>
                </div>
                <?php if ($hasBalita): ?>
                    <a href="<?= base_url('pengguna/monitoring-balita') ?>" class="mz-kpi-link">Lihat Riwayat</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold">Remaja</span>
                        <span class="mz-badge <?= $hasRemaja ? 'mz-badge-success' : 'mz-badge-neutral' ?>">
                            <?= $hasRemaja ? 'Tercatat' : 'Belum ada' ?>
                        </span>
                    </div>
                    <p class="text-muted small mb-0">
                        <?= $hasRemaja
                            ? 'Catatan pemeriksaan tinggi/berat badan, anemia, dan konsumsi TTD.'
                            : 'Data akan muncul setelah pemeriksaan remaja dicatat oleh kader.' ?>
                    </p>
                </div>
                <?php if ($hasRemaja): ?>
                    <a href="<?= base_url('pengguna/monitoring-remaja') ?>" class="mz-kpi-link">Lihat Riwayat</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
