<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);
$idToken = $input['credential'] ?? '';
$expectedClientId = getenv('GOOGLE_CLIENT_ID') ?: '';

if (!$idToken || !$expectedClientId) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing Google token or Client ID']);
    exit;
}

$ch = curl_init('https://googleapis.com' . urlencode($idToken));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$payload = json_decode($response, true);

if ($httpCode !== 200 || ($payload['aud'] ?? '') !== $expectedClientId) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Invalid Google token']);
    exit;
}

$googleId = $payload['sub'];
$email    = $payload['email'];
$baseName = $payload['name'] ?? explode('@', $email)[0];

$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE google_id = ? OR email = ? LIMIT 1");
$stmt->bind_param("ss", $googleId, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    $upd = $conn->prepare("UPDATE users SET google_id = ?, email = ? WHERE id = ?");
    $upd->bind_param("ssi", $googleId, $email, $user['id']);
    $upd->execute();
    $upd->close();
} else {
    $defaultRole = 'staff';
    $randomPass  = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
    $username    = $baseName;

    $chk = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $chk->bind_param("s", $username);
    $chk->execute();
    if ($chk->get_result()->num_rows > 0) {
        $username = $baseName . '_' . substr($googleId, -4);
    }
    $chk->close();

    $ins = $conn->prepare("INSERT INTO users (username, password, role, email, google_id) VALUES (?, ?, ?, ?, ?)");
    $ins->bind_param("sssss", $username, $randomPass, $defaultRole, $email, $googleId);
    $ins->execute();
    $user = [
        'id'       => $ins->insert_id,
        'username' => $username,
        'role'     => $defaultRole
    ];
    $ins->close();
}
$stmt->close();

$_SESSION['user_id']  = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role']     = $user['role'];

echo json_encode(['status' => 'success', 'role' => $user['role']]);
$conn->close();
?>
