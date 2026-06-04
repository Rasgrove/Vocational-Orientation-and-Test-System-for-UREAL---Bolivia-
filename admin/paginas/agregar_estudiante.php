<!--Body INICIO-->
        <div class="main">
            <div class="content">
                <div class="report">
                    
                    <form method="post" action="" class="forms">
                        <h2>Añadir estudiante</h2>
                        <?php 
                            if(isset($_SESSION['validation']))
                            {
                                echo $_SESSION['validation'];
                                unset($_SESSION['validation']);
                            }
                            if(isset($_SESSION['add']))
                            {
                                echo $_SESSION['add'];
                                unset($_SESSION['add']);
                            }
                        ?>
                        <div class="form-row">
                            <label for="est_nombres"><strong>Nombres:</strong></label> 
                            <div class="input-container">
                                <input type="text" id="est_nombres" name="est_nombres" placeholder="Nombres" maxlength="80" required />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_apellidos"><strong>Apellidos:</strong></label>
                            <div class="input-container">
                                <input type="text" id="est_apellidos" name="est_apellidos" placeholder="Apellidos" maxlength="80" required />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_email"><strong>Email:</strong></label>
                            <div class="input-container">
                                <input type="email" id="est_email" name="est_email" placeholder="Dirección de Email" maxlength="80" required />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_nombre_usuario"><strong>Nombre de Usuario:</strong></label>
                            <div class="input-container">
                                <input type="text" id="est_nombre_usuario" name="est_nombre_usuario" placeholder="Nombre de Usuario" maxlength="50" required />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_contrasena"><strong>Contraseña:</strong></label>
                            <div class="input-container">
                                <input type="password" id="est_contrasena" name="est_contrasena" placeholder="Contraseña" maxlength="50" required />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="nro_contacto"><strong>Celular:</strong></label>
                            <div class="input-container">
                                <input type="tel" id="nro_contacto" name="nro_contacto" placeholder="Número de Contacto" maxlength="15" required />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label><strong>Género (opcional):</strong></label>
                            <div class="input-container radio-group">
                                <label><input type="radio" name="genero" value="masculino" /> Masculino</label>
                                <label><input type="radio" name="genero" value="femenino" /> Femenino</label>
                                <label><input type="radio" name="genero" value="otro" /> Otro</label>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_ci"><strong>Carnet de Identidad (opcional):</strong></label>
                            <div class="input-container">
                                <input type="text" id="est_ci" name="est_ci" placeholder="Carnet de Identidad" maxlength="8" />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="est_edad"><strong>Edad (opcional):</strong></label>
                            <div class="input-container">
                                <input type="number" id="est_edad" name="est_edad" placeholder="Edad" min="1" max="120" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="nro_referencia"><strong>Celular de Referencia (opcional):</strong></label>
                            <div class="input-container">
                                <input type="tel" id="nro_referencia" name="nro_referencia" placeholder="Celular de Referencia (opcional)" maxlength="15" />
                                <small class="limite-caracteres text-danger" style="display: none;"></small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="cuenta_instagram"><strong>Cuenta de Instagram (opcional):</strong></label>
                            <div class="input-container">
                                <input type="text" id="cuenta_instagram" name="cuenta_instagram" placeholder="Cuenta de Instagram (opcional)" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="colegio_proc"><strong>Colegio de Procedencia (opcional):</strong></label>
                            <div class="input-container">
                                <input type="text" id="colegio_proc" name="colegio_proc" placeholder="Colegio de Procedencia" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="ocupacion_padre"><strong>Ocupación (Padre) (opcional):</strong></label>
                            <div class="input-container">
                                <input type="text" id="ocupacion_padre" name="ocupacion_padre" placeholder="Ocupación del Padre" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="ing_mensual_padre"><strong>Ingreso Mensual (Padre) (opcional):</strong></label>
                            <div class="input-container">
                                <input type="number" id="ing_mensual_padre" name="ing_mensual_padre" placeholder="Ingreso Mensual del Padre" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="ocupacion_madre"><strong>Ocupación (Madre) (opcional):</strong></label>
                            <div class="input-container">
                                <input type="text" id="ocupacion_madre" name="ocupacion_madre" placeholder="Ocupación de la Madre" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="ing_mensual_madre"><strong>Ingreso Mensual (Madre) (opcional):</strong></label>
                            <div class="input-container">
                                <input type="number" id="ing_mensual_madre" name="ing_mensual_madre" placeholder="Ingreso Mensual de la Madre" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="prueba"><strong>Prueba:</strong></label>
                            <div class="input-container">
                                <select id="prueba" name="prueba" required>
                                    <?php 
                                        //Get prueba de BdD
                                        $t_nombre="t_prueba";
                                        $where="activado='si'";
                                        $query=$obj->select_data($t_nombre,$where);
                                        $res=$obj->execute_query($conn,$query);
                                        $count_rows=$obj->num_rows($res);
                                        if($count_rows>0)
                                        {
                                            while($row=$obj->fetch_data($res))
                                            {
                                                $id_prueba=$row['id_prueba'];
                                                $prueba_nombre=$row['prueba_nombre'];
                                                ?>
                                                <option value="<?php echo $id_prueba; ?>"><?php echo $prueba_nombre; ?></option>
                                                <?php
                                            }
                                        }
                                        else
                                        {
                                            echo("<option value='none'>Ninguno</option>");
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label><strong>Activo:</strong></label>
                            <div class="input-container radio-group">
                                <label><input type="radio" name="activado" value="si" required /> Sí</label>
                                <label><input type="radio" name="activado" value="no" required /> No</label>
                            </div>
                        </div>
                        
                        <div class="form-row button-row">
                            <div class="button-container">
                                <input type="submit" name="submit" value="Añadir Estudiante" class="btn-add" />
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

                            $datos['fecha'] = date('Y-m-d');

                            // Validación backend
                            $campos_vacios = array_filter($campos_requeridos, fn($campo) => empty($datos[$campo]));

                            if (!empty($campos_vacios)) {
                                $_SESSION['validation'] = "<div class='error'>Los siguientes campos son obligatorios: " . implode(', ', $campos_vacios) . ".</div>";
                                header('location:'.SITEURL.'admin/index.php?page=agregar_estudiante');
                            } else {
                                // Insertar en la base de datos
                                $tbl_name = 't_estudiante';
                                $data = implode(', ', array_map(fn($k, $v) => "$k='$v'", array_keys($datos), $datos));
                                
                                $query = $obj->insert_data($tbl_name, $data);
                                $res = $obj->execute_query($conn, $query);
                                
                                if($res === true) {
                                    $_SESSION['add'] = "<div class='success'>Nuevo estudiante añadido exitosamente.</div>";
                                    header('location:'.SITEURL.'admin/index.php?page=estudiantes');
                                } else {
                                    $_SESSION['add'] = "<div class='error'>No se pudo agregar un nuevo estudiante. Inténtalo nuevamente.</div>";
                                    header('location:'.SITEURL.'admin/index.php?page=agregar_estudiante');
                                }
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