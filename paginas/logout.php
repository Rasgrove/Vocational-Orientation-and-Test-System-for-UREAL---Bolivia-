<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'admin/config/constants.php';
require_once 'admin/config/apply.php';

if(isset($_SESSION['estudiante'])) {
    $estudiante = $_SESSION['estudiante'];
    $sql = "UPDATE t_estudiante SET activado = 'no' WHERE est_nombre_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $estudiante);
    $stmt->execute();
    $stmt->close();
}

session_unset();
session_destroy();

header('location:'.SITEURL.'index.php?page=login');
exit();
?>