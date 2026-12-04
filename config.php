<?php
// ============================================================
//  CONFIGURACIÓN — edita este archivo antes de subir al hosting
// ============================================================
return [
    'nombre' => 'Placa Gym',

    // 'sqlite' = no necesitas crear nada (se crea solo el archivo data/gimnasio.sqlite)
    // 'mysql'  = XAMPP o el MySQL de tu hosting (crea antes la base de datos vacía)
    'driver' => 'sqlite',

    'sqlite_path' => __DIR__ . '/data/gimnasio.sqlite',

    'mysql' => [
        'host'   => 'localhost',
        'dbname' => 'gimnasio',
        'user'   => 'root',   // en XAMPP: root
        'pass'   => '',       // en XAMPP: vacío
    ],

    // Acceso al panel /admin  (CÁMBIALO antes de publicar)
    'admin_user' => 'admin',
    'admin_pass' => 'cambia_esta_clave',
];
