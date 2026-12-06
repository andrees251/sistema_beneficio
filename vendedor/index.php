
<?php

session_start();

if (!isset($_SESSION["idusuario"])) {
    header("Location: ../login/login.php");
    exit;
}

if ($_SESSION["rol"] != "vendedor") {
    header("Location: ../login/login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel de Vendedor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/sistema-beneficios/assets/sass/main.css">
</head>

<body>

<?php require_once "../includes/navbar.php"; ?>

<main class="panel-vendedor">

    <section class="bienvenida-vendedor">

        <h1>Panel de Vendedor</h1>

        <h4>
            ¡Bienvenido,
            <?php
            echo htmlspecialchars($_SESSION["nombre"] . " " . $_SESSION["apellido"]);
            ?>!
        </h4>

        <p>
            Desde este espacio podés gestionar tus ventas y registrar nuevas operaciones.
        </p>

    </section>

    <section class="acciones-vendedor">

        <h2>Gestión de ventas</h2>

        <div class="row g-4">

            <div class="col-md-6">

                <div class="card tarjeta-vendedor h-100">

                    <div class="card-body">

                        <h3>Mis ventas</h3>

                        <p>
                            Consultá el listado de ventas que realizaste y revisá sus detalles.
                        </p>

                        <a href="mis_ventas.php" class="btn btn-vendedor">
                            Ver mis ventas
                        </a>

                    </div>

                </div>

            </div>

            <div class="col-md-6">

                <div class="card tarjeta-vendedor h-100">

                    <div class="card-body">

                        <h3>Nueva venta</h3>

                        <p>
                            Registrá una nueva venta y gestioná los productos correspondientes.
                        </p>

                        <a href="../ventas/nueva_venta.php" class="btn btn-vendedor">
                            Registrar venta
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="informacion-vendedor">

        <h3>Tu espacio de trabajo</h3>

        <p>
            Recordá mantener actualizada la información de las ventas
            que realizás para facilitar su seguimiento y administración.
        </p>

    </section>

</main>

<?php require_once __DIR__ . "/../includes/footer/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
