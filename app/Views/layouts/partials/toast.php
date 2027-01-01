<!-- Global Toast Container (Bootstrap 5) -->
<div id="mzToastContainer" class="mz-toast-container" aria-live="polite" aria-atomic="true"></div>

<?php
$flashToasts = [];
if ($msg = session()->getFlashdata('success')) {
    $flashToasts[] = ['type' => 'success', 'message' => (string) $msg];
}
if ($msg = session()->getFlashdata('error')) {
    $flashToasts[] = ['type' => 'error', 'message' => (string) $msg];
}
if ($msg = session()->getFlashdata('warning')) {
    $flashToasts[] = ['type' => 'warning', 'message' => (string) $msg];
}
if ($msg = session()->getFlashdata('info')) {
    $flashToasts[] = ['type' => 'info', 'message' => (string) $msg];
}
$flashErrors = session()->getFlashdata('errors');
if (is_array($flashErrors) && ! empty($flashErrors)) {
    $flashToasts[] = ['type' => 'error', 'message' => implode(' • ', array_map('strval', array_slice($flashErrors, 0, 3)))];
}
?>
<?php if (! empty($flashToasts)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var items = <?= json_encode($flashToasts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    items.forEach(function (item) {
        if (typeof window.showToast === 'function') {
            window.showToast(item.type, item.message);
        }
    });
});
</script>
<?php endif; ?>
