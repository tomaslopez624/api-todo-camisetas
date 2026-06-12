<?php
// controllers/TallaController.php

require_once __DIR__ . '/../models/Talla.php';

class TallaController {

    private static function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data);
        exit();
    }

    public static function index() {
        self::jsonResponse(["success" => true, "data" => Talla::getAll()]);
    }

    public static function show(int $id) {
        $talla = Talla::getById($id);
        if ($talla) {
            self::jsonResponse(["success" => true, "data" => $talla]);
        } else {
            self::jsonResponse(["success" => false, "message" => "Talla no encontrada"], 404);
        }
    }

    public static function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (empty($data['nombre'])) {
            self::jsonResponse(["success" => false, "message" => "El nombre de la talla es obligatorio."], 400);
        }

        $id = Talla::create($data);
        if ($id) {
            self::jsonResponse(["success" => true, "message" => "Talla creada exitosamente", "id" => $id], 201);
        } else {
            self::jsonResponse(["success" => false, "message" => "Error al crear la talla."], 500);
        }
    }

    public static function update(int $id) {
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['nombre'])) {
            self::jsonResponse(["success" => false, "message" => "El nombre de la talla es obligatorio."], 400);
        }

        if (Talla::update($id, $data)) {
            self::jsonResponse(["success" => true, "message" => "Talla actualizada exitosamente"]);
        } else {
            self::jsonResponse(["success" => false, "message" => "Error al actualizar la talla."], 500);
        }
    }

    public static function destroy(int $id) {
        if (Talla::destroy($id)) {
            self::jsonResponse(["success" => true, "message" => "Talla eliminada exitosamente"]);
        } else {
            self::jsonResponse(["success" => false, "message" => "Error al eliminar la talla."], 500);
        }
    }
}
