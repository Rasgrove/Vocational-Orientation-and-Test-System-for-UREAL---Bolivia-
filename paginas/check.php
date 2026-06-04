<?php 
    if(!isset($_SESSION['estudiante']))
    {
        header('location:'.SITEURL.'index.php?page=login');
;    }
?>