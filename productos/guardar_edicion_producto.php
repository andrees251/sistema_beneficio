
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

if (
    !isset($_POST["idproductos"]) ||
    !isset($_POST["nombre_prod"]) ||
    !isset($_POST["precio"]) ||
    !isset($_POST["stock_actual"])
) {
    die("Faltan datos para modificar el producto.");
}

$idproductos = $_POST["idproductos"];
$nombre_prod = trim($_POST["nombre_prod"]);
$precio = $_POST["precio"];
$stock_actual = $_POST["stock_actual"];

$sql = "UPDATE productos SET nombre_prod = ?, precio = ?, stock_actual = ? WHERE idproductos = ?";

$stmt = $conex->prepare($sql);
$stmt->bind_param("sdii", $nombre_prod, $precio, $stock_actual, $idproductos);

if ($stmt->execute()) {
    header("Location: listado_productos.php");
    exit;
} else {
    echo "Error al modificar el producto: " . $stmt->error;
}

?>
