
<?php

session_start();

if (!isset($_SESSION["idusuario"])) {
    header("Location: ../login/login.php");
    exit;
}

if ($_SESSION["rol"] != "usuario") {
    header("Location: ../login/login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel de Usuario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/sistema-beneficios/assets/sass/main.css">
</head>

<body>

<?php require_once "../includes/navbar.php"; ?>

<main class="panel-usuario">

    <section class="bienvenida-usuario">

        <h1>Panel de Usuario</h1>

        <h4>
            ¡Bienvenido,
            <?php
            echo htmlspecialchars($_SESSION["nombre"] . " " . $_SESSION["apellido"]);
            ?>!
        </h4>

        <p>
            Desde este espacio podés descubrir los beneficios disponibles
            y consultar el estado de tus solicitudes.
        </p>

    </section>

    <section class="acciones-usuario">

        <h2>¿Qué querés hacer?</h2>

        <div class="row g-4">

            <div class="col-md-6">

                <div class="card tarjeta-usuario h-100">

                    <div class="card-body">

                        <h3>Beneficios disponibles</h3>

                        <p>
                            Explorá los beneficios disponibles y conocé
                            las opciones a las que podés inscribirte.
                        </p>

                        <a href="beneficio.php" class="btn btn-usuario">
                            Ver beneficios
                        </a>

                    </div>

                </div>

            </div>

            <div class="col-md-6">

                <div class="card tarjeta-usuario h-100">

                    <div class="card-body">

                        <h3>Mis solicitudes</h3>

                        <p>
                            Consultá tus inscripciones y revisá el estado
                            de cada una de tus solicitudes.
                        </p>

                        <a href="mis_solicitudes.php" class="btn btn-usuario">
                            Ver mis solicitudes
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="informacion-usuario">

        <h3>Tu espacio de beneficios</h3>

        <p>
            Recordá revisar periódicamente los beneficios disponibles
            para conocer nuevas oportunidades y aprovechar las opciones
            que ofrece nuestro sistema.
        </p>

    </section>

</main>

<?php require_once __DIR__ . "/../includes/footer/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
