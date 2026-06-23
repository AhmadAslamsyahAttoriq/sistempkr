<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);

$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$where  = $search ? "WHERE k.plat_nomor LIKE '%$search%' OR p.nama LIKE '%$search%'" : '';

$result = mysqli_query($conn, "
    SELECT k.*, p.nama AS nama_pemilik
    FROM kendaraan k
    JOIN pemilik p ON k.id_pemilik = p.id_pemilik
    $where
    ORDER BY k.id_kendaraan ASC
");

$base_url    = "../";
$active_menu = "kendaraan";
$page_title  = "Data Kendaraan";
$page_icon   = "fa-solid fa-car";

include "../includes/header.php";
?>

<?php if ($msg): ?>
<div class="alert alert-success">
    <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Kendaraan</span>
        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <form class="search-group" method="GET">
                <input type="text" name="q" placeholder="Cari plat atau nama pemilik..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-magnifying-glass"></i> Cari
                </button>
                <?php if ($search): ?>
                <a href="index.php" class="btn btn-secondary btn-sm">Reset</a>
                <?php endif; ?>
            </form>
            <a href="tambah.php" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i> Tambah Kendaraan
            </a>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemilik</th>
                    <th>Plat Nomor</th>
                    <th>Jenis</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) === 0): ?>
                <tr>
                    <td colspan="5" style="text-align:center; color:#9ca3af; padding:32px;">
                        <i class="fa-solid fa-inbox" style="font-size:24px; display:block; margin-bottom:8px;"></i>
                        <?= $search ? 'Tidak ada hasil untuk "' . htmlspecialchars($search) . '"' : 'Belum ada data kendaraan.' ?>
                    </td>
                </tr>
                <?php else: ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td class="td-no"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_pemilik']) ?></td>
                    <td><strong><?= htmlspecialchars($row['plat_nomor']) ?></strong></td>
                    <td>
                        <?php if ($row['jenis'] === 'Motor'): ?>
                            <span class="badge badge-motor">
                                <i class="fa-solid fa-motorcycle"></i> Motor
                            </span>
                        <?php else: ?>
                            <span class="badge badge-mobil">
                                <i class="fa-solid fa-car"></i> Mobil
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['id_kendaraan'] ?>" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-pen"></i> Edit
                        </a>
                        <a href="hapus.php?id=<?= $row['id_kendaraan'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus kendaraan ini?')">
                            <i class="fa-solid fa-trash"></i> Hapus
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
