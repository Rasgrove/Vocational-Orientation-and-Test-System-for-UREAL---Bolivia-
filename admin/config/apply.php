<?php 
     //Inicia sesión aquí
    session_start();
    include('functions.php');
    //Set Time Zone
    date_default_timezone_set('America/La_Paz');
    $obj=new Functions();
    //conectar a la base de datos
    $conn=$obj->db_connect();
    //Seleccionar base de datos
    $db_select=$obj->db_select($conn);
?>