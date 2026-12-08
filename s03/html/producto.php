<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardar Producto</title>
</head>

<body>
    <h1>Registrar Nuevo producto</h1>
    <form action="./../public/api.php?accion=guardar_producto" method="post">
        <input type="text" name="codigo" id="codigo" placeholder="Código"> <br>
        <input type="text" name="nombre" id="nombre" placeholder="Nombre del producto"> <br>
        <input type="number" name="precio" id="precio" placeholder="Precio"> <br>
        <input type="number" name="stock" id="stock" placeholder="Stock"> <br>
        <br>
        <input type="submit" name="enviar" id="enviar" value="Guardar"> <br>
    </form>
</body>

</html>