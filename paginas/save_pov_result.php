<?php
// Deshabilitar la salida de errores
error_reporting(0);
ini_set('display_errors', 0);

// Headers
header('Content-Type: application/json');

// Conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'pov_pad_ureal');
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Error de conexión']));
}

// Obtener datos POST
$data = json_decode(file_get_contents('php://input'), true);
$codigo = isset($data['resultados']['codigo_sugerido']) ? $data['resultados']['codigo_sugerido'] : '';

// Iniciar sesión si no está iniciada
session_start();

// Verificar que existe el id_estudiante en la sesión
if (!isset($_SESSION['id_estudiante'])) {
    die(json_encode(['success' => false, 'message' => 'No hay sesión de estudiante']));
}

$estudiante_id = $_SESSION['id_estudiante'];

if (empty($codigo)) {
    die(json_encode(['success' => false, 'message' => 'No hay código']));
}

// Primero eliminar registro existente
$sql_delete = "DELETE FROM t_resultados_pov WHERE id_estudiante = ?";
$stmt_delete = $conn->prepare($sql_delete);
$stmt_delete->bind_param("i", $estudiante_id);
$stmt_delete->execute();
$stmt_delete->close();

// Luego insertar el nuevo registro
$sql = "INSERT INTO t_resultados_pov (id_estudiante, codigo_sugerido, fecha, estado) 
        VALUES (?, ?, NOW(), 0)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $estudiante_id, $codigo);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Guardado exitoso']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al guardar']);
}

$stmt->close();
$conn->close();
