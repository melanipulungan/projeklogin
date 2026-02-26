<style>
    .card {
        background: white;
        padding: 20px;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .btn {
        padding: 8px 12px;
        text-decoration: none;
        border-radius: 4px;
        color: white;
        font-size: 14px;
        border: none;
        cursor: pointer;
    }

    .btn-tambah  { background: #27ae60; }
    .btn-edit    { background: #2980b9; }
    .btn-hapus   { background: #c0392b; }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: center;
    }

    th {
        background: #f8f8f8;
    }

    .grand-total-box {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    .grand-total-box table {
        width: auto;
        min-width: 300px;
    }

    .grand-total-box td {
        padding: 8px 16px;
        text-align: right;
    }

    .grand-total-box .total-row td {
        font-weight: bold;
        font-size: 16px;
        background: #2c3e50;
        color: white;
        border-radius: 0 0 6px 6px;
    }

    .badge-lunas {
        background: #27ae60;
        color: white;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 12px;
    }

    .badge-belum {
        background: #e67e22;
        color: white;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 12px;
    }
</style>

<div class="card">
    <div class="card-header">
        <h3>List Transaksi</h3>
        <a href="dashboard.php?page=tambah-transaksi&group=transaksi" class="btn btn-tambah">+ Tambah Transaksi</a>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Kode Transaksi</th>
            <th>Tanggal</th>
            <th>Kode Pelanggan</th>
            <th>Nama Pelanggan</th>
            <th>Item</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $grand_total = 0;
        $subtotal_lunas = 0;
        $subtotal_belum = 0;

        if (!empty($_SESSION['transaksi'])) {
            $i = 1;
            foreach ($_SESSION['transaksi'] as $trx) {
                // Ambil nilai dengan default agar tidak ada Undefined key warning
                $kode_transaksi = $trx['kode_transaksi'] ?? '-';
                $tanggal        = $trx['tanggal']        ?? '-';
                $kode_pelanggan = $trx['kode_pelanggan'] ?? '-';
                $nama_pelanggan = $trx['nama_pelanggan'] ?? '-';
                $item           = $trx['item']           ?? '-';
                $jumlah         = isset($trx['jumlah'])        ? (int) $trx['jumlah']        : 0;
                $harga_satuan   = isset($trx['harga_satuan'])  ? (int) $trx['harga_satuan']  : 0;
                $status         = $trx['status']         ?? 'Belum Lunas';

                $total        = $jumlah * $harga_satuan;
                $grand_total += $total;

                if ($status === 'Lunas') {
                    $subtotal_lunas += $total;
                } else {
                    $subtotal_belum += $total;
                }

                $badge = $status === 'Lunas'
                    ? "<span class='badge-lunas'>Lunas</span>"
                    : "<span class='badge-belum'>Belum Lunas</span>";

                echo "<tr>";
                echo "<td>" . $i++ . "</td>";
                echo "<td>" . htmlspecialchars($kode_transaksi) . "</td>";
                echo "<td>" . htmlspecialchars($tanggal) . "</td>";
                echo "<td>" . htmlspecialchars($kode_pelanggan) . "</td>";
                echo "<td>" . htmlspecialchars($nama_pelanggan) . "</td>";
                echo "<td>" . htmlspecialchars($item) . "</td>";
                echo "<td>" . $jumlah . "</td>";
                echo "<td>Rp " . number_format($harga_satuan, 0, ',', '.') . "</td>";
                echo "<td>Rp " . number_format($total, 0, ',', '.') . "</td>";
                echo "<td>$badge</td>";
                echo "<td>
                    <a href='dashboard.php?page=edit-transaksi&group=transaksi&kode_transaksi=" . urlencode($kode_transaksi) . "' class='btn btn-edit'>Edit</a>
                    <a href='dashboard.php?page=delete-transaksi&group=transaksi&kode_transaksi=" . urlencode($kode_transaksi) . "' class='btn btn-hapus'
                       onclick=\"return confirm('Yakin hapus transaksi ini?')\">Hapus</a>
                </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='11'>Belum Ada Data Transaksi</td></tr>";
        }
        ?>
    </table>

    <!-- Grand Total -->
    <div class="grand-total-box">
        <table>
            <tr>
                <td>Subtotal Lunas</td>
                <td><strong>Rp <?php echo number_format($subtotal_lunas, 0, ',', '.'); ?></strong></td>
            </tr>
            <tr>
                <td>Subtotal Belum Lunas</td>
                <td><strong>Rp <?php echo number_format($subtotal_belum, 0, ',', '.'); ?></strong></td>
            </tr>
            <tr class="total-row">
                <td>GRAND TOTAL</td>
                <td>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></td>
            </tr>
        </table>
    </div>
</div>
