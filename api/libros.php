<?php
/**
 * API de Libros
 * Endpoints para CRUD de libros
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Libro.php';

verificarAutenticacion();

$libroModel = new Libro();
$method = $_SERVER['REQUEST_METHOD'];
$response = ['success' => false, 'message' => '', 'data' => null];

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Obtener un libro por ID
                $libro = $libroModel->getById($_GET['id']);
                if ($libro) {
                    $response = ['success' => true, 'data' => $libro];
                } else {
                    $response['message'] = 'Libro no encontrado';
                }
            } else {
                // Obtener todos los libros
                $libros = $libroModel->getAll();
                $response = ['success' => true, 'data' => $libros];
            }
            break;

        case 'POST':
            // Crear un nuevo libro
            $data = json_decode(file_get_contents('php://input'), true);
            if ($libroModel->create($data)) {
                $response = ['success' => true, 'message' => 'Libro creado exitosamente'];
            } else {
                $response['message'] = 'Error al crear el libro';
            }
            break;

        case 'PUT':
            // Actualizar un libro
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $_GET['id'] ?? $data['id'] ?? null;
            if ($id && $libroModel->update($id, $data)) {
                $response = ['success' => true, 'message' => 'Libro actualizado exitosamente'];
            } else {
                $response['message'] = 'Error al actualizar el libro';
            }
            break;

        case 'DELETE':
            // Eliminar un libro
            $id = $_GET['id'] ?? null;
            if ($id && $libroModel->delete($id)) {
                $response = ['success' => true, 'message' => 'Libro eliminado exitosamente'];
            } else {
                $response['message'] = 'Error al eliminar el libro';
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

