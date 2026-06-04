<?php 
include('check.php');

// Asegúrate de que la sesión esté iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Obtener el nombre de usuario de la sesión
$est_nombre_usuario = isset($_SESSION['estudiante']) ? $_SESSION['estudiante'] : 'Estudiante';

// Obtener el id_estudiante de la sesión o de la base de datos
if (isset($_SESSION['estudiante'])) {
    $query = "SELECT id_estudiante FROM t_estudiante WHERE est_nombre_usuario = '{$_SESSION['estudiante']}' AND estado = 0";
    $result = $obj->execute_query($conn, $query);
    if ($result && $obj->num_rows($result) > 0) {
        $row = $obj->fetch_data($result);
        $id_estudiante = $row['id_estudiante'];
    } else {
        // Manejar el error si no se encuentra el estudiante
        die("Error: No se pudo encontrar el estudiante en la base de datos.");
    }
} else {
    // Manejar el error si no hay sesión de estudiante
    die("Error: No hay sesión de estudiante activa.");
}

// Función auxiliar para obtener un valor de sesión con un valor predeterminado
function obtenerValorSesion($clave, $valorPredeterminado) {
    return isset($_SESSION[$clave]) ? $_SESSION[$clave] : $valorPredeterminado;
}
//Obftener semestre actual
function obtenerSemestreActual($conn, $obj) {
    $fecha_actual = date('Y-m-d');
    $query = "SELECT id_semestre FROM t_semestres WHERE fecha_inicio <= '$fecha_actual' AND fecha_fin >= '$fecha_actual' AND estado = 0 LIMIT 1";
    $result = $obj->execute_query($conn, $query);
    if ($obj->num_rows($result) > 0) {
        $row = $obj->fetch_data($result);
        return $row['id_semestre'];
    }
    return 0; // Retorna 0 si no se encuentra un semestre activo
}

//Obtener beca:
function obtenerBecaCorrespondiente($conn, $obj, $id_semestre, $marcaReal) {
    $query = "SELECT id_beca FROM t_rangos_becas 
              WHERE id_semestre = '$id_semestre' 
              AND '$marcaReal' BETWEEN punt_min AND punt_max 
              AND estado = 0
              LIMIT 1";
    $result = $obj->execute_query($conn, $query);
    if ($obj->num_rows($result) > 0) {
        $row = $obj->fetch_data($result);
        return $row['id_beca'];
    }
    return 0; // Retorna 0 si no se encuentra una beca correspondiente
}

// Verificar si la prueba está activa
$query_prueba_activa = "SELECT activado FROM t_prueba WHERE id_prueba = (SELECT prueba FROM t_estudiante WHERE est_nombre_usuario = '{$_SESSION['estudiante']}' AND estado = 0) AND estado = 0";
$res_prueba_activa = $obj->execute_query($conn, $query_prueba_activa);
$row_prueba_activa = $obj->fetch_data($res_prueba_activa);
$prueba_activa = ($row_prueba_activa && $row_prueba_activa['activado'] == 'si');

$mensaje_error = null;
if (!$prueba_activa) {
    $mensaje_error = "<strong>Finalización de la sesión de prueba</strong><br><br>
                      La prueba a la que estabas registrado ya no está activa o no hay ninguna prueba disponible ahora.<br><br>

                      <strong>Próximos pasos:</strong><br>
                      1. Si crees que ha habido un error o necesitas más información, por favor contacta a la universidad. Nuestros contactos están mas abajo.<br>
                      2. Mantente atento a los anuncios oficiales de la universidad sobre futuras fechas de prueba.<br>
                      3. Si te registraste anteriormente y es un nuevo semestre o gestión académica, crea una nueva cuenta.<br>
                      4. Si tienes preguntas sobre el proceso de admisión o becas, no dudes en acercarte a la universidad para obtener orientación.<br>
                      5. Si deseas realizar el test de orientación vocacional (TOV), puedes hacerlo ahora mismo: ";
}

// Obtener valores de sesión
$puntajeTotal = obtenerValorSesion('puntajeTotal', 0);
$full_marcas = obtenerValorSesion('full_marcas', 1); // Usamos 1 para evitar división por cero

// Asegurarse de que full_marcas no sea cero
if ($full_marcas == 0) {
    $full_marcas = 1; // Evitar división por cero
}

// Calcular porcentaje obtenido
$porcentaje_obtenido = ($puntajeTotal / $full_marcas) * 100;
$marcaReal = round($porcentaje_obtenido, 0, PHP_ROUND_HALF_UP);

// Asegurarse de que marcaReal esté en el rango de 0 a 100
$marcaReal = max(0, min(100, $marcaReal));

$fecha = date('Y-m-d');
$t_nombre2 = "t_resultado_resumen";

// Verificar si ya existe un registro para este estudiante en la fecha actual
$id_semestre = obtenerSemestreActual($conn, $obj);
$id_beca = obtenerBecaCorrespondiente($conn, $obj, $id_semestre, $marcaReal);

$query_check = "SELECT * FROM $t_nombre2 WHERE id_estudiante='$id_estudiante' AND fecha='$fecha' AND estado = 0";
$result_check = $obj->execute_query($conn, $query_check);

if ($obj->num_rows($result_check) > 0) {
    // Si existe, actualizar el registro
    $data_update = "marcas='$marcaReal', id_semestre='$id_semestre', id_beca='$id_beca'";
    $where = "id_estudiante='$id_estudiante' AND fecha='$fecha' AND estado = 0";
    $query_update = $obj->update_data($t_nombre2, $data_update, $where);
    $res_update = $obj->execute_query($conn, $query_update);
} else {
    // Si no existe, insertar un nuevo registro
    $data = "id_estudiante='$id_estudiante', marcas='$marcaReal', fecha='$fecha', id_semestre='$id_semestre', id_beca='$id_beca', estado = 0";
    $query_insert = $obj->insert_data($t_nombre2, $data);
    $res_insert = $obj->execute_query($conn, $query_insert);
}

// Guardar ID de estudiante en la sesión
$_SESSION['USERID'] = $id_estudiante;
?>
<style>
    .beca-highlight {
        font-weight: bold;
        color: #007bff;
        background-color: #e6f2ff;
        padding: 2px 5px;
        border-radius: 3px;
    }
</style>
<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8"> <!-- Aumentado el tamaño del contenedor -->
            <div class="card shadow">
                <div class="card-body p-5"> <!-- Aumentado el padding -->
                    <?php if (!$prueba_activa): ?>
                        <h1 class="card-title text-center text-primary mb-5">La Prueba de Aptitud y Destrezas (PAD) no está activa</h1>
                        <div class="alert alert-info mb-4">
                            <?php echo $mensaje_error; ?>
                        </div>
                    <?php else: ?>
                        <h1 class="card-title text-center text-danger mb-5">¡PRUEBA COMPLETADA!</h1>
                        
                        <?php if(isset($_SESSION['time_complete'])): ?>
                            <div class="alert alert-info mb-4">
                                <?php echo $_SESSION['time_complete']; ?>
                            </div>
                        <?php endif; ?>

                        <p class="lead text-center mb-5">Gracias por participar en nuestra prueba, <?php echo htmlspecialchars($est_nombre_usuario); ?>.</p>
                        
                        <div class="text-center mt-5 mb-5">
                            <h2 class="mb-4">TU PUNTAJE FINAL ES:</h2>
                            <p class="display-1 text-warning font-weight-bold"><?php echo $marcaReal; ?>/100</p>
                        </div>

                        <div class="mt-5 mb-5">
                            <h3 class="mb-3">¿Qué significa este resultado?</h3>
                            <p class="mb-4">Este puntaje refleja tu desempeño en la Prueba de Aptitud y Destrezas (PAD). Es un indicador de tus habilidades y conocimientos en áreas específicas evaluadas durante la prueba.</p>
                            <p>Acabas de obtener una oportunidad de beca por PAD para estudiar en la Universidad Real. ¡Felicidades por tu esfuerzo!</p>
                        </div>

                        <div class="mt-5 mb-5">
                            <h3 class="mb-3">Próximos pasos importantes</h3>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-circle text-danger me-2" style="font-size: 0.5em; vertical-align: middle;"></i>
                                    Analiza tus resultados y reflexiona sobre tus fortalezas y áreas de mejora.
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-circle text-danger me-2" style="font-size: 0.5em; vertical-align: middle;"></i>
                                    Considera realizar el Test de Orientación Vocacional (TOV) para obtener más información sobre tus intereses y habilidades. O, si aún no sabes qué estudiar (puedes volver a dar la PAD registrándote de nuevo o pidiendo acceso al administrador).
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-circle text-danger me-2" style="font-size: 0.5em; vertical-align: middle;"></i>
                                    <strong>¡Acción inmediata requerida!</strong> Visita la Universidad Real lo antes posible para:
                                    <ul>
                                        <li>Conocer el porcentaje exacto de tu <span class="beca-highlight">beca</span> basado en tu puntaje.</li>
                                        <li>Iniciar tu proceso de inscripción y asegurar tu lugar con tu <span class="beca-highlight">beca</span>.</li>
                                        <li>Aprovechar al máximo esta oportunidad única para tu futuro académico y profesional, inscribiéndote oficialmente a la carrera que hayas seleccionado con tu nueva <span class="beca-highlight">beca</span>.</li>
                                    </ul>
                                    <p class="mt-2">
                                        <strong>Recuerda:</strong> Las <span class="beca-highlight">becas</span> están disponibles por tiempo limitado. 
                                        No pierdas esta valiosa oportunidad. ¡Te esperamos en la universidad para dar el siguiente paso en tu educación!
                                    </p>
                                    <p>
                                        Dirección en la sección de Contactos.
                                    </p>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="text-center mt-5">
                        <a href="<?php echo SITEURL; ?>index.php?page=pov" class="btn btn-success btn-lg m-2">
                            <i class="fas fa-clipboard-list"></i> Realizar el Test de Orientación Vocacional (TOV)
                        </a>
                        <a href="#" class="btn btn-danger btn-lg m-2" onclick="confirmarCierreSesion()">
                            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarCierreSesion() {
    if (confirm("¿Estás seguro de que quieres cerrar la sesión? No podrás volver a acceder a menos que tengas permiso del administrador (comunícate con nosotros si quieres solicitarlo) o te registres nuevamente con otra cuenta.")) {
        window.location.href = '<?php echo SITEURL; ?>index.php?page=logout';
    }
    // Si el usuario cancela, no se hace nada y se mantiene en la página actual
}
</script>
