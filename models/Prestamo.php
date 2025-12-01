<?php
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
                l.titulo as libro_titulo,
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
                l.titulo as libro_titulo, l.id as libro_id,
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
                l.titulo as libro_titulo,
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

    public function getByUsuario($usuarioId) {
        $sql = "SELECT p.*, 
                l.titulo as libro_titulo,
                u.nombre as usuario_nombre, u.email as usuario_email
                FROM prestamos p
                INNER JOIN libros l ON p.libro_id = l.id
                INNER JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.usuario_id = ?
                ORDER BY p.fecha_prestamo DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }

    /**
     * Crear una solicitud de préstamo (sin reducir disponibilidad)
     */
    public function createSolicitud($data) {
        try {
            $sql = "INSERT INTO prestamos (libro_id, usuario_id, bibliotecario_id, fecha_prestamo, fecha_devolucion_esperada, estado, observaciones) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $estado = $data['estado'] ?? 'Solicitado';
            $stmt->execute([
                $data['libro_id'],
                $data['usuario_id'],
                $data['bibliotecario_id'] ?? null,
                $data['fecha_prestamo'],
                $data['fecha_devolucion_esperada'],
                $estado,
                $data['observaciones'] ?? null
            ]);
            return true;
        } catch (Exception $e) {
            error_log("Error al crear solicitud: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crear un nuevo préstamo (activo, reduce disponibilidad)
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
                $data['estado'] ?? 'Activo',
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
     * Obtener solicitudes pendientes
     */
    public function getSolicitados() {
        $sql = "SELECT p.*, 
                l.titulo as libro_titulo,
                u.nombre as usuario_nombre, u.email as usuario_email
                FROM prestamos p
                INNER JOIN libros l ON p.libro_id = l.id
                INNER JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.estado = 'Solicitado'
                ORDER BY p.fecha_prestamo ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Aprobar una solicitud de préstamo
     */
    public function aprobarSolicitud($id, $bibliotecario_id) {
        $this->db->beginTransaction();
        try {
            $prestamo = $this->getById($id);
            
            if (!$prestamo || $prestamo['estado'] != 'Solicitado') {
                throw new Exception("Solicitud no válida");
            }

            // Actualizar préstamo a Activo y asignar bibliotecario
            $sql = "UPDATE prestamos SET estado = 'Activo', bibliotecario_id = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$bibliotecario_id, $id]);

            // Actualizar disponibilidad del libro
            $libroModel = new Libro();
            $libroModel->actualizarDisponibilidad($prestamo['libro_id'], -1);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Rechazar una solicitud de préstamo
     */
    public function rechazarSolicitud($id, $observaciones = null) {
        $sql = "UPDATE prestamos SET estado = 'Devuelto', observaciones = CONCAT(COALESCE(observaciones, ''), ' | Rechazado: ', ?) WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$observaciones ?? 'Solicitud rechazada', $id]);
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

}

