<?php

session_start();


require_once "../conexion.php";

$idventa = $_POST["idventa"];
$fecha_venta = $_POST["fecha_venta"];
$estado = $_POST["estado_venta"];
$monto = $_POST["monto"];

$sql = "UPDATE venta SET fecha_venta=?,estado_venta=?,monto=? WHERE idventa=?";

$stmt = $conex->prepare($sql);

$stmt->bind_param("ssii",$fecha_venta,$estado,$monto, $idventa);

if($stmt->execute()){
    if($_SESSION['rol'] == 'admin'){
        header("Location: listado_ventas.php");
    } else{
        header("Location: ../vendedor/mis_ventas.php");
    }
    
    exit;
}else{
    echo "Error al actualizar.";
}

?>