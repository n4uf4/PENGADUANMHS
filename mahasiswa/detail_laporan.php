<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: riwayat_laporan.php");
    exit;
}

$id_laporan = (int)$_GET['id'];
$id_user = $_SESSION['id'];

// Validasi bahwa laporan milik user yang login
$stmt = mysqli_prepare($conn, "SELECT id_laporan FROM laporan WHERE id_laporan = ? AND id_user = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'ii', $id_laporan, $id_user);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if(mysqli_stmt_num_rows($stmt) == 0){
    mysqli_stmt_close($stmt);
    header("Location: riwayat_laporan.php");
    exit;
}
mysqli_stmt_close($stmt);

// Ambil data laporan
$laporan = mysqli_query($conn, "
    SELECT l.*, 
           CASE WHEN l.anonim = 'Ya' THEN 'Anonim' ELSE u.nama_lengkap END as nama_pelapor,
           k.nama_kategori
    FROM laporan l
    LEFT JOIN kategori k ON l.id_kategori = k.id_kategori
    LEFT JOIN users u ON l.id_user = u.id
    WHERE l.id_laporan = $id_laporan
");
$row = mysqli_fetch_assoc($laporan);

// Ambil foto-foto
$foto = mysqli_query($conn, "SELECT * FROM foto_laporan WHERE id_laporan = $id_laporan");

// Ambil tanggapan admin
$tanggapan = mysqli_query($conn, "
    SELECT t.*, u.nama_lengkap
    FROM tanggapan t
    JOIN users u ON t.id_admin = u.id
    WHERE t.id_laporan = $id_laporan
    ORDER BY t.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Laporan</title>
    <style>
        body { font-family: Arial; margin: 20px; max-width: 900px; }
        .detail-box { border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; background-color: #f9f9f9; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #333; }
        .value { color: #666; margin-top: 5px; }
        .status { padding: 5px 10px; border-radius: 3px; display: inline-block; }
        .status.menunggu { background-color: #fff3cd; color: #856404; }
        .status.diproses { background-color: #cce5ff; color: #004085; }
        .status.selesai { background-color: #d4edda; color: #155724; }
        .photos { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px; margin: 10px 0; }
        .photo-item { border: 1px solid #ddd; padding: 10px; text-align: center; }
        .photo-item img { max-width: 100%; height: auto; }
        .response-box { border-left: 4px solid #4CAF50; padding: 15px; margin: 15px 0; background-color: #f0f8f4; }
        .response-header { font-weight: bold; color: #4CAF50; margin-bottom: 5px; }
        .response-date { font-size: 12px; color: #999; }
        .action-links { margin-top: 20px; }
        .action-links a { color: #007bff; text-decoration: none; margin-right: 15px; }
        .action-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h2>Detail Laporan</h2>

<div class="detail-box">
    <div class="field">
        <div class="label">Judul</div>
        <div class="value"><?= htmlspecialchars($row['judul']) ?></div>
    </div>

    <div class="field">
        <div class="label">Pelapor</div>
        <div class="value"><?= htmlspecialchars($row['nama_pelapor']) ?></div>
    </div>

    <div class="field">
        <div class="label">Kategori</div>
        <div class="value"><?= $row['nama_kategori'] ? $row['nama_kategori'] : '-' ?></div>
    </div>

    <div class="field">
        <div class="label">Status</div>
        <div class="value">
            <span class="status <?= strtolower(str_replace(' ', '', $row['status'])) ?>">
                <?= $row['status'] ?>
            </span>
        </div>
    </div>

    <div class="field">
        <div class="label">Tanggal Laporan</div>
        <div class="value"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></div>
    </div>

    <div class="field">
        <div class="label">Isi Laporan</div>
        <div class="value"><?= nl2br(htmlspecialchars($row['isi_laporan'])) ?></div>
    </div>

    <?php if($row['anonim'] == 'Ya'): ?>
    <div class="field">
        <div class="label">⚠️ Laporan Anonim</div>
    </div>
    <?php endif; ?>

    <?php if($row['privat'] == 'Ya'): ?>
    <div class="field">
        <div class="label">🔒 Laporan Privat</div>
    </div>
    <?php endif; ?>
</div>

<?php if(mysqli_num_rows($foto) > 0): ?>
<div class="detail-box">
    <div class="label">Foto Bukti</div>
    <div class="photos">
        <?php while($f = mysqli_fetch_assoc($foto)): ?>
        <div class="photo-item">
            <img src="../<?= htmlspecialchars($f['path_file']) ?>" alt="Foto bukti" style="max-height: 200px;">
            <div style="font-size: 12px; margin-top: 5px;">
                <a href="../<?= htmlspecialchars($f['path_file']) ?>" target="_blank">Buka</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php endif; ?>

<?php if(mysqli_num_rows($tanggapan) > 0): ?>
<div class="detail-box">
    <h3>Tanggapan Admin</h3>
    <?php while($t = mysqli_fetch_assoc($tanggapan)): ?>
    <div class="response-box">
        <div class="response-header"><?= htmlspecialchars($t['nama_lengkap']) ?></div>
        <div class="response-date"><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></div>
        <div style="margin-top: 10px;">
            <?= nl2br(htmlspecialchars($t['tanggapan'])) ?>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php endif; ?>

<div class="action-links">
    <a href="riwayat_laporan.php">Kembali ke Riwayat</a>
    <a href="edit_laporan.php?id=<?= $row['id_laporan'] ?>">Edit</a>
    <a href="hapus_laporan.php?id=<?= $row['id_laporan'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
</div>

</body>
</html>
