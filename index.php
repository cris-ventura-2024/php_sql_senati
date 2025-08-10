<?php include "./inc/session_start.php";?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "./inc/head.php";?>
</head>
<body>
    <?php
    
        include "./inc/nav.php";
        if (!isset($_GET["vista"]) || $_GET["vista"] == "") {
            $_GET["vista"] = "login";
        }

        if (is_file("./vistas/".$_GET["vista"].".php")){

            if($_GET["vista"] != "login" && $_GET["vista"] != "registro"){
                
                include "./vistas/".$_GET["vista"].".php";
            } elseif ($_GET["vista"]== "login") {
                include "./vistas/login.php";
            } elseif ($_GET["vista"]== "registro") {
                include "./vistas/registro.php";
            }
    
        } else {
            include "./vistas/404.php";     
        }

        include "./inc/script.php" // el js esta pendiente a cualquier respuesta del servidor
    ?>
</body>
</html>