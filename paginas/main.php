<?php 
    // Iniciar la sesión si aún no está iniciada
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Definir la página por defecto
    $default_page = 'login';

    if(isset($_GET['page']))
    {
        $page = $_GET['page'];
        
        // Manejo especial para POV
        if($page == 'pov' && isset($_SESSION['estudiante'])) {
            $file_to_include = 'POV.php';
        } else {
            $file_to_include = $page . '.php';
        }
    }
    else
    {
        // Verificar el tipo de usuario
        if(isset($_SESSION['user_type'])) {
            switch($_SESSION['user_type']) {
                case 'estudiante':
                    $page = 'bienvenida';
                    break;
                case 'admin':
                case 'superadmin':
                    $page = 'dashboard';
                    break;
                default:
                    $page = $default_page;
            }
        } else {
            $page = $default_page;
        }
        $file_to_include = $page . '.php';
    }

    // No incluir el header para la página POV
    if ($page != 'pov') {
        include('box/header.php');
    }

    // Primero, intentar incluir desde la carpeta 'paginas'
    if ($page == 'logout') {
        include('paginas/logout.php');
    } elseif (file_exists('paginas/' . $file_to_include)) {
        include('paginas/' . $file_to_include);
    } elseif (file_exists($file_to_include)) {
        include($file_to_include);
    } else {
        // Si la página no existe, redirigir a la página de inicio de sesión
        header('Location: ' . SITEURL . 'index.php?page=' . $default_page);
        exit();
    }

    // No incluir el footer para la página POV
    if ($page != 'pov') {
        include('box/footer.php');
    }
?>