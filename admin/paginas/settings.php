<?php 
    if(isset($_SESSION['usuario']))
    {
        $adm_nombre_usuario=$_SESSION['usuario'];
        $t_nombre="t_admin";
        $where="adm_nombre_usuario='$adm_nombre_usuario' AND estado=0";
        $query=$obj->select_data($t_nombre,$where);
        $res=$obj->execute_query($conn,$query);
        $count_rows=$obj->num_rows($res);
        if($count_rows==1)
        {
            $row=$obj->fetch_data($res);
            $id_admin=$row['id_admin'];
            $admin_nombre=$row['admin_nombre'];
            $email=$row['email'];
            $adm_nombre_usuario=$row['adm_nombre_usuario'];
            $adm_contrasena=$row['adm_contrasena'];
            $adm_contacto=$row['adm_contacto'];
            $_SESSION['id_admin'] = $id_admin; 
        }
        else
        {
            header('location:'.SITEURL.'admin/login.php');
        }
    }
    else
    {
        header('location:'.SITEURL.'admin/index.php?page=logout');
    }
?>

<?php
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] != 'superadmin') {
    header('location:'.SITEURL.'admin/index.php?page=home');
    exit();
}

// Variable para controlar si se muestran las contraseñas
$mostrar_contrasenas = false;
$lista_admins = array();

// Verificar contraseña para mostrar contraseñas de usuarios
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['verificar_contrasena'])) {
    $contrasena_verificacion = $_POST['contrasena_verificacion'];
    $id_admin_actual = $_SESSION['id_admin'];
    
    // Obtener la contraseña actual del admin
    $query = "SELECT adm_contrasena FROM t_admin WHERE id_admin = ? AND estado=0 AND tipo_usuario='superadmin'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_admin_actual);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    
    if ($admin && password_verify($contrasena_verificacion, $admin['adm_contrasena'])) {
        $mostrar_contrasenas = true;
        // Obtener lista de admins si la verificación fue exitosa
        $query_admins = "SELECT id_admin, admin_nombre, adm_nombre_usuario, adm_contrasena FROM t_admin WHERE estado=0 ORDER BY tipo_usuario DESC, admin_nombre ASC";
        $result_admins = $conn->query($query_admins);
        while ($row = $result_admins->fetch_assoc()) {
            $lista_admins[] = $row;
        }
        $_SESSION['message'] = "<div class='success'>Contraseñas desbloqueadas temporalmente.</div>";
    } else {
        $_SESSION['message'] = "<div class='error'>Contraseña incorrecta o no tienes permisos de superadmin.</div>";
    }
}

// Cambio de contraseña
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cambiar_contrasena'])) {
    $id_admin = $_POST['id_admin'];
    $contrasena_actual = $_POST['contrasena_actual'];
    $nueva_contrasena = $_POST['nueva_contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];

    // Verificar que la nueva contraseña y la confirmación coincidan
    if ($nueva_contrasena !== $confirmar_contrasena) {
        $_SESSION['message'] = "<div class='error'>La nueva contraseña y la confirmación no coinciden.</div>";
    } else {
        // Verificar la contraseña actual
        $query = "SELECT adm_contrasena FROM t_admin WHERE id_admin = ? AND estado=0";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id_admin);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && password_verify($contrasena_actual, $admin['adm_contrasena'])) {
            // Actualizar la contraseña
            $nueva_contrasena_hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);
            $query_update = "UPDATE t_admin SET adm_contrasena = ? WHERE id_admin = ? AND estado=0";
            $stmt_update = $conn->prepare($query_update);
            $stmt_update->bind_param("si", $nueva_contrasena_hash, $id_admin);
            
            if ($stmt_update->execute()) {
                $_SESSION['message'] = "<div class='success'>Contraseña actualizada exitosamente.</div>";
            } else {
                $_SESSION['message'] = "<div class='error'>Error al actualizar la contraseña: " . $conn->error . "</div>";
            }
        } else {
            $_SESSION['message'] = "<div class='error'>La contraseña actual es incorrecta.</div>";
        }
    }
}

// Agregar este bloque de código para manejar la adición de un nuevo administrador
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_admin'])) {
    $new_admin_nombre = $_POST['new_admin_nombre'];
    $new_email = $_POST['new_email'];
    $new_adm_nombre_usuario = $_POST['new_adm_nombre_usuario'];
    $new_adm_contrasena = password_hash($_POST['new_adm_contrasena'], PASSWORD_DEFAULT);
    $new_adm_contacto = $_POST['new_adm_contacto'];
    $tipo_usuario = $_POST['tipo_usuario'];
    $fecha_actual = date('Y-m-d H:i:s'); 
    $nombre_imagen_default = 'default.jpg'; 

    $query = "INSERT INTO t_admin (admin_nombre, email, adm_nombre_usuario, adm_contrasena, adm_contacto, tipo_usuario, fecha, nombre_imagen, estado) 
              VALUES ('$new_admin_nombre', '$new_email', '$new_adm_nombre_usuario', '$new_adm_contrasena', '$new_adm_contacto', '$tipo_usuario', '$fecha_actual', '$nombre_imagen_default', 0)";
    $res = $obj->execute_query($conn, $query);

    if ($res) {
        $_SESSION['message'] = "<div class='success'>Nuevo administrador agregado exitosamente.</div>";
    } else {
        $_SESSION['message'] = "<div class='error'>Error al agregar el nuevo administrador: " . mysqli_error($conn) . "</div>";
    }
}

// Agregar este bloque de código para manejar la eliminación de un administrador
if (isset($_GET['action']) && $_GET['action'] == 'delete_admin' && isset($_GET['id'])) {
    $id_admin_to_delete = $_GET['id'];
    
    // Verificar que no se esté intentando eliminar al superadmin actual
    if ($id_admin_to_delete != $_SESSION['id_admin']) {
        $query = "UPDATE t_admin SET estado = 1 WHERE id_admin = '$id_admin_to_delete' AND estado=0";
        $res = $obj->execute_query($conn, $query);
        
        if ($res) {
            $_SESSION['message'] = "<div class='success'>Administrador eliminado exitosamente.</div>";
        } else {
            $_SESSION['message'] = "<div class='error'>Error al eliminar el administrador.</div>";
        }
    } else {
        $_SESSION['message'] = "<div class='error'>No puedes eliminar tu propia cuenta de superadmin.</div>";
    }
    
    // Redirigir de vuelta a la página de configuración
    header('location:'.SITEURL.'admin/index.php?page=settings');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar_carrera'])) {
    $nueva_carrera = $_POST['nueva_carrera'];
    $fecha_actual = date('Y-m-d H:i:s');
    
    $query = "INSERT INTO t_carrera (nombre_carrera, activado, fecha, estado) VALUES (?, 'si', ?, 0)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $nueva_carrera, $fecha_actual);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "<div class='success'>Nueva carrera agregada exitosamente.</div>";
    } else {
        $_SESSION['message'] = "<div class='error'>Error al agregar la nueva carrera.</div>";
    }
    
    header('location: ' . SITEURL . 'admin/index.php?page=settings');
    exit();
}

// Añadir este código para manejar la activación/desactivación
if (isset($_GET['toggle_carrera'])) {
    $id_carrera = $_GET['toggle_carrera'];
    $query = "UPDATE t_carrera SET activado = IF(activado = 'si', 'no', 'si') WHERE id_carrera = '$id_carrera' AND estado=0";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_carrera);
    if ($stmt->execute()) {
        $_SESSION['message'] = "<div class='success'>Estado de la carrera actualizado exitosamente.</div>";
    } else {
        $_SESSION['message'] = "<div class='error'>Error al actualizar el estado de la carrera.</div>";
    }
    header('location: ' . SITEURL . 'admin/index.php?page=settings');
    exit();
}

if (isset($_GET['delete_carrera'])) {
    $id_carrera = $_GET['delete_carrera'];
    $query = "UPDATE t_carrera SET estado = 1 WHERE id_carrera = '$id_carrera' AND estado=0";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_carrera);
    if ($stmt->execute()) {
        $_SESSION['message'] = "<div class='success'>Carrera eliminada exitosamente.</div>";
    } else {
        $_SESSION['message'] = "<div class='error'>Error al eliminar la carrera.</div>";
    }
    header('location: ' . SITEURL . 'admin/index.php?page=settings');
    exit();
}

?>



<!--Body INICIO-->
<link rel="stylesheet" href="<?php echo SITEURL; ?>admin/css/admin_styles.css">
<link rel="stylesheet" href="<?php echo SITEURL; ?>admin/css/admin_styles2.css">

<div class="main">
    <div class="content">
        <div class="report admin-settings">
            <h2>Configuración del Sistema</h2>

            <div class="info-box">
                <h3>Información importante</h3>
                <p>Esta página le permite administrar la configuración del sistema, incluyendo:</p>
                <ul>
                    <li>Actualización de detalles de administrador</li>
                    <li>Cambio de contraseña</li>
                    <li>Gestión de administradores</li>
                    <li>Gestión de carreras</li>
                </ul>
                <p><strong>Nota:</strong> Las Funciones de esta página sólo están disponibles para superadministradores.</p>
            </div>

            <?php 
                if(isset($_SESSION['message'])) {
                    echo $_SESSION['message'];
                    unset($_SESSION['message']);
                }
            ?>

            <div class="admin-settings-container">
                <div class="admin-settings-column">
                    <form method="post" action="" class="forms">
                        <h3>Actualizar detalles de administrador actual</h3>
                        <p class="info-text">Actualice su información personal aquí. Todos los campos son obligatorios.</p>
                        <?php 
                            if(isset($_SESSION['update']))
                            {
                                echo $_SESSION['update'];
                                unset($_SESSION['update']);
                            }
                            if(isset($_SESSION['invalid']))
                            {
                                echo $_SESSION['invalid'];
                                unset($_SESSION['invalid']);
                            }
                            if(isset($_SESSION['adm_contrasena']))
                            {
                                echo $_SESSION['adm_contrasena'];
                                unset($_SESSION['adm_contrasena']);
                            }
                            if(isset($_SESSION['not_match']))
                            {
                                echo $_SESSION['not_match'];
                                unset($_SESSION['not_match']);
                            }
                        ?>
                        <div class="form-row">
                            <label for="admin_nombre"><strong>Nombre Admin:</strong></label>
                            <div class="input-container">
                                <input type="text" id="admin_nombre" name="admin_nombre" value="<?php echo $admin_nombre; ?>" required="true" maxlength="90">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="email"><strong>Admin Email:</strong></label>
                            <div class="input-container">
                                <input type="email" id="email" name="email" value="<?php echo $email; ?>" required="true" maxlength="90">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="adm_nombre_usuario"><strong>Admin Nombre de Usuario:</strong></label>
                            <div class="input-container">
                                <input type="text" id="adm_nombre_usuario" name="adm_nombre_usuario" value="<?php echo $adm_nombre_usuario; ?>" required="true" maxlength="90">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="adm_contacto"><strong>Contacto Admin:</strong></label>
                            <div class="input-container">
                                <input type="tel" id="adm_contacto" name="adm_contacto"  value="<?php echo $adm_contacto; ?>" required="true" maxlength="20">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label><strong>Nota:</strong></label>
                            <div class="input-container">
                                <span class="note">Por favor, ingresa tu actual contraseña para realizar cambios.</span>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="contrasena_actual_adm_1"><strong>Actual Contraseña:</strong></label>
                            <div class="input-container">
                                <input type="password" id="contrasena_actual_adm_1" name="contrasena_actual_adm" placeholder="Contraseña Actual" required="true" maxlength="90">
                            </div>
                        </div>
                        
                        <div class="form-row button-row">
                            <div class="button-container">
                                <input type="submit" name="submit" value="Actualizar Administrador" class="btn-update" />
                                <a href="<?php echo SITEURL; ?>admin/index.php"><button type="button" class="btn-delete">Cancelar</button></a>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Formulario de cambio de contraseña -->
                    <form method="post" action="" class="forms">
                        <h3>Cambiar Contraseña</h3>
                        <p class="info-text">Cambie su contraseña aquí. Asegúrese de usar una contraseña segura.</p>
                        
                        <input type="hidden" name="id_admin" value="<?php echo $id_admin; ?>">
                        
                        <div class="form-group">
                            <label for="contrasena_actual">Contraseña Actual:</label>
                            <input type="password" name="contrasena_actual" id="contrasena_actual" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="nueva_contrasena">Nueva Contraseña:</label>
                            <input type="password" name="nueva_contrasena" id="nueva_contrasena" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmar_contrasena">Confirmar Nueva Contraseña:</label>
                            <input type="password" name="confirmar_contrasena" id="confirmar_contrasena" required>
                        </div>
                        
                        <div class="form-group">
                            <input type="submit" name="cambiar_contrasena" value="Cambiar Contraseña" class="btn btn-primary">
                        </div>
                    </form>
                </div>
                
                <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                <div class="admin-settings-column">
                    <form method="post" action="" class="forms">
                        <h3>Agregar Nuevo Administrador</h3>
                        <p class="info-text">Como superadministrador, puede agregar nuevos administradores al sistema.</p>
                        
                        <div class="form-row">
                            <label for="new_admin_nombre"><strong>Nombre Admin:</strong></label>
                            <div class="input-container">
                                <input type="text" id="new_admin_nombre" name="new_admin_nombre" required="true" maxlength="90">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="new_email"><strong>Email:</strong></label>
                            <div class="input-container">
                                <input type="email" id="new_email" name="new_email" required="true" maxlength="90">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="new_adm_nombre_usuario"><strong>Nombre de Usuario:</strong></label>
                            <div class="input-container">
                                <input type="text" id="new_adm_nombre_usuario" name="new_adm_nombre_usuario" required="true" maxlength="90">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="new_adm_contrasena"><strong>Contraseña:</strong></label>
                            <div class="input-container">
                                <input type="password" id="new_adm_contrasena" name="new_adm_contrasena" required="true" maxlength="90">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="new_adm_contacto"><strong>Contacto:</strong></label>
                            <div class="input-container">
                                <input type="tel" id="new_adm_contacto" name="new_adm_contacto" required="true" maxlength="20">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="tipo_usuario"><strong>Nivel de Acceso:</strong></label>
                            <div class="input-container">
                                <select id="tipo_usuario" name="tipo_usuario" required="true">
                                    <option value="superadmin">Superadmin</option>
                                    <option value="admin">Admin</option>
                                    <option value="invitado">Invitado</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row button-row">
                            <div class="button-container">
                                <input type="submit" name="add_admin" value="Agregar Administrador" class="btn-add" />
                            </div>
                        </div>
                    </form>
                    
                   <!-- Nueva sección para ver contraseñas de administradores - NO FUNCIONA 
<form method="post" action="" class="forms">
    <h3>Ver Contraseñas de Administradores</h3>
    <p class="info-text">Ingrese su contraseña de superadmin para ver las contraseñas de todos los administradores.</p>
    
    <div class="form-group">
        <label for="contrasena_verificacion">Su Contraseña de Superadmin:</label>
        <input type="password" name="contrasena_verificacion" id="contrasena_verificacion" required>
    </div>
    
    <div class="form-group">
        <input type="submit" name="verificar_contrasena" value="Verificar y Mostrar Contraseñas" class="btn btn-primary">
    </div>
</form>-->
                </div>
                <?php endif; ?>
            </div>
            
            <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
            <!-- Sección de gestión de carreras -->
            <div class="carreras-section">
                <h3>Gestión de Carreras</h3>
                <p class="info-text">Administre las carreras disponibles en el sistema. Puede activar, desactivar o eliminar carreras.</p>
                <div class="carreras-container">
                    <h4>Carreras Existentes</h4>
                    <ul class="carreras-list">
                        <?php
                        $query_carreras = "SELECT id_carrera, nombre_carrera, activado FROM t_carrera WHERE estado = 0 ORDER BY nombre_carrera";
                        $res_carreras = $obj->execute_query($conn, $query_carreras);
                        while ($carrera = $obj->fetch_data($res_carreras)) {
                            echo "<li>";
                            echo "<span class='carrera-nombre'>" . htmlspecialchars($carrera['nombre_carrera']) . "</span>";
                            echo "<span class='carrera-status " . ($carrera['activado'] == 'si' ? 'activa' : 'inactiva') . "'>" . 
                                 ($carrera['activado'] == 'si' ? 'Activa' : 'Inactiva') . "</span>";
                            echo "<div class='carrera-actions'>";
                            echo "<a href='?page=settings&toggle_carrera=" . $carrera['id_carrera'] . "' class='btn-toggle'>" . 
                                 ($carrera['activado'] == 'si' ? 'Desactivar' : 'Activar') . "</a>";
                            echo "<a href='?page=settings&delete_carrera=" . $carrera['id_carrera'] . "' class='btn-delete' onclick='return confirm(\"¿Estás seguro de que quieres eliminar esta carrera?\");'>Eliminar</a>";
                            echo "</div>";
                            echo "</li>";
                        }
                        ?>
                    </ul>
                </div>
                
                <form method="post" action="" class="add-carrera-form">
                    <h4>Añadir Nueva Carrera</h4>
                    <div class="form-row">
                        <label for="nueva_carrera">Nombre de la Carrera:</label>
                        <input type="text" id="nueva_carrera" name="nueva_carrera" required="true" maxlength="90">
                    </div>
                    <div class="form-row">
                        <input type="submit" name="agregar_carrera" value="Agregar Carrera" class="btn-add" />
                    </div>
                </form>
            </div>
            
            <h3>Lista de Administradores</h3>
            <p class="info-text">Aquí puede ver y gestionar todos los administradores del sistema.</p>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nro.</th>
                            <th>Nombre</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Nivel de Acceso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM t_admin WHERE estado = 0";
                        $res = $obj->execute_query($conn, $query);
                        $sn = 1;
                        while($row = $obj->fetch_data($res))
                        {
                            $id_admin = $row['id_admin'];
                            $admin_nombre = $row['admin_nombre'];
                            $adm_nombre_usuario = $row['adm_nombre_usuario'];
                            $email = $row['email'];
                            $adm_contacto = $row['adm_contacto'];
                            $tipo_usuario = $row['tipo_usuario'];
                            ?>
                            <tr>
                                <td><?php echo $sn++; ?></td>
                                <td><?php echo $admin_nombre; ?></td>
                                <td><?php echo $adm_nombre_usuario; ?></td>
                                <td><?php echo $email; ?></td>
                                <td><?php echo ucfirst($tipo_usuario); ?></td>
                                <td>
                                    <!--<button type="button" class="btn-update" onclick="editAdmin(<?php echo $id_admin; ?>, '<?php echo addslashes($admin_nombre); ?>', '<?php echo addslashes($adm_nombre_usuario); ?>', '<?php echo addslashes($email); ?>', '<?php echo addslashes($adm_contacto); ?>')">Editar</button>-->
                                    <a href="<?php echo SITEURL; ?>admin/index.php?page=settings&action=delete_admin&id=<?php echo $id_admin; ?>" class="btn-delete" onclick="return confirm('¿Estás seguro de que quieres eliminar este administrador?');">Eliminar</a>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!--Body FIN-->


<?php include('includes/modals.php'); ?>
<script src="js/admin_settings.js"></script>
