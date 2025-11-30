<?php
// api/contacto/index.php
require __DIR__ . '/../../src/connection.php';
require __DIR__ . '/../../src/helpers.php';
require __DIR__ . '/../../src/jwt.php';
$config = require __DIR__ . '/../../src/config.php';

$token = getBearerToken();
if (!$token) jsonResponse(['error' => 'token faltante'], 401);

$payload = verify_jwt($token, $config['jwt_secret']);
if (!$payload) jsonResponse(['error' => 'token inválido o expirado'], 401);

$usuario_id = $payload['sub']; // id del usuario

// listar contactos del usuario
$stmt = $pdo->prepare("SELECT * FROM contactos WHERE usuario_id = :uid ORDER BY fecha_creacion DESC");
$stmt->execute([':uid' => $usuario_id]);
$contacts = $stmt->fetchAll();

jsonResponse(['contacts' => $contacts]);
