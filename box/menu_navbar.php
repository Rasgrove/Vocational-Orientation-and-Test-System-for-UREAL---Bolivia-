<?php 
    if(!isset($_SESSION['usuario'])) {
        $_SESSION['xss'] = "<div class='error'>Inicie sesión para acceder al panel de control.</div>";
        header('location:'.SITEURL.'admin/login.php');
        exit();
    }
?>


<!--Navbar permanente-->
        <nav class="menu">
            <div class="wrapper">
                
                <ul>
                    <li><a href="<?php echo SITEURL; ?>admin/index.php?page=home"><i class="fas fa-home"></i> Bienvenido/TOV</a></li>
                    <li><a href="<?php echo SITEURL; ?>admin/index.php?page=estudiantes"><i class="fas fa-users"></i> Estudiantes</a></li>
                    <?php if ($tipo_usuario != 'invitado'): ?>
                        <li><a href="<?php echo SITEURL; ?>admin/index.php?page=pruebas"><i class="fas fa-clipboard-list"></i> Pruebas (PAD)</a></li>
                    <?php endif; ?>
                    <?php if ($tipo_usuario == 'superadmin' || $tipo_usuario == 'admin'): ?>
                        <li><a href="<?php echo SITEURL; ?>admin/index.php?page=becas_semestres"><i class="fas fa-graduation-cap"></i> Becas y Semestres</a></li>
                    <?php endif; ?>
                    <?php if ($tipo_usuario != 'invitado'): ?>
                        <li><a href="<?php echo SITEURL; ?>admin/index.php?page=preguntas"><i class="fas fa-question-circle"></i> Preguntas (PAD)</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo SITEURL; ?>admin/index.php?page=resultados"><i class="fas fa-chart-bar"></i> Resultados</a></li>
                    <?php if ($tipo_usuario == 'superadmin'): ?>
                        <li><a href="<?php echo SITEURL; ?>admin/index.php?page=settings"><i class="fas fa-cog"></i> Opciones de Administrador</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo SITEURL; ?>admin/index.php?page=logout" onclick="return confirm('¿Está seguro de que desea cerrar sesión?')"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
                    
                </ul>
            </div>
        </nav>
        <!--Navbar permanente-->