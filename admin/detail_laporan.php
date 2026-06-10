<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: laporan.php");
    exit;
}

$id_laporan = (int)$_GET['id'];

// Ambil data laporan
$laporan = mysqli_query($conn, "
    SELECT l.*, 
           CASE WHEN l.anonim = 'Ya' THEN 'Anonim' ELSE u.nama_lengkap END as nama_pelapor,
           u.email,
           u.no_hp,
           k.nama_kategori
    FROM laporan l
    LEFT JOIN kategori k ON l.id_kategori = k.id_kategori
    LEFT JOIN users u ON l.id_user = u.id
    WHERE l.id_laporan = $id_laporan
");
$row = mysqli_fetch_assoc($laporan);

if(!$row){
    header("Location: laporan.php");
    exit;
}

// Handle update status
$message = '';
if(isset($_POST['update_status'])){
    $status = $_POST['status'];
    $stmt = mysqli_prepare($conn, "UPDATE laporan SET status = ? WHERE id_laporan = ?");
    mysqli_stmt_bind_param($stmt, 'si', $status, $id_laporan);
    if(mysqli_stmt_execute($stmt)){
        $message = '<div style="color:green; background: #d4edda; padding: 10px; margin-bottom: 15px; border-radius: 3px;">Status berhasil diperbarui!</div>';
        // Reload
        $laporan = mysqli_query($conn, "SELECT l.*, CASE WHEN l.anonim = 'Ya' THEN 'Anonim' ELSE u.nama_lengkap END as nama_pelapor, u.email, u.no_hp, k.nama_kategori FROM laporan l LEFT JOIN kategori k ON l.id_kategori = k.id_kategori LEFT JOIN users u ON l.id_user = u.id WHERE l.id_laporan = $id_laporan");
        $row = mysqli_fetch_assoc($laporan);
    }
    mysqli_stmt_close($stmt);
}

// Handle tambah tanggapan
if(isset($_POST['tambah_tanggapan'])){
    $tanggapan_text = $_POST['tanggapan'];
    $id_admin = $_SESSION['id'];

    if(empty(trim($tanggapan_text))){
        $message = '<div style="color:red; background: #f8d7da; padding: 10px; margin-bottom: 15px; border-radius: 3px;">Tanggapan tidak boleh kosong!</div>';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO tanggapan (id_laporan, id_admin, tanggapan) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iis', $id_laporan, $id_admin, $tanggapan_text);
        if(mysqli_stmt_execute($stmt)){
            $message = '<div style="color:green; background: #d4edda; padding: 10px; margin-bottom: 15px; border-radius: 3px;">Tanggapan berhasil ditambahkan!</div>';
        }
        mysqli_stmt_close($stmt);
    }
}

// Ambil foto
$foto = mysqli_query($conn, "SELECT * FROM foto_laporan WHERE id_laporan = $id_laporan");

// Ambil tanggapan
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
    <title>Detail Laporan - Admin</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 0; background-color: #f5f5f5; }
        .header { background-color: #1a73e8; color: white; padding: 20px; }
        .header h2 { margin: 0; }
        .container { max-width: 1000px; margin: 20px auto; }
        .box { background: white; padding: 20px; margin-bottom: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #333; }
        .value { color: #666; margin-top: 5px; }
        .status { padding: 5px 10px; border-radius: 3px; display: inline-block; }
        .status.menunggu { background-color: #fff3cd; color: #856404; }
        .status.diproses { background-color: #cce5ff; color: #004085; }
        .status.selesai { background-color: #d4edda; color: #155724; }
        .photos { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; margin: 10px 0; }
        .photo-item { border: 1px solid #ddd; padding: 10px; text-align: center; }
        .photo-item img { max-width: 100%; height: 150px; object-fit: cover; }
        .response-box { border-left: 4px solid #1a73e8; padding: 15px; margin: 15px 0; background-color: #f0f7ff; }
        textarea { width: 100%; padding: 10px; font-size: 14px; font-family: Arial; }
        button { padding: 10px 20px; background-color: #1a73e8; color: white; border: none; cursor: pointer; border-radius: 3px; }
        button:hover { background-color: #1557b0; }
        a { color: #1a73e8; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .back-link { display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>

<div class="header">
    <h2>Detail Laporan</h2>
</div>

<div class="container">

<?php echo $message; ?>

<div class="box">
    <h3>Informasi Laporan</h3>
    
    <div class="field">
        <div class="label">Judul</div>
        <div class="value"><?= htmlspecialchars($row['judul']) ?></div>
    </div>

    <div class="field">
        <div class="label">Pelapor</div>
        <div class="value"><?= htmlspecialchars($row['nama_pelapor']) ?></div>
    </div>

    <?php if($row['anonim'] != 'Ya'): ?>
    <div class="field">
        <div class="label">Email</div>
        <div class="value"><?= htmlspecialchars($row['email']) ?></div>
    </div>

    <div class="field">
        <div class="label">No HP</div>
        <div class="value"><?= htmlspecialchars($row['no_hp']) ?></div>
    </div>
    <?php endif; ?>

    <div class="field">
        <div class="label">Kategori</div>
        <div class="value"><?= $row['nama_kategori'] ? $row['nama_kategori'] : '-' ?></div>
    </div>

    <div class="field">
        <div class="label">Tanggal Laporan</div>
        <div class="value"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></div>
    </div>

    <div class="field">
        <div class="label">Isi Laporan</div>
        <div class="value"><?= nl2br(htmlspecialchars($row['isi_laporan'])) ?></div>
    </div>

    <?php if($row['privat'] == 'Ya'): ?>
    <div class="field">
        <div class="label">🔒 Laporan Privat</div>
    </div>
    <?php endif; ?>
</div>

<div class="box">
    <h3>Update Status</h3>
    <form method="POST">
        <div class="field">
            <label>Status Saat Ini:</label>
            <span class="status <?= strtolower(str_replace(' ', '', $row['status'])) ?>">
                <?= $row['status'] ?>
            </span>
        </div>
        <div class="field">
            <label>Ubah Status</label>
            <select name="status" required>
                <option value="Menunggu" <?= ($row['status'] == 'Menunggu') ? 'selected' : '' ?>>Menunggu</option>
                <option value="Diproses" <?= ($row['status'] == 'Diproses') ? 'selected' : '' ?>>Diproses</option>
                <option value="Selesai" <?= ($row['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
            </select>
        </div>
        <button type="submit" name="update_status">Update Status</button>
    </form>
</div>

<?php if(mysqli_num_rows($foto) > 0): ?>
<div class="box">
    <h3>Foto Bukti</h3>
    <div class="photos">
        <?php while($f = mysqli_fetch_assoc($foto)): ?>
        <div class="photo-item">
            <img src="../<?= htmlspecialchars($f['path_file']) ?>" alt="Foto bukti">
            <div style="font-size: 12px; margin-top: 5px;">
                <a href="../<?= htmlspecialchars($f['path_file']) ?>" target="_blank">Buka</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php endif; ?>

<div class="box">
    <h3>Tanggapan Admin</h3>
    
    <form method="POST" style="margin-bottom: 20px;">
        <label>Tambah Tanggapan</label><br><br>
        <textarea name="tanggapan" rows="5" placeholder="Masukkan tanggapan untuk laporan ini..." required></textarea><br><br>
        <button type="submit" name="tambah_tanggapan">Kirim Tanggapan</button>
    </form>

    <hr>

    <?php 
    $count = 0;
    while($t = mysqli_fetch_assoc($tanggapan)):
        $count++;
    ?>
    <div class="response-box">
        <strong><?= htmlspecialchars($t['nama_lengkap']) ?></strong> - <?= date('d/m/Y H:i', strtotime($t['created_at'])) ?>
        <div style="margin-top: 10px;">
            <?= nl2br(htmlspecialchars($t['tanggapan'])) ?>
        </div>
    </div>
    <?php endwhile; ?>

    <?php if($count == 0): ?>
    <p style="color: #999;">Belum ada tanggapan</p>
    <?php endif; ?>
</div>

<a href="laporan.php" class="back-link">← Kembali ke Daftar Laporan</a>

</div>

</body>
</html>
