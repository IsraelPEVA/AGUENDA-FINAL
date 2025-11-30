<?php
// config.php
return [
    'db' => [
        'host' => 'localhost',
        'dbname' => 'agenda_db',
        'user' => 'tu_usuario',
        'pass' => 'tu_contraseña',
        'charset' => 'utf8mb4'
    ],
    // secreto para firmar JWT (mantener privado)
    'jwt_secret' => 'CAMBIA_ESTE_SECRETO_POR_UNO_MUY_LARGO',
    // tiempo de expiración en segundos (ej. 3600 = 1 hora)
    'jwt_exp' => 3600
];
