<?php
/**
 * Configuración de conexión a la base de datos MariaDB
 * Sistema de Gestión de Acceso y Bitácora Institucional
 */

$DB_HOST = 'localhost';
$DB_NAME = 'gestion_accesos';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORT = 3306;

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error de conexión a la base de datos.']);
    exit;
}
