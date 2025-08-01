<?php
session_start();
require_once '../config/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$qr_data = $data['qr_data'];
$parts = explode(':', $qr_data);

if (count($parts) === 3 && $parts[0] === 'absensi' && $parts[1] === 'location') {
    $location_id = $parts[2];
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("INSERT INTO attendance (user_id, location_id, timestamp) VALUES (?, ?, NOW())");
    $stmt->execute([$user_id, $location_id]);
    echo json_encode(['message' => 'Absensi berhasil dicatat!']);
} else {
    echo json_encode(['message' => 'QR Code tidak valid!']);
}
?>