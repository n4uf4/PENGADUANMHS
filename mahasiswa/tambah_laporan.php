<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id'];
$message = '';

if(isset($_POST['simpan'])){
    $kategori = trim($_POST['kategori'] ?? '');
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    $anonim = isset($_POST['anonim']) ? 'Ya' : 'Tidak';
    $privat = isset($_POST['privat']) ? 'Ya' : 'Tidak';

    if(empty($judul) || empty($isi)){
        $message = '<div style="color:red;">Judul dan isi laporan wajib diisi</div>';
    } else {
        // Handle file upload
        $files_uploaded = array();
        if(isset($_FILES['foto']) && count($_FILES['foto']['name']) > 0){
            $upload_dir = '../uploads/';
            if(!is_dir($upload_dir)){
                mkdir($upload_dir, 0755, true);
            }

            for($i = 0; $i < count($_FILES['foto']['name']); $i++){
                if($_FILES['foto']['error'][$i] == 0){
                    $file_name = $_FILES['foto']['name'][$i];
                    $file_tmp = $_FILES['foto']['tmp_name'][$i];
                    $file_size = $_FILES['foto']['size'][$i];
                    
                    // Validasi file
                    $allowed = array('jpg', 'jpeg', 'png', 'gif');
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                    
                    if(in_array($file_ext, $allowed) && $file_size <= 5000000){
                        $new_filename = time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                        if(move_uploaded_file($file_tmp, $upload_dir . $new_filename)){
                            $files_uploaded[] = $new_filename;
                        }
                    }
                }
            }
        }

        // Insert laporan
        $stmt = mysqli_prepare($conn, "INSERT INTO laporan (id_user, id_kategori, judul, isi_laporan, anonim, privat) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iissss', $id_user, $kategori, $judul, $isi, $anonim, $privat);
        
        if(mysqli_stmt_execute($stmt)){
            $id_laporan = mysqli_insert_id($conn);
            
            // Insert foto jika ada
            foreach($files_uploaded as $file){
                $stmt_foto = mysqli_prepare($conn, "INSERT INTO foto_laporan (id_laporan, nama_file, path_file) VALUES (?, ?, ?)");
                $path = 'uploads/' . $file;
                mysqli_stmt_bind_param($stmt_foto, 'iss', $id_laporan, $file, $path);
                mysqli_stmt_execute($stmt_foto);
                mysqli_stmt_close($stmt_foto);
            }
            
            $message = '<div style="color:green;">Laporan berhasil dikirim!</div>';
            echo '<script>setTimeout(function(){ window.location="riwayat_laporan.php"; }, 2000);</script>';
        } else {
            $message = '<div style="color:red;">Gagal menyimpan laporan</div>';
        }
        mysqli_stmt_close($stmt);
    }
}

$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buat Laporan</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], textarea, select { width: 100%; padding: 8px; font-size: 14px; }
        input[type="file"] { margin-bottom: 10px; }
        button { padding: 10px 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #45a049; }
        a { color: #007bff; text-decoration: none; margin-top: 20px; display: inline-block; }
    </style>
</head>
<body>

<h2>Buat Laporan Pengaduan</h2>

<?php echo $message; ?>

<form method="POST" enctype="multipart/form-data">

    <div class="form-group">
        <label>Kategori</label>
        <select name="kategori">
            <option value="">-- Pilih Kategori --</option>
            <?php while($row = mysqli_fetch_assoc($categories)): ?>
                <option value="<?= $row['id_kategori']; ?>"><?= $row['nama_kategori']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Judul Laporan</label>
        <input type="text" name="judul" required>
    </div>

    <div class="form-group">
        <label>Isi Laporan</label>
        <textarea name="isi" rows="6" required></textarea>
    </div>

    <div class="form-group">
        <label>Upload Foto Bukti (opsional)</label>
        <input type="file" name="foto[]" multiple accept="image/*">
        <small>Format: JPG, PNG, GIF. Max 5MB per file</small>
    </div>

    <div class="form-group">
        <label>
            <input type="checkbox" name="anonim"> Laporan Anonim
        </label>
        <small>Nama Anda tidak akan ditampilkan</small>
    </div>

    <div class="form-group">
        <label>
            <input type="checkbox" name="privat"> Laporan Privat
        </label>
        <small>Hanya Admin yang dapat melihat</small>
    </div>

    <button type="submit" name="simpan">Kirim Laporan</button>

</form>

<a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
