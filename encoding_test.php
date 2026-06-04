<?php
// Forzar visualización de errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Configurar cabeceras
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Diagnóstico Avanzado de Codificación</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .section { margin: 20px 0; padding: 15px; border: 1px solid #ccc; background: #f9f9f9; }
        .correct { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        .detail { margin-left: 20px; font-family: monospace; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Diagnóstico Avanzado de Problemas de Codificación</h1>

    <?php
    // Incluir archivos de configuración
    include('admin/config/constants.php');
    
    // Función para mostrar encoding de una cadena
    function analyzeString($string, $label) {
        echo "<div class='detail'>";
        echo "<strong>$label:</strong><br>";
        echo "Valor: " . htmlspecialchars($string) . "<br>";
        echo "Length: " . strlen($string) . "<br>";
        echo "MB Length: " . mb_strlen($string, 'UTF-8') . "<br>";
        echo "HEX: " . bin2hex($string) . "<br>";
        echo "UTF-8 válido: " . (mb_check_encoding($string, 'UTF-8') ? 'Sí' : 'No') . "<br>";
        
        // Detectar encoding
        $detected = mb_detect_encoding($string, ['UTF-8', 'ISO-8859-1', 'Windows-1252'], true);
        echo "Encoding detectado: " . ($detected ? $detected : 'Desconocido') . "<br>";
        
        // Mostrar cada carácter individualmente
        echo "Análisis por carácter:<br>";
        for($i = 0; $i < strlen($string); $i++) {
            $char = substr($string, $i, 1);
            echo "Posición $i: " . $char . " (HEX: " . bin2hex($char) . ")<br>";
        }
        echo "</div>";
    }

    // 1. Información del Sistema
    echo "<div class='section'>";
    echo "<h2>1. Información del Sistema</h2>";
    echo "<table>";
    echo "<tr><th>Variable</th><th>Valor</th></tr>";
    echo "<tr><td>PHP Version</td><td>" . phpversion() . "</td></tr>";
    echo "<tr><td>default_charset</td><td>" . ini_get('default_charset') . "</td></tr>";
    echo "<tr><td>mbstring.internal_encoding</td><td>" . ini_get('mbstring.internal_encoding') . "</td></tr>";
    echo "<tr><td>mbstring.http_output</td><td>" . ini_get('mbstring.http_output') . "</td></tr>";
    echo "<tr><td>max_input_vars</td><td>" . ini_get('max_input_vars') . "</td></tr>";
    echo "<tr><td>Extensiones cargadas</td><td>" . implode(', ', get_loaded_extensions()) . "</td></tr>";
    echo "</table>";
    echo "</div>";

    // 2. Pruebas de Conexión
    echo "<div class='section'>";
    echo "<h2>2. Pruebas de Conexión MySQL</h2>";
    
    try {
        // Conexión directa
        $conn_direct = mysqli_connect(LOCALHOST, USERNAME, PASSWORD, DBNAME);
        echo "<p class='correct'>✓ Conexión directa exitosa</p>";
        
        // Conexión a través de la clase Database
        require_once('admin/config/base_de_datos.php');
        $db = new Database();
        $conn_class = $db->db_connect();
        $db->db_select($conn_class);
        echo "<p class='correct'>✓ Conexión a través de clase Database exitosa</p>";
        
        // Verificar variables de MySQL
        echo "<h3>Variables MySQL (Conexión Directa):</h3>";
        echo "<table>";
        echo "<tr><th>Variable</th><th>Valor</th></tr>";
        
        $variables = [
            'character_set_client',
            'character_set_connection',
            'character_set_database',
            'character_set_filesystem',
            'character_set_results',
            'character_set_server',
            'character_set_system',
            'collation_connection',
            'collation_database',
            'collation_server'
        ];
        
        foreach ($variables as $var) {
            $result = mysqli_query($conn_direct, "SHOW VARIABLES LIKE '$var'");
            $row = mysqli_fetch_assoc($result);
            $class = (strpos($row['Value'], 'utf8') !== false) ? 'correct' : 'warning';
            echo "<tr><td>{$row['Variable_name']}</td><td class='$class'>{$row['Value']}</td></tr>";
        }
        echo "</table>";
        
    } catch (Exception $e) {
        echo "<p class='error'>✗ Error: " . $e->getMessage() . "</p>";
    }
    echo "</div>";

    // 3. Pruebas con Datos Reales
    echo "<div class='section'>";
    echo "<h2>3. Pruebas con Datos Reales</h2>";
    
    try {
        // Obtener algunos datos reales de la base de datos
        $tables = ['carrera', 'pregunta']; // Ajusta según tus tablas
        
        foreach ($tables as $table) {
            $query = "SELECT * FROM $table LIMIT 1";
            $result = mysqli_query($conn_direct, $query);
            
            if ($result && $row = mysqli_fetch_assoc($result)) {
                echo "<h3>Muestra de tabla '$table':</h3>";
                foreach ($row as $column => $value) {
                    if (is_string($value)) {
                        echo "<h4>Columna: $column</h4>";
                        analyzeString($value, "Valor de $column");
                    }
                }
            }
        }
        
    } catch (Exception $e) {
        echo "<p class='error'>✗ Error: " . $e->getMessage() . "</p>";
    }
    echo "</div>";

    // 4. Pruebas de Conversión
    echo "<div class='section'>";
    echo "<h2>4. Pruebas de Conversión de Encodings</h2>";
    
    $test_strings = [
        'Normal' => 'Texto normal sin caracteres especiales',
        'Acentos' => 'áéíóúñÑ',
        'Símbolos' => '€¿¡',
        'Emoji' => '😊'
    ];
    
    foreach ($test_strings as $label => $string) {
        echo "<h3>String de prueba: $label</h3>";
        
        // Original
        echo "<h4>Original:</h4>";
        analyzeString($string, "String original");
        
        // Conversiones
        $encodings = ['UTF-8', 'ISO-8859-1', 'Windows-1252'];
        foreach ($encodings as $encoding) {
            echo "<h4>Convertido a $encoding:</h4>";
            $converted = mb_convert_encoding($string, $encoding, 'UTF-8');
            analyzeString($converted, "Después de conversión a $encoding");
        }
    }
    echo "</div>";

    // 5. Análisis de Archivos del Sistema
    echo "<div class='section'>";
    echo "<h2>5. Análisis de Archivos del Sistema</h2>";
    
    $files_to_check = [
        'Este archivo' => __FILE__,
        'constants.php' => 'admin/config/constants.php',
        'base_de_datos.php' => 'admin/config/base_de_datos.php',
        'DatabaseManager.php' => 'admin/classes/DatabaseManager.php'
    ];
    
    foreach ($files_to_check as $label => $file) {
        echo "<h3>$label:</h3>";
        if (file_exists($file)) {
            $content = file_get_contents($file);
            $bom = bin2hex(substr($content, 0, 3));
            
            echo "<div class='detail'>";
            echo "BOM: " . ($bom === 'efbbbf' ? "<span class='warning'>Presente</span>" : "<span class='correct'>No presente</span>") . "<br>";
            echo "Encoding detectado: " . mb_detect_encoding($content, ['UTF-8', 'ISO-8859-1', 'Windows-1252'], true) . "<br>";
            echo "Tamaño: " . filesize($file) . " bytes<br>";
            echo "</div>";
        } else {
            echo "<p class='error'>Archivo no encontrado</p>";
        }
    }
    echo "</div>";

    // 6. Recomendaciones
    echo "<div class='section'>";
    echo "<h2>6. Recomendaciones</h2>";
    echo "<ul>";
    echo "<li>Si los datos en la base de datos se ven bien pero mal en la página: Revisa la codificación de salida de PHP</li>";
    echo "<li>Si los datos se ven mal en la base de datos: Necesitas recodificar los datos</li>";
    echo "<li>Si hay BOM en los archivos: Considera eliminarlos para evitar problemas de salida</li>";
    echo "<li>Si las variables de MySQL no son consistentes: Ajusta la configuración de MySQL</li>";
    echo "</ul>";
    echo "</div>";
    
    ?>
</body>
</html>
