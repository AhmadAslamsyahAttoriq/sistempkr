<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$pemilik_list = mysqli_query($conn, "SELECT * FROM pemilik ORDER BY nama ASC");
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pemilik  = (int)$_POST['id_pemilik'];
    $plat_nomor  = mysqli_real_escape_string($conn, strtoupper(trim($_POST['plat_nomor'])));
    $jenis       = in_array($_POST['jenis'], ['Motor','Mobil']) ? $_POST['jenis'] : '';

    if (!$id_pemilik || empty($plat_nomor) || empty($jenis)) {
        $error = "Semua field wajib diisi.";
    } else {
        $cek = mysqli_query($conn, "SELECT id_kendaraan FROM kendaraan WHERE plat_nomor='$plat_nomor'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Plat nomor sudah terdaftar.";
        } else {
            mysqli_query($conn, "INSERT INTO kendaraan (id_pemilik, plat_nomor, jenis) VALUES ($id_pemilik, '$plat_nomor', '$jenis')");
            $_SESSION['msg'] = "Kendaraan berhasil ditambahkan.";
            header("Location: index.php");
            exit;
        }
    }
}

$base_url    = "../";
$active_menu = "kendaraan";
$page_title  = "Tambah Kendaraan";
$page_icon   = "fa-solid fa-car";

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
        <i class="fa-solid fa-car" style="color:#4f7ef7;"></i> Tambah Kendaraan Baru
    </h3>
    <form method="POST">
        <div class="form-group">
            <label class="form-label">Pemilik <span style="color:#b71c1c;">*</span></label>
            <select name="id_pemilik" class="form-control" required>
                <option value="">— Pilih Pemilik —</option>
                <?php
                mysqli_data_seek($pemilik_list, 0);
                while ($p = mysqli_fetch_assoc($pemilik_list)):
                    $sel = (isset($_POST['id_pemilik']) && $_POST['id_pemilik'] == $p['id_pemilik']) ? 'selected' : '';
                ?>
                <option value="<?= $p['id_pemilik'] ?>" <?= $sel ?>><?= htmlspecialchars($p['nama']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Plat Nomor <span style="color:#b71c1c;">*</span></label>
            <input type="text" name="plat_nomor" class="form-control"
                   placeholder="Contoh: BE1234AA"
                   value="<?= htmlspecialchars(strtoupper($_POST['plat_nomor'] ?? '')) ?>"
                   style="text-transform:uppercase;" required>
        </div>
        <div class="form-group">
            <label class="form-label">Jenis Kendaraan <span style="color:#b71c1c;">*</span></label>
            <select name="jenis" class="form-control" required>
                <option value="">— Pilih Jenis —</option>
                <option value="Motor" <?= (($_POST['jenis'] ?? '') === 'Motor') ? 'selected' : '' ?>>Motor</option>
                <option value="Mobil" <?= (($_POST['jenis'] ?? '') === 'Mobil') ? 'selected' : '' ?>>Mobil</option>
            </select>
        </div>
        <div style="display:flex; gap:10px; margin-top:24px;">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Simpan
            </button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
