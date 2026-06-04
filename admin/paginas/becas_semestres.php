<?php
    // Asegúrate de que la sesión esté iniciada
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Verifica la autenticación del usuario
    if(!isset($_SESSION['usuario']))
    {
        header('location:'.SITEURL.'admin/login.php');
        exit();
    }

    // Asegúrate de que las variables globales estén disponibles
    global $conn, $obj;

    // Verifica la conexión a la base de datos
    if(!isset($conn) || !$conn) {
        die("Error: No se pudo establecer conexión con la base de datos.");
    }

    // Verifica que el objeto $obj esté disponible
    if(!isset($obj) || !is_object($obj)) {
        die("Error: El objeto de base de datos no está disponible.");
    }

    // Manejo de errores para depuración
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    // Función para verificar la cobertura de becas
    function verificarCoberturaBecas($conn, $id_semestre) {
        $query = "SELECT MIN(punt_min) as min_global, MAX(punt_max) as max_global 
                  FROM t_rangos_becas 
                  WHERE id_semestre = ? AND estado = 0";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id_semestre);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $gaps = [];
        if ($row['min_global'] > 0) {
            $gaps[] = "0 - " . ($row['min_global'] - 1);
        }
        if ($row['max_global'] < 100) {
            $gaps[] = ($row['max_global'] + 1) . " - 100";
        }

        // Verificar huecos entre rangos
        $query = "SELECT punt_min, punt_max FROM t_rangos_becas WHERE id_semestre = ? AND estado = 0 ORDER BY punt_min";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id_semestre);
        $stmt->execute();
        $result = $stmt->get_result();
        $prev_max = -1;
        while ($row = $result->fetch_assoc()) {
            if ($row['punt_min'] > $prev_max + 1) {
                $gaps[] = ($prev_max + 1) . " - " . ($row['punt_min'] - 1);
            }
            $prev_max = $row['punt_max'];
        }

        return $gaps;
    }

    // Procesamiento de formularios
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['add_beca']) || isset($_POST['update_beca']) || isset($_POST['delete_beca']) ||
            isset($_POST['add_semestre']) || isset($_POST['update_semestre']) || isset($_POST['delete_semestre'])) {
            
            if (isset($_POST['add_beca']) || isset($_POST['update_beca'])) {
                $id_semestre = $_POST['id_semestre'];
                $punt_min = $_POST['punt_min'];
                $punt_max = $_POST['punt_max'];
                $porcentaje_beca = $_POST['porcentaje_beca'];
                
                // Verificar si hay conflicto con otras becas
                $query_check = "SELECT * FROM t_rangos_becas WHERE id_semestre = '$id_semestre' AND 
                                ((punt_min <= '$punt_min' AND punt_max >= '$punt_min') OR
                                 (punt_min <= '$punt_max' AND punt_max >= '$punt_max') OR
                                 (punt_min >= '$punt_min' AND punt_max <= '$punt_max')) AND estado = 0";
                if (isset($_POST['update_beca'])) {
                    $id_beca = $_POST['id_beca'];
                    $query_check .= " AND id_beca != '$id_beca'";
                }
                $res_check = $obj->execute_query($conn, $query_check);
                
                if ($obj->num_rows($res_check) > 0) {
                    $_SESSION['message'] = "<div class='error'>Error: El rango de puntos entra en conflicto con una beca existente.</div>";
                } else {
                    if (isset($_POST['add_beca'])) {
                        $fecha = date('Y-m-d H:i:s');

                        $data = "id_semestre='$id_semestre', punt_min='$punt_min', punt_max='$punt_max', porcentaje_beca='$porcentaje_beca', fecha='$fecha', fecha_modif='$fecha', estado = 0";
                        $query = $obj->insert_data("t_rangos_becas", $data);
                        $res = $obj->execute_query($conn, $query);

                        if ($res) {
                            $_SESSION['message'] = "<div class='success'>Beca añadida exitosamente.</div>";
                        } else {
                            $_SESSION['message'] = "<div class='error'>Error al añadir la beca.</div>";
                        }
                    } elseif (isset($_POST['update_beca'])) {
                        $fecha_modif = date('Y-m-d H:i:s');

                        $data = "id_semestre='$id_semestre', punt_min='$punt_min', punt_max='$punt_max', porcentaje_beca='$porcentaje_beca', fecha_modif='$fecha_modif'";
                        $where = "id_beca=$id_beca AND estado=0";
                        $query = $obj->update_data("t_rangos_becas", $data, $where);
                        $res = $obj->execute_query($conn, $query);

                        if ($res) {
                            $_SESSION['message'] = "<div class='success'>Beca actualizada exitosamente.</div>";
                        } else {
                            $_SESSION['message'] = "<div class='error'>Error al actualizar la beca.</div>";
                        }
                    }
                }
            } elseif (isset($_POST['delete_beca'])) {
                $id_beca = $_POST['id_beca'];
                $data = "estado = 1";
                $where = "id_beca=$id_beca";
                $query = $obj->update_data("t_rangos_becas", $data, $where);
                $res = $obj->execute_query($conn, $query);

                if ($res) {
                    $_SESSION['message'] = "<div class='success'>Beca eliminada exitosamente.</div>";
                } else {
                    $_SESSION['message'] = "<div class='error'>Error al eliminar la beca.</div>";
                }
            } elseif (isset($_POST['add_semestre']) || isset($_POST['update_semestre'])) {
                $nombre = $_POST['nombre'];
                $fecha_inicio = $_POST['fecha_inicio'];
                $fecha_fin = $_POST['fecha_fin'];
                $gestion = $_POST['gestion'];
                
                // Validación del lado del servidor
                if ($gestion < 2000 || $gestion > 2100) {
                    $_SESSION['message'] = "<div class='error'>Error: La gestión debe estar entre 2000 y 2100.</div>";
                } elseif (strtotime($fecha_inicio) >= strtotime($fecha_fin)) {
                    $_SESSION['message'] = "<div class='error'>Error: La fecha de inicio debe ser anterior a la fecha de fin.</div>";
                } else {
                    // Eliminamos la validación de año aquí, ya que no es necesaria
                    // Las fechas ya están dentro del año de gestión

                    // Verificar si hay conflicto con otros semestres
                    $query_check = "SELECT * FROM t_semestres WHERE 
                                    (('$fecha_inicio' BETWEEN fecha_inicio AND fecha_fin) OR
                                     ('$fecha_fin' BETWEEN fecha_inicio AND fecha_fin) OR
                                     (fecha_inicio BETWEEN '$fecha_inicio' AND '$fecha_fin')) 
                                    AND estado = 0";
                    if (isset($_POST['update_semestre'])) {
                        $id_semestre = $_POST['id_semestre'];
                        $query_check .= " AND id_semestre != '$id_semestre'";
                    }
                    $res_check = $obj->execute_query($conn, $query_check);
                    
                    if ($obj->num_rows($res_check) > 0) {
                        $_SESSION['message'] = "<div class='error'>Error: Las fechas del semestre entran en conflicto con otro semestre existente.</div>";
                    } else {
                        // Proceder con la inserción o actualización
                        if (isset($_POST['add_semestre'])) {
                            $data = "nombre='$nombre', fecha_inicio='$fecha_inicio', fecha_fin='$fecha_fin', gestion='$gestion', estado = 0";
                            $query = $obj->insert_data("t_semestres", $data);
                            $res = $obj->execute_query($conn, $query);

                            if ($res) {
                                $_SESSION['message'] = "<div class='success'>Semestre añadido exitosamente.</div>";
                            } else {
                                $_SESSION['message'] = "<div class='error'>Error al añadir el semestre.</div>";
                            }
                        } elseif (isset($_POST['update_semestre'])) {
                            $id_semestre = $_POST['id_semestre'];
                            $data = "nombre='$nombre', fecha_inicio='$fecha_inicio', fecha_fin='$fecha_fin', gestion='$gestion'";
                            $where = "id_semestre=$id_semestre AND estado=0";
                            $query = $obj->update_data("t_semestres", $data, $where);
                            $res = $obj->execute_query($conn, $query);

                            if ($res) {
                                $_SESSION['message'] = "<div class='success'>Semestre actualizado exitosamente.</div>";
                            } else {
                                $_SESSION['message'] = "<div class='error'>Error al actualizar el semestre.</div>";
                            }
                        }
                    }
                }
            } elseif (isset($_POST['delete_semestre'])) {
                $id_semestre = $_POST['id_semestre'];
                $data = "estado = 1";
                $where = "id_semestre=$id_semestre";
                $query = $obj->update_data("t_semestres", $data, $where);
                $res = $obj->execute_query($conn, $query);

                if ($res) {
                    $_SESSION['message'] = "<div class='success'>Semestre eliminado exitosamente.</div>";
                } else {
                    $_SESSION['message'] = "<div class='error'>Error al eliminar el semestre.</div>";
                }
            }
            // Aquí puedes agregar el código para procesar los formularios de semestres

            $_SESSION['form_submitted'] = true;
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['beca_action'])) {
        $id_beca = $_POST['id_beca'];
        $id_semestre = $_POST['id_semestre'];
        $punt_min = $_POST['punt_min'];
        $punt_max = $_POST['punt_max'];
        $porcentaje_beca = $_POST['porcentaje_beca'];
        
        if ($_POST['beca_action'] == 'Actualizar Beca') {
            // Lógica para actualizar la beca
            $data = "id_semestre='$id_semestre', punt_min='$punt_min', punt_max='$punt_max', porcentaje_beca='$porcentaje_beca'";
            $where = "id_beca=$id_beca AND estado=0";
            $query = $obj->update_data("t_rangos_becas", $data, $where);
            $res = $obj->execute_query($conn, $query);

            if ($res) {
                $_SESSION['message'] = "<div class='success'>Beca actualizada exitosamente.</div>";
            } else {
                $_SESSION['message'] = "<div class='error'>Error al actualizar la beca.</div>";
            }
        } elseif ($_POST['beca_action'] == 'Añadir Beca') {
            // Lógica para añadir una nueva beca
            // ...
        }
        
        // Redirigir para evitar reenvíos del formulario
        header("Location: " . $_SERVER['PHP_SELF'] . "?page=becas_semestres");
        exit();
    }

    // Mostrar mensajes de sesión si existen
    if (isset($_SESSION['form_submitted']) && $_SESSION['form_submitted'] === true) {
        if (isset($_SESSION['message'])) {
            echo $_SESSION['message'];
            unset($_SESSION['message']);
        }
        unset($_SESSION['form_submitted']);
    }

    try {
        // Código principal de la página
        // ...
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    // Obtener todos los semestres y verificar la cobertura de becas
    $query_all_semestres = "SELECT id_semestre, nombre FROM t_semestres WHERE estado = 0 ORDER BY fecha_inicio DESC";
    $res_all_semestres = $obj->execute_query($conn, $query_all_semestres);
    $semestres_sin_cobertura = [];
    while ($row_semestre = $obj->fetch_data($res_all_semestres)) {
        $gaps = verificarCoberturaBecas($conn, $row_semestre['id_semestre']);
        if (!empty($gaps)) {
            $semestres_sin_cobertura[$row_semestre['nombre']] = $gaps;
        }
    }
?>
<!--Body INICIA-->
<link rel="stylesheet" href="css/admin_styles.css">
<link rel="stylesheet" href="css/admin_styles2.css">

<div class="main">
    <div class="content">
        <div class="container">
            <div class="report">
                <h2>Administrador de Becas y Semestres</h2>
                
                <div class="info-box">
                    <h3>Información importante</h3>
                    <p>Esta página le permite administrar las becas y los semestres del sistema. Es crucial mantener esta información actualizada para el correcto funcionamiento del proceso de admisión.</p>
                    <ul>
                        <li>Las becas se asignan por rangos de puntaje para cada semestre.</li>
                        <li>Asegúrese de que no haya huecos en los rangos de puntaje para cada semestre.</li>
                        <li>Los semestres deben tener fechas que no se superpongan.</li>
                    </ul>
                </div>
                
                <?php
                if (!empty($semestres_sin_cobertura)) {
                    echo "<div class='alert alert-warning'>";
                    echo "<strong>Advertencia:</strong> Los siguientes semestres tienen rangos de puntaje sin cobertura de becas:<br>";
                    foreach ($semestres_sin_cobertura as $semestre => $gaps) {
                        echo "<strong>$semestre:</strong> " . implode(', ', $gaps) . "<br>";
                    }
                    echo "</div>";
                }
                ?>
                <div class="section becas-section">
                    <h3>Becas</h3>
                    <p class="info-text">Aquí puede ver y administrar las becas disponibles para cada semestre.</p>
                    <div class="header-actions">
                        <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                            <button type="button" class="btn-add" onclick="showAddBecaForm()">Añadir Beca</button>
                        <?php endif; ?>
                        <form method="get" class="filter-form">
                            <input type="hidden" name="page" value="becas_semestres">
                            <label for="filtro_semestre">Filtrar por semestre: </label>
                            <select name="filtro_semestre" id="filtro_semestre" onchange="this.form.submit()">
                                <option value="">Todos los semestres</option>
                                <?php
                                $query_semestres = "SELECT id_semestre, nombre FROM t_semestres WHERE estado = 0 ORDER BY fecha_inicio DESC";
                                $res_semestres = $obj->execute_query($conn, $query_semestres);
                                while ($row_semestre = $obj->fetch_data($res_semestres)) {
                                    $selected = (isset($_GET['filtro_semestre']) && $_GET['filtro_semestre'] == $row_semestre['id_semestre']) ? 'selected' : '';
                                    echo "<option value='{$row_semestre['id_semestre']}' {$selected}>{$row_semestre['nombre']}</option>";
                                }
                                ?>
                            </select>
                        </form>
                    </div>
                    <p class="filter-info">Use este filtro para ver las becas de un semestre específico.</p>
                    
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Nro.</th>
                                    <th>Semestre</th>
                                    <th>Puntaje Mínimo</th>
                                    <th>Puntaje Máximo</th>
                                    <th>Porcentaje de Beca</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $filtro_semestre = isset($_GET['filtro_semestre']) ? $_GET['filtro_semestre'] : '';
                                $query = "SELECT rb.*, s.nombre as nombre_semestre FROM t_rangos_becas rb 
                                          JOIN t_semestres s ON rb.id_semestre = s.id_semestre 
                                          WHERE rb.estado = 0 AND s.estado = 0";
                                if ($filtro_semestre) {
                                    $query .= " AND rb.id_semestre = '$filtro_semestre'";
                                }
                                $query .= " ORDER BY s.fecha_inicio DESC, rb.punt_min ASC";
                                $res = $obj->execute_query($conn, $query);
                                if($res === false) {
                                    echo "<tr><td colspan='6'><div class='error'>Error al obtener las becas.</div></td></tr>";
                                } else {
                                    $count_rows = $obj->num_rows($res);
                                    $sn = 1;
                                    if($count_rows > 0)
                                    {
                                        while($row = $obj->fetch_data($res))
                                        {
                                            $id_beca = $row['id_beca'];
                                            $nombre_semestre = $row['nombre_semestre'];
                                            $punt_min = $row['punt_min'];
                                            $punt_max = $row['punt_max'];
                                            $porcentaje_beca = $row['porcentaje_beca'];
                                            ?>
                                            <tr>
                                                <td data-label="Nro."><?php echo $sn++; ?>.</td>
                                                <td data-label="Semestre"><?php echo $nombre_semestre; ?></td>
                                                <td data-label="Puntaje Mínimo"><?php echo $punt_min; ?></td>
                                                <td data-label="Puntaje Máximo"><?php echo $punt_max; ?></td>
                                                <td data-label="Porcentaje de Beca"><?php echo $porcentaje_beca; ?>%</td>
                                                <td data-label="Acciones">
                                                    <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                                                        <button type="button" class="btn-update" onclick="editBeca(<?php echo $id_beca; ?>, '<?php echo $row['id_semestre']; ?>', <?php echo $punt_min; ?>, <?php echo $punt_max; ?>, <?php echo $porcentaje_beca; ?>)">Actualizar</button>
                                                        <form method="post" style="display:inline;">
                                                            <input type="hidden" name="id_beca" value="<?php echo $id_beca; ?>">
                                                            <button type="submit" name="delete_beca" class="btn-delete" onclick="return confirm('¿Estás seguro?')">Borrar</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        echo "<tr><td colspan='6'><div class='error'>No hay becas añadidas.</div></td></tr>";
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                        <p class="info-text info-text-highlight">Como superadministrador, puede añadir, actualizar o eliminar becas.</p>
                    <?php else: ?>
                        <p class="info-text info-text-highlight">Como <?php echo $_SESSION['tipo_usuario']; ?>, puede ver la información de las becas, pero no puede modificarlas.</p>
                    <?php endif; ?>
                </div>

                <div class="section semestres-section">
                    <h3>Semestres</h3>
                    <p class="info-text">Aquí puede ver y administrar los semestres del sistema.</p>
                    <div class="header-actions">
                        <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                            <button type="button" class="btn-add" onclick="showAddSemestreForm()">Añadir Semestre</button>
                        <?php endif; ?>
                        <form method="get" class="filter-form">
                            <input type="hidden" name="page" value="becas_semestres">
                            <label for="filtro_anio">Filtrar por año: </label>
                            <select name="filtro_anio" id="filtro_anio" onchange="this.form.submit()">
                                <option value="">Todos los años</option>
                                <?php
                                $query_anios = "SELECT DISTINCT YEAR(fecha_inicio) as anio FROM t_semestres WHERE estado = 0 ORDER BY anio DESC";
                                $res_anios = $obj->execute_query($conn, $query_anios);
                                while ($row_anio = $obj->fetch_data($res_anios)) {
                                    $selected = (isset($_GET['filtro_anio']) && $_GET['filtro_anio'] == $row_anio['anio']) ? 'selected' : '';
                                    echo "<option value='{$row_anio['anio']}' {$selected}>{$row_anio['anio']}</option>";
                                }
                                ?>
                            </select>
                        </form>
                    </div>
                    <p class="filter-info">Use este filtro para ver los semestres de un año específico.</p>
                    
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Nro.</th>
                                    <th>Nombre</th>
                                    <th>Fecha Inicio</th>
                                    <th>Fecha Fin</th>
                                    <th>Gestión</th>
                                    <th>Cobertura de Becas</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $filtro_anio = isset($_GET['filtro_anio']) ? $_GET['filtro_anio'] : '';
                                $query = "SELECT * FROM t_semestres WHERE estado = 0";
                                if ($filtro_anio) {
                                    $query .= " AND YEAR(fecha_inicio) = '$filtro_anio'";
                                }
                                $query .= " ORDER BY fecha_inicio DESC";
                                $res = $obj->execute_query($conn, $query);
                                if($res !== false) {
                                    $count_rows = $obj->num_rows($res);
                                    $sn = 1;
                                    if($count_rows > 0)
                                    {
                                        while($row = $obj->fetch_data($res))
                                        {
                                            $id_semestre = $row['id_semestre'];
                                            $nombre = $row['nombre'];
                                            $fecha_inicio = $row['fecha_inicio'];
                                            $fecha_fin = $row['fecha_fin'];
                                            $gestion = $row['gestion'];
                                            $cobertura_completa = verificarCoberturaBecas($conn, $id_semestre);
                                            ?>
                                            <tr>
                                                <td data-label="Nro."><?php echo $sn++; ?>.</td>
                                                <td data-label="Nombre"><?php echo htmlspecialchars($nombre); ?></td>
                                                <td data-label="Fecha Inicio"><?php echo htmlspecialchars($fecha_inicio); ?></td>
                                                <td data-label="Fecha Fin"><?php echo htmlspecialchars($fecha_fin); ?></td>
                                                <td data-label="Gestión"><?php echo htmlspecialchars($gestion); ?></td>
                                                <td data-label="Cobertura de Becas">
                                                    <?php 
                                                    if (empty($cobertura_completa)) {
                                                        echo "<span style='color: green;'>Completa</span>";
                                                    } else {
                                                        echo "<span style='color: red;'>Incompleta</span>";
                                                    }
                                                    ?>
                                                </td>
                                                <td data-label="Acciones">
                                                    <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                                                        <button type="button" class="btn-update" onclick="editSemestre(<?php echo $id_semestre; ?>, '<?php echo $nombre; ?>', '<?php echo $fecha_inicio; ?>', '<?php echo $fecha_fin; ?>', <?php echo $gestion; ?>)">Actualizar</button>
                                                        <form method="post" style="display:inline;">
                                                            <input type="hidden" name="id_semestre" value="<?php echo $id_semestre; ?>">
                                                            <button type="submit" name="delete_semestre" class="btn-delete" onclick="return confirm('¿Estás seguro?')">Borrar</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        echo "<tr><td colspan='7'><div class='error'>No hay semestres añadidos.</div></td></tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7'><div class='error'>Error al obtener los semestres.</div></td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                        <p class="info-text info-text-highlight">Como superadministrador, puede añadir, actualizar o eliminar semestres.</p>
                    <?php else: ?>
                        <p class="info-text info-text-highlight">Como <?php echo $_SESSION['tipo_usuario']; ?>, puede ver la información de los semestres, pero no puede modificarlos.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/modals.php'); ?>

<script src="js/becas_semestres.js"></script>
<!--Body FIN-->