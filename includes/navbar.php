<?php

if (!isset($_SESSION["rol"])) {
    return;
}

switch ($_SESSION["rol"]) {

    case "admin":
        require_once __DIR__ . "/navbars/navbar_admin.php";
        break;

    case "vendedor":
        require_once __DIR__ . "/navbars/navbar_vendedor.php";
        break;

    case "usuario":
        require_once __DIR__ . "/navbars/navbar_usuario.php";
        break;
    
}

?>