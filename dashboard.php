<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        max-width: 600px;
        margin: 50px auto;
    }

    .welcome {
        color: #333;
    }

    a {
        color: #007BFF;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>
    <h2>Dashboard</h2>
    <p class="welcome">Selamat datang, Anda login sebagai <?php echo htmlspecialchars($role); ?> (ID:
        <?php echo htmlspecialchars($user_id); ?>).</p>
    <p><a href="logout.php">Logout</a>
        <a href="admin/generate_qr.php">Generate QR Code Baru</a>
    </p>
</body>

</html>