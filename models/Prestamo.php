<?php
/**
 * Modelo de Préstamo
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Libro.php';

class Prestamo {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtener todos los préstamos con información relacionada
     */
    public function getAll() {
        $sql = "SELECT p.*, 
                l.titulo as libro_titulo, l.isbn,
                u.nombre as usuario_nombre, u.email as usuario_email,
                b.nombre as bibliotecario_nombre
                FROM prestamos p
                INNER JOIN libros l ON p.libro_id = l.id
                INNER JOIN usuarios u ON p.usuario_id = u.id
                LEFT JOIN usuarios b ON p.bibliotecario_id = b.id
                ORDER BY p.fecha_prestamo DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Obtener un préstamo por ID
     */
    public function getById($id) {
        $sql = "SELECT p.*, 
                l.titulo as libro_titulo, l.isbn, l.id as libro_id,
                u.nombre as usuario_nombre, u.email as usuario_email, u.id as usuario_id,
                b.nombre as bibliotecario_nombre, b.id as bibliotecario_id
                FROM prestamos p
                INNER JOIN libros l ON p.libro_id = l.id
                INNER JOIN usuarios u ON p.usuario_id = u.id
                LEFT JOIN usuarios b ON p.bibliotecario_id = b.id
                WHERE p.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Obtener préstamos activos
     */
    public function getActivos() {
        $sql = "SELECT p.*, 
                l.titulo as libro_titulo, l.isbn,
                u.nombre as usuario_nombre, u.email as usuario_email
                FROM prestamos p
                INNER JOIN libros l ON p.libro_id = l.id
                INNER JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.estado = 'Activo'
                ORDER BY p.fecha_devolucion_esperada";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Obtener préstamos vencidos
     */
    public function getVencidos() {
        $sql = "SELECT p.*, 
                l.titulo as libro_titulo,
                u.nombre as usuario_nombre, u.email as usuario_email
                FROM prestamos p
                INNER JOIN libros l ON p.libro_id = l.id
                INNER JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.estado = 'Activo' AND p.fecha_devolucion_esperada < CURDATE()";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Crear un nuevo préstamo
     */
    public function create($data) {
        $this->db->beginTransaction();
        try {
            // Crear el préstamo
            $sql = "INSERT INTO prestamos (libro_id, usuario_id, bibliotecario_id, fecha_prestamo, fecha_devolucion_esperada, estado, observaciones) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $data['libro_id'],
                $data['usuario_id'],
                $data['bibliotecario_id'] ?? null,
                $data['fecha_prestamo'],
                $data['fecha_devolucion_esperada'],
                'Activo',
                $data['observaciones'] ?? null
            ]);

            // Actualizar disponibilidad del libro
            $libroModel = new Libro();
            $libroModel->actualizarDisponibilidad($data['libro_id'], -1);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Registrar devolución de un préstamo
     */
    public function devolver($id, $observaciones = null) {
        $this->db->beginTransaction();
        try {
            $prestamo = $this->getById($id);
            
            if (!$prestamo || $prestamo['estado'] != 'Activo') {
                throw new Exception("Préstamo no válido");
            }

            // Actualizar préstamo
            $sql = "UPDATE prestamos SET estado = 'Devuelto', fecha_devolucion_real = CURDATE(), observaciones = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$observaciones, $id]);

            // Actualizar disponibilidad del libro
            $libroModel = new Libro();
            $libroModel->actualizarDisponibilidad($prestamo['libro_id'], 1);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Obtener préstamos de un usuario
     */
    public function getByUsuario($usuario_id) {
        $sql = "SELECT p.*, l.titulo as libro_titulo, l.isbn
                FROM prestamos p
                INNER JOIN libros l ON p.libro_id = l.id
                WHERE p.usuario_id = ?
                ORDER BY p.fecha_prestamo DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll();
    }
}

