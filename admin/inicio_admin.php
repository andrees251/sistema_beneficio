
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

// Estadísticas del sistema

$totalBeneficios = 0;
$totalUsuarios = 0;
$totalProductos = 0;
$totalVentas = 0;

// Beneficios activos
$resultado = $conex->query(
    "SELECT COUNT(*) AS total FROM beneficio WHERE estado = 1"
);

if ($resultado) {
    $totalBeneficios = $resultado->fetch_assoc()["total"];
}

// Usuarios registrados
$resultado = $conex->query(
    "SELECT COUNT(*) AS total FROM usuarios"
);

if ($resultado) {
    $totalUsuarios = $resultado->fetch_assoc()["total"];
}

// Productos registrados
$resultado = $conex->query(
    "SELECT COUNT(*) AS total FROM productos"
);

if ($resultado) {
    $totalProductos = $resultado->fetch_assoc()["total"];
}

// Ventas realizadas
$resultado = $conex->query(
    "SELECT COUNT(*) AS total FROM venta"
);

if ($resultado) {
    $totalVentas = $resultado->fetch_assoc()["total"];
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel Administrador</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/sistema-beneficios/assets/sass/main.css">

</head>

<body>

    <?php require_once "../includes/navbar.php"; ?>

    <main class="panel-administrador">

        <section class="bienvenida-admin container">

            <div>
                <span class="etiqueta-admin">PANEL DE CONTROL</span>

                <h1>
                    ¡Bienvenido,
                    <?php echo htmlspecialchars($_SESSION["nombre"]); ?>!
                </h1>

                <p>
                    Desde aquí podés supervisar y administrar
                    las diferentes áreas del sistema.
                </p>
            </div>

        </section>

        <section class="estadisticas-admin container">

            <div class="encabezado-admin">
                <h2>Resumen general</h2>
                <p>Información actual del sistema.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-3">

                    <div class="tarjeta-admin">

                        <span class="icono-admin">Beneficios</span>

                        <p>Beneficios activos</p>

                        <h3><?php echo $totalBeneficios; ?></h3>

                    </div>

                </div>

                <div class="col-md-6 col-lg-3">

                    <div class="tarjeta-admin">

                        <span class="icono-admin">Usuarios</span>

                        <p>Usuarios registrados</p>

                        <h3><?php echo $totalUsuarios; ?></h3>

                    </div>

                </div>

                <div class="col-md-6 col-lg-3">

                    <div class="tarjeta-admin">

                        <span class="icono-admin">Productos</span>

                        <p>Productos registrados</p>

                        <h3><?php echo $totalProductos; ?></h3>

                    </div>

                </div>

                <div class="col-md-6 col-lg-3">

                    <div class="tarjeta-admin">

                        <span class="icono-admin">Ventas</span>

                        <p>Ventas registradas</p>

                        <h3><?php echo $totalVentas; ?></h3>

                    </div>

                </div>

            </div>

        </section>

        <section class="informacion-admin container">

            <div class="panel-informacion-admin">

                <h2>Administración del sistema</h2>

                <p>
                    Utilizá las opciones del menú superior para gestionar
                    los beneficios, usuarios, productos, solicitudes y ventas.
                </p>

                <p>
                    Recordá revisar periódicamente las solicitudes
                    pendientes y mantener actualizada la información.
                </p>

            </div>

        </section>

    </main>

    <?php require_once __DIR__ . "/../includes/footer/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
