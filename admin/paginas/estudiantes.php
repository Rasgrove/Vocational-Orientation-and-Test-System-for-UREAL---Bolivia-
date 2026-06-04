<!--Body INICIA-->
<link rel="stylesheet" href="<?php echo SITEURL; ?>admin/css/admin_styles.css">
<?php
// Configuración de paginación
$estudiantes_por_pagina = isset($_GET['estudiantes_por_pagina']) ? (int)$_GET['estudiantes_por_pagina'] : 5;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina_actual - 1) * $estudiantes_por_pagina;

// Modificar la consulta SQL para incluir LIMIT
$t_nombre = "t_estudiante";
$query = "SELECT e.*, s.nombre as semestre 
          FROM $t_nombre e
          LEFT JOIN t_semestres s ON s.id_semestre = (
              SELECT id_semestre FROM t_semestres 
              WHERE fecha_inicio <= e.fecha AND fecha_fin >= e.fecha 
              AND estado = 0
              ORDER BY fecha_inicio DESC LIMIT 1
          )
          WHERE e.estado = 0";

if (isset($_GET['filtro_semestre']) && $_GET['filtro_semestre'] != '') {
    $filtro_semestre = $obj->sanitize($conn, $_GET['filtro_semestre']);
    $query .= " AND s.id_semestre = '$filtro_semestre'";
}

$query .= " ORDER BY e.id_estudiante DESC LIMIT $inicio, $estudiantes_por_pagina";
$res = $obj->execute_query($conn, $query);

// Obtener el número total de estudiantes
$query_total = "SELECT COUNT(*) as total FROM $t_nombre WHERE estado = 0";
$res_total = $obj->execute_query($conn, $query_total);
$row_total = $obj->fetch_data($res_total);
$total_estudiantes = $row_total['total'];

// Calcular el número total de páginas
$total_paginas = ceil($total_estudiantes / $estudiantes_por_pagina);
?>

<div class="main">
    <div class="content">
        <div class="container">
            <div class="students-container">
                <h2 class="admin-students-title">Administrador de Estudiantes</h2>
                
                <?php if ($_SESSION['tipo_usuario'] == 'superadmin' || $_SESSION['tipo_usuario'] == 'admin'): ?>
                    <div class="header-actions">
                        <a href="<?php echo SITEURL; ?>admin/index.php?page=agregar_estudiante">
                            <button type="button" class="btn-add">Agregar Estudiante</button>
                        </a>
                    </div>
                    <p class="info-text info-text-highlight">Como administrador, puedes agregar nuevos estudiantes al sistema.</p>
                <?php endif; ?>

                <div class="action-buttons">
                    <button type="button" id="exportExcel" class="btn btn-export">
                        <i class="fas fa-file-excel"></i> Exportar a Excel
                    </button>
                    <small class="d-block text-muted mt-1">
                        <i class="fas fa-info-circle"></i> Algunas características del libro se pueden perder si lo guarda como CSV (delimitado por comas). Para conservar estas características, guárdelo como archivo de Excel (Hoja de cálculo de Microsoft Excel (.xlsx)).
                    </small>
                </div>
                <p class="info-text">Exporta la lista de estudiantes filtrada a un archivo Excel.</p>

                <div class="search-panel">
                    <h3>Filtros de búsqueda</h3>
                    <p class="info-text">Utiliza estos filtros para encontrar estudiantes específicos:</p>
                    <div class="filter-row">
                        <div class="filter-group">
                            <label for="searchInput">Buscar estudiante:</label>
                            <input type="text" id="searchInput" class="search-input" placeholder="Nombre del estudiante...">
                            <p class="filter-info">Ingresa el nombre o apellido del estudiante</p>
                        </div>
                        <div class="filter-group">
                            <label>Rango de fechas:</label>
                            <div class="date-inputs">
                                <input type="date" id="startDate" class="date-input">
                                <span>a</span>
                                <input type="date" id="endDate" class="date-input">
                            </div>
                            <p class="filter-info">Selecciona un rango de fechas de registro</p>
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
                            <p class="filter-info">Filtra por semestre específico</p>
                        </div>
                        <div class="filter-group">
                            <label for="estudiantesPorPagina">Estudiantes por página:</label>
                            <select id="estudiantesPorPagina" class="select-input" onchange="cambiarEstudiantesPorPagina(this.value)">
                                <option value="5" <?php echo $estudiantes_por_pagina == 5 ? 'selected' : ''; ?>>5</option>
                                <option value="10" <?php echo $estudiantes_por_pagina == 10 ? 'selected' : ''; ?>>10</option>
                                <option value="20" <?php echo $estudiantes_por_pagina == 20 ? 'selected' : ''; ?>>20</option>
                                <option value="50" <?php echo $estudiantes_por_pagina == 50 ? 'selected' : ''; ?>>50</option>
                                <option value="100" <?php echo $estudiantes_por_pagina == 100 ? 'selected' : ''; ?>>100</option>
                            </select>
                            <p class="filter-info">Ajusta la cantidad de estudiantes mostrados por página</p>
                        </div>
                        <div class="filter-group">
                            <button type="button" id="searchButton" class="btn btn-search" onclick="searchTable()">Buscar</button>
                        </div>
                    </div>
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
                
                <!-- Paginación movida arriba de la tabla -->
                <div class="pagination">
                    <?php if ($pagina_actual > 1): ?>
                        <a href="?page=estudiantes&pagina=<?php echo $pagina_actual - 1; ?>&estudiantes_por_pagina=<?php echo $estudiantes_por_pagina; ?>">&laquo; Anterior</a>
                    <?php endif; ?>

                    <?php
                    $rango = 2;
                    $inicio_rango = max(1, $pagina_actual - $rango);
                    $fin_rango = min($total_paginas, $pagina_actual + $rango);

                    if ($inicio_rango > 1) {
                        echo "<a href='?page=estudiantes&pagina=1&estudiantes_por_pagina=$estudiantes_por_pagina'>1</a>";
                        if ($inicio_rango > 2) {
                            echo "<span>...</span>";
                        }
                    }

                    for ($i = $inicio_rango; $i <= $fin_rango; $i++): ?>
                        <?php if ($i == $pagina_actual): ?>
                            <span class="current-page"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=estudiantes&pagina=<?php echo $i; ?>&estudiantes_por_pagina=<?php echo $estudiantes_por_pagina; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor;

                    if ($fin_rango < $total_paginas) {
                        if ($fin_rango < $total_paginas - 1) {
                            echo "<span>...</span>";
                        }
                        echo "<a href='?page=estudiantes&pagina=$total_paginas&estudiantes_por_pagina=$estudiantes_por_pagina'>$total_paginas</a>";
                    }
                    ?>

                    <?php if ($pagina_actual < $total_paginas): ?>
                        <a href="?page=estudiantes&pagina=<?php echo $pagina_actual + 1; ?>&estudiantes_por_pagina=<?php echo $estudiantes_por_pagina; ?>">Siguiente &raquo;</a>
                    <?php endif; ?>
                </div>
                <p class="info-text info-text-subtle">Utiliza estos botones para navegar entre las páginas de resultados.</p>

                <div class="table-responsive">
                    <table id="studentTable">
                        <thead>
                            <tr>
                                <th>Nro.</th>
                                <?php if ($_SESSION['tipo_usuario'] != 'invitado'): ?>
                                    <th>Acciones</th>
                                <?php endif; ?>
                                <th>Nombre Completo</th>
                                <th>Email</th>
                                <th>Nombre de Usuario</th>
                                <th>Contacto</th>
                                <th>Género</th>
                                <th>Prueba</th>
                                <th>Activo?</th>
                                <th>Fecha de Registro</th>
                                <th>CI</th>
                                <th>Edad</th>
                                <th>Celular de Referencia</th>
                                <th>Instagram</th>
                                <th>Colegio</th>
                                <th>Ocupación Padre</th>
                                <th>Ingreso Padre</th>
                                <th>Ocupación Madre</th>
                                <th>Ingreso Madre</th>
                                <th>Semestre</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $sn = $inicio + 1;
                            if($res !== false && $obj->num_rows($res) > 0)
                            {
                                while($row = $obj->fetch_data($res))
                                {
                                    $id_estudiante = $row['id_estudiante'];
                                    $est_nombres = $row['est_nombres'];
                                    $est_apellidos = $row['est_apellidos'];
                                    $nombre_completo = $est_apellidos . ' ' . $est_nombres;
                                    $est_email = $row['est_email'];
                                    $est_nombre_usuario = $row['est_nombre_usuario'];
                                    $nro_contacto = $row['nro_contacto'];
                                    $genero = $row['genero'];
                                    $prueba = $row['prueba'];
                                    $activado = $row['activado'];
                                    $fecha = $row['fecha'];
                                    $est_ci = $row['est_ci'];
                                    $est_edad = $row['est_edad'];
                                    $nro_referencia = $row['nro_referencia'];
                                    $cuenta_instagram = isset($row['cuenta_instagram']) ? $row['cuenta_instagram'] : 'N/A';
                                    $colegio_proc = isset($row['colegio_proc']) ? $row['colegio_proc'] : 'N/A';
                                    $ocupacion_padre = $row['ocupacion_padre'];
                                    $ing_mensual_padre = isset($row['ing_mensual_padre']) ? $row['ing_mensual_padre'] : 'N/A';
                                    $ocupacion_madre = $row['ocupacion_madre'];
                                    $ing_mensual_madre = isset($row['ing_mensual_madre']) ? $row['ing_mensual_madre'] : 'N/A';
                                    $semestre = $row['semestre'];
                                    ?>
                                    <tr>
                                        <td><?php echo $sn++; ?>. </td>
                                        <?php if ($_SESSION['tipo_usuario'] != 'invitado'): ?>
                                            <td>
                                                <a href="<?php echo SITEURL; ?>admin/index.php?page=actualizar_estudiante&id_estudiante=<?php echo $id_estudiante; ?>">
                                                    <button type="button" class="btn-update">Actualizar</button>
                                                </a>
                                                <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                                                    <a href="<?php echo SITEURL; ?>admin/paginas/borrar.php?page=estudiantes&id=<?php echo $id_estudiante; ?>" onclick="return confirm('¿Está seguro de eliminar este estudiante?')">
                                                        <button type="button" class="btn-delete">Eliminar</button>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                        <td><?php echo $nombre_completo; ?></td>
                                        <td><?php echo $est_email; ?></td>
                                        <td><?php echo $est_nombre_usuario; ?></td>
                                        <td><?php echo $nro_contacto; ?></td>
                                        <td><?php echo $genero; ?></td>
                                        <td><?php echo $prueba; ?></td>
                                        <td><?php echo $activado; ?></td>
                                        <td><?php echo $fecha; ?></td>
                                        <td><?php echo $est_ci; ?></td>
                                        <td><?php echo $est_edad; ?></td>
                                        <td><?php echo $nro_referencia; ?></td>
                                        <td><?php echo $cuenta_instagram; ?></td>
                                        <td><?php echo $colegio_proc; ?></td>
                                        <td><?php echo $ocupacion_padre; ?></td>
                                        <td><?php echo $ing_mensual_padre; ?></td>
                                        <td><?php echo $ocupacion_madre; ?></td>
                                        <td><?php echo $ing_mensual_madre; ?></td>
                                        <td><?php echo $semestre; ?></td>
                                    </tr>
                                    <?php
                                }
                            }
                            else
                            {
                                echo "<tr><td colspan='20'><div class='error'>Aún no hay estudiantes añadidos.</div></tr></td>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if ($_SESSION['tipo_usuario'] == 'superadmin' || $_SESSION['tipo_usuario'] == 'admin'): ?>
                    <p class="info-text info-text-highlight">Como administrador, puedes actualizar la información de los estudiantes o eliminarlos del sistema (solo superadmin).</p>
                <?php elseif ($_SESSION['tipo_usuario'] == 'invitado'): ?>
                    <p class="info-text info-text-highlight">Como invitado, puedes ver la información de los estudiantes, pero no puedes modificarla.</p>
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
    table = document.getElementById("studentTable");
    tr = table.getElementsByTagName("tr");

    var visibleRows = 0;
    var noResultsRow = document.getElementById("noResultsRow");
    if (noResultsRow) {
        noResultsRow.remove();
    }

    for (i = 1; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td");
        if (td.length > 0) {
            // Ajustar los índices según el tipo de usuario
            var nombreIndex = <?php echo ($_SESSION['tipo_usuario'] == 'invitado') ? '1' : '2'; ?>;
            var fechaIndex = <?php echo ($_SESSION['tipo_usuario'] == 'invitado') ? '8' : '9'; ?>;
            var semestreIndex = <?php echo ($_SESSION['tipo_usuario'] == 'invitado') ? '18' : '19'; ?>;

            txtValue = td[nombreIndex].textContent || td[nombreIndex].innerText; // Nombre completo
            dateValue = new Date(td[fechaIndex].textContent || td[fechaIndex].innerText); // Fecha de Registro
            semestreValue = td[semestreIndex].textContent || td[semestreIndex].innerText; // Semestre
            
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
        cell.colSpan = <?php echo ($_SESSION['tipo_usuario'] == 'invitado') ? '19' : '20'; ?>;
        cell.innerHTML = "<div class='error'>No se encontraron estudiantes que coincidan con los criterios de búsqueda.</div>";
    }
}

// Eliminar los event listeners que ejecutaban la búsqueda automáticamente
// document.getElementById("searchInput").addEventListener("input", searchTable);
// document.getElementById("startDate").addEventListener("change", searchTable);
// document.getElementById("endDate").addEventListener("change", searchTable);
// document.getElementById("semestreFilter").addEventListener("change", searchTable);

// No ejecutar la búsqueda al cargar la página
// searchTable();

document.getElementById('exportExcel').addEventListener('click', function() {
    var table = document.getElementById('studentTable');
    var rows = table.querySelectorAll('tr');
    
    var data = [];
    var hasData = false;

    // Primero, agregamos los encabezados
    var headers = [];
    var headerCells = rows[0].querySelectorAll('th');
    headerCells.forEach(function(cell, index) {
        // Excluir la columna de acciones (que es la segunda columna, índice 1)
        if (index !== 1) {
            headers.push(cell.innerText.trim());
        }
    });
    data.push(headers);

    // Luego, agregamos las filas de datos
    for (var i = 1; i < rows.length; i++) {
        if (rows[i].style.display !== 'none' && !rows[i].classList.contains('no-results-row')) {
            var cells = rows[i].querySelectorAll('td');
            var rowData = [];
            cells.forEach(function(cell, index) {
                // Excluir la columna de acciones (que es la segunda columna, índice 1)
                if (index !== 1) {
                    // Obtener el texto exactamente como se muestra
                    rowData.push(cell.innerText.trim());
                }
            });
            if (rowData.length > 0) {
                data.push(rowData);
                hasData = true;
            }
        }
    }

    if (!hasData) {
        alert('No hay datos para exportar. Por favor, asegúrese de que haya estudiantes visibles en la tabla.');
        return;
    }

    fetch('<?php echo SITEURL; ?>admin/paginas/exportar_excel_estudiantes.php', {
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
        a.download = 'estudiantes_pad_' + new Date().toISOString().slice(0,19).replace(/:/g, '-') + '.csv';
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al exportar: ' + error.message);
    });
});

function cambiarEstudiantesPorPagina(valor) {
    window.location.href = '?page=estudiantes&pagina=1&estudiantes_por_pagina=' + valor;
}
</script>
<!--Body FIN-->