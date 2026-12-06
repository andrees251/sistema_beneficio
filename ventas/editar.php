<?php

session_start();

if(!isset($_SESSION["idusuario"])){

    header("Location: ../login/login.php");
    exit;
}

if($_SESSION["rol"]!="admin" && $_SESSION["rol"]!="vendedor"){

    header("Location: ../login/login.php");
    exit;
}

if ($_SESSION["rol"] == "admin") {
    $ruta_cancelar = "listado_ventas.php";
} else {
    $ruta_cancelar = "../vendedor/mis_ventas.php";
}



require_once "../conexion.php";

require_once "../includes/navbar.php";

if (!isset($_POST["idventa"])) {
    die("Venta no encontrada.");
}

$idventa = $_POST["idventa"];

$sql = "SELECT v.idventa,v.monto, v.estado_venta, v.fecha_venta, u.idusuario, u.nombre, u.apellido, dv.idproductos,dv.cantidad, dv.precio_unitario, dv.fecha_entrega, p.* FROM venta AS v INNER JOIN usuarios AS u ON v.idusuario = u.idusuario INNER JOIN detalle_venta AS dv  ON v.idventa = dv.idventa INNER JOIN productos AS p ON dv.idproductos = p.idproductos WHERE v.idventa = ?";

$stmt = $conex->prepare($sql);
$stmt->bind_param("i", $idventa);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    die("Venta no existe.");
}

$fila = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/sistema-beneficios/assets/sass/main.css">
</head>
<body>

<div class="container mt-5">

<h2 class="text-center">Editar Venta</h2>

<section class="contenedor-formulario">


<form action="actualizar_venta.php" method="post">

    <input type="hidden" name="idventa" value="<?php echo $fila["idventa"]; ?>">

    <div class="mb-3">
        <label>Vendedor</label>
        <input type="text" name="nombre" class="form-control" value="<?php echo $fila["nombre"]; echo " "; echo $fila['apellido']; ?>" disabled>
    </div>

    <div class="mb-3">
        <label>Fecha</label>
        <input type="date" name="fecha_venta" class="form-control" value="<?php echo $fila["fecha_venta"]; ?>">
    </div>

    <div class="mb-3">

    
        <label>Estado</label>
        <select name="estado_venta" class="form-select">
            <option value="Pagada">Pagada</option>

            <option value="Pendiente">Pendiente</option>

            <option value="Entregada">Entregada</option>

            <option value="Cancelada">Cancelada</option>

        </select>
    </div>
  

    <div class="mb-3">
        <label>Monto</label>
        <input type="text" name="monto" class="form-control" value="<?php echo $fila["monto"]; ?>">
    </div>

    <h3 class="mb-3">Productos</h3>

     <div class="mb-3">
        <label>Producto</label>
        <input type="text" name="producto" class="form-control" value="<?php echo $fila["nombre_prod"]; ?>" disabled>
    </div>


    <button class="btn btn-success mt-3"> Guardar Cambios </button>

    <a href="<?php echo $ruta_cancelar; ?>" class="btn btn-secondary mt-3">
    Cancelar
    </a>



</form>
</section>
</div>

<?php require_once __DIR__ . "/../includes/footer/footer.php"; ?>

</body>
</html>