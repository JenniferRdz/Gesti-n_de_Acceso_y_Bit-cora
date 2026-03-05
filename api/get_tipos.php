<?php
/**
 * API para obtener los tipos de usuario
 * Se usa en el formulario de registro (select dinámico)
 */

header('Content-Type: application/json; charset=utf-8');

// Solo aceptar GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

// Conexión a la base de datos
require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->query("SELECT id_tipo, nombre_tipo FROM tipo_usuario ORDER BY id_tipo ASC");
    $tipos = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'tipos' => $tipos
    ]);

}
catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al obtener los tipos de usuario.']);
}
