<?php
//Conectarnos a la BD Tienda_Ropa

include("conexion.php");

// crear 

if (isset($_POST['guardar'])){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $direccion = $_POST['direccion'];
    $sueldo = $_POST['sueldo'];
    $fecha_ingreso = $_POST['fecha_ing'];

    $sql = "INSERT INTO empleados (nombre, apellido, direccion, sueldo, fecha_ing)
             VALUES ('$nombre', '$apellido', '$direccion', '$sueldo', '$fecha_ingreso')";
    
    $conexion->query($sql);
    header("Location: empleado.php");
    exit;

}

// actualizar

if (isset($_POST['actualizar'])){

    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $direccion = $_POST['direccion'];
    $sueldo = $_POST['sueldo'];
    $fecha_ingreso = $_POST['fecha_ing'];

    $sql = "UPDATE empleados 
            SET nombre='$nombre', apellido='$apellido', direccion='$direccion', sueldo='$sueldo', fecha_ing='$fecha_ingreso'
            WHERE codigo=$codigo";
    
    $conexion->query($sql);
    header("Location: empleado.php");
    exit;

}

// eliminar 
if(isset ($_GET['eliminar'])){
     
    $codigo = $_GET['eliminar'];
    $sql = "DELETE FROM empleados WHERE codigo=$codigo";

    $conexion->query($sql);
    header("Location: empleado.php");
    exit;


}

// editar 

if(isset ($_GET['editar'])){
     
    $codigo = $_GET['editar'];
    $editar = $conexion->query("SELECT * FROM empleados WHERE codigo=$codigo")->fetch_assoc();
}

//consultar

$resultado = $conexion->query("SELECT * FROM empleados");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Empleados</title>
</head>
<body>
    <h2>Gestion de Empleados</h2>

    <form method = "post">

    <input type ="hidden" name = "codigo" value ="<?=isset($editar)?$editar['codigo']:'' ?>"></input>
    Nombre: <input type="text" name="nombre" value ="<?=isset($editar)?$editar['nombre']:'' ?>" required></input><br>
    Apellido: <input type="text" name="apellido" value ="<?=isset($editar)?$editar['apellido']:'' ?>" required></input><br>
    Direccion: <input type="text" name="direccion" value ="<?=isset($editar)?$editar['direccion']:'' ?>" required></input><br>
    Sueldo: <input type="number" name="sueldo" value ="<?=isset($editar)?$editar['sueldo']:'' ?>" required></input><br>
    Fecha Ingreso: <input type="date" name="fecha_ing" value ="<?=isset($editar)?$editar['fecha_ing']:'' ?>" required></input><br>
    

    <?php if (isset($editar)): ?>
        <input type ="submit" name="actualizar" value="Actualizar">
        <a href= "empleado.php">Cancelar</a>
    <?php else: ?>
        <input type="submit" name="guardar" value="Guardar">
    <?php endif; ?>

    </form>

    <table border="1">
        <tr>
            <th>Codigo</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Direccion</th>
            <th>Sueldo</th>
            <th>Fecha Ingreso</th>
            <th>Acciones</th>
        </tr>

        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $fila['codigo'] ?></td>
                <td><?= $fila['nombre'] ?></td>
                <td><?= $fila['apellido'] ?></td>
                <td><?= $fila['direccion'] ?></td>
                <td><?= $fila['sueldo'] ?></td>
                <td><?= $fila['fecha_ing'] ?></td>
                <td>
                    <a href="?editar=<?= $fila['codigo'] ?>">Editar</a>
                    <a href="?eliminar=<?= $fila['codigo'] ?>" onclick="return confirm('¿Estás seguro de eliminar este empleado?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>

    </table>


</body>
</html>