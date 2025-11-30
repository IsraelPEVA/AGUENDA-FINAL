<?php
// api/contactos/eliminar.php
require __DIR__ . '/../../src/helpers.php';
require __DIR__ . '/../../src/connection.php';
require __DIR__ . '/../../src/jwt.php';
$config = require __DIR__ . '/../../src/config.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Algunos clientes usan POST con ?_method=DELETE; permitir POST opcionalmente
    jsonResponse(['error' => 'Método no permitido'], 405);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) jsonResponse(['error' => 'ID de contacto requerido (query param id)'], 400);

$token = getBearerToken();
if (!$token) jsonResponse(['error' => 'Token faltante'], 401);

$payload = verify_jwt($token, $config['jwt_secret']);
if (!$payload) jsonResponse(['error' => 'Token inválido o expirado'], 401);

$usuario_id = (int)$payload['sub'];

try {
    // Verificar propiedad primero
    $check = $pdo->prepare("SELECT id FROM contactos WHERE id = :id AND usuario_id = :uid LIMIT 1");
    $check->execute([':id' => $id, ':uid' => $usuario_id]);
    $found = $check->fetch();
    if (!$found) jsonResponse(['error' => 'Contacto no encontrado o no pertenece al usuario'], 404);

    $del = $pdo->prepare("DELETE FROM contactos WHERE id = :id AND usuario_id = :uid");
    $del->execute([':id' => $id, ':uid' => $usuario_id]);

    jsonResponse(['success' => true, 'message' => 'Contacto eliminado']);
} catch (PDOException $e) {
    error_log($e->getMessage()); // lo guarda en logs del servidor
    jsonResponse(['error' => 'Error de servidor'], 500);
}
