<?php

include("conexion.php");


// crear 

if (isset($_POST ['guardar'])){

    $nit = $_POST['nit'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];

    $sql = "INSERT INTO clientes (nit, nombre, direccion)
             VALUES ('$nit', '$nombre', '$direccion')";

    $conexion->query($sql);
    header("Location: cliente.php");
    exit;
}
    //actualizar

    if(isset ($_POST ['actualizar'])){

        $id_cliente = $_POST['id_cliente'];
        $nit = $_POST['nit'];
        $nombre = $_POST['nombre'];
        $direccion = $_POST['direccion'];

        $sql = "UPDATE clientes 
                SET nit='$nit', nombre='$nombre', direccion='$direccion'
                WHERE id_cliente=$id_cliente";

        $conexion->query($sql);
        header("Location: cliente.php");
        exit;


    }

    //eliminar

    if(isset ($_GET['eliminar'])){

        $id_cliente = $_GET['eliminar'];
        $sql = "DELETE FROM clientes WHERE id_cliente=$id_cliente";

        $conexion->query($sql);
        header("Location: cliente.php");
        exit;

}

//editar

if(isset ($_GET['editar'])){

    $id_cliente = $_GET['editar'];
    $sql = "SELECT * FROM clientes WHERE id_cliente=$id_cliente";
    $resultado = $conexion->query($sql);
    $fila = $resultado->fetch_assoc();

}

//consultar

$resultado = $conexion->query("SELECT * FROM clientes");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Gestion Clientes</title>
</head>
<body>

<h2>Clientes</h2>

<form method="POST" action="cliente.php">
    <input type="hidden" name="id_cliente" value="<?php echo isset($fila['id_cliente']) ? $fila['id_cliente'] : ''; ?>">
    <input type="text" name="nit" placeholder="NIT" value="<?php echo isset($fila['nit']) ? $fila['nit'] : ''; ?>" required>
    <input type="text" name="nombre" placeholder="Nombre" value="<?php echo isset($fila['nombre']) ? $fila['nombre'] : ''; ?>" required>
    <input type="text" name="direccion" placeholder="Direccion" value="<?php echo isset($fila['direccion']) ? $fila['direccion'] : ''; ?>" required>
    <?php if (isset($fila)): ?>
        <button type="submit" name="actualizar">Actualizar</button>
    <?php else: ?>
        <button type="submit" name="guardar">Guardar</button>
    <?php endif; ?>

</form>

<table border="1">
    <tr>
        
        <th>NIT</th>
        <th>Nombre</th>
        <th>Direccion</th>
        <th>Acciones</th>
    </tr>
    <?php while($row = $resultado->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['nit']; ?></td>
        <td><?php echo $row['nombre']; ?></td>
        <td><?php echo $row['direccion']; ?></td>
        <td>
            <a href="cliente.php?editar=<?php echo $row['nit']; ?>">Editar</a>
            <a href="cliente.php?eliminar=<?php echo $row['nit']; ?>" onclick="return confirm('¿Estás seguro de eliminar este cliente?')">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</body>
</html>