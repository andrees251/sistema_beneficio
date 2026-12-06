
<?php

session_start();

if (!isset($_SESSION["idusuario"])) {
    header("Location: ../login/login.php");
    exit;
}

if ($_SESSION["rol"] != "admin") {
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
$producto = $resultado->fetch_assoc();

if (!$producto) {
    die("El producto no existe.");
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Producto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/sistema-beneficios/assets/sass/main.css">
</head>

<body>

    <div class="container mt-5 col-md-5">

        <h2>Editar Producto</h2>
        
        <section class="contenedor-formulario">


            <form action="guardar_edicion_producto.php" method="post">

                <input type="hidden" name="idproductos"
                       value="<?php echo $producto["idproductos"]; ?>">

                <div class="mb-3">
                    <label class="form-label">Nombre del producto</label>

                    <input type="text"
                           name="nombre_prod"
                           class="form-control"
                           value="<?php echo ($producto["nombre_prod"]); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio</label>

                    <input type="number"
                           name="precio"
                           class="form-control"
                           step="0.01"
                           min="0"
                           value="<?php echo $producto["precio"]; ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock inicial</label>

                    <input type="number"
                           name="stock_inicial"
                           class="form-control"
                           min="0"
                           value="<?php echo $producto["stock_inicial"]; ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock actual</label>

                    <input type="number"
                           name="stock_actual"
                           class="form-control"
                           min="0"
                           value="<?php echo $producto["stock_actual"]; ?>"
                           required>
                </div>

                <div class="d-flex justify-content-between">

                    <a href="listado_productos.php" class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-success">
                        Guardar cambios
                    </button>

                </div>

            </form>

        </section>

    </div>
<?php require_once __DIR__ . "/../includes/footer/footer.php"; ?>
</body>
</html>
