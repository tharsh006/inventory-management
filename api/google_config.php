<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/env.php';
$clientId = getenv('GOOGLE_CLIENT_ID') ?: 'https://googleusercontent.com';
echo json_encode(['client_id' => $clientId]);
