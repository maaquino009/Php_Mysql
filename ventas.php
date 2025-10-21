<?php

include("conexion.php");

// Crear
if (isset($_POST['guardar'])) {
    $fecha = $_POST['fecha'];
    $codigo_e = $_POST['codigo_e'];
    $codigo_p = $_POST['codigo_p'];
    $nit_c = $_POST['nit_c'];
    $cantidad = $_POST['cantidad'];
  
    
   
    // 1️⃣ Obtener el precio del producto

   $consulta = $conexion->query("SELECT precio FROM productos WHERE codigo = $codigo_p");
    $producto = $consulta->fetch_assoc();
    $precio = $producto['precio'];

    // 2️⃣ Calcular el total
    $total = $precio * $cantidad;
    
    $sql = "INSERT INTO ventas (fecha, codigo_e, codigo_p, nit_c, cantidad, total)
            VALUES ('$fecha', '$codigo_e', '$codigo_p', '$nit_c', '$cantidad', '$total')";

    $conexion->query($sql);
    header("Location: ventas.php");
    exit;
}

// Actualizar
if (isset($_POST['actualizar'])) {
    $idventa = $_POST['idventa'];
    $fecha = $_POST['fecha'];
    $codigo_e = $_POST['codigo_e'];
    $codigo_p = $_POST['codigo_p'];
    $nit_c = $_POST['nit_c'];
    $cantidad = $_POST['cantidad'];
    $total = $_POST['total'];

    $sql = "UPDATE ventas SET fecha='$fecha', codigo_e='$codigo_e', codigo_p='$codigo_p', nit_c='$nit_c', cantidad='$cantidad', total='$total'
            WHERE idventa=$idventa";
    $conexion->query($sql);
    header("Location: crud_ventas.php");
    exit;
}

// Eliminar
if (isset($_GET['eliminar'])) {
    $conexion->query("DELETE FROM ventas WHERE idventa=" . $_GET['eliminar']);
    header("Location: crud_ventas.php");
    exit;
}

// Editar
if (isset($_GET['editar'])) {
    $editar = $conexion->query("SELECT * FROM ventas WHERE idventa=" . $_GET['editar'])->fetch_assoc();
}

$ventas = $conexion->query("
    SELECT v.*, e.nombre AS empleado, p.nombre AS producto, c.nombre AS cliente
    FROM ventas v
    INNER JOIN empleados e ON v.codigo_e = e.codigo
    INNER JOIN productos p ON v.codigo_p = p.codigo
    INNER JOIN clientes c ON v.nit_c = c.nit
");

$empleados = $conexion->query("SELECT * FROM empleados");
$productos = $conexion->query("SELECT * FROM productos");
$clientes = $conexion->query("SELECT * FROM clientes");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Ventas</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h2>Gestión de Ventas</h2>
    <form method="post">
        <input type="hidden" name="idventa" value="<?= isset($editar) ? $editar['idventa'] : '' ?>">
        Fecha: <input type="date" name="fecha" value="<?= isset($editar) ? $editar['fecha'] : '' ?>" required><br>

        Empleado:
        <select name="codigo_e" required>
            <option value="">Seleccione...</option>
            <?php while ($e = $empleados->fetch_assoc()): ?>
                <option value="<?= $e['codigo'] ?>" <?= (isset($editar) && $editar['codigo_e'] == $e['codigo']) ? 'selected' : '' ?>>
                    <?= $e['nombre'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        Producto:
        <select name="codigo_p" required>
            <option value="">Seleccione...</option>
            <?php while ($p = $productos->fetch_assoc()): ?>
                <option value="<?= $p['codigo'] ?>" <?= (isset($editar) && $editar['codigo_p'] == $p['codigo']) ? 'selected' : '' ?>>
                    <?= $p['nombre'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        Cliente:
        <select name="nit_c" required>
            <option value="">Seleccione...</option>
            <?php while ($c = $clientes->fetch_assoc()): ?>
                <option value="<?= $c['nit'] ?>" <?= (isset($editar) && $editar['nit_c'] == $c['nit']) ? 'selected' : '' ?>>
                    <?= $c['nombre'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        Cantidad: <input type="number" name="cantidad" value="<?= isset($editar) ? $editar['cantidad'] : '' ?>" required><br>
        Total: <input type="number" step="0.01" name="total" value="<?= isset($editar) ? $editar['total'] : '' ?>" required><br>

        <?php if (isset($editar)): ?>
            <input type="submit" name="actualizar" value="Actualizar">
            <a href="crud_ventas.php">Cancelar</a>
        <?php else: ?>
            <input type="submit" name="guardar" value="Guardar">
        <?php endif; ?>
    </form>

    <hr>
    <table>
        <tr>
            <th>ID</th><th>Fecha</th><th>Empleado</th><th>Producto</th><th>Cliente</th>
            <th>Cantidad</th><th>Total</th><th>Acciones</th>
        </tr>
        <?php while ($v = $ventas->fetch_assoc()): ?>
            <tr>
                <td><?= $v['idventa'] ?></td>
                <td><?= $v['fecha'] ?></td>
                <td><?= $v['empleado'] ?></td>
                <td><?= $v['producto'] ?></td>
                <td><?= $v['cliente'] ?></td>
                <td><?= $v['cantidad'] ?></td>
                <td><?= number_format($v['total'], 2) ?></td>
                <td>
                    <a href="?editar=<?= $v['idventa'] ?>">Editar</a>
                    <a href="?eliminar=<?= $v['idventa'] ?>" onclick="return confirm('¿Eliminar venta?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
