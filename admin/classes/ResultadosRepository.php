<?php
namespace Admin\Classes;

class ResultadosRepository extends BaseRepository {
    public function __construct() {
        parent::__construct('t_resultado_resumen');
    }
    
    public function getResultadosConFiltros($filtros = [], $inicio = 0, $limite = 15) {
        $sql = "SELECT r.*, s.nombre as semestre, c.nombre_carrera 
                FROM {$this->table} r
                LEFT JOIN t_semestres s ON s.id_semestre = (
                    SELECT id_semestre FROM t_semestres 
                    WHERE fecha_inicio <= r.fecha AND fecha_fin >= r.fecha
                    ORDER BY fecha_inicio DESC LIMIT 1
                )
                LEFT JOIN t_estudiante e ON e.id_estudiante = r.id_estudiante
                LEFT JOIN t_carrera c ON c.id_carrera = e.id_carrera
                WHERE r.estado = 0";
        
        $params = [];
        
        if (!empty($filtros['semestre'])) {
            $sql .= " AND s.id_semestre = ?";
            $params[] = $filtros['semestre'];
        }
        
        if (!empty($filtros['fecha_inicio'])) {
            $sql .= " AND r.fecha >= ?";
            $params[] = $filtros['fecha_inicio'];
        }
        
        if (!empty($filtros['fecha_fin'])) {
            $sql .= " AND r.fecha <= ?";
            $params[] = $filtros['fecha_fin'];
        }
        
        $sql .= " ORDER BY r.fecha DESC, r.id_resumen DESC LIMIT ?, ?";
        $params[] = $inicio;
        $params[] = $limite;
        
        $stmt = $this->db->query($sql, $params);
        return $this->db->fetchAll($stmt);
    }
    
    public function getPorcentajeBeca($marcas) {
        $sql = "SELECT porcentaje_beca 
                FROM t_rangos_becas 
                WHERE punt_min <= ? AND punt_max >= ? 
                ORDER BY porcentaje_beca DESC 
                LIMIT 1";
                
        $stmt = $this->db->query($sql, [$marcas, $marcas]);
        $resultado = $this->db->fetchOne($stmt);
        
        return $resultado ? $resultado['porcentaje_beca'] : 0;
    }
}
