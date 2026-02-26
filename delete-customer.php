<?php
$kode_pelanggan = $_GET['kode_pelanggan'] ?? '';
foreach ($_SESSION['customers'] as $index => $customer) {
    if ($customer['kode_pelanggan'] === $kode_pelanggan) {
        unset ($_SESSION['customers'][$index]);
        header("Location: dashboard.php?page=customers&group=pelanggan");
        break;
    }
}