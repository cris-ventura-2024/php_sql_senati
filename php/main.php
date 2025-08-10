<?php

    /* funcion para conectar a base de datos*/
    function conectarDataBase(){
        $pdo = new PDO('mysql:host=localhost:3307;dbname=php', "root", "");
        return $pdo;
    }

    /* funcion para verificar expresiones regulares */
    function regularFiltro($filtro, $texto){

        if (preg_match("/^$filtro$/", $texto)) { 
            return true;
        } else {
            return false;
        }
    }
    
    /* funcion evita injeccion sql */
    function limpiarTexto($texto){
        $texto = trim($texto);
        $texto = stripslashes($texto);
        $texto = str_ireplace("<script>", "" ,$texto);
        $texto = str_ireplace("</script>", "" ,$texto);
        $texto = str_ireplace("<script src>", "" ,$texto);
        $texto = str_ireplace("<script type=>", "" ,$texto);
        $texto = str_ireplace("SELECT * FROM", "" ,$texto);
        $texto = str_ireplace("DELETE FROM", "" ,$texto);
        $texto = str_ireplace("INSERT INTO", "" ,$texto);
        $texto = str_ireplace("DROP TABLE", "" ,$texto);
        $texto = str_ireplace("DROP DATABASE", "" ,$texto);
        $texto = str_ireplace("TRUNCATE TABLE", "" ,$texto);
        $texto = str_ireplace("SHOW TABLES", "" ,$texto);
        $texto = str_ireplace("SHOW DATABASES", "" ,$texto);
        $texto = str_ireplace("<?php", "" ,$texto);
        $texto = str_ireplace("?>", "" ,$texto);
        $texto = str_ireplace("--", "" ,$texto);
        $texto = str_ireplace("<", "" ,$texto);
        $texto = str_ireplace(">", "" ,$texto);
        $texto = str_ireplace("==", "" ,$texto);
        $texto = str_ireplace(";", "" ,$texto);
        $texto = str_ireplace("::", "" ,$texto);
        $texto = trim($texto);
        $texto = stripslashes($texto);
        return $texto;
    }

?>