
<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$dari   = $_GET['dari']   ?? date('Y-m-01');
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

$rows = [];
while ($r = mysqli_fetch_assoc($result)) $rows[] = $r;

$total       = count($rows);
$total_masuk = count(array_filter($rows, fn($r) => $r['status'] === 'Masuk'));
$total_keluar = $total - $total_masuk;
$total_motor = count(array_filter($rows, fn($r) => $r['jenis'] === 'Motor'));
$total_mobil = $total - $total_motor;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Parkir — <?= date('d/m/Y', strtotime($dari)) ?> s/d <?= date('d/m/Y', strtotime($sampai)) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            color: #1a1f2e;
            background: #f0f2f5;
            padding: 32px 20px;
        }

        .page {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e5e8ef;
            padding: 36px 40px;
            max-width: 960px;
            margin: 0 auto;
        }

        /* Tombol aksi */
        .top-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 32px;
        }

        .btn-cetak {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 20px;
            background: #1a1f2e;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-family: inherit;
            font-weight: 500;
            transition: opacity .15s;
        }
        .btn-cetak:hover { opacity: .85; }

        .btn-tutup {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            background: #f0f2f5;
            color: #374151;
            border: 1px solid #e5e8ef;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-family: inherit;
            transition: background .15s;
        }
        .btn-tutup:hover { background: #e5e8ef; }

        /* Header laporan */
        .report-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            padding-bottom: 24px;
            margin-bottom: 24px;
            border-bottom: 2px solid #1a1f2e;
        }

        .report-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-box {
            width: 44px;
            height: 44px;
            background: #1a1f2e;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 16px;
            font-weight: 700;
            color: #1a1f2e;
        }

        .brand-sub {
            font-size: 12px;
            color: #6b7280;
            margin-top: 3px;
        }

        .report-meta { text-align: right; }

        .report-title {
            font-size: 22px;
            font-weight: 700;
            color: #1a1f2e;
        }

        .report-period {
            font-size: 13px;
            color: #6b7280;
            margin-top: 5px;
        }

        .report-period i, .report-printed i {
            font-size: 12px;
            vertical-align: -1px;
            margin-right: 4px;
        }

        .report-printed {
            font-size: 11.5px;
            color: #9ca3af;
            margin-top: 3px;
        }

        /* Statistik ringkasan */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .stat {
            border-radius: 10px;
            padding: 14px 16px;
            border: 1px solid #e5e8ef;
        }

        .stat-icon {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .stat-num {
            font-size: 24px;
            font-weight: 700;
            color: #1a1f2e;
            line-height: 1;
        }

        .stat-lbl {
            font-size: 11px;
            color: #6b7280;
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat.blue  { background: #e8f0fe; } .stat.blue .stat-icon  { color: #185fa5; }
        .stat.green { background: #e6f4ea; } .stat.green .stat-icon { color: #2e7d32; }
        .stat.amber { background: #fff3e0; } .stat.amber .stat-icon { color: #e65100; }
        .stat.gray  { background: #f0f2f5; } .stat.gray .stat-icon  { color: #6b7280; }

        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr { background: #1a1f2e; }

        thead th {
            padding: 12px 14px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            color: rgba(255,255,255,0.75);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            white-space: nowrap;
        }

        tbody tr { border-bottom: 1px solid #f0f2f5; }
        tbody tr:nth-child(even) { background: #f8f9fc; }
        tbody tr:last-child { border-bottom: none; }

        tbody td {
            padding: 12px 14px;
            color: #374151;
            vertical-align: middle;
        }

        .td-no { color: #9ca3af; width: 36px; }

        .plat {
            font-weight: 700;
            font-family: 'Courier New', monospace;
            font-size: 12.5px;
            letter-spacing: 0.5px;
            color: #1a1f2e;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-motor  { background: #e8f0fe; color: #0c447c; }
        .badge-mobil  { background: #e6f4ea; color: #27500a; }
        .badge-masuk  { background: #e8f0fe; color: #0c447c; }
        .badge-keluar { background: #fde8e8; color: #791f1f; }

        /* Footer */
        .report-footer {
            margin-top: 32px;
            padding-top: 20px;
            border-top: 1px solid #e5e8ef;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }

        .footer-total {
            font-size: 13px;
            color: #6b7280;
            padding-top: 8px;
        }

        .footer-total strong { color: #1a1f2e; }

        .footer-sign { text-align: right; }

        .footer-sign p {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 50px;
        }

        .sign-line {
            width: 160px;
            border-bottom: 1px solid #1a1f2e;
            margin: 0 0 6px auto;
        }

        .footer-sign .sign-name {
            font-size: 12px;
            color: #6b7280;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #9ca3af;
        }

        .empty-state i {
            font-size: 36px;
            display: block;
            margin-bottom: 12px;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .page { border: none; border-radius: 0; padding: 24px 28px; }
            .top-actions { display: none; }
        }
    </style>
</head>
<body>

<div class="page">

    <!-- Tombol Aksi -->
    <div class="top-actions no-print">
        <button class="btn-cetak" onclick="window.print()">
            <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
        </button>
        <button class="btn-tutup" onclick="window.close()">
            <i class="fa-solid fa-xmark"></i> Tutup
        </button>
    </div>

    <!-- Header Laporan -->
    <div class="report-header">
        <div class="report-brand">
            <div class="brand-box">
                <i class="fa-solid fa-square-parking"></i>
            </div>
            <div>
                <div class="brand-name">Sistem Parkir Kampus</div>
                <div class="brand-sub">Manajemen Kendaraan &amp; Parkir</div>
            </div>
        </div>
        <div class="report-meta">
            <div class="report-title">Laporan Parkir</div>
            <div class="report-period">
                <i class="fa-solid fa-calendar-days"></i>
                Periode: <?= date('d/m/Y', strtotime($dari)) ?> &mdash; <?= date('d/m/Y', strtotime($sampai)) ?>
            </div>
            <div class="report-printed">
                <i class="fa-solid fa-clock"></i>
                Dicetak: <?= date('d/m/Y H:i') ?>
            </div>
        </div>
    </div>

    <!-- Statistik Ringkasan -->
    <div class="stats-row">
        <div class="stat blue">
            <div class="stat-icon"><i class="fa-solid fa-list-check"></i></div>
            <div class="stat-num"><?= $total ?></div>
            <div class="stat-lbl">Total Transaksi</div>
        </div>
        <div class="stat green">
            <div class="stat-icon"><i class="fa-solid fa-right-to-bracket"></i></div>
            <div class="stat-num"><?= $total_masuk ?></div>
            <div class="stat-lbl">Masih Parkir</div>
        </div>
        <div class="stat amber">
            <div class="stat-icon"><i class="fa-solid fa-right-from-bracket"></i></div>
            <div class="stat-num"><?= $total_keluar ?></div>
            <div class="stat-lbl">Sudah Keluar</div>
        </div>
        <div class="stat gray">
            <div class="stat-icon"><i class="fa-solid fa-motorcycle"></i></div>
            <div class="stat-num"><?= $total_motor ?></div>
            <div class="stat-lbl">Motor / <?= $total_mobil ?> Mobil</div>
        </div>
    </div>

    <!-- Tabel Data -->
    <table>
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
            <?php if (empty($rows)): ?>
            <tr>
                <td colspan="8">
                    <div class="empty-state">
                        <i class="fa-solid fa-inbox"></i>
                        Tidak ada data pada rentang tanggal ini.
                    </div>
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($rows as $i => $row): ?>
            <tr>
                <td class="td-no"><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($row['nama_pemilik']) ?></td>
                <td><span class="plat"><?= htmlspecialchars($row['plat_nomor']) ?></span></td>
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
                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                <td><?= $row['jam_masuk'] ?></td>
                <td><?= $row['jam_keluar'] ? $row['jam_keluar'] : '<span style="color:#9ca3af;">—</span>' ?></td>
                <td>
                    <span class="badge <?= $row['status'] === 'Masuk' ? 'badge-masuk' : 'badge-keluar' ?>">
                        <i class="fa-solid <?= $row['status'] === 'Masuk' ? 'fa-arrow-right-to-bracket' : 'fa-arrow-right-from-bracket' ?>"></i>
                        <?= $row['status'] ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Footer -->
    <div class="report-footer">
        <div class="footer-total">
            Menampilkan <strong><?= $total ?></strong> data parkir &bull;
            <strong><?= $total_masuk ?></strong> masih parkir &bull;
            <strong><?= $total_keluar ?></strong> sudah keluar
        </div>
        <div class="footer-sign">
            <p>Petugas Parkir,</p>
            <div class="sign-line"></div>
            <div class="sign-name">( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; )</div>
        </div>
    </div>

</div>

</body>
</html>

