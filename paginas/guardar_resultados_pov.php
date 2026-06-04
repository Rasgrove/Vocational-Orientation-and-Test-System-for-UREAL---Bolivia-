<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Asegurar que solo se envíe JSON
header('Content-Type: application/json');

// Iniciar sesión si no está iniciada
session_start();

// Incluir archivos de configuración
require_once '../admin/config/constants.php';
require_once '../admin/config/apply.php';

try {
    // Verificar sesión
    if (!isset($_SESSION['id_estudiante'])) {
        throw new Exception('No hay sesión activa');
    }

    // Obtener y validar datos POST
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!$data || !isset($data['resultados']) || !isset($data['resultados']['codigo_sugerido'])) {
        throw new Exception('Datos inválidos o faltantes');
    }

    $estudiante_id = $_SESSION['id_estudiante'];
    $codigo = trim($data['resultados']['codigo_sugerido']);

    if (empty($codigo)) {
        throw new Exception('Código no proporcionado');
    }

    // Conexión a la base de datos
    $conn = new mysqli(LOCALHOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    if ($conn->connect_error) {
        throw new Exception('Error de conexión a la base de datos');
    }

    $conn->set_charset("utf8");

    // Primero intentar actualizar
    $sql = "UPDATE t_resultados_pov SET codigo_sugerido = ?, fecha = NOW() WHERE id_estudiante = ? AND estado = 0";
    if (!($stmt = $conn->prepare($sql))) {
        throw new Exception('Error preparando la consulta');
    }

    $stmt->bind_param("si", $codigo, $estudiante_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Error ejecutando la consulta');
    }

    // Si no se actualizó ningún registro, insertar uno nuevo
    if ($stmt->affected_rows === 0) {
        $stmt->close();
        
        $sql = "INSERT INTO t_resultados_pov (id_estudiante, codigo_sugerido, fecha, estado) VALUES (?, ?, NOW(), 0)";
        if (!($stmt = $conn->prepare($sql))) {
            throw new Exception('Error preparando la consulta de inserción');
        }
        
        $stmt->bind_param("is", $estudiante_id, $codigo);
        
        if (!$stmt->execute()) {
            throw new Exception('Error ejecutando la inserción');
        }
        
        if ($stmt->affected_rows === 0) {
            throw new Exception('No se pudo guardar el resultado');
        }
    }

    echo json_encode(['success' => true, 'message' => 'Resultados guardados correctamente']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}