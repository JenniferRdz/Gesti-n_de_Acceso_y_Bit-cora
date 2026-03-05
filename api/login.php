<?php
/**
 * API de Login
 * Procesa la autenticación del usuario y registra en la bitácora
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

if (!$input || empty($input['correo']) || empty($input['password'])) {
    echo json_encode(['success' => false, 'message' => 'Correo y contraseña son obligatorios.']);
    exit;
}

$correo = trim($input['correo']);
$password = $input['password'];

// Obtener la IP real del cliente (cubre proxies, balanceadores, IPv6)
function obtenerIpCliente()
{
    $headers = [
        'HTTP_CLIENT_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_REAL_IP',
        'HTTP_X_FORWARDED',
        'HTTP_FORWARDED_FOR',
        'HTTP_FORWARDED',
        'REMOTE_ADDR'
    ];

    foreach ($headers as $header) {
        if (!empty($_SERVER[$header])) {
            // Puede venir una lista separada por comas (en caso de múltiples proxies)
            $ips = explode(',', $_SERVER[$header]);
            $ip = trim($ips[0]);

            // Validar que sea una IP válida
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                // Convertir ::1 (IPv6 loopback) a 127.0.0.1 para mejor legibilidad
                if ($ip === '::1') {
                    return '127.0.0.1';
                }
                return $ip;
            }
        }
    }

    return '0.0.0.0';
}

$ip = obtenerIpCliente();

// Conexión a la base de datos
require_once __DIR__ . '/../config/database.php';

try {
    // Buscar usuario por correo
    $stmt = $pdo->prepare("SELECT id_usuario, nombre_completo, correo, password, id_tipo FROM usuario WHERE correo = :correo");
    $stmt->execute(['correo' => $correo]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {
        // === Login EXITOSO ===

        // Registrar en la bitácora
        $stmtBitacora = $pdo->prepare("INSERT INTO bitacora (id_usuario, direccion_ip, exito) VALUES (:id_usuario, :ip, 1)");
        $stmtBitacora->execute([
            'id_usuario' => $usuario['id_usuario'],
            'ip' => $ip
        ]);

        // Crear sesión
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre_completo'] = $usuario['nombre_completo'];
        $_SESSION['correo'] = $usuario['correo'];
        $_SESSION['id_tipo'] = $usuario['id_tipo'];
        $_SESSION['loggedIn'] = true;

        echo json_encode([
            'success' => true,
            'message' => 'Inicio de sesión exitoso.',
            'usuario' => [
                'nombre' => $usuario['nombre_completo'],
                'correo' => $usuario['correo']
            ]
        ]);
    }
    else {
        // === Login FALLIDO ===

        // Si encontramos al usuario, registrar intento fallido en bitácora
        if ($usuario) {
            $stmtBitacora = $pdo->prepare("INSERT INTO bitacora (id_usuario, direccion_ip, exito) VALUES (:id_usuario, :ip, 0)");
            $stmtBitacora->execute([
                'id_usuario' => $usuario['id_usuario'],
                'ip' => $ip
            ]);
        }

        echo json_encode([
            'success' => false,
            'message' => 'Correo electrónico o contraseña incorrectos.'
        ]);
    }

}
catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error interno del servidor.']);
}
