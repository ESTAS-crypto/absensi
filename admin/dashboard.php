<?php
session_start();
header("Cache-Control: no-cache, must-revalidate"); // Mencegah caching
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");   // Tanggal kadaluarsa di masa lalu
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Fetch data absensi
$stmt_attendance = $pdo->query("SELECT a.*, u.username, l.name as location FROM attendance a 
                                JOIN users u ON a.user_id = u.id 
                                JOIN locations l ON a.location_id = l.id");

// Fetch data lokasi
$stmt_locations = $pdo->query("SELECT * FROM locations");

// Fetch data pengguna
$stmt_users = $pdo->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Admin</title>
    <style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }
    </style>
</head>

<body>
    <h2>Dashboard Admin</h2>
    <a href="generate_qr.php">Tambah Lokasi Baru</a> | <a href="../logout.php">Logout</a>

    <h3>Data Absensi</h3>
    <table>
        <tr>
            <th>Username</th>
            <th>Lokasi</th>
            <th>Waktu</th>
        </tr>
        <?php while ($row = $stmt_attendance->fetch()) { ?>
        <tr>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo $row['location']; ?></td>
            <td><?php echo $row['timestamp']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h3>Daftar Lokasi</h3>
    <table>
        <tr>
            <th>Nama Lokasi</th>
            <th>QR Code</th>
        </tr>
        <?php while ($row = $stmt_locations->fetch()) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><img src="<?php echo $row['qr_code']; ?>" width="100"></td>
        </tr>
        <?php } ?>
    </table>

    <h3>Daftar Pengguna</h3>
    <table>
        <tr>
            <th>Username</th>
            <th>Role</th>
        </tr>
        <?php while ($row = $stmt_users->fetch()) { ?>
        <tr>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo $row['role']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>

</html>