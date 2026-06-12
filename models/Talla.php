<?php
// models/Talla.php

require_once __DIR__ . '/../config/database.php';

class Talla {
    
    public static function getAll(): array {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("SELECT * FROM tallas");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById(int $id): ?array {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("SELECT * FROM tallas WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $talla = $stmt->fetch(PDO::FETCH_ASSOC);
        return $talla ?: null;
    }

    public static function create(array $data) {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("INSERT INTO tallas (nombre) VALUES (:nombre)");
        $stmt->bindParam(':nombre', $data['nombre']);
        
        if ($stmt->execute()) {
            return $db->lastInsertId();
        }
        return false;
    }

    public static function update(int $id, array $data): bool {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("UPDATE tallas SET nombre = :nombre WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $data['nombre']);
        return $stmt->execute();
    }

    public static function destroy(int $id): bool {
        $db = (new Database())->getConnection();
        // Gracias a que en SQL definimos ON DELETE CASCADE en la tabla pivot, 
        // al borrar una talla aquí, se borra automáticamente su relación con cualquier camiseta.
        $stmt = $db->prepare("DELETE FROM tallas WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
