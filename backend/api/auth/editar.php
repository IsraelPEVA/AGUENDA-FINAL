<?php
// api/editar.php
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/connection.php';
require __DIR__ . '/../src/jwt.php';
$config = require __DIR__ . '/../src/config.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    // permitir POST si el cliente no puede hacer PUT (usar ?_method=PUT)
    jsonResponse(['error' => 'Método no permitido'], 405);
}

$token = getBearerToken();
if (!$token) jsonResponse(['error' => 'Token faltante'], 401);

$payload = verify_jwt($token, $config['jwt_secret']);
if (!$payload) jsonResponse(['error' => 'Token inválido o expirado'], 401);

$usuario_id = (int)$payload['sub'];
$input = getJsonInput();

$nombre_de_usuario = isset($input['nombre_de_usuario']) ? trim($input['nombre_de_usuario']) : null;
$password = isset($input['password']) ? $input['password'] : null; // contraseña nueva opcional

if ($nombre_de_usuario === null && $password === null) {
    jsonResponse(['error' => 'Nada que actualizar'], 400);
}

try {
    $params = [':id' => $usuario_id];
    $fields = [];

    if ($nombre_de_usuario !== null) {
        // Verificar unicidad
        $check = $pdo->prepare("SELECT id FROM usuarios WHERE nombre_de_usuario = :u AND id != :id LIMIT 1");
        $check->execute([':u' => $nombre_de_usuario, ':id' => $usuario_id]);
        if ($check->fetch()) {
            jsonResponse(['error' => 'Nombre de usuario ya en uso'], 409);
        }
        $fields[] = 'nombre_de_usuario = :nombre_de_usuario';
        $params[':nombre_de_usuario'] = $nombre_de_usuario;
    }

    if ($password !== null) {
        if (strlen($password) < 6) {
            jsonResponse(['error' => 'Contraseña demasiado corta'], 400);
        }
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $fields[] = 'password = :password';
        $params[':password'] = $passwordHash;
    }

    if (empty($fields)) jsonResponse(['error' => 'Nada que actualizar'], 400);

    $set = implode(', ', $fields);
    $sql = "UPDATE usuarios SET $set WHERE id = :id";
    $upd = $pdo->prepare($sql);
    $upd->execute($params);

    jsonResponse(['success' => true, 'message' => 'Perfil actualizado']);
} catch (PDOException $e) {
    error_log($e->getMessage()); // lo guarda en logs del servidor
    jsonResponse(['error' => 'Error de servidor'], 500);
}
