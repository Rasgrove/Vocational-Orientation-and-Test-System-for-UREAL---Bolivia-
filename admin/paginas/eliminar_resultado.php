<?php 
    include('../config/apply.php');
    // Verificar si el usuario está logueado y es superadmin
    if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] != 'superadmin') {
        $_SESSION['error'] = "<div class='error'>No tienes permiso para eliminar resultados.</div>";
        header('location:'.SITEURL.'admin/index.php?page=resultados');
        exit();
    }

    //Get todos los valores de URL
    
    if((isset($_GET['id_resumen']))&&(isset($_GET['id_estudiante']))&&(isset($_GET['fecha'])))
    {
        //echo "Borrar Página"; 
        $id_resumen=$_GET['id_resumen'];
        $id_estudiante=$_GET['id_estudiante'];
        $fecha=$_GET['fecha'];
        
        //Borrar de t_resultado_resumen (soft delete)
        $t_nombre="t_resultado_resumen";
        $where="id_resumen='$id_resumen'";
        $query="UPDATE $t_nombre SET estado=1 WHERE $where";
        $res=$obj->execute_query($conn,$query);
        if($res==true)
        {
            //Borrar de t_resultado (soft delete)
            $t_nombre2="t_resultado";
            $where2="id_estudiante='$id_estudiante' && fecha='$fecha'";
            $query2="UPDATE $t_nombre2 SET estado=1 WHERE $where2";
            $res2=$obj->execute_query($conn,$query2);
            if($res2==true)
            {
                $_SESSION['delete']="<span class='success'>Resultado exitosamente borrado.</span>";
                header('location:'.SITEURL.'admin/index.php?page=resultados');
            }
            else
            {
                $_SESSION['delete']="<span class='error'>Error al eliminar resultado</span>";
                header('location:'.SITEURL.'admin/index.php?page=resultados');
            }
        }
        
        
    }
    else
    {
        header('location:'.SITEURL.'admin/index.php?page=resultados');
    }
?>