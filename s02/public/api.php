<?php
session_start();

function responder($codigo, $datos)
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

$productos = [
    ['id' => 1, 'nombre' => 'Taladro', 'precio' => 28.00],
    ['id' => 2, 'nombre' => 'Martillo', 'precio' => 18.50],
];

$accion = $_GET['accion'] ?? '';


// LOGIN :
if ($accion === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST["usuario"] ?? '';  // $nombre= 'admin'
    $clave = $_POST["clave"] ?? '';     // $clave = 'Admin#2026'

    $bdUsuarios = require './../datos/usuarios.php';

    if (isset($bdUsuarios[$nombre]) && password_verify($clave, $bdUsuarios[$nombre]['clave_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'nombre' => $nombre,
            'rol' => $bdUsuarios[$nombre]['rol']
        ];
        responder(200, ['usuario' => $_SESSION['usuario']]);
    } else {
        responder(401, ['error' => 'credenciales_no_validas']);
    }
}

if ($accion === 'logout' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    session_destroy();
    responder(200, ['msje' => "Sesion destruida"]);
}

// Paso 1: el navegador solicita datos y PHP devuelve JSON.
if ($accion === 'productos' && $_SERVER['REQUEST_METHOD'] === 'GET') {

    if (!isset($_SESSION['usuario'])) {
        responder(401, ['error' => "Sesión no iniciada."]);
    }

    responder(200, ['productos' => $productos]);
}

responder(404, ['error' => 'ruta_no_encontrada']);
