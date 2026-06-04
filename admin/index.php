<?php
    include('config/apply.php');
    ob_start();
 
    if (!isset($_SESSION['usuario']) || !isset($_SESSION['tipo_usuario'])) {
        header('location:'.SITEURL.'admin/login.php');
        exit();
    }

    $tipo_usuario = $_SESSION['tipo_usuario'];

    include('../box/admin_header.php');
    include('../box/menu_navbar.php');
    include('paginas/main.php');
    include('../box/admin_footer.php');
?>