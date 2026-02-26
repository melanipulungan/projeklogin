<?php
$kode_transaksi = $_GET['kode_transaksi'] ?? '';

if (!empty($kode_transaksi) && isset($_SESSION['transaksi'])) {
    foreach ($_SESSION['transaksi'] as $index => $trx) {
        if ($trx['kode_transaksi'] === $kode_transaksi) {
            unset($_SESSION['transaksi'][$index]);
            // Re-index array
            $_SESSION['transaksi'] = array_values($_SESSION['transaksi']);
            break;
        }
    }
}

header("Location: dashboard.php?page=transaksi&group=transaksi");
exit;
