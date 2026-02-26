<style>
    .card {
        background: white;
        padding: 20px;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .card h3 {
        margin: 0 0 15px 0;
        padding-bottom: 10px;
        border-bottom: 1px solid #ddd;
        color: #2c3e50;
    }

    /* Summary Cards */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    .summary-card {
        background: white;
        border-radius: 8px;
        padding: 18px 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        border-left: 5px solid #ccc;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .summary-card.blue   { border-left-color: #3498db; }
    .summary-card.green  { border-left-color: #27ae60; }
    .summary-card.orange { border-left-color: #e67e22; }
    .summary-card.purple { border-left-color: #8e44ad; }

    .summary-card .label {
        font-size: 13px;
        color: #777;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .summary-card .value {
        font-size: 22px;
        font-weight: bold;
        color: #2c3e50;
    }

    .summary-card .sub {
        font-size: 12px;
        color: #aaa;
    }

    /* Filter */
    .filter-form {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: flex-end;
        margin-bottom: 20px;
    }

    .filter-form .fg {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .filter-form label {
        font-size: 13px;
        font-weight: bold;
        color: #555;
    }

    .filter-form input,
    .filter-form select {
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 13px;
        background: white;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        outline: none;
        border-color: #3498db;
    }

    .btn {
        padding: 8px 14px;
        border-radius: 5px;
        font-size: 13px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        color: white;
        display: inline-block;
    }

    .btn-filter { background: #3498db; }
    .btn-filter:hover { background: #2980b9; }
    .btn-reset  { background: #95a5a6; }
    .btn-reset:hover { background: #7f8c8d; }
    .btn-print  { background: #8e44ad; }
    .btn-print:hover { background: #7d3c98; }

    /* Tabel */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: center;
        font-size: 13px;
    }

    th {
        background: #f8f8f8;
        font-weight: 600;
        color: #555;
    }

    tr:hover td {
        background: #f0f8ff;
    }

    .badge-lunas {
        background: #27ae60;
        color: white;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 11px;
    }

    .badge-belum {
        background: #e67e22;
        color: white;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 11px;
    }

    /* Total baris bawah tabel */
    .tfoot-total td {
        font-weight: bold;
        background: #f8f8f8;
        border-top: 2px solid #ddd;
    }

    /* Grand Total Box */
    .grand-total-box {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    .grand-total-box table {
        width: auto;
        min-width: 320px;
    }

    .grand-total-box td {
        padding: 9px 16px;
        text-align: right;
        font-size: 14px;
    }

    .grand-total-box .total-row td {
        font-weight: bold;
        font-size: 16px;
        background: #2c3e50;
        color: white;
    }

    /* Chart Bar */
    .chart-container {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        height: 160px;
        padding: 10px 0 30px 0;
        border-bottom: 2px solid #ddd;
        overflow-x: auto;
    }

    .chart-bar-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        min-width: 60px;
    }

    .chart-bar {
        width: 44px;
        background: #3498db;
        border-radius: 4px 4px 0 0;
        transition: background 0.2s;
        min-height: 4px;
    }

    .chart-bar:hover { background: #2980b9; }

    .chart-bar.lunas  { background: #27ae60; }
    .chart-bar.lunas:hover { background: #219150; }

    .chart-label {
        font-size: 11px;
        color: #666;
        text-align: center;
        white-space: nowrap;
    }

    .chart-value {
        font-size: 10px;
        color: #999;
        text-align: center;
    }

    .no-data {
        text-align: center;
        padding: 30px;
        color: #aaa;
        font-style: italic;
    }

    /* Print */
    @media print {
        .no-print { display: none !important; }
        .card { box-shadow: none; border: 1px solid #ddd; }
        body { background: white; }
        .summary-grid { grid-template-columns: repeat(4, 1fr); }
    }
</style>

<?php
// ── Ambil semua data transaksi dari session ──────────────────────────────────
$semua_transaksi = $_SESSION['transaksi'] ?? [];

// ── Parameter filter dari GET ────────────────────────────────────────────────
$filter_dari   = $_GET['dari']   ?? '';
$filter_sampai = $_GET['sampai'] ?? '';
$filter_status = $_GET['status'] ?? '';

// ── Terapkan filter ──────────────────────────────────────────────────────────
$data_filtered = [];
foreach ($semua_transaksi as $trx) {
    $tanggal        = $trx['tanggal']        ?? '';
    $status         = $trx['status']         ?? 'Belum Lunas';

    // Filter tanggal dari
    if ($filter_dari !== '' && $tanggal < $filter_dari) continue;
    // Filter tanggal sampai
    if ($filter_sampai !== '' && $tanggal > $filter_sampai) continue;
    // Filter status
    if ($filter_status !== '' && $status !== $filter_status) continue;

    $data_filtered[] = $trx;
}

// ── Hitung ringkasan ─────────────────────────────────────────────────────────
$total_transaksi  = count($data_filtered);
$grand_total      = 0;
$subtotal_lunas   = 0;
$subtotal_belum   = 0;
$total_item       = 0;

// Untuk chart: kelompokkan per bulan
$chart_data = [];

foreach ($data_filtered as $trx) {
    $jumlah       = isset($trx['jumlah'])       ? (int) $trx['jumlah']       : 0;
    $harga_satuan = isset($trx['harga_satuan']) ? (int) $trx['harga_satuan'] : 0;
    $status       = $trx['status']  ?? 'Belum Lunas';
    $tanggal      = $trx['tanggal'] ?? '';
    $total        = $jumlah * $harga_satuan;

    $grand_total += $total;
    $total_item  += $jumlah;

    if ($status === 'Lunas') {
        $subtotal_lunas += $total;
    } else {
        $subtotal_belum += $total;
    }

    // Kelompokkan chart per bulan (YYYY-MM)
    if ($tanggal !== '') {
        $bulan = substr($tanggal, 0, 7); // "2026-02"
        if (!isset($chart_data[$bulan])) {
            $chart_data[$bulan] = ['total' => 0, 'lunas' => 0, 'count' => 0];
        }
        $chart_data[$bulan]['total'] += $total;
        $chart_data[$bulan]['count']++;
        if ($status === 'Lunas') $chart_data[$bulan]['lunas'] += $total;
    }
}

ksort($chart_data);

// Nilai max untuk skala bar chart
$max_chart = 0;
foreach ($chart_data as $d) {
    if ($d['total'] > $max_chart) $max_chart = $d['total'];
}

// Nama bulan Indonesia
$nama_bulan = ['01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mei',
               '06'=>'Jun','07'=>'Jul','08'=>'Ags','09'=>'Sep','10'=>'Okt',
               '11'=>'Nov','12'=>'Des'];
?>

<!-- ===== SUMMARY CARDS ===================================================== -->
<div class="summary-grid no-print-grid">
    <div class="summary-card blue">
        <div class="label">Total Transaksi</div>
        <div class="value"><?php echo $total_transaksi; ?></div>
        <div class="sub">Data setelah filter</div>
    </div>
    <div class="summary-card green">
        <div class="label">Sudah Lunas</div>
        <div class="value">Rp <?php echo number_format($subtotal_lunas, 0, ',', '.'); ?></div>
        <div class="sub">Pembayaran selesai</div>
    </div>
    <div class="summary-card orange">
        <div class="label">Belum Lunas</div>
        <div class="value">Rp <?php echo number_format($subtotal_belum, 0, ',', '.'); ?></div>
        <div class="sub">Menunggu pembayaran</div>
    </div>
    <div class="summary-card purple">
        <div class="label">Grand Total</div>
        <div class="value">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></div>
        <div class="sub">Seluruh transaksi</div>
    </div>
</div>

<!-- ===== FILTER ============================================================ -->
<div class="card no-print">
    <h3>&#128269; Filter Laporan</h3>
    <form method="get" action="dashboard.php" class="filter-form">
        <input type="hidden" name="page"  value="laporan">
        <input type="hidden" name="group" value="laporan">

        <div class="fg">
            <label>Tanggal Dari</label>
            <input type="date" name="dari" value="<?php echo htmlspecialchars($filter_dari); ?>">
        </div>
        <div class="fg">
            <label>Tanggal Sampai</label>
            <input type="date" name="sampai" value="<?php echo htmlspecialchars($filter_sampai); ?>">
        </div>
        <div class="fg">
            <label>Status Pembayaran</label>
            <select name="status">
                <option value="">-- Semua --</option>
                <option value="Lunas"       <?php echo $filter_status === 'Lunas'       ? 'selected' : ''; ?>>Lunas</option>
                <option value="Belum Lunas" <?php echo $filter_status === 'Belum Lunas' ? 'selected' : ''; ?>>Belum Lunas</option>
            </select>
        </div>
        <div class="fg">
            <label>&nbsp;</label>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-filter">&#128269; Tampilkan</button>
                <a href="dashboard.php?page=laporan&group=laporan" class="btn btn-reset">&#10006; Reset</a>
                <button type="button" class="btn btn-print" onclick="window.print()">&#128438; Cetak</button>
            </div>
        </div>
    </form>
</div>

<!-- ===== GRAFIK BULANAN ==================================================== -->
<?php if (!empty($chart_data)): ?>
<div class="card">
    <h3>&#128200; Grafik Pendapatan per Bulan</h3>
    <div class="chart-container">
        <?php foreach ($chart_data as $bln => $d):
            $parts   = explode('-', $bln);
            $label   = ($nama_bulan[$parts[1]] ?? $parts[1]) . ' ' . $parts[0];
            $height_total = $max_chart > 0 ? round(($d['total'] / $max_chart) * 120) : 0;
            $height_lunas = $max_chart > 0 ? round(($d['lunas'] / $max_chart) * 120) : 0;
        ?>
        <div class="chart-bar-wrap">
            <div class="chart-value">Rp <?php echo number_format($d['total']/1000, 0, ',', '.'); ?>K</div>
            <div style="display:flex;gap:3px;align-items:flex-end;">
                <div class="chart-bar"       style="height:<?php echo $height_total; ?>px;" title="Total: Rp <?php echo number_format($d['total'],0,',','.'); ?>"></div>
                <div class="chart-bar lunas" style="height:<?php echo $height_lunas; ?>px;" title="Lunas: Rp <?php echo number_format($d['lunas'],0,',','.'); ?>"></div>
            </div>
            <div class="chart-label"><?php echo $label; ?></div>
            <div class="chart-value"><?php echo $d['count']; ?> trx</div>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="margin-top:10px;font-size:12px;color:#777;display:flex;gap:16px;">
        <span><span style="display:inline-block;width:12px;height:12px;background:#3498db;border-radius:2px;"></span> Total</span>
        <span><span style="display:inline-block;width:12px;height:12px;background:#27ae60;border-radius:2px;"></span> Lunas</span>
    </div>
</div>
<?php endif; ?>

<!-- ===== TABEL LAPORAN ===================================================== -->
<div class="card">
    <div class="card-header">
        <h3 style="margin:0;padding:0;border:none;">&#128203; Detail Transaksi
            <?php if ($filter_dari || $filter_sampai || $filter_status): ?>
                <small style="font-size:13px;color:#e67e22;font-weight:normal;">
                    (Difilter:
                    <?php
                        $parts = [];
                        if ($filter_dari)   $parts[] = 'Dari ' . $filter_dari;
                        if ($filter_sampai) $parts[] = 'Sampai ' . $filter_sampai;
                        if ($filter_status) $parts[] = $filter_status;
                        echo implode(', ', $parts);
                    ?>)
                </small>
            <?php endif; ?>
        </h3>
        <span style="font-size:13px;color:#888;"><?php echo $total_transaksi; ?> transaksi ditemukan</span>
    </div>

    <table>
        <thead>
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
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($data_filtered)):
            $no = 1;
            foreach ($data_filtered as $trx):
                $kode_transaksi = $trx['kode_transaksi'] ?? '-';
                $tanggal        = $trx['tanggal']        ?? '-';
                $kode_pelanggan = $trx['kode_pelanggan'] ?? '-';
                $nama_pelanggan = $trx['nama_pelanggan'] ?? '-';
                $item           = $trx['item']           ?? '-';
                $jumlah         = isset($trx['jumlah'])       ? (int) $trx['jumlah']       : 0;
                $harga_satuan   = isset($trx['harga_satuan']) ? (int) $trx['harga_satuan'] : 0;
                $status         = $trx['status']         ?? 'Belum Lunas';
                $total          = $jumlah * $harga_satuan;
                $badge          = $status === 'Lunas'
                                ? "<span class='badge-lunas'>Lunas</span>"
                                : "<span class='badge-belum'>Belum Lunas</span>";
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($kode_transaksi); ?></td>
                <td><?php echo htmlspecialchars($tanggal); ?></td>
                <td><?php echo htmlspecialchars($kode_pelanggan); ?></td>
                <td><?php echo htmlspecialchars($nama_pelanggan); ?></td>
                <td><?php echo htmlspecialchars($item); ?></td>
                <td><?php echo $jumlah; ?></td>
                <td>Rp <?php echo number_format($harga_satuan, 0, ',', '.'); ?></td>
                <td>Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                <td><?php echo $badge; ?></td>
            </tr>
        <?php endforeach;
        else: ?>
            <tr><td colspan="10" class="no-data">Tidak ada data transaksi<?php echo ($filter_dari || $filter_sampai || $filter_status) ? ' sesuai filter' : ''; ?></td></tr>
        <?php endif; ?>
        </tbody>
        <?php if (!empty($data_filtered)): ?>
        <tfoot>
            <tr class="tfoot-total">
                <td colspan="6" style="text-align:right;">Total Keseluruhan</td>
                <td><?php echo $total_item; ?></td>
                <td>—</td>
                <td>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></td>
                <td>—</td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>

    <!-- Grand Total -->
    <?php if (!empty($data_filtered)): ?>
    <div class="grand-total-box">
        <table>
            <tr>
                <td>Subtotal Lunas</td>
                <td><strong style="color:#27ae60;">Rp <?php echo number_format($subtotal_lunas, 0, ',', '.'); ?></strong></td>
            </tr>
            <tr>
                <td>Subtotal Belum Lunas</td>
                <td><strong style="color:#e67e22;">Rp <?php echo number_format($subtotal_belum, 0, ',', '.'); ?></strong></td>
            </tr>
            <tr class="total-row">
                <td>GRAND TOTAL</td>
                <td>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></td>
            </tr>
        </table>
    </div>
    <?php endif; ?>
</div>
