<?php 
    include('config/apply.php');
    include('../box/admin_header.php');
?>

<!--Body INICIO-->
        <div class="main">
            <div class="login">
                <form method="post" action="">
                    <h2>Admin | Iniciar Sesión</h2>
                    <?php 
                        if(isset($_SESSION['validation']))
                        {
                            echo $_SESSION['validation'];
                            unset($_SESSION['validation']);
                        }
                        if(isset($_SESSION['fail']))
                        {
                            echo $_SESSION['fail'];
                            unset($_SESSION['fail']);
                        }
                        if(isset($_SESSION['xss']))
                        {
                            echo $_SESSION['xss'];
                            unset($_SESSION['xss']);
                        }
                    ?>
                    <input type="text" name="adm_nombre_usuario" placeholder="Nombre de Usuario" maxlength="90" required="true" />
                    <input type="password" name="adm_contrasena" placeholder="Contraseña de Usuario" maxlength="90" required="true" />
                    <input type="submit" name="submit" value="Iniciar Sesión (Admin)" class="btn-go" />
                    <input type="reset" name="reset" value="Reiniciar" class="btn-exit" />
                </form>
                <?php 
                    if(isset($_POST['submit']))
                    {
                        $adm_nombre_usuario = $obj->sanitize($conn, $_POST['adm_nombre_usuario']);
                        $adm_contrasena = $obj->sanitize($conn, $_POST['adm_contrasena']);
                        
                        if(empty($adm_nombre_usuario) || empty($adm_contrasena))
                        {
                            $_SESSION['validation'] = "<div class='error'>Casilla de nombre de usuario o contraseña está vacía.</div>";
                            header('location:'.SITEURL.'admin/login.php');
                            exit();
                        }

                        $stmt = $conn->prepare("SELECT * FROM t_admin WHERE adm_nombre_usuario = ?");
                        $stmt->bind_param("s", $adm_nombre_usuario);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if($result->num_rows == 1)
                        {
                            $row = $result->fetch_assoc();
                            $stored_password = $row['adm_contrasena'];

                            // Verificar si la contraseña está hasheada con password_hash()
                            if (password_verify($adm_contrasena, $stored_password)) {
                                // Contraseña correcta (nueva forma de hasheo)
                                $_SESSION['usuario'] = $adm_nombre_usuario;
                                $_SESSION['tipo_usuario'] = $row['tipo_usuario'];
                                $_SESSION['success'] = "<div class='success'>Inicio de sesión exitoso. Bienvenido ".$adm_nombre_usuario." al dashboard!</div>";
                                header('location:'.SITEURL.'admin/index.php');
                                exit();
                            } elseif (md5($adm_contrasena) === $stored_password) {
                                // Contraseña correcta (forma antigua de hasheo)
                                $_SESSION['usuario'] = $adm_nombre_usuario;
                                $_SESSION['tipo_usuario'] = $row['tipo_usuario'];
                                $_SESSION['success'] = "<div class='success'>Inicio de sesión exitoso. Bienvenido ".$adm_nombre_usuario." al dashboard!</div>";
                                
                                // Actualizar la contraseña al nuevo formato de hasheo
                                $new_hashed_password = password_hash($adm_contrasena, PASSWORD_DEFAULT);
                                $update_stmt = $conn->prepare("UPDATE t_admin SET adm_contrasena = ? WHERE adm_nombre_usuario = ?");
                                $update_stmt->bind_param("ss", $new_hashed_password, $adm_nombre_usuario);
                                $update_stmt->execute();
                                
                                header('location:'.SITEURL.'admin/index.php');
                                exit();
                            } else {
                                $_SESSION['fail'] = "<div class='error'>Nombre de usuario o contraseña inválido. Por favor, intente nuevamente.</div>";
                                header('location:'.SITEURL.'admin/login.php');
                                exit();
                            }
                        }
                        else
                        {
                            $_SESSION['fail'] = "<div class='error'>Nombre de usuario o contraseña inválido. Por favor, intente nuevamente.</div>";
                            header('location:'.SITEURL.'admin/login.php');
                            exit();
                        }
                    }
                ?>
            </div>
        </div>
        <!--Body FIN-->

<?php
    include('../box/admin_footer.php');
?>