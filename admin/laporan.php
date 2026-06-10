<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    header("Location: ../mahasiswa/dashboard.php");
    exit;
}

// Filter dan search
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$query = "
    SELECT l.*, 
           CASE WHEN l.anonim = 'Ya' THEN 'Anonim' ELSE u.nama_lengkap END as nama_pelapor,
           u.no_hp,
           k.nama_kategori
    FROM laporan l
    LEFT JOIN kategori k ON l.id_kategori = k.id_kategori
    LEFT JOIN users u ON l.id_user = u.id
    WHERE 1=1
";

if($status_filter){
    $query .= " AND l.status = '" . mysqli_real_escape_string($conn, $status_filter) . "'";
}

if($search){
    $query .= " AND (l.judul LIKE '%" . mysqli_real_escape_string($conn, $search) . "%' OR l.isi_laporan LIKE '%" . mysqli_real_escape_string($conn, $search) . "%')";
}

$query .= " ORDER BY l.created_at DESC";

$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Laporan</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 0; background-color: #f5f5f5; }
        .header { background-color: #1a73e8; color: white; padding: 20px; }
        .header h2 { margin: 0; }
        .container { max-width: 1200px; margin: 20px auto; }
        .filter-box { background: white; padding: 20px; margin-bottom: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .filter-row { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        input, select { padding: 8px; font-size: 14px; }
        button { padding: 8px 15px; background-color: #1a73e8; color: white; border: none; cursor: pointer; border-radius: 3px; }
        button:hover { background-color: #1557b0; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #1a73e8; color: white; }
        tr:hover { background-color: #f5f5f5; }
        .status { padding: 5px 10px; border-radius: 3px; display: inline-block; }
        .status.menunggu { background-color: #fff3cd; color: #856404; }
        .status.diproses { background-color: #cce5ff; color: #004085; }
        .status.selesai { background-color: #d4edda; color: #155724; }
        a { color: #1a73e8; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .back-link { display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>

<div class="header">
    <h2>Kelola Laporan</h2>
</div>

<div class="container">
    
    <div class="filter-box">
        <form method="GET" class="filter-row">
            <select name="status">
                <option value="">-- Semua Status --</option>
                <option value="Menunggu" <?= ($status_filter == 'Menunggu') ? 'selected' : '' ?>>Menunggu</option>
                <option value="Diproses" <?= ($status_filter == 'Diproses') ? 'selected' : '' ?>>Diproses</option>
                <option value="Selesai" <?= ($status_filter == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
            </select>
            
            <input type="text" name="search" placeholder="Cari judul/isi..." value="<?= htmlspecialchars($search) ?>">
            
            <button type="submit">Filter</button>
            <a href="laporan.php" style="color: #666; margin-left: 10px;">Reset</a>
        </form>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Pelapor</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while($row = mysqli_fetch_assoc($data)):
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= htmlspecialchars($row['nama_pelapor']) ?></td>
                <td><?= $row['nama_kategori'] ? $row['nama_kategori'] : '-' ?></td>
                <td>
                    <span class="status <?= strtolower(str_replace(' ', '', $row['status'])) ?>">
                        <?= $row['status'] ?>
                    </span>
                </td>
                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                <td>
                    <a href="detail_laporan.php?id=<?= $row['id_laporan'] ?>">Detail</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

</div>

</body>
</html>
