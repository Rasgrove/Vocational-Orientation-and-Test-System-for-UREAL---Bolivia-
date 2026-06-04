<?php 
    include('check.php');

    if(isset($_GET['confirm']) && $_GET['confirm'] == 'true' && isset($_SESSION['temp_estudiante'])) {
        $_SESSION['estudiante'] = $_SESSION['temp_estudiante'];
        $_SESSION['login'] = "<div class='success'>Login Exitoso.</div>";
        unset($_SESSION['login_confirm']);
        unset($_SESSION['temp_estudiante']);
        header('Location: ' . SITEURL . 'index.php?page=bienvenida');
        exit();
    }
?>
<!--Body Empieza-->
        <div class="main">
            <div class="content">
                <div class="welcome">
                    <?php 
                        if(isset($_SESSION['login']))
                        {
                            echo $_SESSION['login'];
                            unset($_SESSION['login']);
                        }
                        if(isset($_SESSION['error_message']))
                        {
                            echo "<div class='error'>" . $_SESSION['error_message'] . "</div>";
                            unset($_SESSION['error_message']);
                        }
                    ?>
                    <div class="welcome-header">
                        <h1>Bienvenido, <span class="heavy"><?php echo $_SESSION['estudiante']; ?></span></h1>
                        <p class="welcome-intro">Te encuentras en el portal de pruebas de la Universidad Real. Aquí podrás acceder a las siguientes evaluaciones:</p>
                        <ul class="welcome-list">
                            <li><strong>Test de Orientación Vocacional (TOV):</strong> Te ayudará a descubrir tu vocación y las carreras que mejor se adaptan a tu perfil. Basado en el modelo RIASEC de Jhon Holland, este sistema experto te ayudará si no sabes qué estudiar.</li>
                            <li><strong>Prueba de Aptitud y Destrezas (PAD):</strong> Gana una beca ahora mismo en cualquiera de nuestras carreras que tú elijas. Esta prueba evaluará tus habilidades académicas y podrás ganarte una beca al instante a partir de tu desempeño.</li>
                        </ul>
                        <p class="welcome-instruction">Por favor, lee cuidadosamente la información de cada prueba antes de comenzar para evitar malentendidos y problemas.</p>
                        <p class="welcome-instruction">TEN CUIDADO! UNA VEZ QUE CIERRES SESIÓN NO PODRÁS VOLVER A INICIAR SESIÓN CON TU CUENTA A MENOS QUE CUENTES CON EL PERMISO DEL ADMINISTRADOR DEL SISTEMA.</p>
                    </div>

                    <div class="test-section pov-section">
                        <h2>Test de Orientación Vocacional (TOV)</h2>
                        <div class="test-content">
                            <p>El Test de Orientación Vocacional es una herramienta diseñada para ayudarte a descubrir tu camino profesional. Basado en el reconocido modelo de John Holland, este sistema experto analiza tus intereses, habilidades y rasgos de personalidad para sugerir carreras que se alineen con tu perfil único.</p>
                            <h3>Características del test:</h3>
                            <ul>
                                <li>Precisión estimada del 80%</li>
                                <li>Explora seis dimensiones clave de la personalidad laboral</li>
                                
                                <li>Identifica carreras que mejor se adapten a tus pasiones y fortalezas</li>
                                <li>Puedes imprimir tus resultados o guardarlos en un PDF</li>
                            </ul>
                           
                            <div class="test-button">
                                <a href="<?php echo SITEURL; ?>index.php?page=pov" class="btn-go">Realizar el Test de Orientación Vocacional</a>
                            </div>

                        </div>
                    </div>

                    <!-- Sección de Prueba de Aptitud y Destrezas -->
                    <div class="test-section pad-section">
                        <h2>Prueba de Aptitud y Destrezas (PAD)</h2>
                        <div class="test-content">
                            <p>La Prueba de Aptitud y Destrezas es una evaluación diseñada para medir tus habilidades y capacidades en diferentes áreas. Esta prueba te ayudará a identificar tus fortalezas y áreas de mejora, proporcionando información valiosa para tu desarrollo académico y profesional.</p>
                            <h3>PRESTA ATENCIÓN A LAS REGLAS ANTES DE COMENZAR:</h3>
                            <ul>
                                <li>Este sistema almacena respuestas en tiempo real y <span class="highlight">no podrás volver a la pregunta anterior</span> una vez respondida y enviada.</li>
                                <li>Ya iniciaste sesión; <span class="highlight">NO PODRÁS VOLVER A INICIAR SESIÓN</span> a menos que cuentes con el permiso del administrador del sistema.</li>
                                <li>Después de hacer clic en "Comenzar con la Prueba (PAD)", el cronómetro comenzará a contar y <span class="highlight">no podrá pausarse ni detenerse</span>.</li>
                                <li>Si se te agota el tiempo, <span class="highlight">no podrás responder más preguntas</span> y tu resultado se calculará en base a lo que ya hayas respondido.</li>
                                <li>Las preguntas de la Prueba de Aptitud y Destrezas están divididas en 2 partes; el tiempo del cronómetro es el restante para dar ambas.</li>
                                <li>El porcentaje de beca que conseguiste se ajustará en base a tus resultados obtenidos.</li>
                                <li>Siéntete libre de utilizar un lápiz y papel para resolver las preguntas mas fácilmente.</li>
                            </ul>
                            <form id="carrera-form" method="post" action="<?php echo SITEURL; ?>index.php?page=pregunta" class="mt-4">
                                <div class="form-group">
                                    <label for="carrera">Selecciona la carrera para la que deseas aplicar:</label>
                                    <select class="form-control" id="carrera" name="carrera" required>
                                        <option value="">Seleccione una carrera</option>
                                        <?php 
                                            // Obtener las carreras disponibles
                                            $query_carreras = "SELECT id_carrera, nombre_carrera FROM t_carrera WHERE activado = 'si' ORDER BY nombre_carrera";
                                            $res_carreras = $obj->execute_query($conn, $query_carreras);
                                        ?>
                                        <?php while($row_carrera = $obj->fetch_data($res_carreras)): ?>
                                            <option value="<?php echo $row_carrera['id_carrera']; ?>">
                                                <?php echo $row_carrera['nombre_carrera']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="test-button">
                                    <button type="submit" class="btn-go">Comenzar con la Prueba (PAD)</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="logout-section">
                        <a href="<?php echo SITEURL; ?>index.php?page=logout" onclick="return confirmarCierreSesion()">
                            <button type="button" class="btn-exit">&nbsp; Cerrar Sesión &nbsp;</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!--Body Termina-->

<script>
function confirmarCierreSesion() {
    return confirm("¿Estás seguro de que quieres cerrar la sesión? Recuerda que una vez que cierres sesión, no podrás volver a iniciar sesión con tu cuenta a menos que cuentes con el permiso del administrador del sistema.");
}

document.getElementById('carrera-form').addEventListener('submit', function(e) {
    if (!document.getElementById('carrera').value) {
        e.preventDefault();
        alert('Por favor, selecciona una carrera antes de comenzar la PAD.');
    }
});
</script>