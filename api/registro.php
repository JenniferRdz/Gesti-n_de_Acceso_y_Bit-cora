<?php
/**
 * API de Registro de Usuario
 * Crea un nuevo usuario en la base de datos
 */

session_start();
header('Content-Type: application/json; charset=utf-8');

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

// Leer datos JSON del body
$input = json_decode(file_get_contents('php://input'), true);

// Validar campos obligatorios
if (!$input ||
empty($input['nombre']) ||
empty($input['correo']) ||
empty($input['password']) ||
empty($input['id_tipo'])) {
    echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios.']);
    exit;
}

$nombre = trim($input['nombre']);
$correo = trim($input['correo']);
$password = $input['password'];
$id_tipo = intval($input['id_tipo']);

// Validaciones del lado del servidor
if (strlen($nombre) < 3 || strlen($nombre) > 100) {
    echo json_encode(['success' => false, 'message' => 'El nombre debe tener entre 3 y 100 caracteres.']);
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'El correo electrónico no es válido.']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres.']);
    exit;
}

// Conexión a la base de datos
require_once __DIR__ . '/../config/database.php';

try {
    // Verificar que el correo no esté registrado
    $stmtCheck = $pdo->prepare("SELECT id_usuario FROM usuario WHERE correo = :correo");
    $stmtCheck->execute(['correo' => $correo]);

    if ($stmtCheck->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Este correo electrónico ya está registrado.']);
        exit;
    }

    // Verificar que el tipo de usuario exista
    $stmtTipo = $pdo->prepare("SELECT id_tipo FROM tipo_usuario WHERE id_tipo = :id_tipo");
    $stmtTipo->execute(['id_tipo' => $id_tipo]);

    if (!$stmtTipo->fetch()) {
        echo json_encode(['success' => false, 'message' => 'El tipo de usuario seleccionado no es válido.']);
        exit;
    }

    // Hashear la contraseña
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar el nuevo usuario
    $stmtInsert = $pdo->prepare("INSERT INTO usuario (nombre_completo, correo, password, id_tipo) VALUES (:nombre, :correo, :password, :id_tipo)");
    $stmtInsert->execute([
        'nombre' => $nombre,
        'correo' => $correo,
        'password' => $passwordHash,
        'id_tipo' => $id_tipo
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Usuario registrado exitosamente.'
    ]);

}
catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error interno del servidor.']);
}
