<?php
// Funciones auxiliares para obtener el semestre actual y la beca correspondiente
function obtenerSemestreActual($conn, $obj) {
    $fecha_actual = date('Y-m-d');
    $query = "SELECT id_semestre FROM t_semestres WHERE fecha_inicio <= '$fecha_actual' AND fecha_fin >= '$fecha_actual' LIMIT 1";
    $result = $obj->execute_query($conn, $query);
    return $obj->num_rows($result) > 0 ? $obj->fetch_data($result)['id_semestre'] : 0;
}

function obtenerBecaCorrespondiente($conn, $obj, $id_semestre, $marcas) {
    $query = "SELECT id_beca FROM t_rangos_becas 
              WHERE id_semestre = '$id_semestre' 
              AND '$marcas' BETWEEN punt_min AND punt_max 
              LIMIT 1";
    $result = $obj->execute_query($conn, $query);
    return $obj->num_rows($result) > 0 ? $obj->fetch_data($result)['id_beca'] : 0;
}

function contarPreguntasDisponibles($conn, $obj, $prueba, $categoria) {
    $query = "SELECT COUNT(*) as total FROM t_pregunta WHERE prueba='$prueba' AND categoria='$categoria' AND activado='si' AND estado=0";
    $result = $obj->execute_query($conn, $query);
    $row = $obj->fetch_data($result);
    return $row['total'];
}

function limpiar_texto($texto) {
    $texto = html_entity_decode($texto, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $texto = strip_tags($texto, '<br><p><strong><em><u><ol><ul><li><span>');
    $texto = preg_replace('/\s+/', ' ', trim($texto));
    return $texto;
}

// Obtener información del estudiante y de la prueba
$query = "SELECT e.id_estudiante, e.est_nombres, e.est_apellidos, e.prueba,
                 p.prueba_nombre, p.duracion, p.preguntasxset, p.total_verbal, p.total_logica
          FROM t_estudiante e
          JOIN t_prueba p ON e.prueba = p.id_prueba
          WHERE e.est_nombre_usuario = '{$_SESSION['estudiante']}' AND e.estado = 0";
$res = $obj->execute_query($conn, $query);
$row = $obj->fetch_data($res);

$id_estudiante = $row['id_estudiante'];
$nombre_completo = $row['est_nombres'] . ' ' . $row['est_apellidos'];
$prueba = $row['prueba'];
$prueba_nombre = $row['prueba_nombre'];
$duracion = $row['duracion'];
$preguntasxset = $row['preguntasxset'];
$total_verbal = $row['total_verbal'];
$total_logica = $row['total_logica'];
$total_preguntas = $total_verbal + $total_logica;

$_SESSION['max_preguntas'] = $preguntasxset;
$_SESSION['max_verbales'] = $total_verbal;
$_SESSION['max_logicas'] = $total_logica;

// Inicialización de variables de sesión para el seguimiento de preguntas
if (!isset($_SESSION['preguntas_respondidas'])) {
    // Actualizar estado de resultados anteriores para este estudiante
    $query_update = "UPDATE t_resultado SET estado = 1 WHERE id_estudiante='$id_estudiante' AND estado = 0";
    $obj->execute_query($conn, $query_update);

    // Reiniciar variables de sesión
    $_SESSION['preguntas_respondidas'] = 0;
    $_SESSION['preguntas_verbales'] = 0;
    $_SESSION['preguntas_logicas'] = 0;
    $_SESSION['all_qns'] = '';
    $_SESSION['sn'] = 1;
    $_SESSION['pregunta_actual'] = null;
    $_SESSION['puntajeTotal'] = 0;
    $_SESSION['full_marcas'] = 0;
}

// Verificar si se ha seleccionado una carrera
if (isset($_POST['carrera'])) {
    $carrera_seleccionada = $_POST['carrera'];
    
    // Actualizar la carrera del estudiante en la base de datos
    $query_update_carrera = "UPDATE t_estudiante SET id_carrera = '$carrera_seleccionada' WHERE est_nombre_usuario = '{$_SESSION['estudiante']}'";
    $obj->execute_query($conn, $query_update_carrera);
}

// Verificar si hay suficientes preguntas disponibles
$preguntas_verbales_disponibles = contarPreguntasDisponibles($conn, $obj, $prueba, 'Verbal');
$preguntas_logicas_disponibles = contarPreguntasDisponibles($conn, $obj, $prueba, 'Lógica');

if ($preguntas_verbales_disponibles < $total_verbal || 
    $preguntas_logicas_disponibles < $total_logica || 
    ($preguntas_verbales_disponibles + $preguntas_logicas_disponibles) < $preguntasxset) {
    
    // Mostrar mensaje de error y redirigir a bienvenida.php
    $_SESSION['error_message'] = "Lo sentimos, no hay suficientes preguntas disponibles para iniciar la prueba. Por favor, póngase en contacto con el administrador para solucionar este problema.";
    header('location:'.SITEURL.'index.php?page=bienvenida');
    exit();
}

// Verificar si el tiempo se ha agotado
if (isset($_SESSION['tiempo_agotado']) && $_SESSION['tiempo_agotado']) {
    // Obtener los puntos de las preguntas ya respondidas
    $query_respondidas = "SELECT SUM(p.marcas) as total_marks 
                         FROM t_pregunta p 
                         INNER JOIN t_resultado r ON p.id_pregunta = r.id_pregunta
                         WHERE r.id_estudiante = '$id_estudiante' 
                         AND r.estado = 0
                         AND p.prueba = '$prueba'";
    $result = $obj->execute_query($conn, $query_respondidas);
    $row = $obj->fetch_data($result);
    $puntos_respondidas = $row['total_marks'] ?? 0;
    
    // Primero, obtener las preguntas verbales no respondidas hasta el límite
    $verbales_faltantes = max(0, $total_verbal - $_SESSION['preguntas_verbales']);
    if ($verbales_faltantes > 0) {
        $query_verbal = "SELECT SUM(p.marcas) as total_marks 
                        FROM t_pregunta p 
                        WHERE p.prueba='$prueba' AND p.activado='si' AND p.estado=0 
                        AND p.categoria='Verbal'
                        AND p.id_pregunta NOT IN (
                            SELECT id_pregunta FROM t_resultado 
                            WHERE id_estudiante='$id_estudiante' AND estado=0
                        )
                        ORDER BY RAND()
                        LIMIT $verbales_faltantes";
        $result = $obj->execute_query($conn, $query_verbal);
        $row = $obj->fetch_data($result);
        $puntos_verbales_no_respondidas = $row['total_marks'] ?? 0;
    } else {
        $puntos_verbales_no_respondidas = 0;
    }

    // Luego, obtener las preguntas lógicas no respondidas hasta el límite
    $logicas_faltantes = max(0, $total_logica - $_SESSION['preguntas_logicas']);
    if ($logicas_faltantes > 0) {
        $query_logica = "SELECT SUM(p.marcas) as total_marks 
                        FROM t_pregunta p 
                        WHERE p.prueba='$prueba' AND p.activado='si' AND p.estado=0 
                        AND p.categoria='Lógica'
                        AND p.id_pregunta NOT IN (
                            SELECT id_pregunta FROM t_resultado 
                            WHERE id_estudiante='$id_estudiante' AND estado=0
                        )
                        ORDER BY RAND()
                        LIMIT $logicas_faltantes";
        $result = $obj->execute_query($conn, $query_logica);
        $row = $obj->fetch_data($result);
        $puntos_logicas_no_respondidas = $row['total_marks'] ?? 0;
    } else {
        $puntos_logicas_no_respondidas = 0;
    }
    
    // Actualizar el total de puntos y marcas
    $_SESSION['puntajeTotal'] = ($_SESSION['puntajeTotal'] ?? 0); // Solo los puntos de respuestas correctas
    $_SESSION['full_marcas'] = $puntos_respondidas + $puntos_verbales_no_respondidas + $puntos_logicas_no_respondidas;
    
    // Actualizar contadores de preguntas
    $_SESSION['preguntas_verbales'] = $total_verbal;
    $_SESSION['preguntas_logicas'] = $total_logica;
    $_SESSION['preguntas_respondidas'] = $preguntasxset;
    
    // Redirigir a fin de sesión
    header('location:'.SITEURL.'index.php?page=sesion_fin');
    exit();
}

// Inicialización de tiempos de la prueba
if (!isset($_SESSION['strt_time'])) {
    $_SESSION['strt_time'] = date('h:i:s A');
    $_SESSION['end_time'] = date('h:i:s A', strtotime("+$duracion minutes"));
}

// Verificar si se ha alcanzado el límite de preguntas
if ($_SESSION['preguntas_respondidas'] >= $_SESSION['max_preguntas'] || 
    ($_SESSION['preguntas_verbales'] >= $_SESSION['max_verbales'] && $_SESSION['preguntas_logicas'] >= $_SESSION['max_logicas'])) {
    header('location:'.SITEURL.'index.php?page=sesion_fin');
    exit();
}

// Verificar si la prueba del estudiante está activa
$query_prueba_activa = "SELECT activado FROM t_prueba WHERE id_prueba = '$prueba'";
$res_prueba_activa = $obj->execute_query($conn, $query_prueba_activa);
$row_prueba_activa = $obj->fetch_data($res_prueba_activa);
$prueba_activa = ($row_prueba_activa && $row_prueba_activa['activado'] == 'si');

// Verificar si hay alguna prueba activa en el sistema
$query_alguna_prueba_activa = "SELECT COUNT(*) as total_activas FROM t_prueba WHERE activado = 'si'";
$res_alguna_prueba_activa = $obj->execute_query($conn, $query_alguna_prueba_activa);
$row_alguna_prueba_activa = $obj->fetch_data($res_alguna_prueba_activa);
$hay_prueba_activa = ($row_alguna_prueba_activa && $row_alguna_prueba_activa['total_activas'] > 0);

$mensaje_error = null;
$mostrar_preguntas = true;

if (!$prueba_activa) {
    if ($_SESSION['preguntas_respondidas'] == 0) {
        $mensaje_error = "<strong>Atención:</strong> La prueba a la que estás registrado no está activa actualmente.<br><br>
                          <strong>¿Qué debes hacer?</strong><br>
                          1. Intenta registrarte nuevamente para acceder a la nueva prueba activa.<br>
                          2. Si el problema persiste, comunícate con la universidad para obtener ayuda.<br>
                          3. Verifica en la página principal si hay anuncios sobre nuevas fechas de prueba.";
    } else {
        $mensaje_error = "<strong>Atención:</strong> La prueba a la que estabas registrado ya no está activa.<br><br>
                          <strong>¿Qué sucede con tus respuestas?</strong><br>
                          - Las respuestas que has proporcionado hasta ahora se han guardado.<br>
                          - Sin embargo, no podrás continuar con la prueba en este momento.<br><br>
                          <strong>Próximos pasos:</strong><br>
                          1. Comunícate con la universidad para obtener información sobre cómo proceder.<br>
                          2. Es posible que necesites programar una nueva sesión de prueba.";
    }
    $mostrar_preguntas = false;
} elseif (!$hay_prueba_activa) {
    $mensaje_error = "<strong>Aviso importante:</strong> En este momento no hay ninguna prueba activa en el sistema.<br><br>
                      <strong>¿Qué significa esto para ti?</strong><br>
                      - No podrás realizar la prueba para la beca en este momento.<br>
                      - Esto es temporal y no afecta tu elegibilidad para futuras pruebas.<br><br>
                      <strong>¿Qué debes hacer?</strong><br>
                      1. Mantente atento a los anuncios oficiales de la universidad.<br>
                      2. Revisa regularmente tu correo electrónico para actualizaciones sobre nuevas fechas de prueba.<br>
                      3. Si crees que esto es un error, por favor comunícate con la oficina de admisiones de la universidad.";
    $mostrar_preguntas = false;
}

if (!$mostrar_preguntas) {
    $_SESSION['puntajeTotal'] = 0;
    $_SESSION['full_marcas'] = 100; // Asumiendo que 100 es el puntaje máximo
    $_SESSION['preguntas_respondidas'] = $preguntasxset;
    $_SESSION['preguntas_verbales'] = $total_verbal;
    $_SESSION['preguntas_logicas'] = $total_logica;
}

// Seleccionar la siguiente pregunta aleatoria solo si no hay una pregunta actual
if ($_SESSION['pregunta_actual'] === null) {
    if ($_SESSION['preguntas_verbales'] < $total_verbal) {
        $categoria = 'Verbal';
    } elseif ($_SESSION['preguntas_logicas'] < $total_logica) {
        $categoria = 'Lógica';
    } else {
        header('location:'.SITEURL.'index.php?page=sesion_fin');
        exit();
    }

    $where = "activado='si' && categoria='$categoria' && prueba='$prueba' && estado=0" . 
             ($_SESSION['all_qns'] !== '' ? " && id_pregunta NOT IN ({$_SESSION['all_qns']})" : "");
    $query = $obj->select_random_row("t_pregunta", $where, 1);
    $res = $obj->execute_query($conn, $query);

    if ($obj->num_rows($res) > 0) {
        $row = $obj->fetch_data($res);
        $_SESSION['pregunta_actual'] = $row;
    } else {
        header('location:'.SITEURL.'index.php?page=sesion_fin');
        exit();
    }
}

// Usar la pregunta almacenada en la sesión
$row = $_SESSION['pregunta_actual'];
$id_pregunta = $row['id_pregunta'];
$pregunta = $row['pregunta'];
$respuestas = [$row['respuesta_1'], $row['respuesta_2'], $row['respuesta_3'], $row['respuesta_4'], $row['respuesta_5']];
$respuesta_correcta = $row['respuesta'];
$marcas = $row['marcas'];
$preg_img_nombre = $row['preg_img_nombre'];
$categoria_actual = $row['categoria'];

// Calcular preguntas restantes
$preguntas_restantes_total = $preguntasxset - $_SESSION['preguntas_respondidas'];

// Procesar la respuesta del usuario
if(isset($_POST['submit'])) {
    $respuesta_usuario = isset($_POST['respuesta']) ? $obj->sanitize($conn, $_POST['respuesta']) : 0;
    $respuesta_correcta = $obj->sanitize($conn, $_POST['respuesta_correcta']);
    $id_pregunta = $obj->sanitize($conn, $_POST['id_pregunta']);
    $marcas = $_POST['marcas'];

    $fecha = date('Y-m-d H:i:s');
    $id_semestre = obtenerSemestreActual($conn, $obj);
    $id_beca = obtenerBecaCorrespondiente($conn, $obj, $id_semestre, $marcas);

    // Verificar si ya existe un resultado para esta pregunta y este estudiante
    $query_check = "SELECT id_resultado FROM t_resultado WHERE id_estudiante='$id_estudiante' AND id_pregunta='$id_pregunta' AND estado=0";
    $res_check = $obj->execute_query($conn, $query_check);

    if ($obj->num_rows($res_check) > 0) {
        // Actualizar el resultado existente
        $query = "UPDATE t_resultado SET 
                  respuesta_usuario='$respuesta_usuario', 
                  respuesta_correcta='$respuesta_correcta', 
                  fecha='$fecha', 
                  id_semestre='$id_semestre', 
                  id_beca='$id_beca'
                  WHERE id_estudiante='$id_estudiante' AND id_pregunta='$id_pregunta' AND estado=0";
    } else {
        // Insertar un nuevo resultado
        $query = "INSERT INTO t_resultado (id_estudiante, id_pregunta, respuesta_usuario, respuesta_correcta, fecha, id_semestre, id_beca) 
                  VALUES ('$id_estudiante', '$id_pregunta', '$respuesta_usuario', '$respuesta_correcta', '$fecha', '$id_semestre', '$id_beca')";
    }

    $res = $obj->execute_query($conn, $query);

    if($res) {
        include('paginas/tiempo_check.php');

        $_SESSION['all_qns'] .= ($_SESSION['all_qns'] ? ',' : '') . $id_pregunta;
        $_SESSION['sn']++;
        $_SESSION['qns'] = $id_pregunta;

        $_SESSION['preguntas_respondidas']++;
        if ($categoria_actual == 'Verbal') {
            $_SESSION['preguntas_verbales']++;
        } else {
            $_SESSION['preguntas_logicas']++;
        }

        if ($respuesta_usuario == $respuesta_correcta) {
            $_SESSION['puntajeTotal'] = ($_SESSION['puntajeTotal'] ?? 0) + $marcas;
        }
        $_SESSION['full_marcas'] = ($_SESSION['full_marcas'] ?? 0) + $marcas;

        // Limpiar la pregunta actual para que se seleccione una nueva en la próxima carga
        $_SESSION['pregunta_actual'] = null;

        header('location:'.SITEURL.'index.php?page=pregunta');
        exit();
    }
}

if (isset($_GET['calcular_puntaje']) && isset($_GET['cerrar_sesion'])) {
    // Obtener los puntos de las preguntas ya respondidas
    $query_respondidas = "SELECT SUM(p.marcas) as total_marks 
                         FROM t_pregunta p 
                         INNER JOIN t_resultado r ON p.id_pregunta = r.id_pregunta
                         WHERE r.id_estudiante = '$id_estudiante' 
                         AND r.estado = 0
                         AND p.prueba = '$prueba'";
    $result = $obj->execute_query($conn, $query_respondidas);
    $row = $obj->fetch_data($result);
    $puntos_respondidas = $row['total_marks'] ?? 0;
    
    // Obtener preguntas verbales no respondidas hasta el límite
    $verbales_faltantes = max(0, $total_verbal - $_SESSION['preguntas_verbales']);
    if ($verbales_faltantes > 0) {
        $query_verbal = "SELECT SUM(p.marcas) as total_marks 
                        FROM t_pregunta p 
                        WHERE p.prueba='$prueba' AND p.activado='si' AND p.estado=0 
                        AND p.categoria='Verbal'
                        AND p.id_pregunta NOT IN (
                            SELECT id_pregunta FROM t_resultado 
                            WHERE id_estudiante='$id_estudiante' AND estado=0
                        )
                        ORDER BY RAND()
                        LIMIT $verbales_faltantes";
        $result = $obj->execute_query($conn, $query_verbal);
        $row = $obj->fetch_data($result);
        $puntos_verbales_no_respondidas = $row['total_marks'] ?? 0;
    } else {
        $puntos_verbales_no_respondidas = 0;
    }

    // Obtener preguntas lógicas no respondidas hasta el límite
    $logicas_faltantes = max(0, $total_logica - $_SESSION['preguntas_logicas']);
    if ($logicas_faltantes > 0) {
        $query_logica = "SELECT SUM(p.marcas) as total_marks 
                        FROM t_pregunta p 
                        WHERE p.prueba='$prueba' AND p.activado='si' AND p.estado=0 
                        AND p.categoria='Lógica'
                        AND p.id_pregunta NOT IN (
                            SELECT id_pregunta FROM t_resultado 
                            WHERE id_estudiante='$id_estudiante' AND estado=0
                        )
                        ORDER BY RAND()
                        LIMIT $logicas_faltantes";
        $result = $obj->execute_query($conn, $query_logica);
        $row = $obj->fetch_data($result);
        $puntos_logicas_no_respondidas = $row['total_marks'] ?? 0;
    } else {
        $puntos_logicas_no_respondidas = 0;
    }
    
    // Actualizar el total de puntos y marcas en la sesión
    $_SESSION['puntajeTotal'] = ($_SESSION['puntajeTotal'] ?? 0); // Solo los puntos de respuestas correctas
    $_SESSION['full_marcas'] = $puntos_respondidas + $puntos_verbales_no_respondidas + $puntos_logicas_no_respondidas;
    
    // Calcular y guardar el puntaje final
    $porcentaje_obtenido = ($_SESSION['puntajeTotal'] / $_SESSION['full_marcas']) * 100;
    $marcaReal = round($porcentaje_obtenido, 0, PHP_ROUND_HALF_UP);
    $marcaReal = max(0, min(100, $marcaReal));

    // Guardar el resultado en t_resultado_resumen
    $fecha = date('Y-m-d');
    $id_semestre = obtenerSemestreActual($conn, $obj);
    $id_beca = obtenerBecaCorrespondiente($conn, $obj, $id_semestre, $marcaReal);

    $query_check = "SELECT * FROM t_resultado_resumen WHERE id_estudiante='$id_estudiante' AND fecha='$fecha' AND estado = 0";
    $result_check = $obj->execute_query($conn, $query_check);

    if ($obj->num_rows($result_check) > 0) {
        // Actualizar registro existente
        $data_update = "marcas='$marcaReal', id_semestre='$id_semestre', id_beca='$id_beca'";
        $where = "id_estudiante='$id_estudiante' AND fecha='$fecha' AND estado = 0";
        $query_update = $obj->update_data("t_resultado_resumen", $data_update, $where);
        $obj->execute_query($conn, $query_update);
    } else {
        // Insertar nuevo registro
        $data = "id_estudiante='$id_estudiante', marcas='$marcaReal', fecha='$fecha', id_semestre='$id_semestre', id_beca='$id_beca', estado = 0";
        $query_insert = $obj->insert_data("t_resultado_resumen", $data);
        $obj->execute_query($conn, $query_insert);
    }

    // Redirigir al logout original
    header('location:'.SITEURL.'index.php?page=logout');
    exit();
}

?>

<!-- Reducir el margen superior -->
<div style="margin-top: 30px;">

<!-- HTML y CSS para la presentación de la pregunta -->
<style>
    .pregunta-container { display: flex; flex-wrap: wrap; margin-bottom: 20px; }
    .pregunta-izquierda, .pregunta-derecha { flex: 1; padding: 15px; }
    .numero-pregunta { font-weight: bold; font-size: 1.2em; margin-bottom: 10px; }
    .texto-pregunta { margin-bottom: 15px; }
    .imagen-pregunta img { max-width: 100%; height: auto; }
    .respuestas { display: flex; flex-direction: column; }
    .opcion-respuesta { display: flex; align-items: center; margin-bottom: 10px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; transition: background-color 0.3s; }
    .opcion-respuesta:hover { background-color: #f5f5f5; }
    .opcion-respuesta input[type="radio"] { margin-right: 10px; }
    .buttons { margin-top: 20px; }
    @media (max-width: 768px) {
        .pregunta-container { flex-direction: column; }
        .pregunta-izquierda, .pregunta-derecha { width: 100%; }
    }
    .alert-warning {
        color: #8a6d3b;
        background-color: #fcf8e3;
        border-color: #faebcc;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 4px;
        font-size: 16px;
        line-height: 1.6;
    }
    .alert-warning strong {
        color: #a94442;
    }
    .btn-continue {
        background-color: #5cb85c;
        color: white;
        padding: 10px 20px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin: 4px 2px;
        cursor: pointer;
        border: none;
        border-radius: 4px;
    }
    .btn-continue:hover {
        background-color: #4cae4c;
    }
    .progress-info {
        margin-bottom: 20px;
        font-size: 16px;
        font-weight: bold;
    }
    .categoria-actual {
        color: #007bff;
        font-size: 1.2em;
        background-color: #e9f5ff;
        padding: 5px 10px;
        border-radius: 5px;
        display: inline-block;
    }
    .info-prueba {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        padding: 10px;
        margin-bottom: 15px;
        font-size: 0.9em;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
    }
    .info-prueba-item {
        background-color: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 4px;
        padding: 5px 8px;
        margin: 2px;
        flex: 1 1 auto;
        min-width: 120px;
        max-width: calc(25% - 4px);
    }
    .info-prueba-label {
        font-weight: bold;
        display: inline;
        margin-right: 5px;
        color: #495057;
    }
    .info-prueba-value {
        font-size: 1em;
    }
    .timer {
        background-color: #dc3545;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
        font-weight: bold;
    }
    .categoria-actual {
        color: #007bff;
        font-weight: bold;
    }
    @media (max-width: 768px) {
        .info-prueba-item {
            max-width: calc(33.33% - 4px);
        }
    }
    @media (max-width: 480px) {
        .info-prueba-item {
            max-width: calc(50% - 4px);
        }
    }
    @media (min-width: 768px) {
        .main-content {
            padding-top: 80px; /* Ajusta este valor según la altura de tu header */
        }
    }
    header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        background-color: #FFC107; /* O el color que uses */
    }
    body {
        padding-top: 70px; /* Ajusta este valor según la altura de tu header */
    }

    @media (max-width: 767px) {
        body {
            padding-top: 120px; /* Aumenta este valor si el header es más alto en móviles */
        }
    }

    .info-prueba {
        position: relative;
        z-index: 1;
        background-color: #fff; /* Asegúrate de que tenga un fondo */
    }

    header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        background-color: #FFC107;
    }
</style>

<div class="main">
    <div class="content">
        <!-- Información del usuario y la prueba -->
        <div class="info-prueba">
            <div class="info-prueba-item">
                <span class="info-prueba-label">Usuario: </span>
                <span class="info-prueba-value"><?php echo $nombre_completo; ?></span>
            </div>
            <div class="info-prueba-item">
                <span class="info-prueba-label">Prueba: </span>
                <span class="info-prueba-value"><?php echo $prueba_nombre; ?></span>
            </div>
            <?php if ($mostrar_preguntas): ?>
                <div class="info-prueba-item">
                    <span class="info-prueba-label">Inicio: </span>
                    <span class="info-prueba-value"><?php echo $_SESSION['strt_time']; ?></span>
                </div>
                <div class="info-prueba-item">
                    <span class="info-prueba-label">Fin: </span>
                    <span class="info-prueba-value"><?php echo $_SESSION['end_time']; ?></span>
                </div>
                <div class="info-prueba-item">
                    <span class="info-prueba-label">Tiempo: </span>
                    <span class="timer info-prueba-value" data-seconds-left="<?php echo strtotime($_SESSION['end_time']) - strtotime(date('h:i:s A')); ?>"></span>
                </div>
            <?php endif; ?>
            <div class="info-prueba-item">
                <span class="info-prueba-label">Sección: </span>
                <span class="categoria-actual info-prueba-value"><?php echo $categoria_actual; ?></span>
            </div>
            <div class="info-prueba-item">
                <span class="info-prueba-label">Restantes: </span>
                <span class="info-prueba-value"><?php echo $preguntas_restantes_total; ?> de <?php echo $preguntasxset; ?></span>
            </div>
        </div>

        <?php if ($mensaje_error): ?>
            <div class="alert alert-warning">
                <?php echo $mensaje_error; ?>
            </div>
            <div class="buttons">
                <a href="<?php echo SITEURL; ?>index.php?page=sesion_fin">
                    <button type="button" class="btn-continue">Continuar</button>
                </a>
            </div>
        <?php elseif ($mostrar_preguntas): ?>
            <!-- Formulario para mostrar la pregunta y recoger la respuesta -->
            <form method="post" action="">
                <div class="pregunta-container">
                    <div class="pregunta-izquierda">
                        <div class="numero-pregunta"><?php echo $_SESSION['sn']; ?>.</div>
                        <div class="texto-pregunta">
                            <?php
                            $pregunta_limpia = limpiar_texto($row['pregunta']);
                            echo $pregunta_limpia;
                            ?>
                        </div>
                        <?php if($preg_img_nombre != ""): ?>
                            <div class="imagen-pregunta">
                                <img src="<?php echo SITEURL; ?>imagenes/preguntas/<?php echo $preg_img_nombre; ?>" alt="PreguntaPAD_UREAL" />
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="pregunta-derecha">
                        <div class="respuestas">
                            <?php 
                            $respuestas_indices = range(0, count($respuestas) - 1);
                            shuffle($respuestas_indices);
                            $respuestas_randomizadas = [];
                            $nueva_respuesta_correcta = 0;

                            foreach ($respuestas_indices as $nuevo_indice => $viejo_indice) {
                                $respuestas_randomizadas[$nuevo_indice] = $respuestas[$viejo_indice];
                                if ($viejo_indice + 1 == $respuesta_correcta) {
                                    $nueva_respuesta_correcta = $nuevo_indice + 1;
                                }
                            }
                            $respuestas = $respuestas_randomizadas;
                            $respuesta_correcta = $nueva_respuesta_correcta;
                            foreach($respuestas as $index => $respuesta): ?>
                                <label class="opcion-respuesta">
                                    <input type="radio" name="respuesta" value="<?php echo $index + 1; ?>" required="true" />
                                    <span class="radio-ans"><?php echo $respuesta; ?></span>
                                </label>
                            <?php endforeach; ?>
                            <input type="hidden" name="id_pregunta" value="<?php echo $id_pregunta; ?>" />
                            <input type="hidden" name="respuesta_correcta" value="<?php echo $respuesta_correcta; ?>" />
                            <input type="hidden" name="marcas" value="<?php echo $marcas; ?>" />
                        </div>
                    </div>
                </div>

                <div class="buttons">
                    <input type="submit" name="submit" value="Entregar y siguiente pregunta" class="btn-go" />
                    <a href="javascript:void(0);" onclick="confirmarCierreSesion()">
                        <button type="button" class="btn-exit">&nbsp; CERRAR SESIÓN &nbsp;</button>
                    </a>
                </div>
            </form>
        <?php else: ?>
            <div class="buttons">
                <a href="<?php echo SITEURL; ?>index.php?page=logout">
                    <button type="button" class="btn-exit">&nbsp; Salir &nbsp;</button>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

</div> <!-- Cierre del div con margen superior -->

<script>
function confirmarCierreSesion() {
    if (confirm("¿Estás seguro de que quieres cerrar la sesión? No podrás volver a acceder a menos que tengas permiso del administrador (comunícate con nosotros si quieres solicitarlo) o te registres nuevamente con otra cuenta.")) {
        // Redirigir a la página de cierre de sesión con cálculo de puntaje
        window.location.href = '<?php echo SITEURL; ?>index.php?page=pregunta&calcular_puntaje=1&cerrar_sesion=1';
    }
    return false;
}
</script>
