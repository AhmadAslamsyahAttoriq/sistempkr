<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);

$result = mysqli_query($conn, "
    SELECT pk.*, k.plat_nomor, k.jenis, p.nama AS nama_pemilik
    FROM parkir pk
    JOIN kendaraan k ON pk.id_kendaraan = k.id_kendaraan
    JOIN pemilik p ON k.id_pemilik = p.id_pemilik
    ORDER BY pk.tanggal DESC, pk.jam_masuk DESC
");

$base_url    = "../";
$active_menu = "parkir";
$page_title  = "Data Parkir";
$page_icon   = "fa-solid fa-square-parking";

include "../includes/header.php";
?>

<?php if ($msg): ?>
<div class="alert alert-success">
    <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Parkir</span>
        <a href="tambah.php" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus"></i> Catat Parkir Masuk
        </a>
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
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!$result || mysqli_num_rows($result) === 0): ?>

                <tr>
                    <td colspan="9" style="text-align:center; color:#9ca3af; padding:32px;">
                        <i class="fa-solid fa-inbox" style="font-size:24px; display:block; margin-bottom:8px;"></i>
                        Belum ada data parkir.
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
                            <i class="fa-solid <?= $row['jenis'] === 'Motor' ? 'fa-motorcycle' : 'fa-car' ?>"></i>
                            <?= $row['jenis'] ?>
                        </span>
                    </td>

                    <td><?= $row['tanggal'] ?></td>
                    <td><?= $row['jam_masuk'] ?></td>

                    <td>
                        <?= $row['jam_keluar'] ? $row['jam_keluar'] : '<span style="color:#9ca3af;">—</span>' ?>
                    </td>

                    <td>
                        <span class="badge <?= $row['status'] === 'Masuk' ? 'badge-masuk' : 'badge-keluar' ?>">
                            <?= $row['status'] ?>
                        </span>
                    </td>

                    <td>
                        <?php if ($row['status'] === 'Masuk'): ?>
                        <a href="keluar.php?id=<?= $row['id_parkir'] ?>"
                           class="btn btn-success btn-sm"
                           onclick="return confirm('Catat kendaraan ini sebagai keluar?')">
                            <i class="fa-solid fa-right-from-bracket"></i> Keluar
                        </a>
                        <?php endif; ?>

                        <a href="hapus.php?id=<?= $row['id_parkir'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>

                <?php endwhile; ?>

            <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>



<?php include "../includes/footer.php"; ?>