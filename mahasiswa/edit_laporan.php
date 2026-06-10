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

// Ambil data laporan
$laporan = mysqli_query($conn, "
    SELECT * FROM laporan
    WHERE id_laporan = $id_laporan AND id_user = $id_user
");

if(mysqli_num_rows($laporan) == 0){
    header("Location: riwayat_laporan.php");
    exit;
}

$row = mysqli_fetch_assoc($laporan);

// Handle update
$message = '';
if(isset($_POST['update'])){
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');

    if(empty($judul) || empty($isi)){
        $message = '<div style="color:red;">Judul dan isi wajib diisi</div>';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE laporan SET judul = ?, isi_laporan = ?, id_kategori = ? WHERE id_laporan = ? AND id_user = ?");
        mysqli_stmt_bind_param($stmt, 'sssii', $judul, $isi, $kategori, $id_laporan, $id_user);
        
        if(mysqli_stmt_execute($stmt)){
            $message = '<div style="color:green;">Laporan berhasil diperbarui!</div>';
            // Reload data
            $laporan = mysqli_query($conn, "SELECT * FROM laporan WHERE id_laporan = $id_laporan");
            $row = mysqli_fetch_assoc($laporan);
        } else {
            $message = '<div style="color:red;">Gagal memperbarui laporan</div>';
        }
        mysqli_stmt_close($stmt);
    }
}

$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Laporan</title>
    <style>
        body { font-family: Arial; margin: 20px; max-width: 700px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], textarea, select { width: 100%; padding: 8px; font-size: 14px; box-sizing: border-box; }
        button { padding: 10px 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #45a049; }
        a { color: #007bff; text-decoration: none; margin-top: 20px; display: inline-block; }
    </style>
</head>
<body>

<h2>Edit Laporan</h2>

<?php echo $message; ?>

<form method="POST">

    <div class="form-group">
        <label>Kategori</label>
        <select name="kategori">
            <option value="">-- Pilih Kategori --</option>
            <?php 
            mysqli_data_seek($categories, 0);
            while($cat = mysqli_fetch_assoc($categories)): 
            ?>
                <option value="<?= $cat['id_kategori']; ?>" <?= ($cat['id_kategori'] == $row['id_kategori']) ? 'selected' : ''; ?>>
                    <?= $cat['nama_kategori']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Judul Laporan</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']) ?>" required>
    </div>

    <div class="form-group">
        <label>Isi Laporan</label>
        <textarea name="isi" rows="6" required><?= htmlspecialchars($row['isi_laporan']) ?></textarea>
    </div>

    <button type="submit" name="update">Perbarui Laporan</button>

</form>

<a href="detail_laporan.php?id=<?= $id_laporan ?>">Batal</a>

</body>
</html>
