
<?php
require_once __DIR__ . "/conexion.php";

// Verificar que se haya recibido un ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Beneficio no encontrado.");
}

$idbeneficio = (int) $_GET["id"];

// Buscar el beneficio y comprobar que esté activo
$sql = "SELECT * FROM beneficio
        WHERE idbeneficio = ? AND estado = 1";

$stmt = $conex->prepare($sql);
$stmt->bind_param("i", $idbeneficio);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    die("El beneficio no existe o no se encuentra disponible.");
}

$beneficio = $resultado->fetch_assoc();

$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($beneficio["nombre"]); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/sistema-beneficios/assets/sass/main.css">
</head>

<body class="pagina-inicio">

    <?php require_once __DIR__ . "/includes/navbars/navbar_publico.php"; ?>

    <main class="detalle-publico container">

        <a href="/sistema-beneficios/index.php#beneficios"
           class="volver-beneficios">
            ← Volver a los kits
        </a>

        <section class="panel-detalle-publico">

            <span class="etiqueta-beneficio">Beneficio disponible</span>

            <h1>
                <?php echo htmlspecialchars($beneficio["nombre"]); ?>
            </h1>

            <div class="descripcion-detalle-publico">
                <h2>Sobre este kit</h2>

                <p>
                    <?php echo nl2br(htmlspecialchars($beneficio["descripcion"] ?? "Sin descripción disponible.")); ?>
                </p>
            </div>

            <div class="fechas-detalle-publico">

                <div>
                    <strong>Fecha de inicio</strong>
                    <p>
                        <?php
                        echo !empty($beneficio["fecha_inicio"])
                            ? date("d/m/Y", strtotime($beneficio["fecha_inicio"]))
                            : "No especificada";
                        ?>
                    </p>
                </div>

                <div>
                    <strong>Fecha de finalización</strong>
                    <p>
                        <?php
                        echo !empty($beneficio["fecha_fin"])
                            ? date("d/m/Y", strtotime($beneficio["fecha_fin"]))
                            : "No especificada";
                        ?>
                    </p>
                </div>

            </div>

            <div class="aviso-solicitud">
                <h2>¿Te interesa este beneficio?</h2>

                <p>
                    Iniciá sesión o registrate para poder solicitar este kit.
                </p>

                <div class="d-flex flex-wrap gap-2">

                    <a href="/sistema-beneficios/login/login.php"
                       class="btn btn-detalle-principal">
                        Iniciar sesión
                    </a>

                    <a href="/sistema-beneficios/login/registrarse.php"
                       class="btn btn-detalle-secundario">
                        Registrarse
                    </a>

                </div>
            </div>

        </section>

    </main>

    <?php require_once __DIR__ . "/includes/footer/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
