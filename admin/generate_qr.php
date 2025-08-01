<?php
session_start();
require_once '../config/config.php'; // Pastikan koneksi database ada

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Definisikan jalur ke library QR code secara bertahap
$vendorDir = __DIR__ . '/../vendor';
$qrDir = $vendorDir . '/phpqrcode-2010100721_1.1.4';
$qrLibPath = $qrDir . '/qrlib.php';

// Debugging: Tampilkan informasi jalur untuk memeriksa apa yang terjadi
echo "Vendor directory: $vendorDir - " . (is_dir($vendorDir) ? 'ada' : 'tidak ada') . "<br>";
echo "QR directory: $qrDir - " . (is_dir($qrDir) ? 'ada' : 'tidak ada') . "<br>";
echo "QR lib path: $qrLibPath - " . (file_exists($qrLibPath) ? 'ada' : 'tidak ada') . "<br>";

// Gunakan realpath untuk memastikan jalur yang benar
$qrLibPathReal = realpath($qrLibPath);
if ($qrLibPathReal === false || !file_exists($qrLibPathReal)) {
    die("Error: Library QR code tidak ditemukan di $qrLibPath. Pastikan library phpqrcode sudah ada di folder vendor dan dapat diakses.");
}
require_once $qrLibPathReal;

$message = '';
$qrImage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['location_name'])) {
    $location_name = filter_input(INPUT_POST, 'location_name', FILTER_SANITIZE_STRING);

    if (empty($location_name)) {
        $message = "Error: Nama lokasi tidak boleh kosong!";
    } else {
        try {
            // Insert data lokasi ke database
            $stmt = $pdo->prepare("INSERT INTO locations (name, qr_code) VALUES (?, ?)");
            $stmt->execute([$location_name, '']);
            $location_id = $pdo->lastInsertId();

            // Buat direktori untuk menyimpan QR code jika belum ada
            $qr_dir = __DIR__ . '/../assets/qr';
            if (!is_dir($qr_dir)) {
                mkdir($qr_dir, 0777, true);
            }

            // Generate dan simpan QR code
            $qr_file = "$qr_dir/location_$location_id.png";
            $qr_data = "absensi:location:$location_id";
            QRcode::png($qr_data, $qr_file, QR_ECLEVEL_L, 10);

            // Update database dengan path QR code
            $relative_qr_path = "assets/qr/location_$location_id.png";
            $stmt = $pdo->prepare("UPDATE locations SET qr_code = ? WHERE id = ?");
            $stmt->execute([$relative_qr_path, $location_id]);

            $message = "QR Code untuk lokasi $location_name berhasil dibuat!";
            $qrImage = "../$relative_qr_path";
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate QR Code</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        max-width: 600px;
        margin: 20px auto;
        padding: 20px;
        text-align: center;
    }

    .message {
        padding: 10px;
        margin-bottom: 20px;
        border-radius: 5px;
    }

    .success {
        background-color: #d4edda;
        color: #155724;
    }

    .error {
        background-color: #f8d7da;
        color: #721c24;
    }

    input {
        padding: 8px;
        width: 70%;
        margin: 10px 0;
    }

    button {
        padding: 10px 20px;
        background-color: #28A745;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background-color: #218838;
    }

    img {
        margin-top: 20px;
        max-width: 100%;
    }

    a {
        color: #007bff;
        text-decoration: none;
        display: block;
        margin-top: 20px;
    }
    </style>
</head>

<body>
    <h2>Generate QR Code Lokasi</h2>
    <?php if (!empty($message)): ?>
    <div class="message <?php echo strpos($message, 'berhasil') !== false ? 'success' : 'error'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
    <?php endif; ?>
    <form method="POST">
        <label for="location_name">Nama Lokasi:</label>
        <input type="text" id="location_name" name="location_name" required>
        <button type="submit">Generate</button>
    </form>
    <?php if (!empty($qrImage)): ?>
    <img src="<?php echo htmlspecialchars($qrImage); ?>" alt="QR Code">
    <?php endif; ?>
    <a href="../dashboard.php">Kembali ke Dashboard</a>
</body>

</html>