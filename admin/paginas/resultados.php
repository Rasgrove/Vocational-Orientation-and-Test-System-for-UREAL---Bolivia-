<?php
// Configuración de paginación
$resultados_por_pagina = isset($_GET['resultados_por_pagina']) ? (int)$_GET['resultados_por_pagina'] : 15;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina_actual - 1) * $resultados_por_pagina;

function obtenerPorcentajeBeca($marcas, $conn) {
    try {
        $query = "SELECT porcentaje_beca FROM t_rangos_becas WHERE punt_min <= ? AND punt_max >= ? AND estado = 0 ORDER BY porcentaje_beca DESC LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $marcas, $marcas);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $row['porcentaje_beca'];
        }
    } catch (Exception $e) {
        error_log("Error al obtener porcentaje de beca: " . $e->getMessage());
    }
    return 0;
}

// Modificar la consulta SQL para incluir LIMIT
$t_nombre = "t_resultado_resumen";
try {
    $query = "SELECT r.*, s.nombre as semestre, c.nombre_carrera, tov.codigo_sugerido as tov_resultado
              FROM $t_nombre r
              LEFT JOIN t_semestres s ON s.id_semestre = (
                  SELECT id_semestre FROM t_semestres 
                  WHERE fecha_inicio <= r.fecha AND fecha_fin >= r.fecha AND estado = 0
                  ORDER BY fecha_inicio DESC LIMIT 1
              )
              LEFT JOIN t_estudiante e ON e.id_estudiante = r.id_estudiante AND e.estado = 0
              LEFT JOIN t_carrera c ON c.id_carrera = e.id_carrera AND c.estado = 0
              LEFT JOIN t_resultados_pov tov ON tov.id_estudiante = r.id_estudiante AND tov.estado = 0
              WHERE r.estado = 0";

    if (isset($_GET['filtro_semestre']) && $_GET['filtro_semestre'] != '') {
        $filtro_semestre = $obj->sanitize($conn, $_GET['filtro_semestre']);
        $query .= " AND s.id_semestre = '$filtro_semestre'";
    }

    $query .= " ORDER BY r.fecha DESC, r.id_resumen DESC LIMIT ?, ?";
    
    $stmt = $conn->prepare($query);
    
    if (isset($_GET['filtro_semestre']) && $_GET['filtro_semestre'] != '') {
        $stmt->bind_param("sii", $filtro_semestre, $inicio, $resultados_por_pagina);
    } else {
        $stmt->bind_param("ii", $inicio, $resultados_por_pagina);
    }
    
    $stmt->execute();
    $res = $stmt->get_result();

    // Obtener el número total de resultados
    $query_total = "SELECT COUNT(*) as total FROM $t_nombre WHERE estado = 0";
    $res_total = $obj->execute_query($conn, $query_total);
    $row_total = $obj->fetch_data($res_total);
    $total_resultados = $row_total['total'];

    // Calcular el número total de páginas
    $total_paginas = ceil($total_resultados / $resultados_por_pagina);
} catch (Exception $e) {
    error_log("Error en la consulta principal: " . $e->getMessage());
    $_SESSION['error'] = "Hubo un error al cargar los resultados. Por favor, inténtelo de nuevo más tarde.";
    header("Location: " . SITEURL . "admin/index.php");
    exit();
}
?>

<!--Body INICIA-->
<link rel="stylesheet" href="<?php echo SITEURL; ?>admin/css/admin_styles.css">
<link rel="stylesheet" href="<?php echo SITEURL; ?>admin/css/admin_styles2.css">

<style>
    .tov-column {
        background-color: #fff3cd !important; /* Color amarillo suave para la columna TOV */
    }
    .tov-only-row {
        background-color: #f8d7da !important; /* Color rojo suave para filas con solo TOV */
    }
    .tov-column.tov-only-row {
        background-color: #ffc107 !important; /* Color amarillo más intenso para la celda TOV en fila especial */
    }
</style>

<div class="main">
    <div class="content">
        <div class="container">
            <div class="results-container">
                <h2 class="admin-results-title">Administrador de Resultados PAD</h2>
                
                <div class="info-box">
                    <h3>Información importante</h3>
                    <p>Esta página le permite administrar los resultados de las pruebas PAD. Aquí puede:</p>
                    <ul>
                        <li>Ver todos los resultados de las pruebas</li>
                        <li>Filtrar resultados por nombre de estudiante, fecha, semestre y carrera</li>
                        <li>Exportar los resultados filtrados a Excel</li>
                        <?php if ($_SESSION['tipo_usuario'] != 'invitado'): ?>
                            <li>Agregar nuevos estudiantes al sistema</li>
                            <li>Modificar puntajes de los resultados existentes</li>
                        <?php endif; ?>
                        <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                            <li>Eliminar resultados del sistema</li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <?php
                if (isset($_SESSION['error'])) {
                    echo "<div class='error'>" . $_SESSION['error'] . "</div>";
                    unset($_SESSION['error']);
                }
                if (isset($_SESSION['success'])) {
                    echo "<div class='success'>" . $_SESSION['success'] . "</div>";
                    unset($_SESSION['success']);
                }
                ?>

                <div class="filters-and-actions">
                    <div class="action-buttons">
                        <?php if ($_SESSION['tipo_usuario'] != 'invitado'): ?>
                            <a href="<?php echo SITEURL; ?>admin/index.php?page=agregar_estudiante" class="btn btn-add">Agregar Estudiante</a>
                        <?php endif; ?>
                        <button type="button" id="exportExcel" class="btn btn-export">
                            <i class="fas fa-file-excel"></i> Exportar a Excel
                        </button>
                        <small class="d-block text-muted mt-1">
                            <i class="fas fa-info-circle"></i> Algunas características del libro se pueden perder si lo guarda como CSV (delimitado por comas). Para conservar estas características, guárdelo como archivo de Excel (Hoja de cálculo de Microsoft Excel (.xlsx)).
                        </small>
                    </div>
                    <p class="info-text">Use estos botones para agregar nuevos estudiantes o exportar los resultados filtrados.</p>

                    <div class="search-panel">
                        <h3>Filtros de búsqueda</h3>
                        <p class="info-text">Utilice estos filtros para encontrar resultados específicos:</p>
                        <div class="filter-row">
                            <div class="filter-group">
                                <label for="searchInput">Buscar estudiante:</label>
                                <input type="text" id="searchInput" class="search-input" placeholder="Nombre del estudiante...">
                                <p class="filter-info">Busque por nombre o apellido del estudiante</p>
                            </div>
                            <div class="filter-group">
                                <label>Rango de fechas:</label>
                                <div class="date-inputs">
                                    <input type="date" id="startDate" class="date-input">
                                    <span>a</span>
                                    <input type="date" id="endDate" class="date-input">
                                </div>
                                <p class="filter-info">Filtre por rango de fechas de la prueba</p>
                            </div>
                        </div>
                        <div class="filter-row">
                            <div class="filter-group">
                                <label for="semestreFilter">Semestre:</label>
                                <select id="semestreFilter" class="select-input">
                                    <option value="">Todos los semestres</option>
                                    <?php
                                    $query_semestres = "SELECT id_semestre, nombre FROM t_semestres WHERE estado = 0 ORDER BY fecha_inicio DESC";
                                    $res_semestres = $obj->execute_query($conn, $query_semestres);
                                    while ($row_semestre = $obj->fetch_data($res_semestres)) {
                                        echo "<option value='{$row_semestre['nombre']}'>{$row_semestre['nombre']}</option>";
                                    }
                                    ?>
                                </select>
                                <p class="filter-info">Filtre por semestre específico</p>
                            </div>
                            <div class="filter-group">
                                <label for="resultadosPorPagina">Resultados por página:</label>
                                <select id="resultadosPorPagina" class="select-input" onchange="cambiarResultadosPorPagina(this.value)">
                                    <option value="15" <?php echo $resultados_por_pagina == 15 ? 'selected' : ''; ?>>15</option>
                                    <option value="30" <?php echo $resultados_por_pagina == 30 ? 'selected' : ''; ?>>30</option>
                                    <option value="50" <?php echo $resultados_por_pagina == 50 ? 'selected' : ''; ?>>50</option>
                                    <option value="100" <?php echo $resultados_por_pagina == 100 ? 'selected' : ''; ?>>100</option>
                                </select>
                                <p class="filter-info">Ajuste la cantidad de resultados mostrados por página</p>
                            </div>
                        </div>
                        <div class="filter-row">
                            <div class="filter-group">
                                <button type="button" id="searchButton" class="btn btn-search" onclick="searchTable()">Buscar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="results-section">
                    <h3>Resultados de la búsqueda</h3>
                    <p class="info-text">Aquí se muestran los resultados de las pruebas PAD según los filtros aplicados:</p>
                    
                    <div id="noResultsMessage" style="display: none; color: red; margin-top: 10px;">
                        No se encontraron resultados para esta búsqueda.
                    </div>
                    
                    <!-- Paginación -->
                    <div class="pagination">
                        <?php if ($pagina_actual > 1): ?>
                            <a href="?page=resultados&pagina=<?php echo $pagina_actual - 1; ?>&resultados_por_pagina=<?php echo $resultados_por_pagina; ?>">&laquo; Anterior</a>
                        <?php endif; ?>

                        <?php
                        $rango = 2;
                        $inicio_rango = max(1, $pagina_actual - $rango);
                        $fin_rango = min($total_paginas, $pagina_actual + $rango);

                        if ($inicio_rango > 1) {
                            echo "<a href='?page=resultados&pagina=1&resultados_por_pagina=$resultados_por_pagina'>1</a>";
                            if ($inicio_rango > 2) {
                                echo "<span>...</span>";
                            }
                        }

                        for ($i = $inicio_rango; $i <= $fin_rango; $i++): ?>
                            <?php if ($i == $pagina_actual): ?>
                                <span class="current-page"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=resultados&pagina=<?php echo $i; ?>&resultados_por_pagina=<?php echo $resultados_por_pagina; ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor;

                        if ($fin_rango < $total_paginas) {
                            if ($fin_rango < $total_paginas - 1) {
                                echo "<span>...</span>";
                            }
                            echo "<a href='?page=resultados&pagina=$total_paginas&resultados_por_pagina=$resultados_por_pagina'>$total_paginas</a>";
                        }
                        ?>

                        <?php if ($pagina_actual < $total_paginas): ?>
                            <a href="?page=resultados&pagina=<?php echo $pagina_actual + 1; ?>&resultados_por_pagina=<?php echo $resultados_por_pagina; ?>">Siguiente &raquo;</a>
                        <?php endif; ?>
                    </div>
                    <p class="info-text info-text-subtle">Use estos botones para navegar entre las páginas de resultados.</p>
                    
                    <div class="table-responsive">
                        <table id="resultTable" class="admin-table">
                            <thead>
                                <tr>
                                    <th>Nro.</th>
                                    <th>Nombre Completo</th>
                                    <th>Fecha</th>
                                    <th>Semestre</th>
                                    <th>Carrera</th>
                                    <th class="tov-column">Resultado TOV</th>
                                    <th>Puntaje</th>
                                    <th>% Beca</th>
                                    <?php if ($_SESSION['tipo_usuario'] != 'invitado'): ?>
                                        <th>Acciones</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sn = $inicio + 1;
                                if($res !== false && $res->num_rows > 0)
                                {
                                    while($row = $res->fetch_assoc())
                                    {
                                        $id_resumen = $row['id_resumen'];
                                        $id_estudiante = $row['id_estudiante'];
                                        $marcas = $row['marcas'];
                                        $fecha = $row['fecha'];
                                        $semestre = $row['semestre'] ?? 'No asignado';
                                        $carrera = $row['nombre_carrera'] ?? 'No asignada';
                                        
                                        try {
                                            // Obtener información del estudiante
                                            $query_estudiante = "SELECT CONCAT(est_apellidos, ' ', est_nombres) AS nombre_completo 
                                                                 FROM t_estudiante 
                                                                 WHERE id_estudiante = ? AND estado = 0";
                                            $stmt_estudiante = $conn->prepare($query_estudiante);
                                            $stmt_estudiante->bind_param("i", $id_estudiante);
                                            $stmt_estudiante->execute();
                                            $res_estudiante = $stmt_estudiante->get_result();
                                            $row_estudiante = $res_estudiante->fetch_assoc();
                                            
                                            // Si el estudiante existe, usar su nombre. Si no, mostrar "Estudiante eliminado"
                                            $nombre_completo = $row_estudiante ? $row_estudiante['nombre_completo'] : 'Estudiante eliminado';
                                            
                                            // Obtener el nombre de la prueba
                                            $query_prueba = "SELECT prueba_nombre FROM t_prueba WHERE id_prueba = (SELECT prueba FROM t_estudiante WHERE id_estudiante = ? AND estado = 0)";
                                            $stmt_prueba = $conn->prepare($query_prueba);
                                            $stmt_prueba->bind_param("i", $id_estudiante);
                                            $stmt_prueba->execute();
                                            $res_prueba = $stmt_prueba->get_result();
                                            $row_prueba = $res_prueba->fetch_assoc();
                                            $prueba_name = $row_prueba ? $row_prueba['prueba_nombre'] : 'Prueba no disponible';
                                        } catch (Exception $e) {
                                            error_log("Error al obtener datos adicionales: " . $e->getMessage());
                                            $nombre_completo = 'Error al obtener datos';
                                            $prueba_name = 'Error al obtener datos';
                                        }
                                        
                                        $porcentaje_beca = obtenerPorcentajeBeca($marcas, $conn);
                                        ?>
                                        <tr <?php echo ($nombre_completo === 'Estudiante eliminado') ? 'class="estudiante-eliminado"' : ''; ?>>
                                            <td data-label="Nro."><?php echo $sn++; ?>. </td>
                                            <td data-label="Nombre Completo"><?php echo htmlspecialchars($nombre_completo); ?></td>
                                            <td data-label="Fecha"><?php echo htmlspecialchars($fecha); ?></td>
                                            <td data-label="Semestre"><?php echo htmlspecialchars($semestre); ?></td>
                                            <td data-label="Carrera"><?php echo htmlspecialchars($row['nombre_carrera'] ?? 'N/A'); ?></td>
                                            <td class="tov-column" data-label="Resultado TOV">
                                                <?php 
                                                    $tov = $row['tov_resultado'];
                                                    echo ($tov !== null && $tov !== '') ? htmlspecialchars($tov) : 'N/A';
                                                ?>
                                            </td>
                                            <td data-label="Puntaje"><?php echo htmlspecialchars($marcas); ?></td>
                                            <td data-label="% Beca"><?php echo htmlspecialchars($porcentaje_beca); ?>%</td>
                                            <?php if ($_SESSION['tipo_usuario'] != 'invitado'): ?>
                                                <td data-label="Acciones">
                                                    <a href="<?php echo SITEURL; ?>admin/index.php?page=ver_resultado&id_estudiante=<?php echo $id_estudiante; ?>&fecha=<?php echo $fecha; ?>"><button type="button" class="btn-update">Ver</button></a> 
                                                    <a href="<?php echo SITEURL; ?>admin/index.php?page=modificar_resultado&id_resumen=<?php echo $id_resumen; ?>&id_estudiante=<?php echo $id_estudiante; ?>&fecha=<?php echo $fecha; ?>"><button type="button" class="btn-edit">Modificar Puntaje</button></a>
                                                    <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                                                        <a href="<?php echo SITEURL; ?>admin/paginas/eliminar_resultado.php?id_resumen=<?php echo $id_resumen; ?>&id_estudiante=<?php echo $id_estudiante; ?>&fecha=<?php echo $fecha; ?>" onclick="return confirm('¿Está seguro de que desea eliminar este resultado?');"><button type="button" class="btn-delete">Borrar</button></a>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <?php
                                    }
                                }
                                else
                                {
                                    echo "<tr><td colspan='9'><span class='error'>No se encontraron resultados.</span></td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                    <p class="info-text info-text-highlight">Como superadministrador, puede ver, modificar y eliminar todos los resultados.</p>
                <?php elseif ($_SESSION['tipo_usuario'] == 'admin'): ?>
                    <p class="info-text info-text-highlight">Como administrador, puede ver y modificar los resultados, pero no puede eliminarlos.</p>
                <?php else: ?>
                    <p class="info-text info-text-highlight">Como invitado, puede ver los resultados, pero no puede modificarlos ni eliminarlos.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function searchTable() {
    var input, startDate, endDate, semestreFilter, filter, table, tr, td, i, txtValue, dateValue, semestreValue;
    input = document.getElementById("searchInput");
    startDate = new Date(document.getElementById("startDate").value);
    endDate = new Date(document.getElementById("endDate").value);
    semestreFilter = document.getElementById("semestreFilter").value;
    filter = input.value.toUpperCase();
    table = document.getElementById("resultTable");
    tr = table.getElementsByTagName("tr");

    var visibleRows = 0;
    var noResultsRow = document.getElementById("noResultsRow");
    if (noResultsRow) {
        noResultsRow.remove();
    }

    for (i = 1; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td");
        if (td.length > 0) {
            txtValue = td[1].textContent || td[1].innerText; // Nombre completo
            dateValue = new Date(td[2].textContent || td[2].innerText); // Fecha
            semestreValue = td[3].textContent || td[3].innerText; // Semestre
            
            var nameMatch = txtValue.toUpperCase().indexOf(filter) > -1;
            var dateInRange = true;
            var semestreMatch = semestreFilter === "" || semestreValue === semestreFilter;
            
            if (!isNaN(startDate.getTime()) && !isNaN(endDate.getTime())) {
                dateInRange = dateValue >= startDate && dateValue <= endDate;
            } else if (!isNaN(startDate.getTime())) {
                dateInRange = dateValue >= startDate;
            } else if (!isNaN(endDate.getTime())) {
                dateInRange = dateValue <= endDate;
            }

            if ((filter === "" || nameMatch) && dateInRange && semestreMatch) {
                tr[i].style.display = "";
                visibleRows++;
            } else {
                tr[i].style.display = "none";
            }
        }
    }

    if (visibleRows === 0) {
        var noResultsRow = table.insertRow();
        noResultsRow.id = "noResultsRow";
        var cell = noResultsRow.insertCell(0);
        cell.colSpan = 8; // Ajusta este número al número total de columnas en tu tabla
        cell.innerHTML = "<div class='error'>No se encontraron resultados que coincidan con los criterios de búsqueda.</div>";
    }
}

document.getElementById('exportExcel').addEventListener('click', function() {
    var table = document.getElementById('resultTable');
    var rows = table.querySelectorAll('tr');
    
    var data = [];
    var hasData = false;

    // Primero, agregamos los encabezados
    var headers = [];
    var headerCells = rows[0].querySelectorAll('th');
    // Excluir la última columna (acciones)
    for (var i = 0; i < headerCells.length - 1; i++) {
        headers.push(headerCells[i].innerText.trim());
    }
    data.push(headers);

    // Luego, agregamos las filas de datos
    for (var i = 1; i < rows.length; i++) {
        if (rows[i].style.display !== 'none' && !rows[i].classList.contains('no-results-row')) {
            var cells = rows[i].querySelectorAll('td');
            var rowData = [];
            // Excluir la última columna (acciones)
            for (var j = 0; j < cells.length - 1; j++) {
                rowData.push(cells[j].innerText.trim());
            }
            if (rowData.length > 0) {
                data.push(rowData);
                hasData = true;
            }
        }
    }

    if (!hasData) {
        alert('No hay datos para exportar. Por favor, asegúrese de que haya resultados visibles en la tabla.');
        return;
    }

    fetch('<?php echo SITEURL; ?>admin/paginas/exportar_excel.php', {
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
        a.download = 'resultados_pad_' + new Date().toISOString().slice(0,19).replace(/:/g, '-') + '.csv';
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al exportar: ' + error.message);
    });
});

function cambiarResultadosPorPagina(valor) {
    window.location.href = '?page=resultados&pagina=1&resultados_por_pagina=' + valor;
}
</script>
<!--Body FIN-->