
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

$sql="select * from productos order by idproductos";
$stmt=$conex->prepare($sql);
if($stmt->execute()){
  $resultado=$stmt->get_result();

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="/sistema-beneficios/assets/sass/main.css">
    <title>Inicio</title>
</head>
<body>


  <div class="container text-center ">
    <div class="text-center my-5">
      <h2>Listado De Productos</h2>
    </div>
  
  
    <div class="col-11 d-flex justify-content-end">

    <a href="crear_prod.php" class="btn btn-primary">Agregar</a>

  </div>

  <section class="contenedor-tabla">

<table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">Codigo Producto</th>
      <th scope="col">Nombre</th>
      <th scope="col">Precio</th>
      <th scope="col">Stock Inicial</th>
      <th scope="col">Stock Actual</th>
      <th scope="col">Acciones</th>

    </tr>
  </thead>
  <tbody>
    <?php

    if($resultado->num_rows>0)
      while($fila=$resultado->fetch_assoc()){

    
  
    ?>

    <tr>
        <th scope="row"><?php echo $fila["idproductos"]; ?></th>
        <td><?php echo $fila["nombre_prod"];?></td>
        <td><?php echo $fila["precio"];?></td>
        
        <td><?php echo $fila["stock_inicial"];?></td>
        
        <td><?php echo $fila["stock_actual"];?></td>
        <td>
          <div class="d-flex gap-2">

            <form action="editar_producto.php" method="post">
              <input type="hidden" name="idproductos" id="idproductos" value="<?php echo $fila["idproductos"]; ?>">
              <button type="submit" class="btn btn-outline-success">Editar</button>
            </form>
  
            <form action="detalle_producto.php" method="post">
              <input type="hidden" name="idproductos" id="idproductos" value="<?php echo $fila["idproductos"]; ?>">
              <button type="submit" class="btn btn-outline-secondary">Ver Detalles</button>
            </form>
          </div>

        </td>
       
        
        
    </tr>
  <?php
      } else{

      }
    ?>  

  </tbody>
</table>

   
  </section>
  
  </div>

<?php require_once __DIR__ . "/../includes/footer/footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>