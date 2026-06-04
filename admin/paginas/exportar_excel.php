<?php
// Habilitar la visualizaci車n de errores para depuraci車n
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    // Recibir datos JSON
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data || !is_array($data) || count($data) < 2) {
        throw new Exception('No se recibieron datos v芍lidos');
    }

    // Crear un archivo temporal
    $temp = tmpfile();
    
    // Escribir el BOM para Excel
    fwrite($temp, chr(0xEF) . chr(0xBB) . chr(0xBF));
    
    // Escribir cada fila al archivo
    foreach ($data as $row) {
        // Asegurar que cada valor esté correctamente formateado
        $row = array_map(function($value) {
            $value = str_replace('"', '""', $value); // Escapar comillas dobles
            return $value;
        }, $row);
        
        // Usar punto y coma como separador y encerrar cada campo en comillas
        $line = '"' . implode('";"', $row) . '"' . "\n";
        fwrite($temp, $line);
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
    $downloadFilename = 'resultados_pad_' . date('Y-m-d_H-i-s') . '.csv';

    // Limpiar cualquier salida previa
    if (ob_get_length()) ob_end_clean();

    // Establecer las cabeceras para la descarga
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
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