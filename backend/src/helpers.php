<?php
// helpers.php (añade estas funciones si no existen)

function jsonResponse($data, $status = 200) {
    header("Content-Type: application/json; charset=utf-8");
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function setCorsHeaders() {
    // Ajusta Access-Control-Allow-Origin según tu front (usar '*' solo para desarrollo)
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
    // Si es preflight, responder 200 y salir
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

function getBearerToken() {
    $headers = null;
    // Apache + FastCGI variables
    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
    } elseif (isset($_SERVER['Authorization'])) {
        $headers = trim($_SERVER['Authorization']);
    } elseif (function_exists('apache_request_headers')) {
        $requestHeaders = apache_request_headers();
        // Normalizar claves a lowercase para evitar problemas de casing
        $mapped = [];
        foreach ($requestHeaders as $k => $v) {
            $mapped[strtolower($k)] = $v;
        }
        if (isset($mapped['authorization'])) {
            $headers = trim($mapped['authorization']);
        }
    }

    if (!empty($headers) && preg_match('/Bearer\s(\S+)/i', $headers, $matches)) {
        return $matches[1];
    }
    return null;
}

function getJsonInput() {
    $data = json_decode(file_get_contents('php://input'), true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return null;
    }
    return $data;
}
