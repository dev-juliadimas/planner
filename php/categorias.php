<?php
    include_once ("../bd/conexao.php");

    $_SESSION['tela']="categorias";
    
    include_once("menu.php");
    include_once("head.php");

    if(!empty($_GET['codCategoria'])){
        $_SESSION['codCategoria'] = $_GET['codCategoria'];
        header("Location: atividadesCategoria.php");
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
    <body>
    </body>
</html>