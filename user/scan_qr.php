<?php
session_start();
require_once 'config/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $qr_data = $_POST['qr_data'];
    $parts = explode(':', $qr_data);
    if (count($parts) == 3 && $parts[0] == 'absensi' && $parts[1] == 'location') {
        $location_id = $parts[2];
        $user_id = $_SESSION['user_id'];
        $stmt = $pdo->prepare("INSERT INTO attendance (user_id, location_id, timestamp) VALUES (?, ?, NOW())");
        $stmt->execute([$user_id, $location_id]);
        $message = "Absensi berhasil!";
    } else {
        $message = "QR Code tidak valid!";
    }
    echo $message;
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Scan QR Code</title>
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
</head>

<body>
    <h2>Scan QR Code untuk Absensi</h2>
    <video id="preview"></video>
    <script>
    let scanner = new Instascan.Scanner({
        video: document.getElementById('preview')
    });
    scanner.addListener('scan', function(content) {
        fetch('scan_qr.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'qr_data=' + encodeURIComponent(content),
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
            });
    });
    Instascan.Camera.getCameras().then(function(cameras) {
        if (cameras.length > 0) {
            scanner.start(cameras[0]);
        } else {
            alert('Kamera tidak ditemukan!');
        }
    }).catch(function(e) {
        console.error(e);
    });
    </script>
    <br><a href="dashboard.php">Kembali ke Dashboard</a>
</body>

</html>