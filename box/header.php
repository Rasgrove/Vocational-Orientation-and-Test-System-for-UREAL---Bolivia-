<!DOCTYPE html>
<html lang="es" style="--bs-primary: rgb(220,53,69);--bs-primary-rgb: 220,53,69;font-family: Voltaire, sans-serif;">
    <head>
        <!--Meta Tags-->
        <meta charset="UTF-8" />
        <meta name="author" content="Yamil Alarcon R. - TOV/PAD UREAL" />
        <meta name="description" content="Pruebas de Orientación Vocacional y de Aptitud y destrezas para la Universidad Real de la Cámara Nacional de Comercio" />
        <meta name="keywords" content="La Paz, Bolivia, Universidad, Real, Yamil, Alarcon, Vocacional, Prueba, Experto, Aptitud, Académica" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no" />
        <!--Meta Tags-->

        <title>Prueba de Aptitud y Destrezas - Universidad Real</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" sizes="225x225" href="<?php echo SITEURL; ?>/assets/img/cta3.png" media="(prefers-color-scheme: dark)">

        <!-- CSS Files -->
        <link rel="stylesheet" href="<?php echo SITEURL; ?>/assets/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo SITEURL; ?>/assets/css/style.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Voltaire&amp;display=swap">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">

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

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var navbarToggler = document.querySelector('.navbar-toggler');
            var navbarCollapse = document.querySelector('.navbar-collapse');

            navbarToggler.addEventListener('click', function(event) {
                event.stopPropagation(); // Evita que el clic se propague al documento
                navbarCollapse.classList.toggle('show');
            });

            // Cerrar el menú al hacer clic en un enlace
            var navLinks = document.querySelectorAll('.navbar-nav .nav-link, .navbar-nav .btn');
            navLinks.forEach(function(navLink) {
                navLink.addEventListener('click', function() {
                    navbarCollapse.classList.remove('show');
                });
            });

            // Cerrar el menú al hacer clic fuera de él
            document.addEventListener('click', function(event) {
                if (!navbarCollapse.contains(event.target) && !navbarToggler.contains(event.target)) {
                    navbarCollapse.classList.remove('show');
                }
            });
        });
        </script>

        <style>
            .site-header {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 1000;
                background-color: #ffc107;
            }
            body {
                padding-top: 80px; /* Ajusta este valor según la altura de tu header */
            }
            .login-hero {
                position: relative;
                z-index: 1;
                margin-top: 80px; /* Ajusta este valor para que coincida con el padding-top del body */
            }
        </style>
    </head>
    
    <body>
        <!--Header INICIO-->
        <header class="site-header" style="padding: 10px 0;">
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container">
                    <a class="navbar-brand d-flex align-items-center" href="#page-top">
                    <img src="<?php echo SITEURL; ?>/assets/img/cta3.jpg" width="70" height="70" class="rounded-circle" alt="Logo">
                        <span style="color: #dc3545; font-size: 28px; font-family: Voltaire, sans-serif; margin-left: 15px;">UNIVERSIDAD REAL</span>
                    </a>
                    <button class="navbar-toggler" type="button" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarResponsive">
                        <ul class="navbar-nav ms-auto">
                            
                            <li class="nav-item"><a class="nav-link" href="#contact" style="color: #dc3545; font-size: 18px; font-weight: bold;">CONTÁCTANOS</a></li>
                        </ul>
                        
                        <?php if (!isset($_SESSION['estudiante'])): ?>
                            <a href="<?php echo SITEURL; ?>admin/login.php" class="btn btn-danger ms-3" style="font-size: 16px; font-family: Voltaire, sans-serif; font-weight: bold; border-radius: 20px; padding: 8px 20px;">ADMIN</a>
                        <?php endif; ?>
                    </div>
                </div>
            </nav>
        </header>
        <!--Header FIN-->
