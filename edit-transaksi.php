<?php
$kode_transaksi = $_GET['kode_transaksi'] ?? '';
$trx_edit  = null;
$trx_index = null;

// Cari transaksi berdasarkan kode
if (isset($_SESSION['transaksi'])) {
    foreach ($_SESSION['transaksi'] as $index => $trx) {
        if ($trx['kode_transaksi'] === $kode_transaksi) {
            $trx_edit  = $trx;
            $trx_index = $index;
            break;
        }
    }
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $trx_index !== null) {
    $_SESSION['transaksi'][$trx_index] = [
        'kode_transaksi' => $_POST['kode_transaksi'] ?? '',
        'tanggal'        => $_POST['tanggal']         ?? '',
        'kode_pelanggan' => $_POST['kode_pelanggan']  ?? '',
        'nama_pelanggan' => $_POST['nama_pelanggan']  ?? '',
        'item'           => $_POST['item']            ?? '',
        'jumlah'         => (int) ($_POST['jumlah']   ?? 0),
        'harga_satuan'   => (int) ($_POST['harga_satuan'] ?? 0),
        'status'         => $_POST['status']          ?? 'Belum Lunas',
    ];

    header("Location: dashboard.php?page=transaksi&group=transaksi");
    exit;
}
?>

<style>
    .card {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        max-width: 720px;
        margin-right: auto;
        margin-left: 0;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }

    .card h3 {
        margin-bottom: 20px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 10px;
    }

    .form-group { margin-bottom: 15px; }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
    }

    input, select, textarea {
        width: 100%;
        background-color: white;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 14px;
        box-sizing: border-box;
    }

    input:focus, select:focus {
        outline: none;
        border-color: #3498db;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-tambah { background: #27ae60; }
    .btn-tambah:hover { background: #219150; }
    .btn-hapus  { background: #c0392b; }
    .btn-hapus:hover  { background: #a93226; }

    .preview-total {
        background: #eaf4ff;
        border: 1px solid #3498db;
        border-radius: 6px;
        padding: 12px 16px;
        margin-bottom: 16px;
        font-size: 15px;
        color: #2c3e50;
    }

    input[readonly] {
        background: #f0f0f0;
        cursor: not-allowed;
    }
</style>

<div class="card">
    <h3>Edit Transaksi</h3>

    <?php if ($trx_edit): ?>
    <form method="post" id="formTrx">

        <div class="form-row">
            <div class="form-group">
                <label>Kode Transaksi</label>
                <input type="text" name="kode_transaksi" value="<?php echo htmlspecialchars($trx_edit['kode_transaksi']); ?>" readonly>
            </div>
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="<?php echo htmlspecialchars($trx_edit['tanggal']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Kode Pelanggan</label>
                <input type="text" name="kode_pelanggan" value="<?php echo htmlspecialchars($trx_edit['kode_pelanggan']); ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" value="<?php echo htmlspecialchars($trx_edit['nama_pelanggan']); ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Nama Item / Produk</label>
            <input type="text" name="item" value="<?php echo htmlspecialchars($trx_edit['item']); ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" min="1"
                       value="<?php echo $trx_edit['jumlah']; ?>" oninput="hitungTotal()" required>
            </div>
            <div class="form-group">
                <label>Harga Satuan (Rp)</label>
                <input type="number" name="harga_satuan" id="harga_satuan" min="0"
                       value="<?php echo $trx_edit['harga_satuan']; ?>" oninput="hitungTotal()" required>
            </div>
        </div>

        <div class="preview-total" id="previewTotal">
            Total: <strong>Rp <?php echo number_format($trx_edit['jumlah'] * $trx_edit['harga_satuan'], 0, ',', '.'); ?></strong>
        </div>

        <div class="form-group">
            <label>Status Pembayaran</label>
            <select name="status">
                <option value="Belum Lunas" <?php echo $trx_edit['status'] === 'Belum Lunas' ? 'selected' : ''; ?>>Belum Lunas</option>
                <option value="Lunas"       <?php echo $trx_edit['status'] === 'Lunas'       ? 'selected' : ''; ?>>Lunas</option>
            </select>
        </div>

        <button type="submit" class="btn btn-tambah">Update</button>
        <a href="dashboard.php?page=transaksi&group=transaksi" class="btn btn-hapus">Batal</a>
    </form>

    <?php else: ?>
    <p>Transaksi tidak ditemukan!</p>
    <a href="dashboard.php?page=transaksi&group=transaksi" class="btn btn-hapus">Kembali</a>
    <?php endif; ?>
</div>

<script>
function hitungTotal() {
    const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
    const harga  = parseInt(document.getElementById('harga_satuan').value) || 0;
    const total  = jumlah * harga;
    document.getElementById('previewTotal').innerHTML =
        'Total: <strong>Rp ' + total.toLocaleString('id-ID') + '</strong>';
}
</script>
