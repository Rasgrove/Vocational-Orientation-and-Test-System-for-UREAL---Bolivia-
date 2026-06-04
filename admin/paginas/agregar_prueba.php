<!--Body INICIO-->
        <div class="main">
            <div class="content">
                <div class="report">
                    
                    <form method="post" action="" class="forms" id="formAgregarPrueba">
                        <h2>Añadir Prueba</h2>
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

                            // Obtener semestres disponibles
                            $query_semestres = "SELECT id_semestre, nombre, fecha_inicio, fecha_fin FROM t_semestres ORDER BY fecha_inicio DESC";
                            $res_semestres = $obj->execute_query($conn, $query_semestres);
                            $semestres_disponibles = $obj->num_rows($res_semestres);
                        ?>

                        <?php if ($semestres_disponibles > 0): ?>
                            <div class="form-row">
                                <label for="prueba_nombre"><strong>Título de Prueba:</strong></label>
                                <div class="input-container">
                                    <input type="text" id="prueba_nombre" name="prueba_nombre" placeholder="Título de Prueba" required="true" />
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <label for="duracion"><strong>Minutos de Duración:</strong></label>
                                <div class="input-container">
                                    <input type="number" id="duracion" name="duracion" placeholder="Tiempo de Duración en Minutos" required="true" min="1" />
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <label for="preguntasxset"><strong>Total de preguntas:</strong></label>
                                <div class="input-container">
                                    <input type="number" id="preguntasxset" name="preguntasxset" placeholder="Total de Preguntas" required="true" min="1" max="100" />
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <label for="total_verbal_qns"><strong>Preguntas (VERBAL):</strong></label>
                                <div class="input-container">
                                    <input type="number" id="total_verbal_qns" name="total_verbal_qns" placeholder="Número total de preguntas de la PARTE VERBAL" required="true" min="1" />
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <label for="total_logica_qns"><strong>Preguntas (LÓGICA):</strong></label>
                                <div class="input-container">
                                    <input type="number" id="total_logica_qns" name="total_logica_qns" placeholder="Número total de preguntas de la PARTE LÓGICA" required="true" min="1" />
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <label for="id_semestre"><strong>Semestre:</strong></label>
                                <div class="input-container">
                                    <select id="id_semestre" name="id_semestre" required="true">
                                        <option value="">Seleccione un semestre</option>
                                        <?php
                                        $query_semestres = "SELECT id_semestre, nombre, fecha_inicio, fecha_fin FROM t_semestres ORDER BY fecha_inicio DESC";
                                        $res_semestres = $obj->execute_query($conn, $query_semestres);
                                        while ($row_semestre = $obj->fetch_data($res_semestres)):
                                            $fecha_actual = new DateTime();
                                            $fecha_fin_semestre = new DateTime($row_semestre['fecha_fin']);
                                            $estado_semestre = ($fecha_actual > $fecha_fin_semestre) ? ' (Pasado)' : ' (Actual/Futuro)';
                                        ?>
                                            <option value="<?php echo $row_semestre['id_semestre']; ?>">
                                                <?php echo htmlspecialchars($row_semestre['nombre'] . $estado_semestre); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <label><strong>Activa?:</strong></label>
                                <div class="input-container radio-group">
                                    <label><input type="radio" name="activado" value="si" /> Sí</label>
                                    <label><input type="radio" name="activado" value="no" /> No</label>
                                </div>
                            </div>
                            
                            <div id="mensajes-validacion" class="alert alert-warning" style="display: none;"></div>
                            
                            <div class="form-row button-row">
                                <div class="button-container">
                                    <input type="submit" name="submit" value="Agregar Prueba" class="btn-add" />
                                    <a href="<?php echo SITEURL; ?>admin/index.php?page=pruebas"><button type="button" class="btn-delete">Cancelar</button></a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                No hay semestres disponibles para añadir una prueba. Por favor, cree primero un semestre que cubra las fechas del año deseado.
                            </div>
                            <div class="form-row button-row">
                                <div class="button-container">
                                    <a href="<?php echo SITEURL; ?>admin/index.php?page=semestres"><button type="button" class="btn-add">Ir a Gestión de Semestres</button></a>
                                    <a href="<?php echo SITEURL; ?>admin/index.php?page=pruebas"><button type="button" class="btn-delete">Volver</button></a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </form>
                    
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const form = document.getElementById('formAgregarPrueba');
                        const mensajesValidacion = document.getElementById('mensajes-validacion');
                        let primerIntento = true;
                        let hayDesbalance = false;
                        
                        form.addEventListener('submit', function(event) {
                            const totalPreguntas = parseInt(document.getElementById('preguntasxset').value);
                            const preguntasVerbales = parseInt(document.getElementById('total_verbal_qns').value);
                            const preguntasLogicas = parseInt(document.getElementById('total_logica_qns').value);
                            
                            let mensajes = [];
                            hayDesbalance = false;
                            
                            if (preguntasVerbales + preguntasLogicas !== totalPreguntas) {
                                mensajes.push("La suma de preguntas verbales y lógicas debe ser igual al total de preguntas.");
                                event.preventDefault();
                            }
                            
                            if (totalPreguntas > 100) {
                                mensajes.push("El total de preguntas no debe ser más de 100.");
                                event.preventDefault();
                            }
                            
                            if (totalPreguntas > 50) {
                                mensajes.push("Advertencia: El número de preguntas puede ser demasiado alto.");
                            }
                            
                            const proporcionVerbal = preguntasVerbales / totalPreguntas;
                            const proporcionLogica = preguntasLogicas / totalPreguntas;
                            
                            if (proporcionVerbal < 0.3 || proporcionVerbal > 0.7 || proporcionLogica < 0.3 || proporcionLogica > 0.7) {
                                hayDesbalance = true;
                                if (primerIntento) {
                                    mensajes.push("Advertencia: La proporción entre preguntas verbales y lógicas parece desequilibrada.");
                                    event.preventDefault();
                                }
                            }
                            
                            if (mensajes.length > 0) {
                                mensajesValidacion.innerHTML = mensajes.join('<br>');
                                mensajesValidacion.style.display = 'block';
                                event.preventDefault();
                            } else {
                                mensajesValidacion.style.display = 'none';
                            }
                            
                            if (!event.defaultPrevented) {
                                let mensaje = "¿Está seguro de que desea crear esta prueba?";
                                if (hayDesbalance) {
                                    mensaje += "\n\nADVERTENCIA: La proporción entre preguntas verbales y lógicas parece desequilibrada. ¿Desea continuar de todos modos?";
                                }
                                if (!confirm(mensaje)) {
                                    event.preventDefault();
                                }
                            }
                            
                            primerIntento = false;
                        });
                    });
                    </script>
                    
                    <?php 
                        if(isset($_POST['submit']))
                        {
                            //echo "Clicked";
                            //Get Values from the form
                            $prueba_nombre = $obj->sanitize($conn, $_POST['prueba_nombre']);
                            $duracion = $obj->sanitize($conn, $_POST['duracion']);
                            $preguntasxset = $obj->sanitize($conn, $_POST['preguntasxset']);
                            $total_verbal = $obj->sanitize($conn, $_POST['total_verbal_qns']);
                            $total_logica = $obj->sanitize($conn, $_POST['total_logica_qns']);
                            $id_semestre = $obj->sanitize($conn, $_POST['id_semestre']);
                            $activado = isset($_POST['activado']) ? $obj->sanitize($conn, $_POST['activado']) : "no";
                            $fecha = date('Y-m-d');
                            $fecha_act = date('Y-m-d');

                            //Validación Normal PHP
                            if(($prueba_nombre=="") || ($duracion=="") || ($preguntasxset=="") || ($id_semestre==""))
                            {
                                $_SESSION['validation'] = "<div class='error'>Todos los campos son obligatorios.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=agregar_prueba');
                                exit();
                            }

                            // Validaciones adicionales en el lado del servidor
                            if ($total_verbal + $total_logica != $preguntasxset) {
                                $_SESSION['validation'] = "<div class='error'>La suma de preguntas verbales y lógicas debe ser igual al total de preguntas.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=agregar_prueba');
                                exit();
                            }

                            if ($preguntasxset > 100) {
                                $_SESSION['validation'] = "<div class='error'>El total de preguntas no debe ser más de 100.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=agregar_prueba');
                                exit();
                            }

                            // Verificar si ya existe una prueba activa
                            if ($activado == 'si') {
                                $query_prueba_activa = "SELECT id_prueba FROM t_prueba WHERE activado = 'si'";
                                $res_prueba_activa = $obj->execute_query($conn, $query_prueba_activa);
                                if ($obj->num_rows($res_prueba_activa) > 0) {
                                    $_SESSION['validation'] = "<div class='error'>Ya existe una prueba activa. Desactive la prueba actual antes de activar una nueva.</div>";
                                    header('location:'.SITEURL.'admin/index.php?page=agregar_prueba');
                                    exit();
                                }
                            }

                            //Insertar a la base de datos
                            $t_nombre = 't_prueba';
                            $data = "prueba_nombre='$prueba_nombre',
                                    duracion='$duracion',
                                    preguntasxset='$preguntasxset',
                                    total_verbal='$total_verbal',
                                    total_logica='$total_logica',
                                    id_semestre='$id_semestre',
                                    activado='$activado',
                                    fecha='$fecha',
                                    fecha_act='$fecha_act'";

                            //Query para ingresar data
                            $query = $obj->insert_data($t_nombre, $data);
                            $res = $obj->execute_query($conn, $query);
                            if($res === true)
                            {
                                //Mensaje de éxito
                                $_SESSION['add'] = "<div class='success'>Nueva prueba exitosamente añadida.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=pruebas');
                            }
                            else
                            {
                                //Mensaje de error
                                $_SESSION['add'] = "<div class='error'>No se pudo agregar una nueva prueba. Inténtalo nuevamente.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=agregar_prueba');
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
        <!--Body FIN-->