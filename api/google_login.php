<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$input = json_decode(file_get_contents('php://input'), true);
$idToken = $input['credential'] ?? '';
$clientId = getenv('GOOGLE_CLIENT_ID') ?: '626579960367-sjtqinjhr21gksggstpn8s3rvmlvj449.apps.googleusercontent.com';

if (!$idToken) {
    echo json_encode(['success' => false, 'message' => 'Missing Google credential.']);
    exit;
}

$verifyUrl = 'https://googleapis.com' . urlencode($idToken);
$response = @file_get_contents($verifyUrl);
$payload = $response ? json_decode($response, true) : null;

if (!$payload || ($payload['aud'] ?? '') !== $clientId) {
    echo json_encode(['success' => false, 'message' => 'Invalid Google token.']);
    exit;
}

$googleId = $payload['sub'];
$email = $payload['email'] ?? '';
$username = explode('@', $email)[0] ?: ('user_' . substr($googleId, 0, 6));

$stmt = $pdo->prepare("SELECT id, username FROM users WHERE google_id = ? OR email = ? LIMIT 1");
$stmt->execute([$googleId, $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $insert = $pdo->prepare("INSERT INTO users (username, password, email, google_id) VALUES (?, '', ?, ?)");
    $insert->execute([$username, $email, $googleId]);
    $userId = $pdo->lastInsertId();
} else {
    $userId = $user['id'];
    $username = $user['username'];
    $upd = $pdo->prepare("UPDATE users SET google_id = ?, email = ? WHERE id = ?");
    $upd->execute([$googleId, $email, $userId]);
}

$_SESSION['user_id'] = $userId;
$_SESSION['username'] = $username;

echo json_encode(['success' => true]);
