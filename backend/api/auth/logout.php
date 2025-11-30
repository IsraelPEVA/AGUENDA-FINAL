<?php
require __DIR__ . '/../../src/helpers.php';
require __DIR__ . '/../../src/connection.php';
require __DIR__ . '/../../src/jwt.php';
$config = require __DIR__ . '/../../src/config.php';

setCorsHeaders();

$token = getBearerToken();
if (!$token) jsonResponse(['error' => 'Token faltante'], 401);

$payload = verify_jwt($token, $config['jwt_secret']);
if (!$payload) jsonResponse(['error' => 'Token inválido o expirado'], 401);

try {
    $stmt = $pdo->prepare("UPDATE usuarios SET token = NULL WHERE id = :id");
    $stmt->execute([':id' => $payload['sub']]);
    jsonResponse(['success' => true, 'message' => 'Sesión cerrada']);
} catch (PDOException $e) {
    error_log($e->getMessage());
    jsonResponse(['error' => 'Error de servidor'], 500);
}
