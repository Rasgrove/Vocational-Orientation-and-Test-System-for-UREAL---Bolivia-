<?php
    include('../config/apply.php'); 

    // Verificar si el usuario es superadmin
    if($_SESSION['tipo_usuario'] != 'superadmin') {
        $_SESSION['delete'] = "<div class='error'>No tienes permiso para realizar esta acción.</div>";
        header('location:'.SITEURL.'admin/index.php?page=home');
        exit();
    }

    if(isset($_GET['id']) && isset($_GET['page']))
    {
        $id = $obj->sanitize($conn, $_GET['id']);
        $page = $obj->sanitize($conn, $_GET['page']);
        
        switch($page)
        {
            case "estudiantes":
                $t_nombre = "t_estudiante";
                $title = "Estudiante";
                $where = "id_estudiante=$id";
                break;
            
            case "pruebas":
                $t_nombre = "t_prueba";
                $title = "Prueba";
                $where = "id_prueba=$id";
                break;
            
            case "preguntas":
                $t_nombre = "t_pregunta";
                $title = "Pregunta";
                $where = "id_pregunta=$id";
                break;
            
            default:
                $_SESSION['delete'] = "<div class='error'>Página no válida.</div>";
                header('location:'.SITEURL.'admin/index.php');
                exit();
        }

        // Query para BORRAR
        $query = $obj->delete_data($t_nombre, $where);
        $res = $obj->execute_query($conn, $query);
        
        if($res)
        {
            $_SESSION['delete'] = "<div class='success'>".$title." exitosamente eliminado/a.</div>";
        }
        else
        {
            $_SESSION['delete'] = "<div class='error'>Error al borrar ".$title.". " . $obj->get_last_error($conn) . "</div>";
        }
    }
    else
    {
        $_SESSION['delete'] = "<div class='error'>Error al borrar. Parámetros inválidos.</div>";
    }

    // Redirigir de vuelta a la página correcta
    header('location:'.SITEURL.'admin/index.php?page='.$page);
    exit();
?>