<?php
require __DIR__ . '/../src/connection.php';
require __DIR__ . '/../src/helpers.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || empty($input['nombre_de_usuario']) || empty($input['password'])) {
    jsonResponse(['error' => 'datos incompletos'], 400);
}

$username = trim($input['nombre_de_usuario']);
$password = password_hash($input['password'], PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre_de_usuario, password) VALUES (:u, :p)");
    $stmt->execute([':u' => $username, ':p' => $password]);
    jsonResponse(['message' => 'usuario registrado'], 201);
} catch (PDOException $e) {
    if ($e->errorInfo[1] == 1062) {
        jsonResponse(['error' => 'usuario ya existe'], 409);
    }
    jsonResponse(['error' => 'error en BD'], 500);
}
