<?php
// api/contactos/actualizar.php
require __DIR__ . '/../../src/helpers.php';
require __DIR__ . '/../../src/connection.php';
require __DIR__ . '/../../src/jwt.php';
$config = require __DIR__ . '/../../src/config.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Nota: algunos clientes no permiten PUT fácil; pueden usar POST con ?_method=PUT
    jsonResponse(['error' => 'Método no permitido'], 405);
}

// obtener id (preferible en query string ?id=)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) jsonResponse(['error' => 'ID de contacto requerido (query param id)'], 400);

$token = getBearerToken();
if (!$token) jsonResponse(['error' => 'Token faltante'], 401);

$payload = verify_jwt($token, $config['jwt_secret']);
if (!$payload) jsonResponse(['error' => 'Token inválido o expirado'], 401);

$usuario_id = (int)$payload['sub'];
$input = getJsonInput();

$nombre = isset($input['nombre']) ? trim($input['nombre']) : null;
$telefono = isset($input['telefono']) ? trim($input['telefono']) : null;
$apellido = isset($input['apellido']) ? trim($input['apellido']) : null;
$email = isset($input['email']) ? trim($input['email']) : null;
$direccion = isset($input['direccion']) ? trim($input['direccion']) : null;
$notas = isset($input['notas']) ? trim($input['notas']) : null;

try {
    // Verificar propiedad
    $check = $pdo->prepare("SELECT id FROM contactos WHERE id = :id AND usuario_id = :uid LIMIT 1");
    $check->execute([':id' => $id, ':uid' => $usuario_id]);
    $found = $check->fetch();
    if (!$found) jsonResponse(['error' => 'Contacto no encontrado o no pertenece al usuario'], 404);

    // Construir SET dinámico según campos recibidos
    $fields = [];
    $params = [':id' => $id, ':uid' => $usuario_id];
    if ($nombre !== null) { $fields[] = 'nombre = :nombre'; $params[':nombre'] = $nombre; }
    if ($apellido !== null) { $fields[] = 'apellido = :apellido'; $params[':apellido'] = $apellido; }
    if ($telefono !== null) { $fields[] = 'telefono = :telefono'; $params[':telefono'] = $telefono; }
    if ($email !== null) { $fields[] = 'email = :email'; $params[':email'] = $email; }
    if ($direccion !== null) { $fields[] = 'direccion = :direccion'; $params[':direccion'] = $direccion; }
    if ($notas !== null) { $fields[] = 'notas = :notas'; $params[':notas'] = $notas; }

    if (empty($fields)) {
        jsonResponse(['error' => 'Nada que actualizar'], 400);
    }

    $set = implode(', ', $fields);
    $sql = "UPDATE contactos SET $set WHERE id = :id AND usuario_id = :uid";
    $upd = $pdo->prepare($sql);
    $upd->execute($params);

    jsonResponse(['success' => true, 'message' => 'Contacto actualizado']);
} catch (PDOException $e) {
    error_log($e->getMessage()); // lo guarda en logs del servidor
    jsonResponse(['error' => 'Error de servidor'], 500);
}
