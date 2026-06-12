<?php
// routes/api.php

// 1. Importar los controladores
require_once __DIR__ . '/../controllers/CamisetaController.php';
require_once __DIR__ . '/../controllers/ClienteController.php';
require_once __DIR__ . '/../controllers/TallaController.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// ==========================================
// TAREA 6: Precio Final con Descuento
// ==========================================
// GET /camisetas/{camiseta_id}/precio-final/{cliente_id}
if ($method === 'GET' && preg_match('/^\/camisetas\/([0-9]+)\/precio-final\/([0-9]+)$/', $uri, $matches)) {
    CamisetaController::getPrecioFinal((int)$matches[1], (int)$matches[2]);
    exit();
}

// ==========================================
// RUTAS PARA CAMISETAS
// ==========================================
if ($method === 'GET' && preg_match('/^\/camisetas\/?$/', $uri)) {
    CamisetaController::index();
}
elseif ($method === 'GET' && preg_match('/^\/camisetas\/([0-9]+)$/', $uri, $matches)) {
    CamisetaController::show((int)$matches[1]);
}
elseif ($method === 'POST' && preg_match('/^\/camisetas\/?$/', $uri)) {
    CamisetaController::store();
}
elseif ($method === 'PUT' && preg_match('/^\/camisetas\/([0-9]+)$/', $uri, $matches)) {
    CamisetaController::update((int)$matches[1]);
}
elseif ($method === 'DELETE' && preg_match('/^\/camisetas\/([0-9]+)$/', $uri, $matches)) {
    CamisetaController::destroy((int)$matches[1]);
}

// ==========================================
// RUTAS PARA CLIENTES
// ==========================================
elseif ($method === 'GET' && preg_match('/^\/clientes\/?$/', $uri)) {
    ClienteController::index();
}
elseif ($method === 'GET' && preg_match('/^\/clientes\/([0-9]+)$/', $uri, $matches)) {
    ClienteController::show((int)$matches[1]);
}
elseif ($method === 'POST' && preg_match('/^\/clientes\/?$/', $uri)) {
    ClienteController::store();
}
elseif ($method === 'PUT' && preg_match('/^\/clientes\/([0-9]+)$/', $uri, $matches)) {
    ClienteController::update((int)$matches[1]);
}
elseif ($method === 'DELETE' && preg_match('/^\/clientes\/([0-9]+)$/', $uri, $matches)) {
    ClienteController::destroy((int)$matches[1]);
}

// ==========================================
// RUTAS PARA TALLAS
// ==========================================
elseif ($method === 'GET' && preg_match('/^\/tallas\/?$/', $uri)) {
    TallaController::index();
}
elseif ($method === 'GET' && preg_match('/^\/tallas\/([0-9]+)$/', $uri, $matches)) {
    TallaController::show((int)$matches[1]);
}
elseif ($method === 'POST' && preg_match('/^\/tallas\/?$/', $uri)) {
    TallaController::store();
}
elseif ($method === 'PUT' && preg_match('/^\/tallas\/([0-9]+)$/', $uri, $matches)) {
    TallaController::update((int)$matches[1]);
}
elseif ($method === 'DELETE' && preg_match('/^\/tallas\/([0-9]+)$/', $uri, $matches)) {
    TallaController::destroy((int)$matches[1]);
}
// Listar camisetas por cliente (GET /clientes/{id}/camisetas)
elseif ($method === 'GET' && preg_match('/^\/clientes\/([0-9]+)\/camisetas\/?$/', $uri, $matches)) {
    ClienteController::getCamisetas((int)$matches[1]);
}
// ==========================================
// RUTA NO ENCONTRADA (404 Fallback)
// ==========================================
else {
    http_response_code(404);
    echo json_encode(["success" => false, "message" => "Ruta no encontrada en la API"]);
    exit();
}
