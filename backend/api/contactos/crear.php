<?php
// api/contactos/crear.php
require __DIR__ . '/../../src/helpers.php';
require __DIR__ . '/../../src/connection.php';
require __DIR__ . '/../../src/jwt.php';
$config = require __DIR__ . '/../../src/config.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Método no permitido'], 405);
}

$token = getBearerToken();
if (!$token) jsonResponse(['error' => 'Token faltante'], 401);

$payload = verify_jwt($token, $config['jwt_secret']);
if (!$payload) jsonResponse(['error' => 'Token inválido o expirado'], 401);

$usuario_id = (int)$payload['sub'];
$input = getJsonInput();

$nombre = isset($input['nombre']) ? trim($input['nombre']) : '';
$telefono = isset($input['telefono']) ? trim($input['telefono']) : '';
$apellido = isset($input['apellido']) ? trim($input['apellido']) : null;
$email = isset($input['email']) ? trim($input['email']) : null;
$direccion = isset($input['direccion']) ? trim($input['direccion']) : null;
$notas = isset($input['notas']) ? trim($input['notas']) : null;

if ($nombre === '' || $telefono === '') {
    jsonResponse(['error' => 'Campos obligatorios faltantes'], 400);
}

try {
    $stmt = $pdo->prepare("INSERT INTO contactos (usuario_id, nombre, apellido, telefono, email, direccion, notas) VALUES (:uid, :n, :a, :t, :e, :d, :no)");
    $stmt->execute([
        ':uid' => $usuario_id,
        ':n' => $nombre,
        ':a' => $apellido,
        ':t' => $telefono,
        ':e' => $email,
        ':d' => $direccion,
        ':no' => $notas
    ]);
    $newId = $pdo->lastInsertId();
    jsonResponse(['success' => true, 'message' => 'Contacto creado', 'id' => (int)$newId], 201);
} catch (PDOException $e) {
    error_log($e->getMessage()); // lo guarda en logs del servidor
    jsonResponse(['error' => 'Error de servidor'], 500);
}
