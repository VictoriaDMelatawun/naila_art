<?php
// api/auth.php - Endpoint untuk autentikasi
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];

// Handle preflight OPTIONS request
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Parse the request path
$path = parse_url($request_uri, PHP_URL_PATH);
$path_parts = explode('/', trim($path, '/'));
$endpoint = end($path_parts);

switch ($endpoint) {
    case 'login':
        if ($method === 'POST') {
            handleLogin($db);
        }
        break;
    
    case 'register':
        if ($method === 'POST') {
            handleRegister($db);
        }
        break;
    
    case 'logout':
        if ($method === 'POST') {
            handleLogout();
        }
        break;
    
    case 'check':
        if ($method === 'GET') {
            checkAuth();
        }
        break;
    
    default:
        http_response_code(404);
        echo json_encode(['message' => 'Endpoint not found']);
        break;
}

function handleLogin($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['email']) || !isset($input['password'])) {
        http_response_code(400);
        echo json_encode(['message' => 'Email dan password harus diisi']);
        return;
    }
    
    $email = $input['email'];
    $password = $input['password'];
    
    try {
        $stmt = $db->prepare("SELECT user_id, nama, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            echo json_encode([
                'success' => true,
                'message' => 'Login berhasil',
                'user' => [
                    'user_id' => $user['user_id'],
                    'nama' => $user['nama'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(['message' => 'Email atau password salah']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['message' => 'Terjadi kesalahan server']);
    }
}

function handleRegister($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['nama']) || !isset($input['email']) || !isset($input['password'])) {
        http_response_code(400);
        echo json_encode(['message' => 'Nama, email, dan password harus diisi']);
        return;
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
            return;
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
        echo json_encode(['message' => 'Terjadi kesalahan server']);
    }
}

function handleLogout() {
    session_destroy();
    echo json_encode([
        'success' => true,
        'message' => 'Logout berhasil'
    ]);
}

function checkAuth() {
    if (isset($_SESSION['user_id'])) {
        echo json_encode([
            'authenticated' => true,
            'user' => [
                'user_id' => $_SESSION['user_id'],
                'nama' => $_SESSION['nama'],
                'email' => $_SESSION['email'],
                'role' => $_SESSION['role']
            ]
        ]);
    } else {
        echo json_encode(['authenticated' => false]);
    }
}
?>