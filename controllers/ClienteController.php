<?php
// controllers/ClienteController.php

require_once __DIR__ . '/../models/Cliente.php';

class ClienteController {

    /**
     * Helper privado para estructurar y enviar respuestas JSON consistentes
     */
    private static function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data);
        exit();
    }

    /**
     * Lista todos los clientes B2B (index)
     */
    public static function index() {
        $clientes = Cliente::getAll();
        self::jsonResponse(["success" => true, "data" => $clientes]);
    }

    /**
     * Muestra el detalle de un cliente según su ID
     */
    public static function show(int $id) {
        $cliente = Cliente::getById($id);
        
        if ($cliente) {
            self::jsonResponse(["success" => true, "data" => $cliente]);
        } else {
            self::jsonResponse(["success" => false, "message" => "Cliente no encontrado"], 404);
        }
    }

    /**
     * Almacena un nuevo cliente B2B aplicando validaciones básicas
     */
    public static function store() {
        // Capturar el cuerpo de la solicitud HTTP (JSON)
        $data = json_decode(file_get_contents("php://input"), true);

        // Validación de campos obligatorios requerida en la Tarea 2 y 5
        if (empty($data['nombre_comercial']) || empty($data['rut']) || empty($data['categoria'])) {
            self::jsonResponse([
                "success" => false, 
                "message" => "Faltan datos obligatorios: nombre_comercial, rut y categoria son requeridos."
            ], 400);
        }

        // Restringir a las categorías válidas según las especificaciones del caso
        if (!in_array($data['categoria'], ['Regular', 'Preferencial'])) {
            self::jsonResponse([
                "success" => false, 
                "message" => "La categoría proporcionada no es válida. Debe ser 'Regular' o 'Preferencial'."
            ], 400);
        }

        $id = Cliente::create($data);

        if ($id) {
            self::jsonResponse(["success" => true, "message" => "Cliente registrado exitosamente", "id" => $id], 201);
        } else {
            self::jsonResponse([
                "success" => false, 
                "message" => "Error al registrar el cliente en el sistema. Asegúrese de que el RUT no esté duplicado."
            ], 500);
        }
    }

    /**
     * Actualiza los datos de un cliente existente
     */
    public static function update(int $id) {
        $data = json_decode(file_get_contents("php://input"), true);

        // Verificar si el recurso existe antes de intentar modificarlo
        $clienteActual = Cliente::getById($id);
        if (!$clienteActual) {
            self::jsonResponse(["success" => false, "message" => "Cliente no encontrado para actualizar"], 404);
        }

        if (empty($data['nombre_comercial']) || empty($data['rut']) || empty($data['categoria'])) {
            self::jsonResponse(["success" => false, "message" => "Faltan datos obligatorios para proceder con la actualización."], 400);
        }

        if (Cliente::update($id, $data)) {
            self::jsonResponse(["success" => true, "message" => "Cliente actualizado exitosamente"]);
        } else {
            self::jsonResponse(["success" => false, "message" => "Error interno al intentar actualizar el cliente."], 500);
        }
    }

    /**
     * Elimina un cliente controlando las restricciones de integridad
     */
    public static function destroy(int $id) {
        $clienteActual = Cliente::getById($id);
        if (!$clienteActual) {
            self::jsonResponse(["success" => false, "message" => "Cliente no encontrado para eliminar"], 404);
        }

        // Llama al método destroy del modelo que procesa las reglas de negocio
        $resultado = Cliente::destroy($id);

        if ($resultado['success']) {
            self::jsonResponse(["success" => true, "message" => $resultado['message']]);
        } else {
            // Si la regla de negocio bloquea la eliminación, responde con código 400 (Bad Request)
            self::jsonResponse(["success" => false, "message" => $resultado['message']], 400);
        }
    }

/**
     *  Retorna todas las camisetas asociadas a un cliente B2B
     */
    public static function getCamisetas(int $id) {
        // Requerir el modelo de camisetas para usar la nueva función
        require_once __DIR__ . '/../models/Camiseta.php';
        
        $camisetas = Camiseta::getByCliente($id);
        
        if (!empty($camisetas)) {
            self::jsonResponse(["success" => true, "data" => $camisetas]);
        } else {
            self::jsonResponse(["success" => false, "message" => "Este cliente no tiene camisetas asociadas o no existe."], 404);
        }
    }}
