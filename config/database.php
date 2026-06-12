<?php
// config/database.php

class Database {
    // Ruta absoluta al archivo SQLite
    private $db_path = __DIR__ . '/../database.sqlite';
    public $conn;

    // Método para obtener la conexión a la base de datos
    public function getConnection() {
        $this->conn = null;

        try {
            // Conexión PDO para SQLite
            $this->conn = new PDO("sqlite:" . $this->db_path);
            
            // Habilitar excepciones para capturar errores fácilmente
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Habilitar el soporte para llaves foráneas (Foreign Keys) en SQLite
            $this->conn->exec("PRAGMA foreign_keys = ON;");
            
        } catch(PDOException $exception) {
            // Si hay un error, retornamos un JSON y detenemos la ejecución
            http_response_code(500);
            echo json_encode(["error" => "Error de conexión: " . $exception->getMessage()]);
            exit();
        }

        return $this->conn;
    }
}
