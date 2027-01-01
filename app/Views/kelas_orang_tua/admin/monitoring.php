<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('info')): ?>
    <div class="alert alert-info alert-dismissible fade show">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        <?= esc(session()->getFlashdata('info')) ?>
    </div>
<?php endif; ?>

<!-- Statistik Ringkas -->
<div class="row">
    <div class="col-md-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= (int) $stats['total_peserta'] ?></h3>
                <p>Total Peserta Kelas</p>
            </div>
            <div class="icon"><i class="bi bi-people"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= (int) $stats['total_lulus'] ?></h3>
                <p>Lulus &amp; Bersertifikat</p>
            </div>
            <div class="icon"><i class="bi bi-award"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= number_format((float) $stats['rata_skor'], 1) ?>%</h3>
                <p>Rata-rata Skor Mini Quiz</p>
            </div>
            <div class="icon"><i class="bi bi-graph-up"></i></div>
        </div>
    </div>
</div>

<!-- Filter & Ekspor -->
<div class="card card-outline card-primary">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="card-title font-weight-bold">
            Rekap Progres Peserta
            <?php if (! $isSuperAdmin): ?>
                <span class="mz-badge mz-badge-neutral ms-2">Padukuhan Anda</span>
            <?php endif; ?>
        </h3>
        <div>
            <?php
                $exportQuery = http_build_query(array_filter([
                    'padukuhan_id' => $isSuperAdmin ? $selectedPad : null,
                    'status'       => $statusFilter !== '' ? $statusFilter : null,
                    'keaktifan'    => ($keaktifanFilter ?? '') !== '' ? $keaktifanFilter : null,
                    'q'            => ($search ?? '') !== '' ? $search : null,
                ], static fn ($v) => $v !== null && $v !== ''));
                $exportUrl = base_url('admin/kelola-kelas/ekspor-monitoring') . ($exportQuery ? '?' . $exportQuery : '');
            ?>
            <a href="<?= $exportUrl ?>" class="btn btn-sm btn-success">
                <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel (4 Sheet)
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="get" action="<?= base_url('admin/kelola-kelas') ?>" class="row g-2 align-items-end mb-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Cari Peserta</label>
                <input type="search" name="q" data-live-search class="form-control form-control-sm"
                       value="<?= esc($search ?? '') ?>"
                       placeholder="Ketik nama orang tua, anak, atau email...">
            </div>
            <?php if ($isSuperAdmin): ?>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Filter Padukuhan</label>
                    <select name="padukuhan_id" data-auto-filter class="form-select form-select-sm">
                        <option value="">Semua Padukuhan</option>
                        <option value="unassigned" <?= $selectedPad === 'unassigned' ? 'selected' : '' ?>>Belum Memilih Padukuhan</option>
                        <?php foreach ($padukuhanList as $p): ?>
                            <option value="<?= (int) $p['id'] ?>" <?= (string) $selectedPad === (string) $p['id'] ? 'selected' : '' ?>>
                                <?= esc($p['nama_padukuhan']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Status Kelulusan</label>
                <select name="status" data-auto-filter class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="berjalan" <?= $statusFilter === 'berjalan' ? 'selected' : '' ?>>Sedang Berjalan</option>
                    <option value="lulus" <?= $statusFilter === 'lulus' ? 'selected' : '' ?>>Sudah Lulus &amp; Sertifikat</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Keaktifan</label>
                <select name="keaktifan" data-auto-filter class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="tepat_waktu" <?= ($keaktifanFilter ?? '') === 'tepat_waktu' ? 'selected' : '' ?>>Tepat Waktu</option>
                    <option value="tertinggal" <?= ($keaktifanFilter ?? '') === 'tertinggal' ? 'selected' : '' ?>>Tertinggal</option>
                    <option value="tidak_aktif" <?= ($keaktifanFilter ?? '') === 'tidak_aktif' ? 'selected' : '' ?>>Tidak Aktif &gt;14 Hari</option>
                    <option value="lulus" <?= ($keaktifanFilter ?? '') === 'lulus' ? 'selected' : '' ?>>Selesai (Lulus)</option>
                </select>
            </div>
            <?php if (($search ?? '') !== '' || ($selectedPad ?? '') !== '' || $statusFilter !== '' || ($keaktifanFilter ?? '') !== ''): ?>
            <div class="col-auto">
                <a href="<?= base_url('admin/kelola-kelas') ?>" class="btn btn-sm btn-light border">Reset</a>
            </div>
            <?php endif; ?>
        </form>

        <?php
        $buildWaReminder = static function (array $p, int $totalModulAktif): ?array {
            $digits = preg_replace('/[^0-9]/', '', (string) ($p['no_wa'] ?? ''));
            if ($digits === '' || strlen($digits) < 9) {
                return null;
            }
            if (str_starts_with($digits, '0')) {
                $digits = '62' . substr($digits, 1);
            } elseif (! str_starts_with($digits, '62')) {
                $digits = '62' . $digits;
            }

            $nama          = trim((string) ($p['nama_ortu'] ?? 'Peserta'));
            $modulLulus    = (int) ($p['modul_lulus'] ?? 0);
            $pekanBerjalan = max(1, (int) ($p['pekan_berjalan'] ?? 1));
            $nextWeek      = min(max(1, $totalModulAktif), $modulLulus + 1);
            $sisa          = max(0, $totalModulAktif - $modulLulus);
            $sudahSelesai  = ! empty($p['nomor_sertifikat']) || ($totalModulAktif > 0 && $modulLulus >= $totalModulAktif);

            if ($sudahSelesai) {
                $kondisi = 'Selesai 100% — Ucapan Selamat & Unduh Sertifikat';
                $pesan   = "Assalamualaikum / Selamat pagi Ibu/Bapak {$nama},\n\n"
                    . "Selamat atas keberhasilan menyelesaikan seluruh {$totalModulAktif} minggu materi Kelas Orang Tua E-Asfarm. "
                    . "Sertifikat kelulusan resmi Anda sudah tersedia dan dapat diunduh langsung melalui menu Kelas Orang Tua pada akun E-Asfarm Anda.\n\n"
                    . "Terima kasih atas komitmen dan partisipasi aktifnya dalam mendampingi kesehatan anak.\n"
                    . "Salam sehat,\nTim E-Asfarm";
            } elseif ($modulLulus === 0) {
                $kondisi = 'Belum Memulai — Pengingat Mulai Minggu 1';
                $pesan   = "Assalamualaikum / Selamat pagi Ibu/Bapak {$nama},\n\n"
                    . "Kami mengingatkan bahwa akun Kelas Orang Tua E-Asfarm Anda sudah aktif. "
                    . "Saat ini Anda belum memulai materi Minggu 1. Mari luangkan waktu sekitar 10 menit pekan ini untuk mempelajari materi Minggu 1 dan menyelesaikan kuis singkatnya agar pembelajaran berjalan rutin setiap pekan.\n\n"
                    . "Terima kasih,\nTim E-Asfarm";
            } elseif ($modulLulus < $pekanBerjalan) {
                $kondisi = 'Tertinggal Pekan Berjalan — Pengingat Halus';
                $pesan   = "Assalamualaikum / Selamat pagi Ibu/Bapak {$nama},\n\n"
                    . "Saat ini jadwal Kelas Orang Tua E-Asfarm Anda sudah memasuki pekan ke-{$pekanBerjalan}, sementara progres Anda berada di {$modulLulus} dari {$totalModulAktif} minggu. "
                    . "Kami mengingatkan secara halus agar segera menyelesaikan materi dan kuis Minggu {$nextWeek} sebelum berpindah pekan supaya materi tidak menumpuk di minggu berikutnya.\n\n"
                    . "Apabila ada kendala saat mengakses materi, silakan balas pesan ini.\n"
                    . "Salam sehat,\nTim E-Asfarm";
            } else {
                $kondisi = 'Progres Baik / Hampir Selesai — Apresiasi & Pengingat';
                $pesan   = "Assalamualaikum / Selamat pagi Ibu/Bapak {$nama},\n\n"
                    . "Terima kasih dan apresiasi atas kedisiplinan Anda dalam mengikuti Kelas Orang Tua E-Asfarm. "
                    . "Progres Anda saat ini sudah mencapai {$modulLulus} dari {$totalModulAktif} minggu (tersisa {$sisa} minggu lagi). "
                    . "Mari lanjutkan materi Minggu {$nextWeek} pada pekan berjalan agar kelas dapat tuntas tepat waktu dan memperoleh sertifikat resmi.\n\n"
                    . "Salam sehat,\nTim E-Asfarm";
            }

            return [
                'url'     => 'https://wa.me/' . $digits . '?text=' . rawurlencode($pesan),
                'kondisi' => $kondisi,
                'wa'      => (string) ($p['no_wa'] ?? ''),
            ];
        };
        ?>

        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th style="width: 44px;">#</th>
                        <th>Nama Orang Tua</th>
                        <th class="text-center" style="width: 96px;">Pengingat WA</th>
                        <th>Padukuhan</th>
                        <th>Anak (Usia)</th>
                        <th>Progres Modul</th>
                        <th class="text-center">Rata-rata Skor</th>
                        <th class="text-center">Keaktifan</th>
                        <th class="text-center">Sertifikat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pesertaList)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">Belum ada peserta Kelas Orang Tua pada filter ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php $rowOffset = ((int) ($currentPage ?? 1) - 1) * 10; ?>
                        <?php foreach ($pesertaList as $idx => $p): ?>
                            <?php
                                $waInfo = $buildWaReminder($p, (int) $totalModulAktif);
                                $kKode  = (string) ($p['status_keaktifan'] ?? 'tepat_waktu');
                                $kLabel = (string) ($p['status_keaktifan_label'] ?? 'Tepat Waktu');
                                $kClass = match ($kKode) {
                                    'lulus'       => 'mz-badge-success',
                                    'tidak_aktif' => 'mz-badge-danger',
                                    'tertinggal'  => 'mz-badge-warning',
                                    default       => 'mz-badge-neutral',
                                };
                            ?>
                            <tr>
                                <td><?= $rowOffset + $idx + 1 ?></td>
                                <td>
                                    <strong><?= esc($p['nama_ortu']) ?></strong>
                                    <small class="d-block text-muted"><?= esc($p['email'] ?? '-') ?></small>
                                </td>
                                <td class="text-center">
                                    <?php if ($waInfo !== null): ?>
                                        <a href="<?= esc($waInfo['url']) ?>"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-outline-success"
                                           title="<?= esc($waInfo['kondisi'] . ' (' . $waInfo['wa'] . ')') ?>"
                                           aria-label="Kirim pengingat WhatsApp ke <?= esc($p['nama_ortu']) ?>">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small" title="Nomor WhatsApp belum diisi">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (! empty($p['nama_padukuhan'])): ?>
                                        <?= esc($p['nama_padukuhan']) ?>
                                    <?php else: ?>
                                        <span class="mz-badge mz-badge-warning">Belum Memilih</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($p['nama_anak']) ?>
                                    <?php if ($p['usia_bulan'] !== null): ?>
                                        <small class="text-muted">(<?= (int) $p['usia_bulan'] ?> bln)</small>
                                    <?php endif; ?>
                                </td>
                                <td style="min-width: 140px;">
                                    <div class="small fw-semibold"><?= (int) $p['modul_lulus'] ?> / <?= (int) $totalModulAktif ?> Minggu (<?= (int) $p['persen'] ?>%)</div>
                                    <div class="progress progress-xs mt-1">
                                        <div class="progress-bar bg-primary" style="width: <?= (int) $p['persen'] ?>%"></div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?= $p['rata_skor'] !== null ? number_format((float) $p['rata_skor'], 1) . '%' : '-' ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <span class="mz-badge <?= $kClass ?>"><?= esc($kLabel) ?></span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?php if (! empty($p['nomor_sertifikat'])): ?>
                                        <span class="mz-badge mz-badge-success"><?= esc($p['nomor_sertifikat']) ?></span>
                                    <?php else: ?>
                                        <span class="mz-badge mz-badge-neutral">Belum</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?php if ($kKode !== 'lulus'): ?>
                                        <button type="button"
                                                class="btn btn-light btn-sm border js-reset-jadwal"
                                                data-id="<?= (int) $p['id'] ?>"
                                                data-nama="<?= esc($p['nama_ortu']) ?>"
                                                title="Mulai ulang jadwal ke pekan aktif tanpa menghapus nilai lulus"
                                                aria-label="Mulai ulang jadwal">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (! empty($pagerLinks)): ?>
    <div class="card-footer">
        <?= $pagerLinks ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-reset-jadwal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id   = btn.getAttribute('data-id');
            var nama = btn.getAttribute('data-nama') || 'peserta ini';
            window.showConfirm({
                title: 'Mulai Ulang Jadwal Belajar?',
                message: 'Jadwal pekan berjalan untuk ' + nama + ' akan diselaraskan kembali ke pekan aktif saat ini. Seluruh nilai kuis dan progres lulus tetap tersimpan.',
                confirmText: 'Ya, Atur Ulang',
                variant: 'primary',
                onConfirm: function () {
                    return $.post('<?= base_url('admin/kelola-kelas/peserta/reset-jadwal') ?>/' + id)
                        .done(function (res) {
                            window.showToast('success', (res && res.pesan) || 'Jadwal peserta berhasil diatur ulang.');
                            setTimeout(function () { window.location.reload(); }, 650);
                        })
                        .fail(function (xhr) {
                            window.showToast('error', (xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal mengatur ulang jadwal.');
                        });
                }
            });
        });
    });
});
</script>
<?= $this->endSection() ?>
