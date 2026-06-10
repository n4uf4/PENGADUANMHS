<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$id_admin = $_SESSION['id'];
$message = '';

// Handle archive action
if(isset($_POST['arsipkan'])){
    $id_laporan = (int)$_POST['id_laporan'];
    $keterangan = trim($_POST['keterangan'] ?? '');

    $stmt = mysqli_prepare($conn, "INSERT INTO arsip (id_laporan, diarsipkan_oleh, keterangan) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'iis', $id_laporan, $id_admin, $keterangan);
    
    if(mysqli_stmt_execute($stmt)){
        $message = '<div style="color:green; background: #d4edda; padding: 10px; margin-bottom: 15px; border-radius: 3px;">Laporan berhasil diarsipkan!</div>';
    }
    mysqli_stmt_close($stmt);
}

// Handle restore action
if(isset($_GET['restore'])){
    $id_arsip = (int)$_GET['restore'];
    
    $stmt = mysqli_prepare($conn, "DELETE FROM arsip WHERE id_arsip = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_arsip);
    
    if(mysqli_stmt_execute($stmt)){
        $message = '<div style="color:green; background: #d4edda; padding: 10px; margin-bottom: 15px; border-radius: 3px;">Laporan berhasil dipulihkan!</div>';
    }
    mysqli_stmt_close($stmt);
}

// Ambil data arsip
$arsip = mysqli_query($conn, "
    SELECT a.*, 
           l.judul, 
           CASE WHEN l.anonim = 'Ya' THEN 'Anonim' ELSE u.nama_lengkap END as nama_pelapor,
           k.nama_kategori,
           admin.nama_lengkap as nama_admin
    FROM arsip a
    JOIN laporan l ON a.id_laporan = l.id_laporan
    LEFT JOIN kategori k ON l.id_kategori = k.id_kategori
    LEFT JOIN users u ON l.id_user = u.id
    JOIN users admin ON a.diarsipkan_oleh = admin.id
    ORDER BY a.created_at DESC
");

// Ambil laporan yang belum diarsipkan untuk dropdown
$laporan_aktif = mysqli_query($conn, "
    SELECT l.id_laporan, l.judul
    FROM laporan l
    WHERE l.id_laporan NOT IN (SELECT id_laporan FROM arsip)
    ORDER BY l.judul ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Arsip Laporan</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 0; background-color: #f5f5f5; }
        .header { background-color: #1a73e8; color: white; padding: 20px; }
        .header h2 { margin: 0; }
        .container { max-width: 1200px; margin: 20px auto; }
        .box { background: white; padding: 20px; margin-bottom: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; font-size: 14px; box-sizing: border-box; }
        button { padding: 10px 20px; background-color: #1a73e8; color: white; border: none; cursor: pointer; border-radius: 3px; }
        button:hover { background-color: #1557b0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #1a73e8; color: white; }
        tr:hover { background-color: #f5f5f5; }
        a { color: #1a73e8; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .back-link { display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>

<div class="header">
    <h2>Arsip Laporan</h2>
</div>

<div class="container">

<?php echo $message; ?>

<div class="box">
    <h3>Arsipkan Laporan Baru</h3>
    <form method="POST">
        <div class="form-group">
            <label>Pilih Laporan</label>
            <select name="id_laporan" required>
                <option value="">-- Pilih Laporan --</option>
                <?php while($l = mysqli_fetch_assoc($laporan_aktif)): ?>
                    <option value="<?= $l['id_laporan'] ?>"><?= htmlspecialchars($l['judul']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Keterangan (opsional)</label>
            <textarea name="keterangan" rows="3" placeholder="Catatan mengapa laporan diarsipkan..."></textarea>
        </div>

        <button type="submit" name="arsipkan">Arsipkan Laporan</button>
    </form>
</div>

<div class="box">
    <h3>Daftar Laporan Terarsipkan</h3>
    
    <?php if(mysqli_num_rows($arsip) > 0): ?>
    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Pelapor</th>
            <th>Kategori</th>
            <th>Diarsipkan Oleh</th>
            <th>Tanggal Arsip</th>
            <th>Aksi</th>
        </tr>

        <?php 
        $no = 1;
        while($row = mysqli_fetch_assoc($arsip)): 
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['nama_pelapor']) ?></td>
            <td><?= $row['nama_kategori'] ? $row['nama_kategori'] : '-' ?></td>
            <td><?= htmlspecialchars($row['nama_admin']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
            <td>
                <a href="?restore=<?= $row['id_arsip'] ?>" onclick="return confirm('Restore laporan ini?')">Restore</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
    <p style="color: #999; text-align: center; padding: 20px;">Belum ada laporan yang diarsipkan</p>
    <?php endif; ?>
</div>

<a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

</div>

</body>
</html>
