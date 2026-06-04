<!DOCTYPE html>
<html lang="es">
    <head>
        <!--Meta Tags-->
        <meta charset="UTF-8" />
        <meta name="author" content="Yamil Alarcon R. - TOV/PAD UREAL" />
        <meta name="description" content="Pruebas de Orientación Vocacional y de Aptitud y destrezas para la Universidad Real de la Cámara Nacional de Comercio" />
        <meta name="keywords" content="La Paz, Bolivia, Universidad, Real, Yamil, Alarcon, Vocacional, Prueba, Experto, Aptitud, Académica" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <!--Meta Tags-->

        <title>Panel de Control de Administrador</title>

        <!--Temporizador-->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="<?php echo SITEURL; ?>/assets/js/countdown/jquery.simple.timer.js"></script>
        <script src="<?php echo SITEURL; ?>/assets/ckeditor/ckeditor.js"></script>
        <script>
          $(function(){
            $('.timer').startTimer();
          });
        </script>
        <!--Temporizador-->

        <!--Añadido de CKEDITOR-->
        <script type="text/javascript" src="<?php echo SITEURL; ?>/assets/ckeditor/ckeditor.js"></script>
        
        <!--CSS File:-->
        <link rel="stylesheet" type="text/css" href="<?php echo SITEURL; ?>/assets/css/style.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <!--CSS File.-->
        
        
    </head>
    
    <body>
        <!--Header INICIO-->
        <header class="header">
            <div class="wrapper">
                <h1>Panel de Control de Administrador</h1>
                <?php
                // Verificar si el administrador no ha iniciado sesión
                if (!isset($_SESSION['usuario'])) {
                    echo '<a href="' . SITEURL . 'index.php?page=login" class="btn-primary">Volver a la página de inicio</a>';
                }
                ?>
            </div>
        </header>
        <!--Header FIN-->
