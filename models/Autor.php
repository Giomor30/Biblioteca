<?php
/**
 * Modelo de Autor
 */
require_once __DIR__ . '/../config/database.php';

class Autor {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtener todos los autores
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM autores ORDER BY nombre, apellido");
        return $stmt->fetchAll();
    }

    /**
     * Obtener un autor por ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM autores WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Crear un nuevo autor
     */
    public function create($data) {
        $sql = "INSERT INTO autores (nombre, apellido, nacionalidad, fecha_nacimiento, biografia) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['apellido'] ?? null,
            $data['nacionalidad'] ?? null,
            $data['fecha_nacimiento'] ?? null,
            $data['biografia'] ?? null
        ]);
    }

    /**
     * Actualizar un autor
     */
    public function update($id, $data) {
        $sql = "UPDATE autores SET nombre = ?, apellido = ?, nacionalidad = ?, fecha_nacimiento = ?, biografia = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['apellido'] ?? null,
            $data['nacionalidad'] ?? null,
            $data['fecha_nacimiento'] ?? null,
            $data['biografia'] ?? null,
            $id
        ]);
    }

    /**
     * Eliminar un autor
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM autores WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

