<?php
require __DIR__ . '/../../src/connection.php';
require __DIR__ . '/../../src/helpers.php';
require __DIR__ . '/../../src/jwt.php';
$config = require __DIR__ . '/../../src/config.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || empty($input['nombre_de_usuario']) || empty($input['password'])) {
    jsonResponse(['error' => 'datos incompletos'], 400);
}

$username = $input['nombre_de_usuario'];
$password = $input['password'];

$stmt = $pdo->prepare("SELECT id, password FROM usuarios WHERE nombre_de_usuario = :u LIMIT 1");
$stmt->execute([':u' => $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    jsonResponse(['error' => 'credenciales inválidas'], 401);
}

// crear token
$payload = [
    'sub' => $user['id'],
    'user' => $username
];
$token = create_jwt($payload, $config['jwt_secret'], $config['jwt_exp']);

// opcional: guardar token en DB
$stmt = $pdo->prepare("UPDATE usuarios SET token = :t WHERE id = :id");
$stmt->execute([':t' => $token, ':id' => $user['id']]);

jsonResponse(['token' => $token, 'expires_in' => $config['jwt_exp']]);
