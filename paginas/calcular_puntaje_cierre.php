<?php
include('check.php');

// Asegurarse de que la sesión esté iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Obtener información del estudiante y la prueba
$query = "SELECT e.id_estudiante, e.prueba, p.total_verbal, p.total_logica
          FROM t_estudiante e
          INNER JOIN t_prueba p ON e.prueba = p.id_prueba
          WHERE e.est_nombre_usuario = '{$_SESSION['estudiante']}' AND e.estado = 0";
$result = $obj->execute_query($conn, $query);
$student_data = $obj->fetch_data($result);

if ($student_data) {
    $id_estudiante = $student_data['id_estudiante'];
    $prueba = $student_data['prueba'];
    $total_verbal = $student_data['total_verbal'];
    $total_logica = $student_data['total_logica'];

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
}

// Enviar respuesta al cliente
echo "success";
?>
