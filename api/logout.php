<?php
/**
 * API de Cierre de Sesión
 * Destruye la sesión actual del usuario
 */

session_start();
header('Content-Type: application/json; charset=utf-8');

// Destruir toda la data de la sesión
$_SESSION = [];

// Destruir la cookie de sesión
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir la sesión
session_destroy();

echo json_encode([
    'success' => true,
    'message' => 'Sesión cerrada correctamente.'
]);
