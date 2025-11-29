<?php
/**
 * API de Préstamos
 * Endpoints para CRUD de préstamos
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Prestamo.php';

verificarAutenticacion();

$prestamoModel = new Prestamo();
$method = $_SERVER['REQUEST_METHOD'];
$response = ['success' => false, 'message' => '', 'data' => null];

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Obtener un préstamo por ID
                $prestamo = $prestamoModel->getById($_GET['id']);
                if ($prestamo) {
                    $response = ['success' => true, 'data' => $prestamo];
                } else {
                    $response['message'] = 'Préstamo no encontrado';
                }
            } elseif (isset($_GET['usuario_id'])) {
                // Obtener préstamos de un usuario
                $prestamos = $prestamoModel->getByUsuario($_GET['usuario_id']);
                $response = ['success' => true, 'data' => $prestamos];
            } elseif (isset($_GET['activos'])) {
                // Obtener préstamos activos
                $prestamos = $prestamoModel->getActivos();
                $response = ['success' => true, 'data' => $prestamos];
            } elseif (isset($_GET['vencidos'])) {
                // Obtener préstamos vencidos
                $prestamos = $prestamoModel->getVencidos();
                $response = ['success' => true, 'data' => $prestamos];
            } else {
                // Obtener todos los préstamos
                $prestamos = $prestamoModel->getAll();
                $response = ['success' => true, 'data' => $prestamos];
            }
            break;

        case 'POST':
            // Crear un nuevo préstamo
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validar datos requeridos
            if (!isset($data['libro_id']) || !isset($data['usuario_id']) || !isset($data['fecha_devolucion_esperada'])) {
                $response['message'] = 'Faltan datos requeridos';
                break;
            }

            // Establecer fecha de préstamo si no viene
            if (!isset($data['fecha_prestamo'])) {
                $data['fecha_prestamo'] = date('Y-m-d');
            }

            // Agregar bibliotecario actual si es Admin o Bibliotecario
            $usuarioActual = getUsuarioActual();
            if (in_array($usuarioActual['rol'], ['Administrador', 'Bibliotecario'])) {
                $data['bibliotecario_id'] = $usuarioActual['id'];
            }

            if ($prestamoModel->create($data)) {
                $response = ['success' => true, 'message' => 'Préstamo creado exitosamente'];
            } else {
                $response['message'] = 'Error al crear el préstamo';
            }
            break;

        case 'PUT':
            // Actualizar un préstamo o devolverlo
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $_GET['id'] ?? $data['id'] ?? null;
            
            if (isset($data['accion']) && $data['accion'] === 'devolver') {
                // Devolver préstamo
                if ($id && $prestamoModel->devolver($id, $data['observaciones'] ?? null)) {
                    $response = ['success' => true, 'message' => 'Préstamo devuelto exitosamente'];
                } else {
                    $response['message'] = 'Error al devolver el préstamo';
                }
            } else {
                $response['message'] = 'Acción no válida';
            }
            break;

        default:
            $response['message'] = 'Método no permitido';
            http_response_code(405);
            break;
    }
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
    http_response_code(500);
}

echo json_encode($response);

