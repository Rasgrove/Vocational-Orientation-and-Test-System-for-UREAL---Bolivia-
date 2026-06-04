<?php
include('../../config/constantes.php');
include('../../config/funciones.php');

$obj = new Funciones();

$query = "SELECT r.id_resumen, r.id_estudiante, r.marcas, r.fecha, 
                 e.est_nombres, e.est_apellidos, e.est_email,
                 s.nombre AS nombre_semestre, s.gestion,
                 rb.porcentaje_beca,
                 p.prueba_nombre
          FROM t_resultado_resumen r
          LEFT JOIN t_estudiante e ON r.id_estudiante = e.id_estudiante AND e.estado = 0
          LEFT JOIN t_semestres s ON r.fecha BETWEEN s.fecha_inicio AND s.fecha_fin AND s.estado = 0
          LEFT JOIN t_rangos_becas rb ON r.marcas BETWEEN rb.punt_min AND rb.punt_max AND rb.id_semestre = s.id_semestre AND rb.estado = 0
          LEFT JOIN t_prueba p ON e.prueba = p.id_prueba AND p.estado = 0
          WHERE r.estado = 0
          ORDER BY r.fecha DESC";
$res = $obj->execute_query($conn, $query);
$sn = 1;

while($row = $obj->fetch_data($res)) {
    echo "<tr>
        <td data-label='Nro.'>" . $sn++ . ". </td>
        <td data-label='Nombre Completo'>" . $row['est_nombres'] . ' ' . $row['est_apellidos'] . "</td>
        <td data-label='Email'>" . $row['est_email'] . "</td>
        <td data-label='Fecha'>" . $row['fecha'] . "</td>
        <td data-label='Semestre'>" . ($row['nombre_semestre'] ?? 'No asignado') . "</td>
        <td data-label='Gestión'>" . ($row['gestion'] ?? 'N/A') . "</td>
        <td data-label='Puntaje/100'>" . $row['marcas'] . "</td>
        <td data-label='Porcentaje de Beca'>" . ($row['porcentaje_beca'] ?? 'No asignado') . "%</td>
        <td data-label='Prueba'>" . $row['prueba_nombre'] . "</td>
        <td data-label='Acciones'>
            <a href='" . SITEURL . "admin/index.php?page=ver_resultado&id_estudiante=" . $row['id_estudiante'] . "&fecha=" . $row['fecha'] . "'><button type='button' class='btn-update'>Ver</button></a>
            <a href='" . SITEURL . "admin/index.php?page=editar_resultado&id_resumen=" . $row['id_resumen'] . "'><button type='button' class='btn-edit'>Editar</button></a>
            <a href='" . SITEURL . "admin/paginas/eliminar_resultado.php?id_resumen=" . $row['id_resumen'] . "&id_estudiante=" . $row['id_estudiante'] . "&fecha=" . $row['fecha'] . "'><button type='button' class='btn-delete'>Borrar</button></a>
        </td>
    </tr>";
}
?>