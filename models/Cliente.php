<?php
// models/Cliente.php

require_once __DIR__ . '/../config/database.php';

class Cliente {

    /**
     * Obtener todos los clientes B2B.
     * @return array
     */
    public static function getAll(): array {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT * FROM clientes";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener un cliente específico por su ID.
     * @param int $id
     * @return array|null
     */
    public static function getById(int $id): ?array {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT * FROM clientes WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
        return $cliente ?: null;
    }

    /**
     * Crear un nuevo cliente B2B.
     * @param array $data
     * @return int|bool Retorna el ID insertado o false si falla.
     */
    public static function create(array $data) {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "INSERT INTO clientes (nombre_comercial, rut, direccion, categoria, contacto_nombre, contacto_correo, porcentaje_oferta) 
                  VALUES (:nombre_comercial, :rut, :direccion, :categoria, :contacto_nombre, :contacto_correo, :porcentaje_oferta)";
                  
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(':nombre_comercial', $data['nombre_comercial']);
        $stmt->bindParam(':rut', $data['rut']);
        $stmt->bindParam(':direccion', $data['direccion']);
        $stmt->bindParam(':categoria', $data['categoria']);
        $stmt->bindParam(':contacto_nombre', $data['contacto_nombre']);
        $stmt->bindParam(':contacto_correo', $data['contacto_correo']);
        
        // Si no envían porcentaje de oferta, asignamos 0 por defecto
        $porcentaje = isset($data['porcentaje_oferta']) ? $data['porcentaje_oferta'] : 0;
        $stmt->bindParam(':porcentaje_oferta', $porcentaje);
        
        if ($stmt->execute()) {
            return $db->lastInsertId();
        }
        return false;
    }

    /**
     * Actualizar los datos de un cliente existente.
     * @param int $id
     * @param array $data
     * @return bool
     */
    public static function update(int $id, array $data): bool {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "UPDATE clientes SET 
                    nombre_comercial = :nombre_comercial, 
                    rut = :rut, 
                    direccion = :direccion, 
                    categoria = :categoria, 
                    contacto_nombre = :contacto_nombre, 
                    contacto_correo = :contacto_correo, 
                    porcentaje_oferta = :porcentaje_oferta 
                  WHERE id = :id";
                  
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre_comercial', $data['nombre_comercial']);
        $stmt->bindParam(':rut', $data['rut']);
        $stmt->bindParam(':direccion', $data['direccion']);
        $stmt->bindParam(':categoria', $data['categoria']);
        $stmt->bindParam(':contacto_nombre', $data['contacto_nombre']);
        $stmt->bindParam(':contacto_correo', $data['contacto_correo']);
        
        $porcentaje = isset($data['porcentaje_oferta']) ? $data['porcentaje_oferta'] : 0;
        $stmt->bindParam(':porcentaje_oferta', $porcentaje);
        
        return $stmt->execute();
    }

    /**
     * Eliminar un cliente, aplicando validaciones de reglas de negocio.
     * @param int $id
     * @return array Arreglo con estado (éxito/error) y mensaje.
     */
  public static function destroy(int $id): array {
        $database = new Database();
        $db = $database->getConnection();
        
        // TAREA 5: Validación para evitar eliminar clientes con camisetas asociadas
        $checkQuery = "SELECT COUNT(*) FROM camisetas WHERE cliente_id = :id";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':id', $id, PDO::PARAM_INT);
        $checkStmt->execute();
        
        if ($checkStmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'No se puede eliminar el cliente porque tiene camisetas asociadas a su inventario.'];
        }

        $query = "DELETE FROM clientes WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Cliente eliminado correctamente.'];
            } else {
                return ['success' => false, 'message' => 'El cliente no existe.'];
            }
        }
        return ['success' => false, 'message' => 'Error al intentar eliminar el cliente.'];
    }
}
