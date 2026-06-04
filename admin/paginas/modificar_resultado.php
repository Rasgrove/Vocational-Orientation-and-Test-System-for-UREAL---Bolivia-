<?php
// Incluir archivos necesarios y verificar la sesión del usuario

if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] != 'superadmin') {
    $_SESSION['error'] = "<div class='error'>No tienes permiso para modificar resultados.</div>";
    header('location:'.SITEURL.'admin/index.php?page=resultados');
    exit();
}

$obj = new Functions();

// Obtener los datos del resultado
$id_resumen = $_GET['id_resumen'] ?? null;
$id_estudiante = $_GET['id_estudiante'] ?? null;
$fecha = $_GET['fecha'] ?? null;

// Verificar si todos los parámetros necesarios están presentes
if (!$id_resumen || !$id_estudiante || !$fecha) {
    $_SESSION['error'] = "<div class='error'>Parámetros inválidos para modificar el resultado.</div>";
    header('location:'.SITEURL.'admin/index.php?page=resultados');
    exit();
}

// Consulta para obtener los datos actuales del resultado
$query = "SELECT * FROM t_resultado_resumen WHERE id_resumen = ? AND estado = 0";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_resumen);
$stmt->execute();
$resultado = $stmt->get_result();
$datos_resultado = $resultado->fetch_assoc();

// Verificar si el resultado existe
if (!$datos_resultado) {
    $_SESSION['error'] = "<div class='error'>El resultado especificado no existe.</div>";
    header('location:'.SITEURL.'admin/index.php?page=resultados');
    exit();
}

// Obtener el nombre completo del estudiante
$query_estudiante = "SELECT CONCAT(est_nombres, ' ', est_apellidos) AS nombre_completo FROM t_estudiante WHERE id_estudiante = ? AND estado = 0";
$stmt_estudiante = $conn->prepare($query_estudiante);
$stmt_estudiante->bind_param("i", $id_estudiante);
$stmt_estudiante->execute();
$res_estudiante = $stmt_estudiante->get_result();
$row_estudiante = $res_estudiante->fetch_assoc();

// Verificar si el estudiante existe
if (!$row_estudiante) {
    $_SESSION['error'] = "<div class='error'>No se puede modificar el resultado. El estudiante asociado ya no existe en la base de datos.</div>";
    header('location:'.SITEURL.'admin/index.php?page=resultados');
    exit();
}

$nombre_completo = $row_estudiante['nombre_completo'];

// Obtener la carrera actual del estudiante
$query_carrera_actual = "SELECT id_carrera FROM t_estudiante WHERE id_estudiante = ? AND estado = 0";
$stmt_carrera_actual = $conn->prepare($query_carrera_actual);
$stmt_carrera_actual->bind_param("i", $id_estudiante);
$stmt_carrera_actual->execute();
$res_carrera_actual = $stmt_carrera_actual->get_result();
$row_carrera_actual = $res_carrera_actual->fetch_assoc();
$carrera_actual = $row_carrera_actual['id_carrera'];

// Obtener todas las carreras disponibles
$query_carreras = "SELECT id_carrera, nombre_carrera FROM t_carrera WHERE activado = 'si' AND estado = 0 ORDER BY nombre_carrera";
$res_carreras = $obj->execute_query($conn, $query_carreras);

// Procesar el formulario si se ha enviado
if(isset($_POST['submit'])) {
    // Recoger los datos del formulario
    $nuevas_marcas = $_POST['marcas'];
    $nueva_carrera = $_POST['carrera'];
    
    // Actualizar la base de datos (t_resultado_resumen)
    $query_update = "UPDATE t_resultado_resumen SET marcas = ? WHERE id_resumen = ? AND estado = 0";
    $stmt_update = $conn->prepare($query_update);
    $stmt_update->bind_param("ii", $nuevas_marcas, $id_resumen);
    $res = $stmt_update->execute();

    // Actualizar la carrera del estudiante (t_estudiante)
    $query_update_carrera = "UPDATE t_estudiante SET id_carrera = ? WHERE id_estudiante = ? AND estado = 0";
    $stmt_update_carrera = $conn->prepare($query_update_carrera);
    $stmt_update_carrera->bind_param("ii", $nueva_carrera, $id_estudiante);
    $res_carrera = $stmt_update_carrera->execute();

    if($res && $res_carrera) {
        // Redirigir a la página de resultados con un mensaje de éxito
        $_SESSION['update'] = "<div class='success'>Resultado y carrera actualizados correctamente.</div>";
        header('location:'.SITEURL.'admin/index.php?page=resultados');
        exit();
    } else {
        // Si hay un error, mostrar mensaje de error
        $_SESSION['update'] = "<div class='error'>Error al actualizar el resultado o la carrera.</div>";
    }
}

?>

<div class="main">
    <div class="content">
        <div class="report">
            <h2>Modificar Resultado</h2>
            <?php 
                if(isset($_SESSION['update']))
                {
                    echo $_SESSION['update'];
                    unset($_SESSION['update']);
                }
            ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="estudiante">Estudiante:</label>
                    <input type="text" id="estudiante" name="estudiante" value="<?php echo htmlspecialchars($nombre_completo); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="fecha">Fecha:</label>
                    <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($fecha); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="marcas">Puntaje:</label>
                    <input type="number" id="marcas" name="marcas" value="<?php echo htmlspecialchars($datos_resultado['marcas']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="carrera">Carrera:</label>
                    <select id="carrera" name="carrera" required>
                        <?php while($row_carrera = $obj->fetch_data($res_carreras)): ?>
                            <option value="<?php echo $row_carrera['id_carrera']; ?>" <?php echo ($row_carrera['id_carrera'] == $carrera_actual) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($row_carrera['nombre_carrera']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <input type="submit" name="submit" value="Actualizar Resultado y Carrera" class="btn-update">
                    <a href="<?php echo SITEURL; ?>admin/index.php?page=resultados" class="btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>