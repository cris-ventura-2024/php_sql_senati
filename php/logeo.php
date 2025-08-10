<?php
        /* 
        le dice al navegador (y también a fetch en JavaScript)
        que el contenido que va a enviar el servidor es JSON y 
        no HTML, texto plano u otro formato. 
        */
        header('Content-Type: application/json'); 

        include_once "main.php";
        
        session_name("user");
        session_start();

        $usuario = limpiarTexto($_POST["user"]);
        $pswd = limpiarTexto($_POST["pswd"]);

        if ($usuario != "" && $pswd !="") {
            /* verificamos USUARIO cumple formato*/
            if(!regularFiltro("[a-zA-Z1-9]{3,12}", $usuario)){
                
                echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error inesperado</strong>
                            USUARIO posee formato invalido
                        </div>
                    "
                ]); 
                exit();
            }
        } else {

                echo json_encode([
                    "html" => "
                        <div class='alert alert-warning'>
                            <strong>Error inesperado</strong>
                            USUARIO y/o CONTRASEÑA posee formato invalido
                        </div>
                    "
                ]); 
                exit();
        }

        /* verificamos usuario este en la base de datos*/
        $check_usuario = conectarDataBase();
        $check_usuario = $check_usuario -> query("SELECT * FROM usuarios WHERE usuario = '$usuario' ");
        if($check_usuario -> rowCount() == 1){
            $check_usuario = $check_usuario -> fetch(); /* convertira el PDO con la consulta en un array*/
            if (password_verify($pswd, $check_usuario["pswd"])) {
                $_SESSION["usuario"] = $check_usuario["usuario"];
                $_SESSION["nombre"] = $check_usuario["nombres"];
                $_SESSION["apellido"] = $check_usuario["apellidos"];
                $_SESSION["correo"] = $check_usuario["correo"];
                $_SESSION["ciudad"] = $check_usuario["ciudad"];
                $_SESSION["documento"] = $check_usuario["documento"];
                $_SESSION["codigo"] = $check_usuario["codigo"];

                echo json_encode([
                    "redirect" => "./index.php?vista=home"
                ]); 
                exit();
            } else {
                echo json_encode([
                    "html" =>   "<div class='alert alert-warning'>
                                    <strong>Error inesperado</strong>
                                    USUARIO y/o CONTRASEÑA invalido
                                </div>"
                ]); 
                exit();
            }
            
        } else{
            echo json_encode([
                    "html" =>   "<div class='alert alert-warning'>
                                    <strong>Error inesperado</strong>
                                    USUARIO y/o CONTRASEÑA invalido
                                </div>"
            ]); 
            exit();
        }
        $check_usuario = null;    
?>