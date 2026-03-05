<?php
/**
 * API para obtener los registros de la bitácora
 * Incluye información del usuario, estadísticas y paginación
 */

session_start();
header('Content-Type: application/json; charset=utf-8');

// Verificar sesión
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado.']);
    exit;
}

// Parámetros de paginación
$pagina = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$porPagina = isset($_GET['limit']) ? max(1, min(50, intval($_GET['limit']))) : 5;
$offset = ($pagina - 1) * $porPagina;

// Conexión a la base de datos
require_once __DIR__ . '/../config/database.php';

try {
    // Contar el total de registros en la bitácora
    $stmtTotal = $pdo->query("SELECT COUNT(*) as total FROM bitacora");
    $totalRegistros = intval($stmtTotal->fetch()['total']);
    $totalPaginas = max(1, ceil($totalRegistros / $porPagina));

    // Asegurar que la página no exceda el total
    if ($pagina > $totalPaginas) {
        $pagina = $totalPaginas;
        $offset = ($pagina - 1) * $porPagina;
    }

    // Obtener registros de la bitácora con paginación
    $stmt = $pdo->prepare("
        SELECT 
            b.id_registro,
            b.fecha_acceso,
            b.direccion_ip,
            b.exito,
            u.nombre_completo,
            u.correo
        FROM bitacora b
        INNER JOIN usuario u ON b.id_usuario = u.id_usuario
        ORDER BY b.fecha_acceso DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $porPagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $registros = $stmt->fetchAll();

    // Obtener estadísticas generales
    $stmtStats = $pdo->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN exito = 1 THEN 1 ELSE 0 END) as exitosos,
            SUM(CASE WHEN exito = 0 THEN 1 ELSE 0 END) as fallidos
        FROM bitacora
    ");
    $stats = $stmtStats->fetch();

    // Total de usuarios
    $stmtUsuarios = $pdo->query("SELECT COUNT(*) as total FROM usuario");
    $totalUsuarios = $stmtUsuarios->fetch();

    // Calcular rango de registros mostrados
    $desde = $totalRegistros > 0 ? $offset + 1 : 0;
    $hasta = min($offset + $porPagina, $totalRegistros);

    echo json_encode([
        'success' => true,
        'registros' => $registros,
        'paginacion' => [
            'pagina_actual' => $pagina,
            'por_pagina' => $porPagina,
            'total_registros' => $totalRegistros,
            'total_paginas' => $totalPaginas,
            'desde' => $desde,
            'hasta' => $hasta
        ],
        'estadisticas' => [
            'total' => intval($stats['total']),
            'exitosos' => intval($stats['exitosos']),
            'fallidos' => intval($stats['fallidos']),
            'usuarios' => intval($totalUsuarios['total'])
        ]
    ]);

}
catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al obtener los registros.']);
}
