<?php
namespace Admin\Classes;

class DatabaseManager {
    private static $instance = null;
    private $connection = null;
    
    private function __construct() {
        $this->connect();
    }
    
    // Patrón Singleton para asegurar una única instancia
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function connect() {
        try {
            $this->connection = mysqli_connect(LOCALHOST, USERNAME, PASSWORD, DBNAME);
            if (!$this->connection) {
                throw new \Exception("Error de conexión: " . mysqli_connect_error());
            }
            // Forzar codificación correcta
            mysqli_set_charset($this->connection, "utf8mb4");
            mysqli_query($this->connection, "SET NAMES utf8mb4 COLLATE utf8mb4_spanish_ci");
            mysqli_query($this->connection, "SET CHARACTER SET utf8mb4");
            mysqli_query($this->connection, "SET collation_connection = utf8mb4_spanish_ci");
        } catch (\Exception $e) {
            error_log("Error de conexión a la base de datos: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function getConnection() {
        if (!$this->connection) {
            $this->connect();
        }
        return $this->connection;
    }
    
    public function query($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            
            if (!$stmt) {
                throw new \Exception("Error en la preparación de la consulta: " . $this->connection->error);
            }
            
            if (!empty($params)) {
                $types = '';
                $bindParams = [];
                
                foreach ($params as $param) {
                    if (is_int($param)) {
                        $types .= 'i';
                    } elseif (is_float($param)) {
                        $types .= 'd';
                    } elseif (is_string($param)) {
                        $types .= 's';
                    } else {
                        $types .= 'b';
                    }
                    $bindParams[] = $param;
                }
                
                array_unshift($bindParams, $types);
                call_user_func_array([$stmt, 'bind_param'], $this->refValues($bindParams));
            }
            
            $stmt->execute();
            return $stmt;
            
        } catch (\Exception $e) {
            error_log("Error en la ejecución de la consulta: " . $e->getMessage());
            throw $e;
        }
    }
    
    private function refValues($arr) {
        $refs = [];
        foreach ($arr as $key => $value) {
            $refs[$key] = &$arr[$key];
        }
        return $refs;
    }
    
    public function fetchAll($stmt) {
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    public function fetchOne($stmt) {
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function escape($value) {
        return mysqli_real_escape_string($this->connection, $value);
    }
    
    public function lastInsertId() {
        return $this->connection->insert_id;
    }
    
    public function beginTransaction() {
        $this->connection->begin_transaction();
    }
    
    public function commit() {
        $this->connection->commit();
    }
    
    public function rollback() {
        $this->connection->rollback();
    }
    
    public function __destruct() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}
