<?php
namespace Admin\Classes;

abstract class BaseRepository {
    protected $db;
    protected $table;
    
    public function __construct($table) {
        $this->db = DatabaseManager::getInstance();
        $this->table = $table;
    }
    
    public function findAll($where = "", $orderBy = "", $limit = "") {
        $sql = "SELECT * FROM {$this->table}";
        
        if (!empty($where)) {
            $sql .= " WHERE $where";
        }
        
        if (!empty($orderBy)) {
            $sql .= " ORDER BY $orderBy";
        }
        
        if (!empty($limit)) {
            $sql .= " LIMIT $limit";
        }
        
        $stmt = $this->db->query($sql);
        return $this->db->fetchAll($stmt);
    }
    
    public function findOne($where) {
        $sql = "SELECT * FROM {$this->table} WHERE $where LIMIT 1";
        $stmt = $this->db->query($sql);
        return $this->db->fetchOne($stmt);
    }
    
    public function insert($data) {
        $columns = implode(", ", array_keys($data));
        $values = implode(", ", array_fill(0, count($data), "?"));
        
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($values)";
        $stmt = $this->db->query($sql, array_values($data));
        
        return $this->db->lastInsertId();
    }
    
    public function update($data, $where) {
        $set = [];
        foreach ($array_keys($data) as $key) {
            $set[] = "$key = ?";
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(", ", $set) . " WHERE $where";
        return $this->db->query($sql, array_values($data));
    }
    
    public function delete($where) {
        $sql = "UPDATE {$this->table} SET estado = 1 WHERE $where";
        return $this->db->query($sql);
    }
    
    public function count($where = "") {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        if (!empty($where)) {
            $sql .= " WHERE $where";
        }
        
        $stmt = $this->db->query($sql);
        $result = $this->db->fetchOne($stmt);
        return (int)$result['total'];
    }
}
