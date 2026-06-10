<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id'];

$data = mysqli_query($conn, "
    SELECT l.*, 
           CASE WHEN l.anonim = 'Ya' THEN 'Anonim' ELSE u.nama_lengkap END as nama_pelapor,
           k.nama_kategori
    FROM laporan l
    LEFT JOIN kategori k ON l.id_kategori = k.id_kategori
    LEFT JOIN users u ON l.id_user = u.id
    WHERE l.id_user = $id_user
    ORDER BY l.id_laporan DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Laporan</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:hover { background-color: #f5f5f5; }
        .status-menunggu { color: orange; font-weight: bold; }
        .status-diproses { color: blue; font-weight: bold; }
        .status-selesai { color: green; font-weight: bold; }
        a { color: #007bff; text-decoration: none; margin: 0 5px; }
        a:hover { text-decoration: underline; }
        .action-buttons a { margin: 0 3px; }
        .back-link { display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>

<h2>Riwayat Laporan Saya</h2>

<table>
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while($row = mysqli_fetch_assoc($data)):
        $status_class = 'status-' . strtolower(str_replace(' ', '', $row['status']));
    ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= $row['nama_kategori'] ? $row['nama_kategori'] : '-' ?></td>
            <td class="<?= $status_class ?>"><?= $row['status'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
            <td class="action-buttons">
                <a href="detail_laporan.php?id=<?= $row['id_laporan'] ?>">Detail</a>
                <a href="edit_laporan.php?id=<?= $row['id_laporan'] ?>">Edit</a>
                <a href="hapus_laporan.php?id=<?= $row['id_laporan'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<a href="dashboard.php" class="back-link">Kembali ke Dashboard</a>

</body>
</html>
