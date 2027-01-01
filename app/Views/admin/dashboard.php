<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<?php if (($userRole ?? 'admin') === 'superadmin'): ?>
    <?= view('admin/partials/dashboard_superadmin') ?>
<?php else: ?>
    <?= view('admin/partials/dashboard_padukuhan') ?>
<?php endif; ?>

<?= $this->endSection() ?>
