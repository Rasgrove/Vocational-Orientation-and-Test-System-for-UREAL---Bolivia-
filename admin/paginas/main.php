<?php 
    if(isset($_GET['page']))
    {
        $page=$_GET['page'];
    }
    else
    {
        $page='home';
    }
    
    switch($page)
    {
        case "home":
        {
            include('dashboard.php');
        }
        break;
        
        case "usuarios":
        case "agregar_usuario":
        case "actualizar_usuario":
        case "settings":
        case "modificar_resultado":
        {
            if ($_SESSION['tipo_usuario'] == 'superadmin') {
                include($page.'.php');
            } else {
                $_SESSION['error'] = "<div class='error'>No tienes permiso para acceder a esta página.</div>";
                header('location:'.SITEURL.'admin/index.php?page=home');
                exit();
            }
        }
        break;
        
        case "becas_semestres":
        {
            if ($_SESSION['tipo_usuario'] == 'superadmin' || $_SESSION['tipo_usuario'] == 'admin') {
                include($page.'.php');
            } else {
                $_SESSION['error'] = "<div class='error'>No tienes permiso para acceder a esta página.</div>";
                header('location:'.SITEURL.'admin/index.php?page=home');
                exit();
            }
        }
        break;
        
        case "pruebas":
        case "preguntas":
        {
            if ($_SESSION['tipo_usuario'] == 'superadmin' || $_SESSION['tipo_usuario'] == 'admin') {
                include($page.'.php');
            } else {
                $_SESSION['error'] = "<div class='error'>No tienes permiso para acceder a esta página.</div>";
                header('location:'.SITEURL.'admin/index.php?page=home');
                exit();
            }
        }
        break;
        
        case "agregar_prueba":
        case "actualizar_prueba":
        case "agregar_pregunta":
        case "actualizar_pregunta":
        {
            if ($_SESSION['tipo_usuario'] == 'superadmin') {
                include($page.'.php');
            } else {
                $_SESSION['error'] = "<div class='error'>No tienes permiso para acceder a esta página.</div>";
                header('location:'.SITEURL.'admin/index.php?page=home');
                exit();
            }
        }
        break;
        
        case "estudiantes":
        case "resultados":
        case "ver_resultado":
        {
            // Permitir acceso a todos los tipos de usuario
            include($page.'.php');
        }
        break;
        
        case "agregar_estudiante":
        case "actualizar_estudiante":
        {
            if ($_SESSION['tipo_usuario'] == 'superadmin' || $_SESSION['tipo_usuario'] == 'admin') {
                include($page.'.php');
            } else {
                $_SESSION['error'] = "<div class='error'>No tienes permiso para acceder a esta página.</div>";
                header('location:'.SITEURL.'admin/index.php?page=home');
                exit();
            }
        }
        break;
        
        case "logout":
        {
            if(isset($_SESSION['usuario']))
            {
                unset($_SESSION['usuario']);
                header('location:'.SITEURL.'admin/login.php');
            }
            include('dashboard.php');
        }
        break;
        
        default:
        {
            include('dashboard.php');
        }
    }
?>