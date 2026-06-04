<!--Body INICIA-->
<?php 
    if(isset($_GET['id_estudiante']))
    {
        $id_estudiante = $_GET['id_estudiante'];
        $t_nombre = 't_estudiante';
        $where = "id_estudiante=$id_estudiante";
        $query = $obj->select_data($t_nombre, $where);
        $res = $obj->execute_query($conn, $query);
        $count_rows = $obj->num_rows($res);
        if($count_rows == 1)
        {
            $row = $obj->fetch_data($res);
            $est_nombres = $row['est_nombres'];
            $est_apellidos = $row['est_apellidos'];
            $est_email = $row['est_email'];
            $est_nombre_usuario = $row['est_nombre_usuario'];
            $est_contrasena = $row['est_contrasena'];
            $nro_contacto = $row['nro_contacto'];
            $genero = $row['genero'];
            $prueba = $row['prueba'];
            $activado = $row['activado'];
            $est_ci = $row['est_ci'];
            $est_edad = $row['est_edad'];
            $nro_referencia = $row['nro_referencia'];
            $cuenta_instagram = $row['cuenta_instagram'];
            $colegio_proc = $row['colegio_proc'];
            $ocupacion_padre = $row['ocupacion_padre'];
            $ing_mensual_padre = $row['ing_mensual_padre'];
            $ocupacion_madre = $row['ocupacion_madre'];
            $ing_mensual_madre = $row['ing_mensual_madre'];
        }
        else
        {
            header('location:'.SITEURL.'admin/index.php?page=estudiantes');
        }
    }
    else
    {
        header('location:'.SITEURL.'admin/index.php?page=estudiantes');
    }
?>
        <div class="main">
            <div class="content">
                <div class="report">
                    
                    <form method="post" action="" class="forms">
                        <h2>Actualizar Estudiante</h2>
                        <?php 
                            if(isset($_SESSION['validation']))
                            {
                                echo $_SESSION['validation'];
                                unset($_SESSION['validation']);
                            }
                            if(isset($_SESSION['update']))
                            {
                                echo $_SESSION['update'];
                                unset($_SESSION['update']);
                            }
                        ?>
                        <div class="form-row">
                            <label for="est_nombres"><strong>Nombres:</strong></label>
                            <div class="input-container">
                                <input type="text" id="est_nombres" name="est_nombres" value="<?php echo $est_nombres; ?>" maxlength="80" required="true" />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_apellidos"><strong>Apellidos:</strong></label>
                            <div class="input-container">
                                <input type="text" id="est_apellidos" name="est_apellidos" value="<?php echo $est_apellidos; ?>" maxlength="80" required="true" />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_email"><strong>Email:</strong></label>
                            <div class="input-container">
                                <input type="email" id="est_email" name="est_email" value="<?php echo $est_email; ?>" maxlength="80" required="true" />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_nombre_usuario"><strong>Nombre de Usuario:</strong></label>
                            <div class="input-container">
                                <input type="text" id="est_nombre_usuario" name="est_nombre_usuario" value="<?php echo $est_nombre_usuario; ?>" maxlength="50" required="true" />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_contrasena"><strong>Contraseña:</strong></label>
                            <div class="input-container">
                                <input type="text" id="est_contrasena" name="est_contrasena" value="<?php echo $est_contrasena; ?>" maxlength="50" required="true" />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="nro_contacto"><strong>Número de Contacto (celular):</strong></label>
                            <div class="input-container">
                                <input type="tel" id="nro_contacto" name="nro_contacto" value="<?php echo $nro_contacto; ?>" maxlength="15" required="true" />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label><strong>Género (opcional):</strong></label>
                            <div class="input-container radio-group">
                                <label><input <?php if($genero=='masculino'){echo "checked='checked'";} ?> type="radio" name="genero" value="masculino" /> Masculino</label>
                                <label><input <?php if($genero=='femenino'){echo "checked='checked'";} ?> type="radio" name="genero" value="femenino" /> Femenino</label>
                                <label><input <?php if($genero=='otro'){echo "checked='checked'";} ?> type="radio" name="genero" value="otro" /> Otro</label>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_ci"><strong>Carnet de Identidad (opcional):</strong></label>
                            <div class="input-container">
                                <input type="text" id="est_ci" name="est_ci" value="<?php echo $est_ci; ?>" maxlength="8" placeholder="Carnet de Identidad" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_edad"><strong>Edad (opcional):</strong></label>
                            <div class="input-container">
                                <input type="number" id="est_edad" name="est_edad" value="<?php echo $est_edad; ?>" min="1" max="120" placeholder="Edad" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="nro_referencia"><strong>Número de Referencia (opcional):</strong></label>
                            <div class="input-container">
                                <input type="tel" id="nro_referencia" name="nro_referencia" value="<?php echo $nro_referencia; ?>" placeholder="Celular de Referencia" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="cuenta_instagram"><strong>Cuenta de Instagram (opcional):</strong></label>
                            <div class="input-container">
                                <input type="text" id="cuenta_instagram" name="cuenta_instagram" value="<?php echo $cuenta_instagram; ?>" placeholder="Cuenta de Instagram" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="colegio_proc"><strong>Colegio de Procedencia (opcional):</strong></label>
                            <div class="input-container">
                                <input type="text" id="colegio_proc" name="colegio_proc" value="<?php echo $colegio_proc; ?>" placeholder="Colegio de Procedencia" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="ocupacion_padre"><strong>Ocupación del Padre (opcional):</strong></label>
                            <div class="input-container">
                                <input type="text" id="ocupacion_padre" name="ocupacion_padre" value="<?php echo $ocupacion_padre; ?>" placeholder="Ocupación del Padre" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="ing_mensual_padre"><strong>Ingreso Mensual del Padre (opcional):</strong></label>
                            <div class="input-container">
                                <input type="number" id="ing_mensual_padre" name="ing_mensual_padre" value="<?php echo $ing_mensual_padre; ?>" placeholder="Ingreso Mensual del Padre" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="ocupacion_madre"><strong>Ocupación de la Madre (opcional):</strong></label>
                            <div class="input-container">
                                <input type="text" id="ocupacion_madre" name="ocupacion_madre" value="<?php echo $ocupacion_madre; ?>" placeholder="Ocupación de la Madre" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="ing_mensual_madre"><strong>Ingreso Mensual de la Madre (opcional):</strong></label>
                            <div class="input-container">
                                <input type="number" id="ing_mensual_madre" name="ing_mensual_madre" value="<?php echo $ing_mensual_madre; ?>" placeholder="Ingreso Mensual de la Madre" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="prueba"><strong>Prueba:</strong></label>
                            <div class="input-container">
                                <select id="prueba" name="prueba" required="true">
                                    <?php 
                                        //Get Prueba de la base de datos
                                        $t_nombre="t_prueba";
                                        $query=$obj->select_data($t_nombre);
                                        $res=$obj->execute_query($conn,$query);
                                        $count_rows=$obj->num_rows($res);
                                        if($count_rows>0)
                                        {
                                            while($row=$obj->fetch_data($res))
                                            {
                                                $id_prueba=$row['id_prueba'];
                                                $prueba_nombre=$row['prueba_nombre'];
                                                ?>
                                                <option <?php if($prueba==$id_prueba){echo"selected='selected'";} ?> value="<?php echo $id_prueba; ?>"><?php echo $prueba_nombre; ?></option>
                                                <?php
                                            }
                                        }
                                        else
                                        {
                                            ?>
                                            <option value="0">No categorizado</option>
                                            <?php
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label><strong>Activo?:</strong></label>
                            <div class="input-container radio-group">
                                <label><input <?php if($activado=='si'){echo "checked='checked'";} ?> type="radio" name="activado" value="si" required="true" /> Sí</label>
                                <label><input <?php if($activado=='no'){echo "checked='checked'";} ?> type="radio" name="activado" value="no" required="true" /> No</label>
                            </div>
                        </div>
                        
                        <div class="form-row button-row">
                            <div class="button-container">
                                <input type="submit" name="submit" value="Actualizar Estudiante" class="btn-update" />
                                <a href="<?php echo SITEURL; ?>admin/index.php?page=estudiantes"><button type="button" class="btn-delete">Cancelar</button></a>
                            </div>
                        </div>
                    </form>
                    
                    <?php 
                        if(isset($_POST['submit']))
                        {
                            $campos_requeridos = [
                                'est_nombres', 'est_apellidos', 'est_email', 'est_nombre_usuario', 'est_contrasena',
                                'nro_contacto', 'prueba', 'activado'
                            ];

                            $campos_opcionales = [
                                'genero', 'est_ci', 'est_edad', 'nro_referencia', 'cuenta_instagram', 'colegio_proc', 
                                'ocupacion_padre', 'ing_mensual_padre', 'ocupacion_madre', 'ing_mensual_madre'
                            ];

                            $datos = [];
                            foreach ($campos_requeridos as $campo) {
                                $datos[$campo] = $obj->sanitize($conn, $_POST[$campo] ?? '');
                            }

                            foreach ($campos_opcionales as $campo) {
                                $valor = $obj->sanitize($conn, $_POST[$campo] ?? '');
                                if ($valor !== '') {
                                    $datos[$campo] = $valor;
                                }
                            }

                            $fecha_act = date('Y-m-d');
                            $datos['fecha_act'] = $fecha_act;
                            
                            // Validación
                            $campos_vacios = array_filter($campos_requeridos, fn($campo) => empty($datos[$campo]));
                            if (!empty($campos_vacios)) {
                                $_SESSION['validation'] = "<div class='error'>Los siguientes campos son obligatorios: " . implode(', ', $campos_vacios) . ".</div>";
                                header('location:'.SITEURL.'admin/index.php?page=actualizar_estudiante&id_estudiante='.$id_estudiante);
                                exit();
                            }

                            // Actualizar en la base de datos
                            $t_nombre = 't_estudiante';
                            $data = implode(', ', array_map(fn($k, $v) => "$k='$v'", array_keys($datos), $datos));
                            $where = "id_estudiante=$id_estudiante";
                            $query = $obj->update_data($t_nombre, $data, $where);
                            $res = $obj->execute_query($conn, $query);
                            
                            if($res === true) {
                                $_SESSION['update'] = "<div class='success'>Datos de estudiante exitosamente actualizados.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=estudiantes');
                            } else {
                                $_SESSION['update'] = "<div class='error'>Error al actualizar datos de estudiante.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=actualizar_estudiante&id_estudiante='.$id_estudiante);
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input[maxlength]');
            
            inputs.forEach(input => {
                const small = input.nextElementSibling;
                if (small && small.classList.contains('limite-caracteres')) {
                    input.addEventListener('input', function() {
                        const remaining = this.maxLength - this.value.length;
                        small.textContent = `Caracteres restantes: ${remaining}`;
                        small.style.display = 'block';
                        
                        if (remaining <= 10) {
                            small.classList.add('text-danger');
                        } else {
                            small.classList.remove('text-danger');
                        }
                    });
                }
            });
        });
        </script>
        <!--Body FIN-->