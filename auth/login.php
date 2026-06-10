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

if (isset($_POST['login'])) {

    $nim = trim($_POST['nim'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nim === '' || $password === '') {
        echo "<script>alert('NIM dan password wajib diisi');</script>";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nim, nama_lengkap, password, role FROM users WHERE nim = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $nim);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($data) {
            $passwordValid = password_verify($password, $data['password']);

            if (!$passwordValid && hash_equals((string) $data['password'], (string) $password)) {
                $passwordValid = true;

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $update = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
                mysqli_stmt_bind_param($update, 'si', $hashedPassword, $data['id']);
                mysqli_stmt_execute($update);
                mysqli_stmt_close($update);
            }

            if ($passwordValid) {
                session_regenerate_id(true);

                $_SESSION['id'] = $data['id'];
                $_SESSION['nim'] = $data['nim'];
                $_SESSION['nama'] = $data['nama_lengkap'];
                $_SESSION['role'] = $data['role'] ?? 'mahasiswa';

                $target = $_SESSION['role'] === 'admin'
                    ? '../admin/dashboard.php'
                    : '../mahasiswa/dashboard.php';

                header("Location: {$target}");
                exit;
            }

            echo "<script>alert('Password salah');</script>";
        } else {
            echo "<script>alert('NIM tidak ditemukan');</script>";
        }

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Pengaduan Mahasiswa</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container { 
            background: white; 
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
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
            margin-bottom: 20px;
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
    </style>
</head>
<body>

<div class="container">
    <h2>🔐 Login</h2>
    <p class="subtitle">Sistem Pengaduan Mahasiswa</p>

    <form method="POST">
        <div class="form-group">
            <input type="text" name="nim" placeholder="NIM Anda" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" name="login">Masuk</button>
    </form>

    <div class="footer">
        Belum punya akun? <a href="register.php">Daftar di sini</a>
    </div>
</div>

</body>
</html>
