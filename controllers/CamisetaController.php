<?php
// controllers/CamisetaController.php

require_once __DIR__ . '/../models/Camiseta.php';

class CamisetaController {

    /**
     * Helper privado para enviar respuestas JSON estándar
     */
    private static function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        // Aseguramos la cabecera requerida en la Tarea 4
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    /**
     * Lista todas las camisetas (Equivale al método 'void' o index)
     */
    public static function index() {
        $camisetas = Camiseta::getAll();
        self::jsonResponse(["success" => true, "data" => $camisetas]);
    }

    /**
     * Muestra una camiseta específica por su ID
     */
    public static function show(int $id) {
        $camiseta = Camiseta::getById($id);
        
        if ($camiseta) {
            self::jsonResponse(["success" => true, "data" => $camiseta]);
        } else {
            self::jsonResponse(["success" => false, "message" => "Camiseta no encontrada"], 404);
        }
    }

    /**
     * Almacena una nueva camiseta validando los datos obligatorios
     */
    public static function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        // Validación de datos obligatorios requerida en la Tarea 2
        if (empty($data['titulo']) || empty($data['club']) || empty($data['precio']) || empty($data['codigo_producto'])) {
            self::jsonResponse(["success" => false, "message" => "Faltan datos obligatorios: titulo, club, precio y codigo_producto son requeridos."], 400);
        }

        $id = Camiseta::create($data);

        if ($id) {
            self::jsonResponse(["success" => true, "message" => "Camiseta creada exitosamente", "id" => $id], 201);
        } else {
            self::jsonResponse(["success" => false, "message" => "Error al crear la camiseta en la base de datos (Verifique que el código de producto no esté duplicado)."], 500);
        }
    }

    /**
     * Actualiza una camiseta existente
     */
    public static function update(int $id) {
        $data = json_decode(file_get_contents("php://input"), true);

        // Verificamos si la camiseta existe primero
        $camisetaActual = Camiseta::getById($id);
        if (!$camisetaActual) {
            self::jsonResponse(["success" => false, "message" => "Camiseta no encontrada para actualizar"], 404);
        }

        // Validación básica
        if (empty($data['titulo']) || empty($data['precio'])) {
            self::jsonResponse(["success" => false, "message" => "Faltan datos obligatorios para la actualización."], 400);
        }

        if (Camiseta::update($id, $data)) {
            self::jsonResponse(["success" => true, "message" => "Camiseta actualizada exitosamente"]);
        } else {
            self::jsonResponse(["success" => false, "message" => "Error al actualizar la camiseta."], 500);
        }
    }

    /**
     * Elimina una camiseta por su ID
     */
    public static function destroy(int $id) {
        $camisetaActual = Camiseta::getById($id);
        if (!$camisetaActual) {
            self::jsonResponse(["success" => false, "message" => "Camiseta no encontrada para eliminar"], 404);
        }

        if (Camiseta::destroy($id)) {
            self::jsonResponse(["success" => true, "message" => "Camiseta eliminada exitosamente"]);
        } else {
            self::jsonResponse(["success" => false, "message" => "Error al eliminar la camiseta."], 500);
        }
    }

/**
     * TAREA 6: Calcula el precio final de una camiseta para un cliente específico.
     * @param int $camiseta_id
     * @param int $cliente_id
     */
    public static function getPrecioFinal(int $camiseta_id, int $cliente_id) {
        // 1. Obtener la camiseta y validar que exista
        $camiseta = Camiseta::getById($camiseta_id);
        if (!$camiseta) {
            self::jsonResponse(["success" => false, "message" => "Camiseta no encontrada"], 404);
        }

        // 2. Importar el modelo Cliente y validar que el cliente exista
        require_once __DIR__ . '/../models/Cliente.php';
        $cliente = Cliente::getById($cliente_id);
        if (!$cliente) {
            self::jsonResponse(["success" => false, "message" => "Cliente no encontrado"], 404);
        }

        // 3. Lógica de negocio (Regla de precios)
        $precio_base = $camiseta['precio'];
        $precio_final = $precio_base;
        $descuento_aplicado = 0;
        $mensaje_oferta = "Precio regular aplicado.";

        if ($cliente['categoria'] === 'Preferencial' && $cliente['porcentaje_oferta'] > 0) {
            // Calcular el descuento basado en el porcentaje_oferta del cliente
            $descuento_aplicado = ($precio_base * $cliente['porcentaje_oferta']) / 100;
            $precio_final = $precio_base - $descuento_aplicado;
            $mensaje_oferta = "Descuento preferencial del " . $cliente['porcentaje_oferta'] . "% aplicado.";
        }

        // 4. Retornar la respuesta estructurada
        self::jsonResponse([
            "success" => true,
            "data" => [
                "camiseta_id" => $camiseta['id'],
                "camiseta_titulo" => $camiseta['titulo'],
                "cliente_id" => $cliente['id'],
                "cliente_nombre" => $cliente['nombre_comercial'],
                "categoria_cliente" => $cliente['categoria'],
                "precio_base" => $precio_base,
                "descuento_aplicado" => $descuento_aplicado,
                "precio_final" => $precio_final,
                "mensaje" => $mensaje_oferta
            ]
        ]);
    }
}
