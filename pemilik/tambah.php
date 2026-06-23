<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp']));

    if (empty($nama)) {
        $error = "Nama tidak boleh kosong.";
    } else {
        mysqli_query($conn, "INSERT INTO pemilik (nama, no_hp) VALUES ('$nama', '$no_hp')");
        $_SESSION['msg'] = "Pemilik berhasil ditambahkan.";
        header("Location: index.php");
        exit;
    }
}

$base_url    = "../";
$active_menu = "pemilik";
$page_title  = "Tambah Pemilik";
$page_icon   = "fa-solid fa-user-plus";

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
        <i class="fa-solid fa-user-plus" style="color:#4f7ef7;"></i> Tambah Pemilik Baru
    </h3>
    <form method="POST">
        <div class="form-group">
            <label class="form-label">Nama Lengkap <span style="color:#b71c1c;">*</span></label>
            <input type="text" name="nama" class="form-control"
                   placeholder="Masukkan nama lengkap"
                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">No HP</label>
            <input type="text" name="no_hp" class="form-control"
                   placeholder="Contoh: 08123456789"
                   value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>">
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
