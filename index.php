
<?php

require_once __DIR__ . "/conexion.php";

// Contar beneficios activos
$totalBeneficios = 0;
$resultado = $conex->query("SELECT COUNT(*) AS total FROM beneficio WHERE estado = 1");

if ($resultado) {
    $totalBeneficios = $resultado->fetch_assoc()["total"];
}

// Contar ventas registradas
$totalVentas = 0;
$resultado = $conex->query("SELECT COUNT(*) AS total FROM venta");

if ($resultado) {
    $totalVentas = $resultado->fetch_assoc()["total"];
}

// Contar usuarios registrados
$totalUsuarios = 0;
$resultado = $conex->query("SELECT COUNT(*) AS total FROM usuarios");

if ($resultado) {
    $totalUsuarios = $resultado->fetch_assoc()["total"];
}

// Obtener los últimos 3 beneficios activos
$beneficios = $conex->query("SELECT idbeneficio, nombre, descripcion, fecha_inicio, fecha_fin FROM beneficio WHERE estado = 1 ORDER BY idbeneficio DESC LIMIT 3");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema de Beneficios</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/sistema-beneficios/assets/sass/main.css">
</head>

<body class="pagina-inicio">

    <?php
    require_once __DIR__ . "/includes/navbars/navbar_publico.php";
    ?>

    <main>

        <!-- Presentación principal -->
        <section class="inicio-principal container">

            <div class="row align-items-center g-5">

                <div class="col-lg-7">

                    <h1>
                        Encontrá el beneficio para cada necesidad
                    </h1>

                    <p class="texto-presentacion">
                        Descubrí nuestros beneficios, conocé los productos
                        que incluye cada uno y encontrá beneficios pensados
                        para vos y tu comunidad.
                    </p>

                    <div class="d-flex flex-wrap gap-3">

                        <a href="#beneficios" class="btn btn-inicio">
                            Conocer los beneficios
                        </a>

                        <a href="#como-funciona" class="btn btn-inicio-secundario">
                            Cómo funciona
                        </a>

                    </div>

                </div>

                <div class="col-lg-5">

                    <div class="panel-como-funciona" id="como-funciona">

                        <h2>¿Cómo funciona?</h2>

                        <div class="paso-inicio">

                            <span class="numero-paso">01</span>

                            <div>
                                <h3>Explorá los beneficios</h3>
                                <p>Conocé las diferentes temáticas y los productos que incluye cada beneficio.</p>
                            </div>

                        </div>

                        <div class="paso-inicio">

                            <span class="numero-paso">02</span>

                            <div>
                                <h3>Registrate</h3>
                                <p>Creá tu cuenta para acceder a las solicitudes de beneficios.</p>
                            </div>

                        </div>

                        <div class="paso-inicio">

                            <span class="numero-paso">03</span>

                            <div>
                                <h3>Solicitá tu beneficio</h3>
                                <p>Elegí el beneficio que te interese y enviá tu solicitud.</p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- Estadísticas -->
        <section class="estadisticas-inicio container">

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="tarjeta-estadistica">
                        <h2><?php echo $totalBeneficios; ?></h2>
                        <p>Beneficios disponibles</p>
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="tarjeta-estadistica">
                        <h2><?php echo $totalVentas; ?></h2>
                        <p>Ventas registradas</p>
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="tarjeta-estadistica">
                        <h2><?php echo $totalUsuarios; ?></h2>
                        <p>Usuarios registrados</p>
                    </div>

                </div>

            </div>

        </section>

        <section class="seccion-beneficios container" id="beneficios">

    <div class="encabezado-seccion">
        <h2>Conocé nuestros kits</h2>
        <p>Descubrí los beneficios disponibles y encontrá el que mejor se adapte a vos.</p>
    </div>

    <div class="row g-4">

        <?php if ($beneficios && $beneficios->num_rows > 0): ?>

            <?php while ($beneficio = $beneficios->fetch_assoc()): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="tarjeta-beneficio">

                        <h3>
                            <?php echo htmlspecialchars($beneficio["nombre"]); ?>
                        </h3>

                        <p class="descripcion-beneficio">
                            <?php echo htmlspecialchars($beneficio["descripcion"] ?? "Sin descripción disponible."); ?>
                        </p>

                        <div class="fechas-beneficio">

                            <p>
                                <strong>Desde:</strong>
                                <?php
                                echo !empty($beneficio["fecha_inicio"])
                                    ? date("d/m/Y", strtotime($beneficio["fecha_inicio"]))
                                    : "No especificada";
                                ?>
                            </p>

                            <p>
                                <strong>Hasta:</strong>
                                <?php
                                echo !empty($beneficio["fecha_fin"])
                                    ? date("d/m/Y", strtotime($beneficio["fecha_fin"]))
                                    : "No especificada";
                                ?>
                            </p>

                        </div>

                        <a href="/sistema-beneficios/detalle_beneficio_publico.php?id=<?php echo $beneficio["idbeneficio"]; ?>"class="btn btn-beneficio">
                            Ver detalles
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">
                <p class="sin-beneficios">
                    Actualmente no hay beneficios disponibles.
                </p>
            </div>

        <?php endif; ?>

    </div>

</section>


<section class="seccion-nosotros" id="nosotros">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <span class="etiqueta-nosotros">CONOCENOS</span>

                <h2>Trabajamos para acercarte más beneficios</h2>

                <p>
                    Somos un emprendimiento dedicado a ofrecer beneficios temáticos
                    pensados para diferentes necesidades y situaciones.
                </p>

                <p>
                    Nuestro objetivo es reunir productos útiles en propuestas
                    organizadas, accesibles y fáciles de consultar, para que
                    cada persona pueda encontrar una alternativa que se adapte
                    a lo que necesita.
                </p>

                <p>
                    Creemos que acceder a diferentes beneficios puede ser
                    más sencillo cuando toda la información está en un mismo lugar.
                </p>

            </div>

            <div class="col-lg-6">

                <div class="panel-nosotros">

                    <h3>Nuestro compromiso</h3>

                    <div class="item-nosotros">
                        <span>01</span>
                        <p>Ofrecer diferentes alternativas de beneficios.</p>
                    </div>

                    <div class="item-nosotros">
                        <span>02</span>
                        <p>Brindar información clara sobre cada beneficio.</p>
                    </div>

                    <div class="item-nosotros">
                        <span>03</span>
                        <p>Facilitar el acceso y la solicitud de beneficios.</p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="seccion-preguntas" id="preguntas">

    <div class="container">

        <div class="encabezado-seccion">
            <h2>Preguntas frecuentes</h2>
            <p>Respondemos algunas de las dudas más comunes.</p>
        </div>

        <div class="accordion" id="preguntasFrecuentes">

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#preguntaUno">
                        ¿Cómo puedo acceder a los beneficios?
                    </button>
                </h2>

                <div id="preguntaUno" class="accordion-collapse collapse show"
                    data-bs-parent="#preguntasFrecuentes">
                    <div class="accordion-body">
                        Primero tenés que registrarte en nuestra plataforma.
                        Después podrás iniciar sesión y consultar los beneficios disponibles.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#preguntaDos">
                        ¿Qué información puedo consultar sobre cada beneficio?
                    </button>
                </h2>

                <div id="preguntaDos" class="accordion-collapse collapse"
                    data-bs-parent="#preguntasFrecuentes">
                    <div class="accordion-body">
                        Podés consultar su descripción y las fechas de disponibilidad.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#preguntaTres">
                        ¿Cómo puedo solicitar un beneficio?
                    </button>
                </h2>

                <div id="preguntaTres" class="accordion-collapse collapse"
                    data-bs-parent="#preguntasFrecuentes">
                    <div class="accordion-body">
                        Una vez que hayas iniciado sesión con tu cuenta,
                        podrás seleccionar el beneficio que te interese y enviar tu solicitud.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#preguntaCuatro">
                        ¿Dónde puedo consultar mis solicitudes?
                    </button>
                </h2>

                <div id="preguntaCuatro" class="accordion-collapse collapse"
                    data-bs-parent="#preguntasFrecuentes">
                    <div class="accordion-body">
                        Desde tu cuenta podrás ingresar a la sección
                        «Mis solicitudes» y consultar su estado.
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

    </main>
<?php require_once __DIR__ . "/includes/footer/footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
