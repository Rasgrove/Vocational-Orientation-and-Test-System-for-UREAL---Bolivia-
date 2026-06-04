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
    <title>Diagnóstico de Codificación</title>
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
    <h1>Diagnóstico de Problemas de Codificación</h1>

    <?php
    // Incluir archivos de configuración
    include('admin/config/constants.php');
    
    // Función para mostrar encoding de una cadena
    function analyzeString($string, $label) {
        echo "<div class='detail'>";
        echo "<strong>$label:</strong><br>";
        echo "Valor: " . htmlspecialchars($string) . "<br>";
        echo "Length: " . strlen($string) . "<br>";
        echo "HEX: " . bin2hex($string) . "<br>";
        
        // Mostrar cada carácter individualmente
        echo "Análisis por carácter:<br>";
        for($i = 0; $i < strlen($string); $i++) {
            $char = substr($string, $i, 1);
            echo "Posición $i: " . htmlspecialchars($char) . " (HEX: " . bin2hex($char) . ")<br>";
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
        
        // Verificar variables de MySQL
        echo "<h3>Variables MySQL (Conexión Directa):</h3>";
        echo "<table>";
        echo "<tr><th>Variable</th><th>Valor</th><th>Estado</th></tr>";
        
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
            $status = 'warning';
            $message = 'Debería ser utf8mb4';
            
            if (strpos($var, 'collation') !== false) {
                if (strpos($row['Value'], 'spanish_ci') !== false) {
                    $status = 'correct';
                    $message = 'OK';
                } else {
                    $message = 'Debería ser *_spanish_ci';
                }
            } else if (strpos($row['Value'], 'utf8mb4') !== false) {
                $status = 'correct';
                $message = 'OK';
            }
            
            echo "<tr>
                    <td>{$row['Variable_name']}</td>
                    <td>{$row['Value']}</td>
                    <td class='$status'>$message</td>
                  </tr>";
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
        // Probar una consulta específica con caracteres especiales
        $query = "SELECT * FROM t_carrera WHERE id_carrera = 1";
        $result = mysqli_query($conn_direct, $query);
        
        if ($result && $row = mysqli_fetch_assoc($result)) {
            echo "<h3>Muestra de carrera:</h3>";
            foreach ($row as $column => $value) {
                if (is_string($value)) {
                    echo "<h4>Columna: $column</h4>";
                    analyzeString($value, "Valor de $column");
                }
            }
        }

        // Probar una pregunta específica
        $query = "SELECT * FROM t_pregunta WHERE id_pregunta = 1";
        $result = mysqli_query($conn_direct, $query);
        
        if ($result && $row = mysqli_fetch_assoc($result)) {
            echo "<h3>Muestra de pregunta:</h3>";
            foreach ($row as $column => $value) {
                if (is_string($value)) {
                    echo "<h4>Columna: $column</h4>";
                    analyzeString($value, "Valor de $column");
                }
            }
        }
        
    } catch (Exception $e) {
        echo "<p class='error'>✗ Error: " . $e->getMessage() . "</p>";
    }
    echo "</div>";

    // 4. Prueba de Conexión con Charset Forzado
    echo "<div class='section'>";
    echo "<h2>4. Prueba con Charset Forzado</h2>";
    
    try {
        // Crear una nueva conexión forzando UTF-8
        $conn_utf8 = mysqli_connect(LOCALHOST, USERNAME, PASSWORD, DBNAME);
        mysqli_set_charset($conn_utf8, 'utf8mb4');
        
        // Realizar la misma consulta
        $query = "SELECT * FROM t_carrera WHERE id_carrera = 1";
        $result = mysqli_query($conn_utf8, $query);
        
        if ($result && $row = mysqli_fetch_assoc($result)) {
            echo "<h3>Datos con conexión UTF-8 forzada:</h3>";
            foreach ($row as $column => $value) {
                if (is_string($value)) {
                    echo "<h4>Columna: $column</h4>";
                    analyzeString($value, "Valor de $column");
                }
            }
        }
    } catch (Exception $e) {
        echo "<p class='error'>✗ Error: " . $e->getMessage() . "</p>";
    }
    echo "</div>";

    // 5. Recomendaciones
    echo "<div class='section'>";
    echo "<h2>5. Recomendaciones</h2>";
    echo "<ul>";
    echo "<li>Las variables character_set_* deberían ser utf8mb4</li>";
    echo "<li>Las variables collation_* deberían usar spanish_ci</li>";
    echo "<li>Si los datos se ven mal, intenta estas soluciones:
            <ol>
                <li>Modificar el DatabaseManager.php para forzar utf8mb4 en la conexión</li>
                <li>Agregar SET NAMES utf8mb4 COLLATE utf8mb4_spanish_ci después de cada conexión</li>
                <li>Verificar que la base de datos y todas las tablas usen utf8mb4_spanish_ci</li>
            </ol>
         </li>";
    echo "</ul>";
    echo "</div>";
    
    ?>
</body>
</html>
