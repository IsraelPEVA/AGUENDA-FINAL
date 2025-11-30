<?php
// api/perfil.php
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/connection.php';
require __DIR__ . '/../src/jwt.php';
$config = require __DIR__ . '/../src/config.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Método no permitido'], 405);
}

$token = getBearerToken();
if (!$token) jsonResponse(['error' => 'Token faltante'], 401);

$payload = verify_jwt($token, $config['jwt_secret']);
if (!$payload) jsonResponse(['error' => 'Token inválido o expirado'], 401);

$usuario_id = (int)$payload['sub'];

try {
    $stmt = $pdo->prepare("SELECT id, nombre_de_usuario, fecha_registro FROM usuarios WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $usuario_id]);
    $user = $stmt->fetch();
    if (!$user) jsonResponse(['error' => 'Usuario no encontrado'], 404);
    jsonResponse(['success' => true, 'usuario' => $user]);
} catch (PDOException $e) {
    error_log($e->getMessage()); // lo guarda en logs del servidor
    jsonResponse(['error' => 'Error de servidor'], 500);
}
