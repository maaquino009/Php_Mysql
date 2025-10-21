<?php

include("conexion.php");

// Crear
if (isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);
    $fecha_ing = $conexion->real_escape_string($_POST['fecha_ing']);
    $cantidad = $conexion->real_escape_string($_POST['cantidad']);
    $precio = $conexion->real_escape_string($_POST['precio']);

    // Subida de imagen
    $imagen = '';
    if (!empty($_FILES['imagen']['name'])) {
        $ruta = "imagenes/" . basename($_FILES['imagen']['name']);
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
            $imagen = $ruta;
        }
    }

    $sql = "INSERT INTO productos (nombre, descripcion, fecha_ing, cantidad, precio, imagen)
            VALUES ('$nombre', '$descripcion', '$fecha_ing', '$cantidad', '$precio', '$imagen')";
    $conexion->query($sql);
    header("Location: crud_productos.php");
    exit;
}

// Actualizar
if (isset($_POST['actualizar'])) {
    $codigo = $_POST['codigo'];
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);
    $fecha_ing = $conexion->real_escape_string($_POST['fecha_ing']);
    $cantidad = $conexion->real_escape_string($_POST['cantidad']);
    $precio = $conexion->real_escape_string($_POST['precio']);

    $imagenSQL = '';
    if (!empty($_FILES['imagen']['name'])) {
        $ruta = "imagenes/" . basename($_FILES['imagen']['name']);
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
            $imagenSQL = ", imagen='$ruta'";
        }
    }

    $sql = "UPDATE productos 
            SET nombre='$nombre', descripcion='$descripcion', fecha_ing='$fecha_ing', cantidad='$cantidad', precio='$precio' $imagenSQL
            WHERE codigo=$codigo";
    $conexion->query($sql);
    header("Location: crud_productos.php");
    exit;
}

// Eliminar
if (isset($_GET['eliminar'])) {
    $codigo = $_GET['eliminar'];
    $conexion->query("DELETE FROM productos WHERE codigo=$codigo");
    header("Location: crud_productos.php");
    exit;
}

// Editar
if (isset($_GET['editar'])) {
    $codigo = $_GET['editar'];
    $editar = $conexion->query("SELECT * FROM productos WHERE codigo=$codigo")->fetch_assoc();
}

$resultado = $conexion->query("SELECT * FROM productos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h2>Gestión de Productos</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="codigo" value="<?= isset($editar) ? $editar['codigo'] : '' ?>">
        Nombre: <input type="text" name="nombre" value="<?= isset($editar) ? $editar['nombre'] : '' ?>" required><br>
        Descripción: <input type="text" name="descripcion" value="<?= isset($editar) ? $editar['descripcion'] : '' ?>" required><br>
        Fecha Ingreso: <input type="date" name="fecha_ing" value="<?= isset($editar) ? $editar['fecha_ing'] : '' ?>" required><br>
        Cantidad: <input type="number" name="cantidad" value="<?= isset($editar) ? $editar['cantidad'] : '' ?>" required><br>
        Precio: <input type="number" name="precio" step="0.01" value="<?= isset($editar) ? $editar['precio'] : '' ?>" required><br>
        Imagen: <input type="file" name="imagen" accept="image/*"><br>
        <?php if (isset($editar) && $editar['imagen']): ?>
            <img src="<?= $editar['imagen'] ?>" width="100"><br>
        <?php endif; ?>

        <?php if (isset($editar)): ?>
            <input type="submit" name="actualizar" value="Actualizar">
            <a href="crud_productos.php">Cancelar</a>
        <?php else: ?>
            <input type="submit" name="guardar" value="Guardar">
        <?php endif; ?>
    </form>

    <hr>
    <table>
        <tr>
            <th>Código</th><th>Nombre</th><th>Descripción</th><th>Fecha</th>
            <th>Cantidad</th><th>Precio</th><th>Imagen</th><th>Acciones</th>
        </tr>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $fila['codigo'] ?></td>
                <td><?= $fila['nombre'] ?></td>
                <td><?= $fila['descripcion'] ?></td>
                <td><?= $fila['fecha_ing'] ?></td>
                <td><?= $fila['cantidad'] ?></td>
                <td><?= $fila['precio'] ?></td>
                <td><img src="<?= $fila['imagen'] ?>" width="80"></td>
                <td>
                    <a href="?editar=<?= $fila['codigo'] ?>">Editar</a>
                    <a href="?eliminar=<?= $fila['codigo'] ?>" onclick="return confirm('¿Eliminar producto?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
