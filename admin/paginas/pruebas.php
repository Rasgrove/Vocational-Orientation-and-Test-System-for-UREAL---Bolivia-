<!--Body INICIA-->
<link rel="stylesheet" href="<?php echo SITEURL; ?>admin/css/admin_styles.css">
<link rel="stylesheet" href="<?php echo SITEURL; ?>admin/css/admin_styles2.css">

<?php
// Configuración de paginación
$pruebas_por_pagina = isset($_GET['pruebas_por_pagina']) ? (int)$_GET['pruebas_por_pagina'] : 5;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina_actual - 1) * $pruebas_por_pagina;

// Modificar la consulta SQL para incluir LIMIT y JOIN con t_semestres
$query = "SELECT p.*, s.nombre as semestre, s.fecha_fin as semestre_fecha_fin 
          FROM t_prueba p
          LEFT JOIN t_semestres s ON s.id_semestre = p.id_semestre AND s.estado = 0
          WHERE p.estado = 0";

if (isset($_GET['filtro_semestre']) && $_GET['filtro_semestre'] != '') {
    $filtro_semestre = $obj->sanitize($conn, $_GET['filtro_semestre']);
    $query .= " AND s.id_semestre = '$filtro_semestre'";
}

if (isset($_GET['filtro_activo']) && $_GET['filtro_activo'] != '') {
    $filtro_activo = $obj->sanitize($conn, $_GET['filtro_activo']);
    $query .= " AND p.activado = '$filtro_activo'";
}

// Nuevo filtro por nombre de prueba
if (isset($_GET['filtro_nombre']) && $_GET['filtro_nombre'] != '') {
    $filtro_nombre = $obj->sanitize($conn, $_GET['filtro_nombre']);
    $query .= " AND p.prueba_nombre LIKE '%$filtro_nombre%'";
}

$query .= " ORDER BY p.id_prueba DESC LIMIT $inicio, $pruebas_por_pagina";
$res = $obj->execute_query($conn, $query);

// Obtener el número total de pruebas (considerando los filtros)
$query_total = "SELECT COUNT(*) as total FROM t_prueba p LEFT JOIN t_semestres s ON s.id_semestre = p.id_semestre AND s.estado = 0 WHERE p.estado = 0";
if (isset($_GET['filtro_semestre']) && $_GET['filtro_semestre'] != '') {
    $query_total .= " AND s.id_semestre = '$filtro_semestre'";
}
if (isset($_GET['filtro_activo']) && $_GET['filtro_activo'] != '') {
    $query_total .= " AND p.activado = '$filtro_activo'";
}
if (isset($_GET['filtro_nombre']) && $_GET['filtro_nombre'] != '') {
    $query_total .= " AND p.prueba_nombre LIKE '%$filtro_nombre%'";
}
$res_total = $obj->execute_query($conn, $query_total);
$row_total = $obj->fetch_data($res_total);
$total_pruebas = $row_total['total'];

// Calcular el número total de páginas
$total_paginas = ceil($total_pruebas / $pruebas_por_pagina);

// Consulta para obtener todas las pruebas con su información de preguntas
$query_pruebas = "SELECT p.id_prueba, p.prueba_nombre, p.preguntasxset, p.total_verbal, p.total_logica,
                         COUNT(CASE WHEN pr.categoria = 'verbal' AND pr.estado = 0 THEN 1 END) as preguntas_verbal,
                         COUNT(CASE WHEN pr.categoria = 'logica' AND pr.estado = 0 THEN 1 END) as preguntas_logica
                  FROM t_prueba p
                  LEFT JOIN t_pregunta pr ON p.id_prueba = pr.prueba
                  WHERE p.estado = 0
                  GROUP BY p.id_prueba";
$res_pruebas = $obj->execute_query($conn, $query_pruebas);

$mensajes_pruebas = [];
$pruebas_incompletas = [];

while ($row_prueba = $obj->fetch_data($res_pruebas)) {
    $id_prueba = $row_prueba['id_prueba'];
    $prueba_nombre = $row_prueba['prueba_nombre'];
    $total_requerido = $row_prueba['preguntasxset'];
    $verbal_requerido = $row_prueba['total_verbal'];
    $logica_requerido = $row_prueba['total_logica'];
    $verbal_actual = $row_prueba['preguntas_verbal'];
    $logica_actual = $row_prueba['preguntas_logica'];

    if ($verbal_actual < $verbal_requerido || $logica_actual < $logica_requerido) {
        $mensaje = "$prueba_nombre: ";
        if ($verbal_actual < $verbal_requerido) {
            $mensaje .= "Faltan " . ($verbal_requerido - $verbal_actual) . " preguntas verbales. ";
        }
        if ($logica_actual < $logica_requerido) {
            $mensaje .= "Faltan " . ($logica_requerido - $logica_actual) . " preguntas lógicas. ";
        }
        $mensajes_pruebas[] = $mensaje;
        $pruebas_incompletas[] = $id_prueba;
    }
}

// Verificar si hay pruebas activas
$query_pruebas_activas = "SELECT COUNT(*) as total_activas FROM t_prueba WHERE activado = 'si' AND estado = 0";
$res_pruebas_activas = $obj->execute_query($conn, $query_pruebas_activas);
$row_pruebas_activas = $obj->fetch_data($res_pruebas_activas);
$total_pruebas_activas = $row_pruebas_activas['total_activas'];
?>

<div class="main">
    <div class="content">
        <div class="container">
            <div class="report">
                <h2>Administrador de Pruebas</h2>
                
                <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                    <div class="header-actions">
                        <a href="<?php echo SITEURL; ?>admin/index.php?page=agregar_prueba">
                            <button type="button" class="btn-add">Añadir Prueba</button>
                        </a>
                    </div>
                    <p class="info-text info-text-highlight">Como superadministrador, puedes añadir nuevas pruebas al sistema.</p>
                <?php endif; ?>
                
                <?php if (!empty($mensajes_pruebas)): ?>
                    <div class="alert alert-warning">
                        <h3>Atención: Las siguientes pruebas no tienen suficientes preguntas asignadas:</h3>
                        <ul>
                            <?php foreach ($mensajes_pruebas as $mensaje): ?>
                                <li><?php echo $mensaje; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Alerta mejorada sobre asignación automática de estudiantes -->
                <div class="alert alert-info">
                    <h3>Importante: Asignación automática de estudiantes</h3>
                    <p>Cuando un estudiante se registra por sí mismo en el sistema:</p>
                    <ul>
                        <li>Si hay una única prueba activa, el estudiante será asignado automáticamente a esa prueba.</li>
                        <li>Si hay múltiples pruebas activas o ninguna prueba activa, el estudiante quedará sin asignar y requerirá asignación manual.</li>
                    </ul>
                    <p><strong>Recomendación:</strong> Mantenga siempre una sola prueba activa para garantizar la asignación automática correcta de los nuevos estudiantes.</p>
                </div>

                <!-- Información adicional para el usuario -->
                <div class="info-box">
                    <h3>Información importante</h3>
                    <p>Es crucial actualizar periódicamente las pruebas para asegurar que estén asignadas al semestre correcto. Esto determina en qué semestre estará activa cada prueba y si los datos de becas se aplican al semestre deseado.</p>
                    <p>Funcionamiento de esta página:</p>
                    <ul>
                        <li>Aquí puede ver todas las pruebas disponibles en el sistema.</li>
                        <li>Puede añadir nuevas pruebas, actualizar las existentes o eliminarlas.</li>
                        <li>Use los filtros para buscar pruebas específicas por semestre o estado de activación.</li>
                        <li>El estado de la prueba indica si está actualmente activa y si pertenece al semestre en curso.</li>
                        <li>Las pruebas activas de semestres pasados se marcarán en rojo para su atención.</li>
                        <li>NO PUEDE HABER MÁS DE UNA PRUEBA ACTIVA A LA VEZ.</li>
                    </ul>
                </div>

                <?php 
                    if(isset($_SESSION['add']))
                    {
                        echo $_SESSION['add'];
                        unset($_SESSION['add']);
                    }
                    if(isset($_SESSION['update']))
                    {
                        echo $_SESSION['update'];
                        unset($_SESSION['update']);
                    }
                    if(isset($_SESSION['delete']))
                    {
                        echo $_SESSION['delete'];
                        unset($_SESSION['delete']);
                    }
                ?>
                
                <!-- Sección de filtros de búsqueda -->
                <section class="search-section">
                    <h3>Filtros de búsqueda</h3>
                    <div class="search-panel">
                        <p class="info-text">Utilice estos filtros para encontrar pruebas específicas:</p>
                        <div class="filter-row">
                            <div class="filter-group">
                                <label for="semestreFilter">Semestre:</label>
                                <select id="semestreFilter" class="select-input">
                                    <option value="">Todos los semestres</option>
                                    <?php
                                    $query_semestres = "SELECT id_semestre, nombre FROM t_semestres ORDER BY fecha_inicio DESC";
                                    $res_semestres = $obj->execute_query($conn, $query_semestres);
                                    while ($row_semestre = $obj->fetch_data($res_semestres)) {
                                        $selected = (isset($_GET['filtro_semestre']) && $_GET['filtro_semestre'] == $row_semestre['id_semestre']) ? 'selected' : '';
                                        echo "<option value='{$row_semestre['id_semestre']}' {$selected}>{$row_semestre['nombre']}</option>";
                                    }
                                    ?>
                                </select>
                                <p class="filter-info">Filtra las pruebas por semestre</p>
                            </div>
                            <div class="filter-group">
                                <label for="activoFilter">Activo:</label>
                                <select id="activoFilter" class="select-input">
                                    <option value="">Todos</option>
                                    <option value="si" <?php echo (isset($_GET['filtro_activo']) && $_GET['filtro_activo'] == 'si') ? 'selected' : ''; ?>>Sí</option>
                                    <option value="no" <?php echo (isset($_GET['filtro_activo']) && $_GET['filtro_activo'] == 'no') ? 'selected' : ''; ?>>No</option>
                                </select>
                                <p class="filter-info">Muestra pruebas activas o inactivas</p>
                            </div>
                            <div class="filter-group">
                                <label for="nombreFilter">Nombre de la prueba:</label>
                                <input type="text" id="nombreFilter" class="select-input" value="<?php echo isset($_GET['filtro_nombre']) ? htmlspecialchars($_GET['filtro_nombre']) : ''; ?>">
                                <p class="filter-info">Busca por nombre de prueba</p>
                            </div>
                            <div class="filter-group">
                                <label for="pruebasPorPagina">Pruebas por página:</label>
                                <select id="pruebasPorPagina" class="select-input" onchange="cambiarPruebasPorPagina(this.value)">
                                    <option value="5" <?php echo $pruebas_por_pagina == 5 ? 'selected' : ''; ?>>5</option>
                                    <option value="10" <?php echo $pruebas_por_pagina == 10 ? 'selected' : ''; ?>>10</option>
                                    <option value="20" <?php echo $pruebas_por_pagina == 20 ? 'selected' : ''; ?>>20</option>
                                    <option value="50" <?php echo $pruebas_por_pagina == 50 ? 'selected' : ''; ?>>50</option>
                                </select>
                                <p class="filter-info">Ajusta el número de pruebas mostradas</p>
                            </div>
                            <div class="filter-group">
                                <label>&nbsp;</label>
                                <button type="button" id="searchButton" class="btn btn-search" onclick="searchTable()">Buscar</button>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Sección de tabla de resultados -->
                <section class="results-section">
                    <h3>Resultados de la búsqueda</h3>
                    <!-- Paginación -->
                    <div class="pagination">
                        <?php if ($pagina_actual > 1): ?>
                            <a href="?page=pruebas&pagina=<?php echo $pagina_actual - 1; ?>&pruebas_por_pagina=<?php echo $pruebas_por_pagina; ?>">&laquo; Anterior</a>
                        <?php endif; ?>

                        <?php
                        $rango = 2;
                        $inicio_rango = max(1, $pagina_actual - $rango);
                        $fin_rango = min($total_paginas, $pagina_actual + $rango);

                        if ($inicio_rango > 1) {
                            echo "<a href='?page=pruebas&pagina=1&pruebas_por_pagina=$pruebas_por_pagina'>1</a>";
                            if ($inicio_rango > 2) {
                                echo "<span>...</span>";
                            }
                        }

                        for ($i = $inicio_rango; $i <= $fin_rango; $i++): ?>
                            <?php if ($i == $pagina_actual): ?>
                                <span class="current-page"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=pruebas&pagina=<?php echo $i; ?>&pruebas_por_pagina=<?php echo $pruebas_por_pagina; ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor;

                        if ($fin_rango < $total_paginas) {
                            if ($fin_rango < $total_paginas - 1) {
                                echo "<span>...</span>";
                            }
                            echo "<a href='?page=pruebas&pagina=$total_paginas&pruebas_por_pagina=$pruebas_por_pagina'>$total_paginas</a>";
                        }
                        ?>

                        <?php if ($pagina_actual < $total_paginas): ?>
                            <a href="?page=pruebas&pagina=<?php echo $pagina_actual + 1; ?>&pruebas_por_pagina=<?php echo $pruebas_por_pagina; ?>">Siguiente &raquo;</a>
                        <?php endif; ?>
                    </div>
                    <p class="info-text info-text-subtle">Utilice estos botones para navegar entre las páginas de resultados.</p>
                    
                    <div class="table-responsive">
                        <table class="admin-table" id="testTable">
                            <tr>
                                <th>Nro.</th>
                                <th>Título de Prueba</th>
                                <th>Minutos de Duración</th>
                                <th>Preguntas por Prueba</th>
                                <th>Preguntas Disponibles</th>
                                <th>Semestre</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                            
                            <?php 
                                $sn = $inicio + 1;
                                $fecha_actual = new DateTime();
                                if($res !== false && $obj->num_rows($res) > 0)
                                {
                                    while($row = $obj->fetch_data($res))
                                    {
                                        $id_prueba = $row['id_prueba'];
                                        $prueba_nombre = $row['prueba_nombre'];
                                        $duracion = $row['duracion'];
                                        $preguntasxset = $row['preguntasxset'];
                                        $activado = $row['activado'];
                                        $semestre = $row['semestre'];
                                        $fecha_fin_semestre = new DateTime($row['semestre_fecha_fin']);

                                        // Obtener el total de preguntas disponibles
                                        $query_preguntas = "SELECT COUNT(*) as total FROM t_pregunta WHERE prueba = $id_prueba AND estado = 0";
                                        $res_preguntas = $obj->execute_query($conn, $query_preguntas);
                                        $row_preguntas = $obj->fetch_data($res_preguntas);
                                        $total_preguntas = $row_preguntas['total'];

                                        $mensaje_estado = '';
                                        if ($activado == 'si') {
                                            if ($fecha_actual > $fecha_fin_semestre) {
                                                $mensaje_estado = "<span style='color: orange;'>Prueba activa de un semestre pasado</span>";
                                            } else {
                                                $mensaje_estado = "<span style='color: green;'>Prueba actualmente activa</span>";
                                            }
                                        } else {
                                            $mensaje_estado = "<span style='color: red;'>Prueba inactiva</span>";
                                        }

                                        $clase_fila = in_array($id_prueba, $pruebas_incompletas) ? 'class="fila-incompleta"' : '';
                                        ?>
                                        <tr <?php echo $clase_fila; ?>>
                                            <td><?php echo $sn++; ?>. </td>
                                            <td><?php echo $prueba_nombre; ?></td>
                                            <td><?php echo $duracion; ?></td>
                                            <td><?php echo $preguntasxset; ?></td>
                                            <td><?php echo $total_preguntas; ?></td>
                                            <td><?php echo $semestre ? $semestre : 'No asignado'; ?></td>
                                            <td><?php echo $mensaje_estado; ?></td>
                                            <td>
                                                <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                                                    <a href="<?php echo SITEURL; ?>admin/index.php?page=actualizar_prueba&id=<?php echo $id_prueba; ?>"><button type="button" class="btn-update">Actualizar</button></a> 
                                                    <a href="<?php echo SITEURL; ?>admin/paginas/borrar.php?id=<?php echo $id_prueba; ?>&page=pruebas"><button type="button" class="btn-delete" onclick="return confirm('¿Estás seguro?')">Borrar</button></a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                else
                                {
                                    echo "<tr><td colspan='8'><div class='error'>No hay pruebas añadidas.</div></td></tr>";
                                }
                            ?>
                        </table>
                    </div>

                    <!-- Paginación (repetida al final de la tabla) -->
                    <div class="pagination">
                        <?php if ($pagina_actual > 1): ?>
                            <a href="?page=pruebas&pagina=<?php echo $pagina_actual - 1; ?>&pruebas_por_pagina=<?php echo $pruebas_por_pagina; ?>">&laquo; Anterior</a>
                        <?php endif; ?>

                        <?php
                        $rango = 2;
                        $inicio_rango = max(1, $pagina_actual - $rango);
                        $fin_rango = min($total_paginas, $pagina_actual + $rango);

                        if ($inicio_rango > 1) {
                            echo "<a href='?page=pruebas&pagina=1&pruebas_por_pagina=$pruebas_por_pagina'>1</a>";
                            if ($inicio_rango > 2) {
                                echo "<span>...</span>";
                            }
                        }

                        for ($i = $inicio_rango; $i <= $fin_rango; $i++): ?>
                            <?php if ($i == $pagina_actual): ?>
                                <span class="current-page"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=pruebas&pagina=<?php echo $i; ?>&pruebas_por_pagina=<?php echo $pruebas_por_pagina; ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor;

                        if ($fin_rango < $total_paginas) {
                            if ($fin_rango < $total_paginas - 1) {
                                echo "<span>...</span>";
                            }
                            echo "<a href='?page=pruebas&pagina=$total_paginas&pruebas_por_pagina=$pruebas_por_pagina'>$total_paginas</a>";
                        }
                        ?>

                        <?php if ($pagina_actual < $total_paginas): ?>
                            <a href="?page=pruebas&pagina=<?php echo $pagina_actual + 1; ?>&pruebas_por_pagina=<?php echo $pruebas_por_pagina; ?>">Siguiente &raquo;</a>
                        <?php endif; ?>
                    </div>
                </section>

                <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                    <p class="info-text info-text-highlight">Como superadministrador, puede actualizar la información de las pruebas o eliminarlas del sistema.</p>
                <?php elseif ($_SESSION['tipo_usuario'] == 'admin' || $_SESSION['tipo_usuario'] == 'invitado'): ?>
                    <p class="info-text info-text-highlight">Como <?php echo $_SESSION['tipo_usuario']; ?>, puede ver la información de las pruebas, pero no puede modificarlas.</p>
                <?php endif; ?>

                <?php
                // Alerta si no hay pruebas disponibles o si no hay pruebas activas
                if($res !== false && $obj->num_rows($res) == 0) {
                    echo "<script>
                        alert('Atención: No hay pruebas disponibles en el sistema. Por favor, añada al menos una prueba.');
                    </script>";
                } elseif ($total_pruebas_activas == 0) {
                    echo "<script>
                        alert('Atención: No hay pruebas activas en el sistema. Por favor, active al menos una prueba para permitir la asignación automática de estudiantes.');
                    </script>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<style>
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
}
.alert-warning {
    color: #8a6d3b;
    background-color: #fcf8e3;
    border-color: #faebcc;
}
.alert-info {
    color: #31708f;
    background-color: #d9edf7;
    border-color: #bce8f1;
}
.fila-incompleta {
    background-color: #fff3cd;
}
</style>

<script>
function searchTable() {
    var semestreFilter = document.getElementById("semestreFilter").value;
    var activoFilter = document.getElementById("activoFilter").value;
    var nombreFilter = document.getElementById("nombreFilter").value;
    var url = '?page=pruebas&pagina=1&pruebas_por_pagina=<?php echo $pruebas_por_pagina; ?>';
    
    if (semestreFilter) {
        url += '&filtro_semestre=' + semestreFilter;
    }
    if (activoFilter) {
        url += '&filtro_activo=' + activoFilter;
    }
    if (nombreFilter) {
        url += '&filtro_nombre=' + encodeURIComponent(nombreFilter);
    }
    
    window.location.href = url;
}

function cambiarPruebasPorPagina(valor) {
    window.location.href = '?page=pruebas&pagina=1&pruebas_por_pagina=' + valor;
}
</script>
<!--Body FIN-->