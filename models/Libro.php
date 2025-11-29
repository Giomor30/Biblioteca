<?php
/**
 * Modelo de Libro
 */
require_once __DIR__ . '/../config/database.php';

class Libro {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtener todos los libros con información del autor
     */
    public function getAll() {
        $sql = "SELECT l.*, a.nombre as autor_nombre, a.apellido as autor_apellido 
                FROM libros l 
                INNER JOIN autores a ON l.autor_id = a.id 
                ORDER BY l.titulo";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Obtener un libro por ID
     */
    public function getById($id) {
        $sql = "SELECT l.*, a.nombre as autor_nombre, a.apellido as autor_apellido 
                FROM libros l 
                INNER JOIN autores a ON l.autor_id = a.id 
                WHERE l.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Obtener libros disponibles
     */
    public function getDisponibles() {
        $sql = "SELECT l.*, a.nombre as autor_nombre, a.apellido as autor_apellido 
                FROM libros l 
                INNER JOIN autores a ON l.autor_id = a.id 
                WHERE l.ejemplares_disponibles > 0 AND l.estado = 'Disponible'
                ORDER BY l.titulo";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Crear un nuevo libro
     */
    public function create($data) {
        $sql = "INSERT INTO libros (titulo, isbn, autor_id, editorial, año_publicacion, categoria, descripcion, ejemplares_totales, ejemplares_disponibles, ubicacion, estado) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['titulo'],
            $data['isbn'] ?? null,
            $data['autor_id'],
            $data['editorial'] ?? null,
            $data['año_publicacion'] ?? null,
            $data['categoria'] ?? null,
            $data['descripcion'] ?? null,
            $data['ejemplares_totales'] ?? 1,
            $data['ejemplares_disponibles'] ?? $data['ejemplares_totales'] ?? 1,
            $data['ubicacion'] ?? null,
            $data['estado'] ?? 'Disponible'
        ]);
    }

    /**
     * Actualizar un libro
     */
    public function update($id, $data) {
        $sql = "UPDATE libros SET titulo = ?, isbn = ?, autor_id = ?, editorial = ?, año_publicacion = ?, categoria = ?, descripcion = ?, ejemplares_totales = ?, ejemplares_disponibles = ?, ubicacion = ?, estado = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['titulo'],
            $data['isbn'] ?? null,
            $data['autor_id'],
            $data['editorial'] ?? null,
            $data['año_publicacion'] ?? null,
            $data['categoria'] ?? null,
            $data['descripcion'] ?? null,
            $data['ejemplares_totales'],
            $data['ejemplares_disponibles'],
            $data['ubicacion'] ?? null,
            $data['estado'],
            $id
        ]);
    }

    /**
     * Eliminar un libro
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM libros WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Actualizar disponibilidad de ejemplares
     */
    public function actualizarDisponibilidad($id, $cantidad) {
        $stmt = $this->db->prepare("UPDATE libros SET ejemplares_disponibles = ejemplares_disponibles + ? WHERE id = ?");
        return $stmt->execute([$cantidad, $id]);
    }
}

