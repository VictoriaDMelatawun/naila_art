<?php
// bookings.php - Handle bookings
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Check authentication
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['message' => 'Unauthorized - Please login first']);
    exit();
}

require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(500);
    echo json_encode(['message' => 'Database connection failed']);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // Create new booking
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['service_id']) || !isset($input['tanggal']) || !isset($input['waktu'])) {
        http_response_code(400);
        echo json_encode(['message' => 'Service ID, tanggal, dan waktu harus diisi']);
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $service_id = $input['service_id'];
    $tanggal = $input['tanggal'];
    $waktu = $input['waktu'];
    $catatan = $input['catatan'] ?? null;
    
    try {
        // Check if service exists
        $stmt = $db->prepare("SELECT service_id FROM services WHERE service_id = ?");
        $stmt->execute([$service_id]);
        
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['message' => 'Layanan tidak ditemukan']);
            exit();
        }
        
        // Check if time slot is available
        $stmt = $db->prepare("SELECT booking_id FROM bookings WHERE tanggal = ? AND waktu = ? AND status != 'dibatalkan'");
        $stmt->execute([$tanggal, $waktu]);
        
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['message' => 'Waktu tersebut sudah dibooking']);
            exit();
        }
        
        // Insert new booking
        $stmt = $db->prepare("INSERT INTO bookings (user_id, service_id, tanggal, waktu, catatan) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $service_id, $tanggal, $waktu, $catatan]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Booking berhasil dibuat',
            'booking_id' => $db->lastInsertId()
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
    }
    
} elseif ($method === 'GET') {
    // Get user's bookings
    $user_id = $_SESSION['user_id'];
    
    try {
        $stmt = $db->prepare("
            SELECT b.*, s.nama_layanan, s.harga, s.durasi_menit 
            FROM bookings b 
            JOIN services s ON b.service_id = s.service_id 
            WHERE b.user_id = ? 
            ORDER BY b.tanggal DESC, b.waktu DESC
        ");
        $stmt->execute([$user_id]);
        $bookings = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'data' => $bookings
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
    }
    
} else {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed']);
}
?>