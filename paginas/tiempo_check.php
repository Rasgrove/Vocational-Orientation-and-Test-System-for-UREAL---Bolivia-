<?php 
    if(isset($_SESSION['end_time']))
    {
        
        $current_time=date('h:i:s A');
        $start=strtotime($current_time);
        $end=strtotime($_SESSION['end_time']);
        if($start>$end)
        {
            $_SESSION['time_complete']="<div class='error'>Tu tiempo se ha terminado, gracias por participar.</div>";
            $_SESSION['tiempo_agotado'] = true;
            header('location:'.SITEURL.'index.php?page=pregunta');
            exit();
        }
    }
?>