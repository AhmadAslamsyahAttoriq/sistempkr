<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$kendaraan_list = mysqli_query($conn, "
    SELECT k.*, p.nama AS nama_pemilik
    FROM kendaraan k
    JOIN pemilik p ON k.id_pemilik = p.id_pemilik
    ORDER BY p.nama ASC
");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_kendaraan = (int) $_POST['id_kendaraan'];
    $tanggal      = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $jam_masuk    = mysqli_real_escape_string($conn, $_POST['jam_masuk']);

    if (!$id_kendaraan || empty($tanggal) || empty($jam_masuk)) {
        $error = "Semua field wajib diisi.";
    }

    if (empty($error)) {

        $query = mysqli_query($conn, "
            INSERT INTO parkir
            (id_kendaraan, tanggal, jam_masuk, status)
            VALUES
            ('$id_kendaraan', '$tanggal', '$jam_masuk', 'Masuk')
        ");

        if (!$query) {
            die("Error Database: " . mysqli_error($conn));
        }

        $_SESSION['msg'] = "Data parkir masuk berhasil dicatat.";

        header("Location: index.php");
        exit;
    }
}

$base_url    = "../";
$active_menu = "parkir";
$page_title  = "Catat Parkir Masuk";
$page_icon   = "fa-solid fa-car-side";

include "../includes/header.php";
?>

<div style="margin-bottom:16px;">
    <a href="index.php" class="btn btn-secondary btn-sm">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

<?php if ($error): ?>
<div class="alert alert-danger">
    <i class="fa-solid fa-circle-exclamation"></i>
    <?= $error ?>
</div>
<?php endif; ?>

<div class="form-card">

    <h3 style="font-size:15px;font-weight:600;margin-bottom:20px;color:#1a1f2e;">
        <i class="fa-solid fa-car-side" style="color:#4f7ef7;"></i>
        Catat Kendaraan Masuk
    </h3>

    <form method="POST">

        <div class="form-group">
            <label class="form-label">
                Kendaraan
                <span style="color:#b71c1c;">*</span>
            </label>

            <select name="id_kendaraan" class="form-control" required>

                <option value="">— Pilih Kendaraan —</option>

                <?php while ($k = mysqli_fetch_assoc($kendaraan_list)): ?>

                <option value="<?= $k['id_kendaraan'] ?>"
                    <?= (isset($_POST['id_kendaraan']) && $_POST['id_kendaraan'] == $k['id_kendaraan']) ? 'selected' : '' ?>>

                    <?= htmlspecialchars($k['plat_nomor']) ?>
                    —
                    <?= htmlspecialchars($k['nama_pemilik']) ?>
                    (<?= htmlspecialchars($k['jenis']) ?>)

                </option>

                <?php endwhile; ?>

            </select>
        </div>

        <div class="form-group">
            <label class="form-label">
                Tanggal
                <span style="color:#b71c1c;">*</span>
            </label>

            <input
                type="date"
                name="tanggal"
                class="form-control"
                value="<?= $_POST['tanggal'] ?? date('Y-m-d') ?>"
                required>
        </div>

        <div class="form-group">
            <label class="form-label">
                Jam Masuk
                <span style="color:#b71c1c;">*</span>
            </label>

            <input
                type="time"
                name="jam_masuk"
                class="form-control"
                value="<?= $_POST['jam_masuk'] ?? date('H:i') ?>"
                required>
        </div>

        <div style="display:flex;gap:10px;margin-top:24px;">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan
            </button>

            <a href="index.php" class="btn btn-secondary">
                Batal
            </a>
        </div>

    </form>

</div>

<?php include "../includes/footer.php"; ?>