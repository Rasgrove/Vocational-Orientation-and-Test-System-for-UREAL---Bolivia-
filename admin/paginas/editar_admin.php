<!--Body INICIA-->
<div class="main">
    <div class="content">
        <div class="report">
            <h2>Editar Administrador</h2>
            
            <?php
            if(isset($_GET['id']))
            {
                $id_admin = $_GET['id'];
                $query = "SELECT * FROM t_admin WHERE id_admin = $id_admin";
                $res = $obj->execute_query($conn, $query);
                if($obj->num_rows($res) == 1)
                {
                    $row = $obj->fetch_data($res);
                    $admin_nombre = $row['admin_nombre'];
                    $email = $row['email'];
                    $adm_nombre_usuario = $row['adm_nombre_usuario'];
                    $adm_contacto = $row['adm_contacto'];
                    $nivel_acceso = $row['nivel_acceso'];
                }
                else
                {
                    $_SESSION['no_admin_found'] = "<div class='error'>Administrador no encontrado.</div>";
                    header('location:'.SITEURL.'admin/index.php?page=settings');
                    exit();
                }
            }
            else
            {
                header('location:'.SITEURL.'admin/index.php?page=settings');
                exit();
            }
            ?>
            
            <form method="post" action="" class="forms">
                <input type="hidden" name="id_admin" value="<?php echo $id_admin; ?>">
                
                <div class="form-row">
                    <label for="admin_nombre"><strong>Nombre Admin:</strong></label>
                    <div class="input-container">
                        <input type="text" id="admin_nombre" name="admin_nombre" value="<?php echo $admin_nombre; ?>" required="true" maxlength="90"/>
                    </div>
                </div>
                
                <div class="form-row">
                    <label for="email"><strong>Email:</strong></label>
                    <div class="input-container">
                        <input type="email" id="email" name="email" value="<?php echo $email; ?>" required="true" maxlength="90"/>
                    </div>
                </div>
                
                <div class="form-row">
                    <label for="adm_nombre_usuario"><strong>Nombre de Usuario:</strong></label>
                    <div class="input-container">
                        <input type="text" id="adm_nombre_usuario" name="adm_nombre_usuario" value="<?php echo $adm_nombre_usuario; ?>" required="true" maxlength="90"/>
                    </div>
                </div>
                
                <div class="form-row">
                    <label for="adm_contacto"><strong>Contacto:</strong></label>
                    <div class="input-container">
                        <input type="tel" id="adm_contacto" name="adm_contacto" value="<?php echo $adm_contacto; ?>" required="true" maxlength="20"/>
                    </div>
                </div>
                
                <div class="form-row">
                    <label for="nivel_acceso"><strong>Nivel de Acceso:</strong></label>
                    <div class="input-container">
                        <select id="nivel_acceso" name="nivel_acceso" required="true">
                            <option value="superadmin" <?php echo ($nivel_acceso == 'superadmin') ? 'selected' : ''; ?>>Superadmin</option>
                            <option value="admin" <?php echo ($nivel_acceso == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            <option value="invitado" <?php echo ($nivel_acceso == 'invitado') ? 'selected' : ''; ?>>Invitado</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <label for="nueva_contrasena"><strong>Nueva Contraseña (dejar en blanco para no cambiar):</strong></label>
                    <div class="input-container">
                        <input type="password" id="nueva_contrasena" name="nueva_contrasena" maxlength="90"/>
                    </div>
                </div>
                
                <div class="form-row button-row">
                    <div class="button-container">
                        <input type="submit" name="update_admin" value="Actualizar Administrador" class="btn-update" />
                        <a href="<?php echo SITEURL; ?>admin/index.php?page=settings" class="btn-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!--Body FIN-->

<?php 
if(isset($_POST['update_admin']))
{
    $id_admin = $obj->sanitize($conn, $_POST['id_admin']);
    $admin_nombre = $obj->sanitize($conn, $_POST['admin_nombre']);
    $email = $obj->sanitize($conn, $_POST['email']);
    $adm_nombre_usuario = $obj->sanitize($conn, $_POST['adm_nombre_usuario']);
    $adm_contacto = $obj->sanitize($conn, $_POST['adm_contacto']);
    $nivel_acceso = $obj->sanitize($conn, $_POST['nivel_acceso']);
    $nueva_contrasena = $obj->sanitize($conn, $_POST['nueva_contrasena']);
    
    $t_nombre = "t_admin";
    $data = "
        admin_nombre='$admin_nombre',
        email='$email',
        adm_nombre_usuario='$adm_nombre_usuario',
        adm_contacto='$adm_contacto',
        nivel_acceso='$nivel_acceso'
    ";
    
    if(!empty($nueva_contrasena))
    {
        $contrasena_encriptada = md5($nueva_contrasena);
        $data .= ", adm_contrasena='$contrasena_encriptada'";
    }
    
    $where = "id_admin=$id_admin";
    $query = $obj->update_data($t_nombre, $data, $where);
    $res = $obj->execute_query($conn, $query);
    
    if($res === true)
    {
        $_SESSION['update'] = "<div class='success'>Administrador actualizado exitosamente.</div>";
        header('location:'.SITEURL.'admin/index.php?page=settings');
    }
    else
    {
        $_SESSION['update'] = "<div class='error'>Error al actualizar el administrador.</div>";
        header('location:'.SITEURL.'admin/index.php?page=editar_admin&id='.$id_admin);
    }
    exit();
}
?>