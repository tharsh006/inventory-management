<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/env.php';
$clientId = getenv('GOOGLE_CLIENT_ID') ?: '626579960367-sjtqinjhr21gksggstpn8s3rvmlvj449.apps.googleusercontent.com';
echo json_encode(['client_id' => $clientId]);
