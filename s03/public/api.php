<?php
session_start();

require_once "./../datos/conexion.php";


function responder($codigo, $datos)
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

$accion = $_GET['accion'] ?? '';

/**
 * ******************************************
 * *        ENDPOINTS DE SESION             *
 * ******************************************
 */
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


/**
 * *********************************************
 * *        ENDPOINTS DE PRODUCTOS             *
 * *********************************************
 */
if ($accion === 'productos' && $_SERVER['REQUEST_METHOD'] === 'GET') {

    if (!isset($_SESSION['usuario'])) {
        responder(401, ['error' => "Sesión no iniciada."]);
    }

    try {
        $conex = conectar();
        $sql = "SELECT * FROM productos WHERE estado=1";
        $stm = $conex->query($sql);
        $productos = $stm->fetchAll();

        responder(200, ['productos' => $productos]);
    } catch (Exception $e) {
        responder(401, ['error' => $e->getMessage()]);
    }
}

if ($accion === 'guardar_producto' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['usuario'])) responder(401, ['error' => "Sesión no iniciada."]);
    $arrProducto = [
        "codigo" => $_POST["codigo"] ?? '',
        "nombre" => $_POST["nombre"] ?? '',
        "precio" => $_POST["precio"] ?? '',
        "stock" => $_POST["stock"] ?? '',
    ];
    try {
        $conex = conectar();
        $sql = "INSERT INTO productos(codigo, nombre, precio, stock) VALUES (:codigo, :nombre, :precio, :stock)";
        $stm = $conex->prepare($sql);
        $stm->execute($arrProducto);

        responder(200, ['msje' => "Registro exitoso."]);
    } catch (Exception $e) {
        responder(401, ['error' => $e->getMessage()]);
    }
}

if ($accion === 'editar_producto' && $_SERVER['REQUEST_METHOD'] === 'POST') {
}

if ($accion === 'eliminar_producto' && $_SERVER['REQUEST_METHOD'] === 'GET') {
}

responder(404, ['error' => 'ruta_no_encontrada']);
