<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/../config/db.php';

$fullName       = trim($_POST['name'] ?? '');
$email          = strtolower(trim($_POST['email'] ?? ''));
$destination    = trim($_POST['destination'] ?? '');
$travelers      = filter_var($_POST['travelers'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
$travelDate     = trim($_POST['travel_date'] ?? '');
$specialRequest = trim($_POST['special_request'] ?? '');
$userId         = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

if ($fullName === '' || mb_strlen($fullName) > 120) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Please enter a valid name (up to 120 characters).']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

if ($destination === '' || mb_strlen($destination) > 120) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Please select a destination.']);
    exit;
}

if ($travelers === false) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Number of travelers must be at least 1.']);
    exit;
}

$dateObj = DateTime::createFromFormat('Y-m-d', $travelDate);
if (!$dateObj || $dateObj->format('Y-m-d') !== $travelDate) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Please enter a valid travel date.']);
    exit;
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO bookings (user_id, full_name, email, destination, travelers, travel_date, special_request)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $userId,
        $fullName,
        $email,
        $destination,
        $travelers,
        $travelDate,
        $specialRequest !== '' ? $specialRequest : null
    ]);

    echo json_encode([
        'ok' => true,
        'bookingId' => (int) $pdo->lastInsertId(),
        'message' => "Trip request saved for $destination! 🌍"
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Could not save booking to the database.']);
}