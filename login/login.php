<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/sistema-beneficios/assets/sass/main.css">

</head>

<body>

    <?php require_once "../includes/navbars/navbar_publico.php"; ?>
    
    <div class="container">

    <section class="contenedor-login">

            <div class="text-center">

                <h3>Iniciar Sesión</h3>

            </div>

            <form action="validar_login.php" method="post">

                    <div class="mb-3">

                    <label>Email</label>

                        <input type="email" name="email"class="form-control" required>

                    </div>

                    <div class="mb-3">

                        <label>Contraseña</label>

                        <input type="password" name="password"class="form-control" required>

                    </div>

                        <button class="btn btn-primary w-100">Ingresar</button>

                        <div class="text-center mt-3">
                            ¿No tienes una cuenta?
                            <a href="registrarse.php">Registrarse</a>
                        </div>

               </form>

            </div>

    </section>

    
</body>

</html>