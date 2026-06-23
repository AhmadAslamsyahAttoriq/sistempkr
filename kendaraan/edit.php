<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$id   = (int)($_GET['id'] ?? 0);
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kendaraan WHERE id_kendaraan=$id"));

if (!$data) {
    header("Location: index.php");
    exit;
}

$pemilik_list = mysqli_query($conn, "SELECT * FROM pemilik ORDER BY nama ASC");
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pemilik = (int)$_POST['id_pemilik'];
    $plat_nomor = mysqli_real_escape_string($conn, strtoupper(trim($_POST['plat_nomor'])));
    $jenis      = in_array($_POST['jenis'], ['Motor','Mobil']) ? $_POST['jenis'] : '';

    if (!$id_pemilik || empty($plat_nomor) || empty($jenis)) {
        $error = "Semua field wajib diisi.";
    } else {
        $cek = mysqli_query($conn, "SELECT id_kendaraan FROM kendaraan WHERE plat_nomor='$plat_nomor' AND id_kendaraan != $id");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Plat nomor sudah digunakan kendaraan lain.";
        } else {
            mysqli_query($conn, "UPDATE kendaraan SET id_pemilik=$id_pemilik, plat_nomor='$plat_nomor', jenis='$jenis' WHERE id_kendaraan=$id");
            $_SESSION['msg'] = "Data kendaraan berhasil diperbarui.";
            header("Location: index.php");
            exit;
        }
    }
}

$base_url    = "../";
$active_menu = "kendaraan";
$page_title  = "Edit Kendaraan";
$page_icon   = "fa-solid fa-pen";

include "../includes/header.php";
?>

<div style="margin-bottom:16px;">
    <a href="index.php" class="btn btn-secondary btn-sm">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

<?php if ($error): ?>
<div class="alert alert-danger">
    <i class="fa-solid fa-circle-exclamation"></i> <?= $error ?>
</div>
<?php endif; ?>

<div class="form-card">
    <h3 style="font-size:15px; font-weight:600; margin-bottom:20px; color:#1a1f2e;">
        <i class="fa-solid fa-pen" style="color:#4f7ef7;"></i> Edit Kendaraan
    </h3>
    <form method="POST">
        <div class="form-group">
            <label class="form-label">Pemilik <span style="color:#b71c1c;">*</span></label>
            <select name="id_pemilik" class="form-control" required>
                <option value="">— Pilih Pemilik —</option>
                <?php while ($p = mysqli_fetch_assoc($pemilik_list)):
                    $cur = isset($_POST['id_pemilik']) ? $_POST['id_pemilik'] : $data['id_pemilik'];
                    $sel = ($cur == $p['id_pemilik']) ? 'selected' : '';
                ?>
                <option value="<?= $p['id_pemilik'] ?>" <?= $sel ?>><?= htmlspecialchars($p['nama']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Plat Nomor <span style="color:#b71c1c;">*</span></label>
            <input type="text" name="plat_nomor" class="form-control"
                   value="<?= htmlspecialchars($_POST['plat_nomor'] ?? $data['plat_nomor']) ?>"
                   style="text-transform:uppercase;" required>
        </div>
        <div class="form-group">
            <label class="form-label">Jenis Kendaraan <span style="color:#b71c1c;">*</span></label>
            <select name="jenis" class="form-control" required>
                <option value="">— Pilih Jenis —</option>
                <?php
                $cur_jenis = $_POST['jenis'] ?? $data['jenis'];
                foreach (['Motor','Mobil'] as $j):
                    $sel = ($cur_jenis === $j) ? 'selected' : '';
                ?>
                <option value="<?= $j ?>" <?= $sel ?>><?= $j ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="display:flex; gap:10px; margin-top:24px;">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Perbarui
            </button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
