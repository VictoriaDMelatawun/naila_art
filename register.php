<?php
// register.php - Simple register endpoint
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed']);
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

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['nama']) || !isset($input['email']) || !isset($input['password'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Nama, email, dan password harus diisi']);
    exit();
}

$nama = $input['nama'];
$email = $input['email'];
$password = password_hash($input['password'], PASSWORD_DEFAULT);
$no_hp = $input['no_hp'] ?? null;

try {
    // Check if email already exists
    $stmt = $db->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        http_response_code(409);
        echo json_encode(['message' => 'Email sudah terdaftar']);
        exit();
    }
    
    // Insert new user
    $stmt = $db->prepare("INSERT INTO users (nama, email, password, no_hp) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nama, $email, $password, $no_hp]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Pendaftaran berhasil'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
}
?>