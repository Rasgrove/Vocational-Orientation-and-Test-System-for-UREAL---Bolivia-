<?php
// Habilitar la visualizaci車n de errores para depuraci車n
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    // Recibir datos JSON
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data || count($data) <= 1) {
        http_response_code(400);
        echo json_encode(['error' => 'No hay datos suficientes para exportar']);
        exit;
    }

    // Verificar si hay datos reales (no solo encabezados)
    $hasData = false;
    for ($i = 1; $i < count($data); $i++) {
        if (!empty(array_filter($data[$i]))) {
            $hasData = true;
            break;
        }
    }

    if (!$hasData) {
        http_response_code(400);
        echo json_encode(['error' => 'No hay datos de estudiantes para exportar']);
        exit;
    }

    // Crear un archivo temporal
    $temp = tmpfile();
    
    // Escribir el BOM para Excel
    fwrite($temp, chr(0xEF) . chr(0xBB) . chr(0xBF));
    
    // Escribir cada fila al archivo, asegurando que todo se trate como texto
    foreach ($data as $row) {
        // Asegurar que cada valor se trate como texto agregando un espacio al inicio
        $row = array_map(function($value) {
            // Agregar un espacio al inicio para forzar formato texto
            return ' ' . $value;
        }, $row);
        fputcsv($temp, $row, ',', '"');
    }
    
    // Obtener la ruta del archivo temporal
    $meta_data = stream_get_meta_data($temp);
    $filename = $meta_data['uri'];
    
    // Obtener el contenido del archivo
    rewind($temp);
    $content = '';
    while (!feof($temp)) {
        $content .= fread($temp, 8192);
    }
    
    // Cerrar y eliminar el archivo temporal
    fclose($temp);

    // Nombre del archivo
    $downloadFilename = 'estudiantes_pad_' . date('Y-m-d_H-i-s') . '.csv';

    // Limpiar cualquier salida previa
    if (ob_get_length()) ob_end_clean();

    // Establecer las cabeceras para la descarga
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $downloadFilename . '"');
    header('Cache-Control: max-age=0');
    header('Pragma: public');
    header('Content-Length: ' . strlen($content));

    // Enviar el contenido
    echo $content;
    exit();

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al generar el archivo: ' . $e->getMessage()]);
    exit;
}