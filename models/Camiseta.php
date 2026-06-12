<?php
// models/Camiseta.php

require_once __DIR__ . '/../config/database.php';

class Camiseta {
    
    public static function getAll(): array {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT c.*, GROUP_CONCAT(t.nombre) as tallas 
                  FROM camisetas c
                  LEFT JOIN camiseta_talla ct ON c.id = ct.camiseta_id
                  LEFT JOIN tallas t ON ct.talla_id = t.id
                  GROUP BY c.id";
                  
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $camisetas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($camisetas as &$camiseta) {
            $camiseta['tallas'] = $camiseta['tallas'] ? explode(',', $camiseta['tallas']) : [];
        }
        
        return $camisetas;
    }

    public static function getById(int $id): ?array {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT c.*, GROUP_CONCAT(t.nombre) as tallas 
                  FROM camisetas c
                  LEFT JOIN camiseta_talla ct ON c.id = ct.camiseta_id
                  LEFT JOIN tallas t ON ct.talla_id = t.id
                  WHERE c.id = :id
                  GROUP BY c.id";
                  
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $camiseta = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($camiseta) {
            $camiseta['tallas'] = $camiseta['tallas'] ? explode(',', $camiseta['tallas']) : [];
            return $camiseta;
        }
        
        return null;
    }

    public static function create(array $data) {
        $database = new Database();
        $db = $database->getConnection();
        
        try {
            $db->beginTransaction();
            
            $query = "INSERT INTO camisetas (titulo, club, pais, tipo, color, precio, detalles, codigo_producto, cliente_id) 
                      VALUES (:titulo, :club, :pais, :tipo, :color, :precio, :detalles, :codigo_producto, :cliente_id)";
                      
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(':titulo', $data['titulo']);
            $stmt->bindParam(':club', $data['club']);
            $stmt->bindParam(':pais', $data['pais']);
            $stmt->bindParam(':tipo', $data['tipo']);
            $stmt->bindParam(':color', $data['color']);
            $stmt->bindParam(':precio', $data['precio'], PDO::PARAM_INT);
            $stmt->bindParam(':detalles', $data['detalles']);
            $stmt->bindParam(':codigo_producto', $data['codigo_producto']);
            
            // Soporte para cliente_id en la creación
            $cliente_id = isset($data['cliente_id']) ? $data['cliente_id'] : null;
            $stmt->bindParam(':cliente_id', $cliente_id, PDO::PARAM_INT);
            
            $stmt->execute();
            $camiseta_id = $db->lastInsertId();
            
            if (!empty($data['tallas_ids']) && is_array($data['tallas_ids'])) {
                $query_talla = "INSERT INTO camiseta_talla (camiseta_id, talla_id) VALUES (:camiseta_id, :talla_id)";
                $stmt_talla = $db->prepare($query_talla);
                
                foreach ($data['tallas_ids'] as $talla_id) {
                    $stmt_talla->bindParam(':camiseta_id', $camiseta_id, PDO::PARAM_INT);
                    $stmt_talla->bindParam(':talla_id', $talla_id, PDO::PARAM_INT);
                    $stmt_talla->execute();
                }
            }
            
            $db->commit();
            return $camiseta_id;
            
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function update(int $id, array $data): bool {
        $database = new Database();
        $db = $database->getConnection();
        
        try {
            $db->beginTransaction();
            
            $query = "UPDATE camisetas SET 
                        titulo = :titulo, 
                        club = :club, 
                        pais = :pais, 
                        tipo = :tipo, 
                        color = :color, 
                        precio = :precio, 
                        detalles = :detalles, 
                        codigo_producto = :codigo_producto,
                        cliente_id = :cliente_id
                      WHERE id = :id";
                      
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':titulo', $data['titulo']);
            $stmt->bindParam(':club', $data['club']);
            $stmt->bindParam(':pais', $data['pais']);
            $stmt->bindParam(':tipo', $data['tipo']);
            $stmt->bindParam(':color', $data['color']);
            $stmt->bindParam(':precio', $data['precio'], PDO::PARAM_INT);
            $stmt->bindParam(':detalles', $data['detalles']);
            $stmt->bindParam(':codigo_producto', $data['codigo_producto']);
            
            $cliente_id = isset($data['cliente_id']) ? $data['cliente_id'] : null;
            $stmt->bindParam(':cliente_id', $cliente_id, PDO::PARAM_INT);
            
            $stmt->execute();
            
            if (isset($data['tallas_ids']) && is_array($data['tallas_ids'])) {
                $query_delete = "DELETE FROM camiseta_talla WHERE camiseta_id = :camiseta_id";
                $stmt_delete = $db->prepare($query_delete);
                $stmt_delete->bindParam(':camiseta_id', $id, PDO::PARAM_INT);
                $stmt_delete->execute();
                
                $query_talla = "INSERT INTO camiseta_talla (camiseta_id, talla_id) VALUES (:camiseta_id, :talla_id)";
                $stmt_talla = $db->prepare($query_talla);
                
                foreach ($data['tallas_ids'] as $talla_id) {
                    $stmt_talla->bindParam(':camiseta_id', $id, PDO::PARAM_INT);
                    $stmt_talla->bindParam(':talla_id', $talla_id, PDO::PARAM_INT);
                    $stmt_talla->execute();
                }
            }
            
            $db->commit();
            return true;
            
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function destroy(int $id): bool {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "DELETE FROM camisetas WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public static function getByCliente(int $cliente_id): array {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT c.*, GROUP_CONCAT(t.nombre) as tallas 
                  FROM camisetas c
                  LEFT JOIN camiseta_talla ct ON c.id = ct.camiseta_id
                  LEFT JOIN tallas t ON ct.talla_id = t.id
                  WHERE c.cliente_id = :cliente_id
                  GROUP BY c.id";
                  
        $stmt = $db->prepare($query);
        $stmt->bindParam(':cliente_id', $cliente_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $camisetas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($camisetas as &$camiseta) {
            $camiseta['tallas'] = $camiseta['tallas'] ? explode(',', $camiseta['tallas']) : [];
        }
        
        return $camisetas;
    }
}
