<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'status') {
    echo json_encode([
        'loggedIn' => isset($_SESSION['user_id']),
        'email' => $_SESSION['email'] ?? null
    ]);
    exit;
}

if ($action === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
    echo json_encode(['ok' => true, 'message' => 'Logged out successfully.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 4) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Please enter a valid email and a password (at least 4 characters).']);
    exit;
}

// Register new user with email + password
if ($action === 'register') {
    $check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $check->execute([$email]);
    if ($check->fetch()) {
        http_response_code(409);
        echo json_encode(['ok' => false, 'message' => 'An account with this email already exists. Try logging in.']);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
    $stmt->execute([$email, $hash]);

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $pdo->lastInsertId();
    $_SESSION['email'] = $email;

    echo json_encode([
        'ok' => true,
        'message' => "Account created! Welcome, $email ✈️",
        'email' => $email
    ]);
    exit;
}

// Login existing user with email + password
if ($action === 'login') {
    $stmt = $pdo->prepare('SELECT id, email, password_hash FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'message' => 'Invalid email or password.']);
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['email'] = $user['email'];

    echo json_encode([
        'ok' => true,
        'message' => "Welcome back, {$user['email']}! ✈️",
        'email' => $user['email']
    ]);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'message' => 'Invalid action.']);