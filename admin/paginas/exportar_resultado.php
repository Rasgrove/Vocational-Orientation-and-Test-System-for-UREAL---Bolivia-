<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

// Habilitar la visualización de errores para depuración
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    // Recibir datos JSON
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data || !is_array($data) || count($data) < 2) {
        throw new Exception('No se recibieron datos válidos');
    }

    // Crear un nuevo objeto Spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // Estilos para el título
    $titleStyle = [
        'font' => ['bold' => true, 'size' => 14],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    ];

    // Estilos para los encabezados
    $headerStyle = [
        'font' => ['bold' => true],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'DDDDDD']],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
    ];

    // Estilos para las celdas de datos
    $dataStyle = [
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        'alignment' => ['vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
    ];

    // Aplicar estilos y agregar datos
    $sheet->fromArray([$data[0]], NULL, 'A1');
    $sheet->getStyle('A1:A2')->applyFromArray($titleStyle);
    $sheet->mergeCells('A1:D1');
    $sheet->mergeCells('A2:D2');

    $sheet->fromArray($data[3], NULL, 'A4');
    $sheet->getStyle('A4:D4')->applyFromArray($headerStyle);

    $dataRows = array_slice($data, 4);
    $sheet->fromArray($dataRows, NULL, 'A5');
    $lastRow = $sheet->getHighestRow();
    $sheet->getStyle('A5:D'.$lastRow)->applyFromArray($dataStyle);

    // Autoajustar anchos de columnas
    foreach (range('A', 'D') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Crear el escritor de Excel
    $writer = new Xlsx($spreadsheet);

    // Establecer las cabeceras para la descarga
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="resultado_examen.xlsx"');
    header('Cache-Control: max-age=0');

    // Limpiar cualquier salida previa
    ob_end_clean();

    // Guardar el archivo directamente en la salida
    $writer->save('php://output');
    exit;

} catch (Exception $e) {
    // Registrar el error
    error_log('Error en exportar_resultado.php: ' . $e->getMessage());
    
    // Devolver un mensaje de error en formato JSON
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Se produjo un error al generar el archivo Excel: ' . $e->getMessage()]);
}