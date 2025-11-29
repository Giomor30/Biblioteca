<?php
/**
 * API de Autores
 * Endpoints para CRUD de autores
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Autor.php';

verificarAutenticacion();

$autorModel = new Autor();
$method = $_SERVER['REQUEST_METHOD'];
$response = ['success' => false, 'message' => '', 'data' => null];

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Obtener un autor por ID
                $autor = $autorModel->getById($_GET['id']);
                if ($autor) {
                    $response = ['success' => true, 'data' => $autor];
                } else {
                    $response['message'] = 'Autor no encontrado';
                }
            } else {
                // Obtener todos los autores
                $autores = $autorModel->getAll();
                $response = ['success' => true, 'data' => $autores];
            }
            break;

        case 'POST':
            // Crear un nuevo autor
            $data = json_decode(file_get_contents('php://input'), true);
            if ($autorModel->create($data)) {
                $response = ['success' => true, 'message' => 'Autor creado exitosamente'];
            } else {
                $response['message'] = 'Error al crear el autor';
            }
            break;

        case 'PUT':
            // Actualizar un autor
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $_GET['id'] ?? $data['id'] ?? null;
            if ($id && $autorModel->update($id, $data)) {
                $response = ['success' => true, 'message' => 'Autor actualizado exitosamente'];
            } else {
                $response['message'] = 'Error al actualizar el autor';
            }
            break;

        case 'DELETE':
            // Eliminar un autor
            $id = $_GET['id'] ?? null;
            if ($id && $autorModel->delete($id)) {
                $response = ['success' => true, 'message' => 'Autor eliminado exitosamente'];
            } else {
                $response['message'] = 'Error al eliminar el autor';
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

