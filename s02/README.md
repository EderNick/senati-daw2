# Semana 02: PHP y API JSON en cuatro pasos

Ejemplo inicial para Ferretería Los Andes. Durante la sesión se edita **solo public/api.php**. Requiere PHP 8 o superior. Los datos son ficticios y no usan base de datos todavía.

## Preparación

Desde esta carpeta, iniciar el servidor con:

```bash
php -S 127.0.0.1:8000 -t public
```

En Postman, conservar las cookies entre solicitudes. Cuentas de prueba: `admin` / `Admin#2026` y `vendedor` / `Vendedor#2026`. Estas claves son públicas para la práctica; el archivo de usuarios solo contiene sus hashes.

## Paso 1 (0–5 min): ver una respuesta JSON

`GET http://127.0.0.1:8000/api.php?accion=productos` devuelve 200 con dos productos. Preguntar: ¿qué cambia si escribo una acción inexistente?

## Paso 2 (5–12 min): comprobar un login por POST

Pegar este bloque **antes** de la condición de productos. En Postman usar método POST y cuerpo `x-www-form-urlencoded` con campos `usuario` y `clave`.

```php
if ($accion === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarios = require __DIR__ . '/../datos/usuarios.php';
    $nombre = $_POST['usuario'] ?? '';
    $clave = $_POST['clave'] ?? '';

    if (!isset($usuarios[$nombre]) ||
        !password_verify($clave, $usuarios[$nombre]['clave_hash'])) {
        responder(401, ['error' => 'credenciales_invalidas']);
    }

    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'nombre' => $nombre,
        'rol' => $usuarios[$nombre]['rol'],
    ];
    responder(200, ['usuario' => $_SESSION['usuario']]);
}
```

## Paso 3 (12–18 min): proteger productos

Dentro del bloque `if` de productos, **antes** del `responder(200, ...)`, agregar:

```php
if (!isset($_SESSION['usuario'])) {
    responder(401, ['error' => 'inicie_sesion']);
}
```

Probar con visitante (401) y luego con el admin autenticado (200). La cookie de sesión identifica ambas peticiones como parte de la misma sesión.

## Paso 4 (18–25 min): autorización por rol

Pegar antes de la respuesta final 404. Probar admin y vendedor, cada uno con su propia sesión:

```php
if ($accion === 'resumen' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_SESSION['usuario'])) {
        responder(401, ['error' => 'inicie_sesion']);
    }
    if ($_SESSION['usuario']['rol'] !== 'admin') {
        responder(403, ['error' => 'permiso_denegado']);
    }
    responder(200, ['total_productos' => count($productos)]);
}
```

`GET /api.php?accion=resumen` da 200 a admin, 403 a vendedor y 401 a visitante.

## Cierre (25–30 min)

Cada estudiante muestra tres respuestas JSON (200, 401 y 403) y explica la diferencia entre **no haber iniciado sesión** y **no tener permiso**.

## Después de clase

Agregar una acción `logout` por POST que vacíe `$_SESSION`, destruya la sesión y devuelva JSON. Separar el archivo en rutas y funciones en una práctica posterior. Este es un ejemplo local para aprender el flujo; un sistema desplegado requiere controles adicionales, incluidos HTTPS y protección CSRF para operaciones que modifican estado.
