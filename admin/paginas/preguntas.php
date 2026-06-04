<!--Body INICIA-->
<link rel="stylesheet" href="<?php echo SITEURL; ?>admin/css/admin_styles.css">
<link rel="stylesheet" href="<?php echo SITEURL; ?>admin/css/admin_styles2.css">

<style>
.info-container {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
}

.info-column {
    flex: 1;
    padding: 20px;
}

.info-column:first-child {
    border-right: 2px solid #e6e6e6;
}

.info-title {
    color: #2c3e50;
    font-size: 1.2em;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #3498db;
}

.info-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.info-list li {
    margin-bottom: 10px;
    padding-left: 20px;
    position: relative;
}

.info-list li:before {
    content: "•";
    color: #3498db;
    position: absolute;
    left: 0;
    font-weight: bold;
}

.scoring-highlight {
    background-color: #e8f4fc;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 10px;
}

.scoring-note {
    font-style: italic;
    color: #666;
    font-size: 0.9em;
    margin-top: 15px;
}
</style>

<?php
// Configuración de paginación
$preguntas_por_pagina = 15;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina_actual - 1) * $preguntas_por_pagina;

// Filtros
$categoria_filtro = isset($_GET['categoria']) ? $_GET['categoria'] : '';
$prueba_filtro = isset($_GET['prueba']) ? $_GET['prueba'] : '';
$semestre_filtro = isset($_GET['semestre']) ? $_GET['semestre'] : '';

// Modificar la consulta SQL para incluir LIMIT, filtros, semestre y prueba
$t_nombre = "t_pregunta";
$query = "SELECT p.id_pregunta, p.pregunta, p.respuesta, p.categoria, p.prueba, p.activado, p.marcas, 
                 pr.prueba_nombre, s.nombre as semestre, s.id_semestre
          FROM $t_nombre p
          LEFT JOIN t_prueba pr ON p.prueba = pr.id_prueba AND pr.estado = 0
          LEFT JOIN t_semestres s ON pr.id_semestre = s.id_semestre AND s.estado = 0
          WHERE p.estado = 0";

$where = [];
if ($categoria_filtro != '') {
    $where[] = "p.categoria = '$categoria_filtro'";
}
if ($prueba_filtro != '') {
    $where[] = "p.prueba = '$prueba_filtro'";
}
if ($semestre_filtro != '') {
    $where[] = "s.id_semestre = '$semestre_filtro'";
}
if (!empty($where)) {
    $query .= " AND " . implode(" AND ", $where);
}
$query .= " ORDER BY p.id_pregunta DESC LIMIT $inicio, $preguntas_por_pagina";
$res = $obj->execute_query($conn, $query);

// Verificar si la consulta se ejecutó correctamente
if ($res === false) {
    echo "Error en la consulta: " . $obj->get_last_error($conn);
    exit;
}

// Obtener el número total de preguntas
$query_total = "SELECT COUNT(*) as total 
                FROM $t_nombre p
                LEFT JOIN t_prueba pr ON p.prueba = pr.id_prueba AND pr.estado = 0
                LEFT JOIN t_semestres s ON pr.id_semestre = s.id_semestre AND s.estado = 0
                WHERE p.estado = 0";
if (!empty($where)) {
    $query_total .= " AND " . implode(" AND ", $where);
}
$res_total = $obj->execute_query($conn, $query_total);

if ($res_total === false) {
    echo "Error al obtener el total de preguntas: " . $obj->get_last_error($conn);
    exit;
}

$row_total = $obj->fetch_data($res_total);
$total_preguntas = $row_total['total'];

// Calcular el número total de páginas
$total_paginas = ceil($total_preguntas / $preguntas_por_pagina);
?>

<div class="main">
    <div class="content">
        <div class="container">
            <div class="report">
                <h2>Administrador de Preguntas</h2>
                
                <div class="info-container">
                    <div class="info-column">
                        <h3 class="info-title">Gestión de Preguntas</h3>
                        <ul class="info-list">
                            <li>Ver todas las preguntas existentes</li>
                            <li>Filtrar preguntas por categoría, prueba y semestre</li>
                            <li>Buscar preguntas específicas</li>
                            <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                                <li>Añadir nuevas preguntas</li>
                                <li>Actualizar preguntas existentes</li>
                                <li>Eliminar preguntas</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    
                    <div class="info-column">
                        <h3 class="info-title">Sistema de Puntajes</h3>
                        <div class="scoring-highlight">
                            <strong>Cálculo de Puntaje:</strong>
                            <ul class="info-list">
                                <li>Cada pregunta tiene un valor en puntos asignado individualmente</li>
                                <li>Se respetan los límites de preguntas verbales y lógicas configurados</li>
                                <li>Las preguntas no respondidas cuentan como incorrectas</li>
                            </ul>
                        </div>
                        <div class="scoring-highlight">
                            <strong>Puntaje Final:</strong>
                            <ul class="info-list">
                                <li>Puntos obtenidos = suma de puntos de respuestas correctas</li>
                                <li>Puntos totales = suma de puntos de todas las preguntas asignadas a cada prueba</li>
                                <li>Porcentaje final = (puntos obtenidos / puntos totales) × 100</li>
                            </ul>
                        </div>
                        <p class="scoring-note">Nota: El puntaje se calcula igual si el estudiante termina normalmente, se le acaba el tiempo o cierra sesión durante el examen.</p>
                    </div>
                </div>

                <div class="header-actions">
                    <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                        <a href="<?php echo SITEURL; ?>admin/index.php?page=agregar_pregunta">
                            <button type="button" class="btn-add">Agregar Pregunta</button>
                        </a>
                        <p class="info-text info-text-highlight">Como superadministrador, puede añadir nuevas preguntas al sistema.</p>
                    <?php endif; ?>
                    <div class="search-panel">
                        <h3>Filtros de búsqueda</h3>
                        <p class="info-text">Utilice estos filtros para encontrar preguntas específicas:</p>
                        <input type="text" id="searchInput" placeholder="Buscar pregunta...">
                        <p class="filter-info">Busque por contenido de la pregunta o puntaje</p>
                        <select id="categoriaFilter">
                            <option value="">Todas las categorías</option>
                            <option value="Verbal" <?php echo $categoria_filtro == 'Verbal' ? 'selected' : ''; ?>>Verbal</option>
                            <option value="Lógica" <?php echo $categoria_filtro == 'Lógica' ? 'selected' : ''; ?>>Lógica</option>
                        </select>
                        <p class="filter-info">Filtre por categoría de pregunta</p>
                        <select id="pruebaFilter">
                            <option value="">Todas las pruebas</option>
                            <?php
                            $query_pruebas = "SELECT id_prueba, prueba_nombre FROM t_prueba WHERE activado = 1 AND estado = 0";
                            $res_pruebas = $obj->execute_query($conn, $query_pruebas);
                            while ($row_prueba = $obj->fetch_data($res_pruebas)) {
                                echo "<option value='" . $row_prueba['id_prueba'] . "' " . ($prueba_filtro == $row_prueba['id_prueba'] ? 'selected' : '') . ">" . $row_prueba['prueba_nombre'] . "</option>";
                            }
                            ?>
                        </select>
                        <p class="filter-info">Filtre por prueba específica</p>
                        <select id="semestreFilter">
                            <option value="">Todos los semestres</option>
                            <?php
                            $query_semestres = "SELECT id_semestre, nombre FROM t_semestres WHERE estado = 0 ORDER BY fecha_inicio DESC";
                            $res_semestres = $obj->execute_query($conn, $query_semestres);
                            while ($row_semestre = $obj->fetch_data($res_semestres)) {
                                echo "<option value='" . $row_semestre['id_semestre'] . "' " . ($semestre_filtro == $row_semestre['id_semestre'] ? 'selected' : '') . ">" . $row_semestre['nombre'] . "</option>";
                            }
                            ?>
                        </select>
                        <p class="filter-info">Filtre por semestre</p>
                        <button type="button" id="searchButton" class="btn-go" onclick="applyFilters()">Buscar</button>
                    </div>
                </div>

                <?php 
                    if(isset($_SESSION['add'])) {
                        echo $_SESSION['add'];
                        unset($_SESSION['add']);
                    }
                    if(isset($_SESSION['update'])) {
                        echo $_SESSION['update'];
                        unset($_SESSION['update']);
                    }
                    if(isset($_SESSION['delete'])) {
                        echo $_SESSION['delete'];
                        unset($_SESSION['delete']);
                    }
                ?>
            
                <div class="table-responsive">
                    <table id="questionTable" class="admin-table">
                        <thead>
                            <tr>
                                <th>Nro.</th>
                                <th>Acciones</th>
                                <th>Pregunta</th>
                                <th>Puntaje</th>
                                <th>Respuesta</th>
                                <th>Categoría</th>
                                <th>Prueba</th>
                                <th>Semestre</th>
                                <th>Activo?</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if($res !== false && $obj->num_rows($res) > 0) {
                                $contador = ($pagina_actual - 1) * $preguntas_por_pagina + 1;
                                while($row = $obj->fetch_data($res)) {
                                    $id_pregunta = $row['id_pregunta'];
                                    $pregunta = $row['pregunta'];
                                    $respuesta = $row['respuesta'];
                                    $categoria = $row['categoria'];
                                    $prueba = $row['prueba_nombre'];
                                    $activado = $row['activado'];
                                    $marcas = $row['marcas'];
                                    $semestre = $row['semestre'] ?? 'No asignado';
                                    ?>
                                    <tr>
                                        <td data-label="Nro."><?php echo $contador++; ?></td>
                                        <td data-label="Acciones">
                                            <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                                                <a href="<?php echo SITEURL; ?>admin/index.php?page=actualizar_pregunta&id=<?php echo $id_pregunta; ?>">
                                                    <button type="button" class="btn-update">Actualizar</button>
                                                </a>
                                                <a href="<?php echo SITEURL; ?>admin/paginas/borrar.php?page=preguntas&id=<?php echo $id_pregunta; ?>" onclick="return confirm('¿Está seguro de eliminar esta pregunta?')">
                                                    <button type="button" class="btn-delete">Eliminar</button>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="Pregunta" style="width: 650px;">
                                            <?php 
                                            // Decodificar entidades HTML y luego eliminar todas las etiquetas HTML
                                            $pregunta_limpia = strip_tags(html_entity_decode($row['pregunta']));
                                            // Limitar la longitud del texto mostrado
                                            echo (strlen($pregunta_limpia) > 100) ? substr($pregunta_limpia, 0, 100) . '...' : $pregunta_limpia; 
                                            ?>
                                        </td>
                                        <td data-label="Puntaje"><?php echo $marcas; ?></td>
                                        <td data-label="Respuesta"><?php echo $respuesta; ?></td>
                                        <td data-label="Categoría"><?php echo $categoria; ?></td>
                                        <td data-label="Prueba"><?php echo $prueba; ?></td>
                                        <td data-label="Semestre"><?php echo $semestre; ?></td>
                                        <td data-label="Activo?"><?php echo $activado; ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='9'><div class='error'>No hay preguntas añadidas o hubo un error en la consulta.</div></td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="pagination">
                    <?php if ($pagina_actual > 1): ?>
                        <a href="?page=preguntas&pagina=<?php echo $pagina_actual - 1; ?>&categoria=<?php echo $categoria_filtro; ?>&prueba=<?php echo $prueba_filtro; ?>&semestre=<?php echo $semestre_filtro; ?>">&laquo; Anterior</a>
                    <?php endif; ?>

                    <?php
                    $rango = 2;
                    $inicio_rango = max(1, $pagina_actual - $rango);
                    $fin_rango = min($total_paginas, $pagina_actual + $rango);

                    if ($inicio_rango > 1) {
                        echo "<a href='?page=preguntas&pagina=1&categoria=$categoria_filtro&prueba=$prueba_filtro&semestre=$semestre_filtro'>1</a>";
                        if ($inicio_rango > 2) {
                            echo "<span>...</span>";
                        }
                    }

                    for ($i = $inicio_rango; $i <= $fin_rango; $i++): ?>
                        <?php if ($i == $pagina_actual): ?>
                            <span class="current-page"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=preguntas&pagina=<?php echo $i; ?>&categoria=<?php echo $categoria_filtro; ?>&prueba=<?php echo $prueba_filtro; ?>&semestre=<?php echo $semestre_filtro; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor;

                    if ($fin_rango < $total_paginas) {
                        if ($fin_rango < $total_paginas - 1) {
                            echo "<span>...</span>";
                        }
                        echo "<a href='?page=preguntas&pagina=$total_paginas&categoria=$categoria_filtro&prueba=$prueba_filtro&semestre=$semestre_filtro'>$total_paginas</a>";
                    }
                    ?>

                    <?php if ($pagina_actual < $total_paginas): ?>
                        <a href="?page=preguntas&pagina=<?php echo $pagina_actual + 1; ?>&categoria=<?php echo $categoria_filtro; ?>&prueba=<?php echo $prueba_filtro; ?>&semestre=<?php echo $semestre_filtro; ?>">Siguiente &raquo;</a>
                    <?php endif; ?>
                </div>
                <p class="info-text info-text-subtle">Use estos botones para navegar entre las páginas de resultados.</p>

                <?php if ($_SESSION['tipo_usuario'] == 'superadmin'): ?>
                    <p class="info-text info-text-highlight">Como superadministrador, puede actualizar o eliminar preguntas existentes.</p>
                <?php else: ?>
                    <p class="info-text info-text-highlight">Como <?php echo $_SESSION['tipo_usuario']; ?>, puede ver la información de las preguntas, pero no puede modificarlas.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function applyFilters() {
    var categoria = document.getElementById("categoriaFilter").value;
    var prueba = document.getElementById("pruebaFilter").value;
    var semestre = document.getElementById("semestreFilter").value;
    var searchInput = document.getElementById("searchInput").value;

    var url = '?page=preguntas&categoria=' + categoria + '&prueba=' + prueba + '&semestre=' + semestre;
    
    if (searchInput) {
        url += '&search=' + encodeURIComponent(searchInput);
    }

    window.location.href = url;
}

function searchTable() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("searchInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("questionTable");
    tr = table.getElementsByTagName("tr");

    for (i = 1; i < tr.length; i++) {
        td_pregunta = tr[i].getElementsByTagName("td")[2];
        td_puntaje = tr[i].getElementsByTagName("td")[3];
        if (td_pregunta && td_puntaje) {
            txtValue = td_pregunta.textContent || td_pregunta.innerText;
            puntajeValue = td_puntaje.textContent || td_puntaje.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1 || puntajeValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

// Evento para el botón de búsqueda
document.getElementById("searchButton").addEventListener("click", applyFilters);

// Evento para buscar mientras se escribe (opcional, puedes comentarlo si prefieres que solo funcione con el botón)
document.getElementById("searchInput").addEventListener("keyup", searchTable);

// Eliminar los eventos de cambio automático en los filtros
// document.getElementById("categoriaFilter").removeEventListener("change", applyFilters);
// document.getElementById("pruebaFilter").removeEventListener("change", applyFilters);
// document.getElementById("semestreFilter").removeEventListener("change", applyFilters);
</script>
<!--Body FIN-->