<?php
    header('Content-Type: application/json');
    include_once "main.php";
    
    $nombre = limpiarTexto($_POST["nombre"]);
    $apellido = limpiarTexto($_POST["apellido"]);
    $documento = limpiarTexto($_POST["documento"]);
    $codigo = limpiarTexto($_POST["cod"]);
    $correo = limpiarTexto($_POST["email"]);
    $usuario = limpiarTexto($_POST["user"]);
    $pswd1 = limpiarTexto($_POST["pswd1"]);
    $pswd2 = limpiarTexto($_POST["pswd2"]);
    $direccion = limpiarTexto($_POST["dir"]);
    $ciudad = limpiarTexto($_POST["city"]);
    $pais = limpiarTexto($_POST["country"]);

    /* verificamos nombre */
    if(!regularFiltro("[a-zA-ZáéíóúÁÉÍÓÚñÑ]{3,12}", $nombre)){
        echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error de registro</strong>
                            NOMBRE posee formato invalido
                        </div>
                    "
        ]); 
        exit();
    }

    /* verificamos apellido */
    if(!regularFiltro("[a-zA-ZáéíóúÁÉÍÓÚñÑ]{3,12}", $apellido)){
        echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error de registro</strong>
                            APELLIDO posee formato invalido
                        </div>
                    "
        ]); 
        exit();
    }

    /* verificamos CODIGO */
    if(!regularFiltro("[a-zA-Z1-9]{5,10}", $codigo)){
        echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error de registro</strong>
                            CODIGO posee formato invalido
                        </div>
                    "
        ]); 
        exit();
    }

    /* verificamos USUARIO */
    if(!regularFiltro("[a-zA-Z1-9]{3,12}", $usuario)){
        echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error de registro</strong>
                            USUARIO posee formato invalido
                        </div>
                    "
        ]); 
        exit();
    }

    /* verificamos CIUDAD */
    if(!regularFiltro("[a-zA-ZáéíóúÁÉÍÓÚ ]{3,12}", $ciudad)){
        echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error de registro</strong>
                            CIUDAD posee formato invalido
                        </div>
                    "
        ]); 
        exit();
    }

    /* VERIFICAMOS CORREO */
    if(filter_var($correo, FILTER_VALIDATE_EMAIL)){
        $check_correo = conectarDataBase();
        $check_correo = $check_correo -> query("SELECT * FROM usuarios WHERE correo = '$correo' ");
        if($check_correo -> rowCount() > 0){
            echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error de registro</strong>
                            CORREO ya registrado
                        </div>
                    "
            ]); 
            exit();
        }
        $check_correo = null;
    } else{
        echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error de registro</strong>
                            CORREO posee formato invalido
                        </div>
                    "
        ]); 
        exit();
    }

    /* verificamos usuario */
    $check_usuario = conectarDataBase();
    $check_usuario = $check_usuario -> query("SELECT * FROM usuarios WHERE usuario = '$usuario' ");
    if($check_usuario -> rowCount()>0){
        echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error de registro</strong>
                            USUARIO ya registrado
                        </div>
                    "
        ]); 
        exit();
    }
    $check_usuario = null;

    /* verificar contraseñas */
    if($pswd1 != $pswd2){
        echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error de registro</strong>
                            Contraseñas no coinciden
                        </div>
                    "
        ]); 
        exit();
    } else {
        $clave = password_hash($pswd1, PASSWORD_BCRYPT, ["cost"=>10]);
    }


    /* guardamos usuario (opcion recomendada)*/
    $guadar_usuario = conectarDataBase();
    $guadar_usuario = $guadar_usuario -> prepare("INSERT INTO usuarios(nombres, apellidos, usuario, documento, codigo, correo, pswd, direccion, ciudad, pais)
    VALUES(:nombre, :apellido, :usuario, :documento, :codigo, :correo, :clave, :direccion, :ciudad, :pais)");

    $marcadores = [
        ":nombre" => $nombre,
        ":apellido" => $apellido,
        ":usuario" => $usuario,
        ":documento" => $documento,
        ":codigo" => $codigo,
        ":correo" => $correo,
        ":clave" => $clave,
        ":direccion" => $direccion,
        ":ciudad" => $ciudad,
        ":pais" => $pais
    ];
    $guadar_usuario -> execute($marcadores);

    if ($guadar_usuario -> rowCount() == 1 ) {

        echo json_encode([
            "redirect" => "./index.php?vista=welcome"
        ]); 
        exit();
            
    } else {
        echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            Error al registrar usuario
                        </div>
                    "
        ]); 
        exit();
    }
    $guadar_usuario = null;
?>
