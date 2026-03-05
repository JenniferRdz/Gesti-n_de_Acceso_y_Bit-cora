<?php
/**
 * API de Verificación de Sesión
 * Retorna la información de la sesión actual
 */

session_start();
header('Content-Type: application/json; charset=utf-8');

if (isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] === true) {
    echo json_encode([
        'loggedIn' => true,
        'id_usuario' => $_SESSION['id_usuario'],
        'nombre' => $_SESSION['nombre_completo'],
        'correo' => $_SESSION['correo'],
        'id_tipo' => $_SESSION['id_tipo']
    ]);
}
else {
    echo json_encode([
        'loggedIn' => false
    ]);
}
