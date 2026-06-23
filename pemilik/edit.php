<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pemilik WHERE id_pemilik=$id"));

if (!$data) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp']));

    if (empty($nama)) {
        $error = "Nama tidak boleh kosong.";
    } else {
        mysqli_query($conn, "UPDATE pemilik SET nama='$nama', no_hp='$no_hp' WHERE id_pemilik=$id");
        $_SESSION['msg'] = "Data pemilik berhasil diperbarui.";
        header("Location: index.php");
        exit;
    }
}

$base_url    = "../";
$active_menu = "pemilik";
$page_title  = "Edit Pemilik";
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
        <i class="fa-solid fa-pen" style="color:#4f7ef7;"></i> Edit Pemilik
    </h3>
    <form method="POST">
        <div class="form-group">
            <label class="form-label">Nama Lengkap <span style="color:#b71c1c;">*</span></label>
            <input type="text" name="nama" class="form-control"
                   value="<?= htmlspecialchars($_POST['nama'] ?? $data['nama']) ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">No HP</label>
            <input type="text" name="no_hp" class="form-control"
                   value="<?= htmlspecialchars($_POST['no_hp'] ?? $data['no_hp']) ?>">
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
