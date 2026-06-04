<!--Body INICIA-->
        <div class="main">
            <div class="content">
                <div class="report">
                    
                    <?php 
                        // Función para obtener el texto de la respuesta
                        function obtenerTextoRespuesta($numero, $row) {
                            return $numero == 0 ? "Ninguna" : $row["respuesta_$numero"];
                        }

                        // Añade esta función al principio del archivo o en un lugar apropiado
                        function limpiar_texto($texto) {
                            // Decodificamos las entidades HTML
                            $texto = html_entity_decode($texto, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                            
                            // Eliminamos todas las etiquetas HTML excepto <br> y <p>
                            $texto = strip_tags($texto, '<br><p>');
                            
                            // Convertimos los saltos de línea en <br>
                            $texto = nl2br($texto);
                            
                            // Eliminamos los espacios extra y saltos de línea
                            $texto = preg_replace('/\s+/', ' ', trim($texto));
                            
                            return $texto;
                            
                        }



                        

                        
                        if(isset($_GET['id_estudiante']) && isset($_GET['fecha']))
                        {
                            $id_estudiante = $_GET['id_estudiante'];
                            $fecha = $_GET['fecha'];
                            $nombre_completo = $obj->get_est_nombres('t_estudiante', $id_estudiante, $conn);
                            echo "<h2>Resultado de " . htmlspecialchars($nombre_completo) . "</h2>";
                            echo "<h3>Fecha del examen: " . htmlspecialchars($fecha) . "</h3>";

                            // Obtener la fecha del último intento de prueba para este estudiante
                            $stmt = $conn->prepare("SELECT MAX(fecha) as ultima_fecha FROM t_resultado WHERE id_estudiante = ? AND estado = 0");
                            $stmt->bind_param("i", $id_estudiante);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $row_ultimo_intento = $result->fetch_assoc();
                            $ultima_fecha = $row_ultimo_intento['ultima_fecha'];

                            // Verificar si la columna tiempo_agotado existe
                            $stmt = $conn->prepare("SHOW COLUMNS FROM t_resultado_resumen LIKE 'tiempo_agotado'");
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $tiempo_agotado_exists = $result->num_rows > 0;

                            if ($tiempo_agotado_exists) {
                                $stmt = $conn->prepare("SELECT tiempo_agotado FROM t_resultado_resumen WHERE id_estudiante = ? AND fecha = ? AND estado = 0");
                                $stmt->bind_param("is", $id_estudiante, $ultima_fecha);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                $row_tiempo = $result->fetch_assoc();
                                $tiempo_agotado = $row_tiempo['tiempo_agotado'] ?? false;
                            } else {
                                $tiempo_agotado = false;
                            }

                            if ($tiempo_agotado) {
                                echo "<div class='alert alert-warning'>El tiempo se agotó durante esta prueba.</div>";
                            }

                            // Obtener todas las preguntas de la prueba
                            $stmt = $conn->prepare("SELECT p.id_pregunta, p.pregunta, p.marcas
                                                    FROM t_pregunta p
                                                    JOIN t_prueba pr ON p.prueba = pr.id_prueba AND pr.estado = 0
                                                    JOIN t_estudiante e ON e.prueba = pr.id_prueba AND e.estado = 0
                                                    WHERE e.id_estudiante = ? AND p.estado = 0
                                                    ORDER BY p.id_pregunta ASC");
                            $stmt->bind_param("i", $id_estudiante);
                            $stmt->execute();
                            $todas_preguntas = $stmt->get_result();

                            // Obtener los resultados del último intento de prueba
                            $stmt = $conn->prepare("SELECT r.*, p.pregunta, p.respuesta_1, p.respuesta_2, p.respuesta_3, p.respuesta_4, p.respuesta_5, p.explicacion, p.marcas
                                                    FROM t_resultado r
                                                    JOIN t_pregunta p ON r.id_pregunta = p.id_pregunta AND p.estado = 0
                                                    WHERE r.id_estudiante = ? AND r.fecha = ? AND r.estado = 0
                                                    ORDER BY r.id_resultado ASC");
                            $stmt->bind_param("is", $id_estudiante, $ultima_fecha);
                            $stmt->execute();
                            $res = $stmt->get_result();

                            $preguntas_respondidas = [];
                            $sn = 1;
                            while($row = $res->fetch_assoc())
                            {
                                $preguntas_respondidas[] = $row['id_pregunta'];
                                $pregunta = limpiar_texto($row['pregunta']);
                                $respuesta_usuario = $row['respuesta_usuario'];
                                $respuesta_correcta = $row['respuesta_correcta'];
                                $explicacion = limpiar_texto($row['explicacion']);
                                $marcas = $row['marcas'];

                                $respuestaUsuario = obtenerTextoRespuesta($respuesta_usuario, $row);
                                $respuestaCorrecta = obtenerTextoRespuesta($respuesta_correcta, $row);

                                ?>
                                <label style="font-weight: bold;"><?php echo $sn++.'. '.$pregunta; ?> (<?php echo $marcas; ?> puntos)</label><br />
                                <label>Respuesta del Usuario: </label>
                                <label style="color: <?php echo ($respuestaUsuario == $respuestaCorrecta) ? 'green' : 'red'; ?>">
                                    <?php echo $respuestaUsuario; ?>
                                </label><br />
                                <label>Respuesta Correcta: </label>
                                <label style="color: green;"><?php echo $respuestaCorrecta; ?></label><br />
                                
                                <?php 
                                if($explicacion != "") {
                                    echo "<div class='success'>".$explicacion."</div>";
                                }
                                ?>
                                <hr />
                                <?php
                                
                            }

                            // Función auxiliar para mostrar preguntas no respondidas
                            function mostrarPreguntaNoRespondida($row) {
                                $respuestaCorrecta = "No disponible";
                                for ($i = 1; $i <= 5; $i++) {
                                    if (!empty($row["respuesta_$i"])) {
                                        $respuestaCorrecta = $row["respuesta_$i"];
                                        break;
                                    }
                                }
                                ?>
                                <label style="font-weight: bold;"><?php echo $row['pregunta'] . ' ' . $row['categoria']; ?> (<?php echo $row['marcas']; ?> puntos)</label><br />
                                <label>Respuesta del Usuario: No respondida</label><br />
                                <label>Respuesta Correcta: <?php echo $respuestaCorrecta; ?></label><br />
                                <hr />
                                <?php
                            }

                            // Mostrar preguntas no respondidas
                            echo "<h3>Preguntas no respondidas:</h3>";

                            // Obtener configuración de la prueba
                            $stmt = $conn->prepare("SELECT preguntasxset, total_verbal, total_logica 
                                                  FROM t_prueba 
                                                  WHERE id_prueba = (SELECT prueba FROM t_estudiante WHERE id_estudiante = ? AND estado = 0)");
                            $stmt->bind_param("i", $id_estudiante);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $prueba_config = $result->fetch_assoc();
                            
                            // Contar preguntas respondidas por categoría
                            $verbales_respondidas = 0;
                            $logicas_respondidas = 0;
                            $preguntas_respondidas_ordenadas = [];

                            // Obtener todas las preguntas respondidas en orden
                            $stmt = $conn->prepare("SELECT r.*, p.categoria, p.pregunta, p.marcas 
                                                  FROM t_resultado r
                                                  JOIN t_pregunta p ON r.id_pregunta = p.id_pregunta
                                                  WHERE r.id_estudiante = ? AND r.fecha = ? AND r.estado = 0
                                                  ORDER BY r.id_resultado ASC");
                            $stmt->bind_param("is", $id_estudiante, $fecha);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            while ($row = $result->fetch_assoc()) {
                                $preguntas_respondidas_ordenadas[] = $row;
                                if ($row['categoria'] == 'Verbal') {
                                    $verbales_respondidas++;
                                } else {
                                    $logicas_respondidas++;
                                }
                            }

                            // Obtener preguntas no respondidas manteniendo el orden
                            $verbales_faltantes = $prueba_config['total_verbal'] - $verbales_respondidas;
                            $logicas_faltantes = $prueba_config['total_logica'] - $logicas_respondidas;

                            // Si faltan verbales, obtenerlas primero
                            if ($verbales_faltantes > 0) {
                                $stmt = $conn->prepare("SELECT p.* 
                                                      FROM t_pregunta p
                                                      WHERE p.prueba = (SELECT prueba FROM t_estudiante WHERE id_estudiante = ? AND estado = 0)
                                                      AND p.categoria = 'Verbal'
                                                      AND p.activado = 'si'
                                                      AND p.estado = 0
                                                      AND p.id_pregunta NOT IN (SELECT id_pregunta FROM t_resultado WHERE id_estudiante = ? AND fecha = ? AND estado = 0)
                                                      ORDER BY RAND()
                                                      LIMIT ?");
                                $stmt->bind_param("iisi", $id_estudiante, $id_estudiante, $fecha, $verbales_faltantes);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                while ($row = $result->fetch_assoc()) {
                                    mostrarPreguntaNoRespondida($row);
                                }
                            }

                            // Luego obtener las lógicas faltantes
                            if ($logicas_faltantes > 0) {
                                $stmt = $conn->prepare("SELECT p.* 
                                                      FROM t_pregunta p
                                                      WHERE p.prueba = (SELECT prueba FROM t_estudiante WHERE id_estudiante = ? AND estado = 0)
                                                      AND p.categoria = 'Lógica'
                                                      AND p.activado = 'si'
                                                      AND p.estado = 0
                                                      AND p.id_pregunta NOT IN (SELECT id_pregunta FROM t_resultado WHERE id_estudiante = ? AND fecha = ? AND estado = 0)
                                                      ORDER BY RAND()
                                                      LIMIT ?");
                                $stmt->bind_param("iisi", $id_estudiante, $id_estudiante, $fecha, $logicas_faltantes);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                while ($row = $result->fetch_assoc()) {
                                    mostrarPreguntaNoRespondida($row);
                                }
                            }
                        }
                        else
                        {
                            header('location:'.SITEURL.'admin/index.php?page=dashboard');
                        }
                    ?>
                        <a href="<?php echo SITEURL; ?>admin/index.php?page=resultados">
                            <button type="button" class="btn-add">Volver</button>
                        </a>
                    
                    <div style="text-align: right; margin-bottom: 20px;">
                        <button id="exportButton" class="btn-export">Exportar Resultado</button>
                    </div>

                    


                    <script>
                        
                    document.addEventListener('DOMContentLoaded', function() {
                        var exportButton = document.getElementById('exportButton');
                        if (exportButton) {
                            exportButton.addEventListener('click', function() {
                                var studentName = "<?php echo htmlspecialchars($nombre_completo); ?>";
                                var examDate = "<?php echo htmlspecialchars($fecha); ?>";
                                var data = [
                                    ['Resultado de ' + studentName],
                                    ['Fecha del examen: ' + examDate],
                                    [''],
                                    ['Pregunta', 'Respuesta del Usuario', 'Respuesta Correcta', 'Puntos']
                                ];

                                var questions = document.querySelectorAll('.report > label');
                                for (var i = 0; i < questions.length; i += 5) {
                                    var questionText = questions[i].textContent.split('.')[1] ? questions[i].textContent.split('.')[1].trim() : 'N/A';
                                    var userAnswer = questions[i + 1].nextElementSibling ? questions[i + 1].nextElementSibling.textContent.trim() : 'N/A';
                                    var correctAnswer = questions[i + 3].nextElementSibling ? questions[i + 3].nextElementSibling.textContent.trim() : 'N/A';
                                    var points = questions[i].textContent.match(/\((\d+) puntos\)/) ? questions[i].textContent.match(/\((\d+) puntos\)/)[1] : 'N/A';
                                    data.push([questionText, userAnswer, correctAnswer, points]);
                                }

                                if (data.length <= 4) {
                                    alert('No hay datos suficientes para exportar.');
                                    return;
                                }

                                fetch('<?php echo SITEURL; ?>admin/paginas/exportar_resultado.php', {
                                    method: 'POST',
                                    headers: {'Content-Type': 'application/json'},
                                    body: JSON.stringify(data)
                                })
                                .then(response => {
                                    if (!response.ok) {
                                        return response.json().then(err => { throw new Error(err.error) });
                                    }
                                    return response.blob();
                                })
                                .then(blob => {
                                    var url = window.URL.createObjectURL(blob);
                                    var a = document.createElement('a');
                                    a.href = url;
                                    a.download = 'resultado_' + studentName.replace(/\s+/g, '_') + '_' + examDate.replace(/\//g, '-') + '.xlsx';
                                    document.body.appendChild(a);
                                    a.click();
                                    window.URL.revokeObjectURL(url);
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    alert('Error al exportar: ' + error.message);
                                });
                            });
                        } else {
                            console.error('El botón de exportación no se encontró en la página.');
                        }
                    });
                    </script>
                    
                </div>
            </div>
        </div>
        <!--Body FIN-->