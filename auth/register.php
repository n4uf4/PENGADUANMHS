<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

if (isset($_SESSION['id'])) {
    $target = ($_SESSION['role'] ?? 'mahasiswa') === 'admin'
        ? '../admin/dashboard.php'
        : '../mahasiswa/dashboard.php';

    header("Location: {$target}");
    exit;
}

if (isset($_POST['register'])) {
    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nim === '' || $nama === '' || $no_hp === '' || $password === '' || $konfirmasi === '') {
        echo "<script>alert('Semua field wajib diisi');</script>";
    } elseif ($password !== $konfirmasi) {
        echo "<script>alert('Konfirmasi password tidak sama!');</script>";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE nim = ? LIMIT 1");
        mysqli_stmt_bind_param($cek, 's', $nim);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            mysqli_stmt_close($cek);
            echo "<script>alert('NIM sudah terdaftar!');</script>";
        } else {
            mysqli_stmt_close($cek);

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'mahasiswa';

            $stmt = mysqli_prepare($conn, "INSERT INTO users (nim, nama_lengkap, no_hp, password, role) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'sssss', $nim, $nama, $no_hp, $hash, $role);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                echo "<script>
                alert('Registrasi berhasil');
                window.location='login.php';
                </script>";
                exit;
            }

            mysqli_stmt_close($stmt);
            echo "<script>alert('Registrasi gagal, silakan coba lagi');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar - Sistem Pengaduan Mahasiswa</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container { 
            background: white; 
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
        }
        h2 { 
            text-align: center;
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            text-align: center;
            color: #999;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-group { 
            margin-bottom: 15px;
        }
        input { 
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: Arial;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        button { 
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
            margin-top: 10px;
        }
        button:hover { 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .info {
            background: #f0f7ff;
            padding: 12px;
            border-left: 4px solid #667eea;
            margin-bottom: 20px;
            border-radius: 3px;
            font-size: 14px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📝 Daftar</h2>
    <p class="subtitle">Sistem Pengaduan Mahasiswa</p>

    <div class="info">
        ℹ️ Silakan isi form di bawah untuk membuat akun baru
    </div>

    <form method="POST">
        <div class="form-group">
            <input type="text" name="nim" placeholder="NIM (Nomor Induk Mahasiswa)" required>
        </div>

        <div class="form-group">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
        </div>

        <div class="form-group">
            <input type="text" name="no_hp" placeholder="Nomor HP" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="form-group">
            <input type="password" name="konfirmasi" placeholder="Konfirmasi Password" required>
        </div>

        <button type="submit" name="register">Daftar Sekarang</button>
    </form>

    <div class="footer">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
</div>

</body>
</html>
