<?php
/**
 * Modelo de Usuario
 */
require_once __DIR__ . '/../config/database.php';

class Usuario {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtener todos los usuarios
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT id, nombre, email, rol, telefono, direccion, activo, fecha_registro FROM usuarios ORDER BY fecha_registro DESC");
        return $stmt->fetchAll();
    }

    /**
     * Obtener un usuario por ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Obtener un usuario por email
     */
    public function getByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /**
     * Crear un nuevo usuario
     */
    public function create($data) {
        $sql = "INSERT INTO usuarios (nombre, email, password, rol, telefono, direccion) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['email'],
            $data['password'],
            $data['rol'] ?? 'Lector',
            $data['telefono'] ?? null,
            $data['direccion'] ?? null
        ]);
    }

    /**
     * Actualizar un usuario
     */
    public function update($id, $data) {
        $sql = "UPDATE usuarios SET nombre = ?, email = ?, rol = ?, telefono = ?, direccion = ?, activo = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['email'],
            $data['rol'],
            $data['telefono'] ?? null,
            $data['direccion'] ?? null,
            $data['activo'] ?? 1,
            $id
        ]);
    }

    /**
     * Eliminar un usuario (soft delete)
     */
    public function delete($id) {
        $stmt = $this->db->prepare("UPDATE usuarios SET activo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Verificar credenciales de login
     */
    public function login($email, $password) {
        $usuario = $this->getByEmail($email);
        if ($usuario && password_verify($password, $usuario['password']) && $usuario['activo'] == 1) {
            return $usuario;
        }
        return false;
    }
}

