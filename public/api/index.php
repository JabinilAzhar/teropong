<?php
require '../../api-endpoints/conn.php';

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
header('Content-Type: application/json');

function verifyToken($token)
{
    $validToken = "Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9";

    // Periksa apakah token yang diterima sama dengan token yang valid
    return ($token === $validToken);
}


// $headers = getallheaders();
// $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';

// if (!$authHeader || !verifyToken($authHeader)) {
//     echo json_encode(['message0' => 'Unauthorized'], JSON_UNESCAPED_SLASHES);
//     http_response_code(401);
//     exit();
// }

if ($url == 'device/sewa-teropong') {
    require '../../api-endpoints/sewa-start.php';
} else {
    echo json_encode(['message' => 'Invalid Endpoint.']);
}
