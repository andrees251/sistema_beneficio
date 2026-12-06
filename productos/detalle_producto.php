
<?php

session_start();

if(!isset($_SESSION["idusuario"])){
    header("Location: ../login/login.php");
    exit;
}

if($_SESSION["rol"] != "admin"){
    header("Location: ../login/login.php");
    exit;
}

require_once "../conexion.php";

require_once "../includes/navbar.php";

if (!isset($_POST["idproductos"])) {
    die("Producto no encontrado.");
}

$idproductos = $_POST["idproductos"];

$sql = "SELECT * FROM productos WHERE idproductos = ?";
$stmt = $conex->prepare($sql);
$stmt->bind_param("i", $idproductos);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    die("El producto no existe.");
}

$fila = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/sistema-beneficios/assets/sass/main.css">

<title>Detalle Producto</title>
</head>

<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            <h3>Detalle del Producto</h3>
        </div>

        <div class="card-body">

            <p><strong>Código:</strong> <?php echo $fila["idproductos"]; ?></p>

            <p><strong>Nombre:</strong> <?php echo $fila["nombre_prod"]; ?></p>

            <p><strong>Precio:</strong> $<?php echo $fila["precio"]; ?></p>

            <p><strong>Stock Inicial:</strong> <?php echo $fila["stock_inicial"]; ?></p>

            <p><strong>Stock Actual:</strong> <?php echo $fila["stock_actual"]; ?></p>

        </div>

        <div class="card-footer d-flex justify-content-between">

            <a href="editar_producto.php" class="btn btn-success">
                Editar
            </a>

            <a href="listado_productos.php" class="btn btn-primary">
                Volver
            </a>

        </div>

    </div>

</div>
<?php require_once __DIR__ . "/../includes/footer/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
