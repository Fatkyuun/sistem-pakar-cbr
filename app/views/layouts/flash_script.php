<?php
/**
 * app/views/layouts/flash_script.php — potongan skrip SweetAlert2
 * untuk menampilkan pesan flash. Dipakai footer.php dan admin_footer.php.
 * Variabel: $flashes (array tipe+pesan atau kosong).
 */
if (!empty($flashes)) :
    $ikon = ['sukses' => 'success', 'galat' => 'error', 'peringatan' => 'warning', 'info' => 'info'];
    // JSON_HEX_* mencegah teks seperti "</script>" (mis. dari nama pengguna)
    // keluar dari blok <script> (anti XSS).
    $jsonAman = JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php foreach ($flashes as $f): ?>
    Swal.fire({
        icon: <?= json_encode($ikon[$f['tipe']] ?? 'info', $jsonAman) ?>,
        title: <?= json_encode((string) $f['pesan'], $jsonAman) ?>,
        timer: 4000,
        timerProgressBar: true
    });
    <?php endforeach; ?>
});
</script>
<?php endif; ?>
