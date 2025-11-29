<?php
/**
 * API de Usuarios
 * Endpoints para CRUD de usuarios
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Usuario.php';

verificarAutenticacion();
verificarRol(['Administrador', 'Bibliotecario']);

$usuarioModel = new Usuario();
$method = $_SERVER['REQUEST_METHOD'];
$response = ['success' => false, 'message' => '', 'data' => null];

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Obtener un usuario por ID
                $usuario = $usuarioModel->getById($_GET['id']);
                if ($usuario) {
                    unset($usuario['password']); // No enviar la contraseña
                    $response = ['success' => true, 'data' => $usuario];
                } else {
                    $response['message'] = 'Usuario no encontrado';
                }
            } else {
                // Obtener todos los usuarios
                $usuarios = $usuarioModel->getAll();
                $response = ['success' => true, 'data' => $usuarios];
            }
            break;

        case 'POST':
            // Crear un nuevo usuario
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['password'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }
            if ($usuarioModel->create($data)) {
                $response = ['success' => true, 'message' => 'Usuario creado exitosamente'];
            } else {
                $response['message'] = 'Error al crear el usuario';
            }
            break;

        case 'PUT':
            // Actualizar un usuario
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $_GET['id'] ?? $data['id'] ?? null;
            if (isset($data['password']) && !empty($data['password'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            } else {
                unset($data['password']);
            }
            if ($id && $usuarioModel->update($id, $data)) {
                $response = ['success' => true, 'message' => 'Usuario actualizado exitosamente'];
            } else {
                $response['message'] = 'Error al actualizar el usuario';
            }
            break;

        case 'DELETE':
            // Eliminar un usuario (soft delete)
            $id = $_GET['id'] ?? null;
            if ($id && $usuarioModel->delete($id)) {
                $response = ['success' => true, 'message' => 'Usuario eliminado exitosamente'];
            } else {
                $response['message'] = 'Error al eliminar el usuario';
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

