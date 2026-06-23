<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

// Filter tanggal
$dari  = $_GET['dari']  ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

$dari_esc   = mysqli_real_escape_string($conn, $dari);
$sampai_esc = mysqli_real_escape_string($conn, $sampai);

$result = mysqli_query($conn, "
    SELECT pk.*, k.plat_nomor, k.jenis, p.nama AS nama_pemilik
    FROM parkir pk
    JOIN kendaraan k ON pk.id_kendaraan = k.id_kendaraan
    JOIN pemilik p ON k.id_pemilik = p.id_pemilik
    WHERE pk.tanggal BETWEEN '$dari_esc' AND '$sampai_esc'
    ORDER BY pk.tanggal DESC, pk.jam_masuk DESC
");

$base_url    = "../";
$active_menu = "laporan";
$page_title  = "Laporan Parkir";
$page_icon   = "fa-solid fa-file-lines";

include "../includes/header.php";
?>

<div class="laporan-header">
    <form style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div>
            <label class="form-label" style="margin-bottom:4px;">Dari Tanggal</label>
            <input type="date" name="dari" class="form-control" value="<?= $dari ?>" style="width:160px;">
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Sampai Tanggal</label>
            <input type="date" name="sampai" class="form-control" value="<?= $sampai ?>" style="width:160px;">
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-filter"></i> Filter
        </button>
        <a href="index.php" class="btn btn-secondary">Reset</a>
    </form>
    <a href="cetak.php?dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>"
       class="btn btn-success" target="_blank">
        <i class="fa-solid fa-print"></i> Cetak / PDF
    </a>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">
            Laporan <?= date('d/m/Y', strtotime($dari)) ?> — <?= date('d/m/Y', strtotime($sampai)) ?>
        </span>
        <span style="font-size:13px; color:#6b7280;">
            <?= mysqli_num_rows($result) ?> data
        </span>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pemilik</th>
                    <th>Plat Nomor</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) === 0): ?>
                <tr>
                    <td colspan="8" style="text-align:center; color:#9ca3af; padding:32px;">
                        <i class="fa-solid fa-inbox" style="font-size:24px; display:block; margin-bottom:8px;"></i>
                        Tidak ada data pada rentang tanggal ini.
                    </td>
                </tr>
                <?php else: ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td class="td-no"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_pemilik']) ?></td>
                    <td><strong><?= htmlspecialchars($row['plat_nomor']) ?></strong></td>
                    <td>
                        <span class="badge <?= $row['jenis'] === 'Motor' ? 'badge-motor' : 'badge-mobil' ?>">
                            <?= $row['jenis'] ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td><?= $row['jam_masuk'] ?></td>
                    <td><?= $row['jam_keluar'] ?? '—' ?></td>
                    <td>
                        <span class="badge <?= $row['status'] === 'Masuk' ? 'badge-masuk' : 'badge-keluar' ?>">
                            <?= $row['status'] ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
