

DELETE FROM prestamos;


DELETE FROM usuarios WHERE id != 1;


ALTER TABLE usuarios AUTO_INCREMENT = 2;


INSERT INTO usuarios (nombre, email, password, rol, telefono, direccion, activo) VALUES
('María Fernanda López', 'maria.lopez.fernanda@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bibliotecario', '464-123-4567', 'Calle Hidalgo 245, Col. Centro, Salamanca', 1),
('Juan Carlos Hernández', 'juan.hernandez.carlos@outlook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '464-234-5678', 'Av. Revolución 89, Col. San Juan, Salamanca', 1),
('Ana Sofía Martínez', 'ana.martinez.sofia@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '464-345-6789', 'Calle Morelos 156, Col. Las Flores, Salamanca', 1),
('Carlos Alberto Ramírez', 'carlos.ramirez.alberto@outlook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '464-456-7890', 'Blvd. Insurgentes 321, Col. Industrial, Salamanca', 1),
('Laura Patricia González', 'laura.gonzalez.patricia@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bibliotecario', '464-567-8901', 'Calle Juárez 78, Col. Del Carmen, Salamanca', 1),
('Roberto Daniel Sánchez', 'roberto.sanchez.daniel@outlook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '464-678-9012', 'Av. Constitución 234, Col. El Refugio, Salamanca', 1),
('Fernanda Alejandra Torres', 'fernanda.torres.alejandra@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '464-789-0123', 'Calle 5 de Mayo 567, Col. San José, Salamanca', 1),
('Diego Armando Morales', 'diego.morales.armando@outlook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '464-890-1234', 'Blvd. Miguel Hidalgo 123, Col. Las Palmas, Salamanca', 1),
('Valeria Guadalupe Jiménez', 'valeria.jimenez.guadalupe@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '464-901-2345', 'Calle Allende 456, Col. Los Ángeles, Salamanca', 1),
('José Luis Pérez', 'jose.perez.luis@outlook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '464-012-3456', 'Av. Libertad 789, Col. San Martín, Salamanca', 1);

-- ============================================
-- ACTUALIZAR LIBROS
-- ============================================
UPDATE libros SET ejemplares_disponibles = ejemplares_totales, estado = 'Disponible';

-- ============================================
-- PRÉSTAMOS ACTIVOS
-- ============================================
-- Usar IDs de usuarios: 2 (María - Bibliotecario), 3 (Juan - Lector), 4 (Ana - Lector), etc.
-- Usar bibliotecario_id = 2 (María Fernanda López) o 1 (Admin)
-- Ajusta los libro_id según los libros que tengas en tu base de datos
INSERT INTO prestamos (libro_id, usuario_id, bibliotecario_id, fecha_prestamo, fecha_devolucion_esperada, estado, observaciones) VALUES
(1, 3, 2, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'Activo', 'Préstamo regular'),
(3, 4, 2, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'Activo', 'Primera vez que pide este libro'),
(5, 5, 2, DATE_SUB(CURDATE(), INTERVAL 8 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Vencido', 'Préstamo vencido, requiere seguimiento'),
(7, 6, 2, DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 13 DAY), 'Activo', NULL),
(2, 7, 2, DATE_SUB(CURDATE(), INTERVAL 6 DAY), DATE_ADD(CURDATE(), INTERVAL 9 DAY), 'Activo', 'Renovación de préstamo'),
(4, 8, 2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'Activo', NULL),
(6, 9, 2, DATE_SUB(CURDATE(), INTERVAL 4 DAY), DATE_ADD(CURDATE(), INTERVAL 11 DAY), 'Activo', NULL),
(8, 10, 2, DATE_SUB(CURDATE(), INTERVAL 7 DAY), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Vencido', 'Préstamo vencido'),
(9, 11, 2, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'Activo', NULL),
(10, 3, 2, DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 13 DAY), 'Activo', NULL);

-- ============================================
-- PRÉSTAMOS DEVUELTOS 
-- ============================================
INSERT INTO prestamos (libro_id, usuario_id, bibliotecario_id, fecha_prestamo, fecha_devolucion_esperada, fecha_devolucion_real, estado, observaciones) VALUES
(1, 4, 2, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'Devuelto', 'Devuelto a tiempo'),
(3, 5, 2, DATE_SUB(CURDATE(), INTERVAL 15 DAY), DATE_SUB(CURDATE(), INTERVAL 0 DAY), DATE_SUB(CURDATE(), INTERVAL 0 DAY), 'Devuelto', 'Devuelto el mismo día de vencimiento'),
(5, 6, 2, DATE_SUB(CURDATE(), INTERVAL 25 DAY), DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_SUB(CURDATE(), INTERVAL 8 DAY), 'Devuelto', 'Devuelto antes de tiempo'),
(7, 7, 2, DATE_SUB(CURDATE(), INTERVAL 18 DAY), DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Devuelto', 'Devuelto a tiempo'),
(2, 8, 2, DATE_SUB(CURDATE(), INTERVAL 22 DAY), DATE_SUB(CURDATE(), INTERVAL 7 DAY), DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'Devuelto', 'Devuelto antes de tiempo');

-- ============================================
-- ACTUALIZAR EJEMPLARES DISPONIBLES DE LIBROS
-- ============================================

UPDATE libros l
SET ejemplares_disponibles = GREATEST(0, l.ejemplares_totales - (
    SELECT COALESCE(COUNT(*), 0)
    FROM prestamos p 
    WHERE p.libro_id = l.id 
    AND p.estado IN ('Activo', 'Vencido')
));

-- Actualizar estado de libros
UPDATE libros 
SET estado = CASE 
    WHEN ejemplares_disponibles > 0 THEN 'Disponible'
    WHEN ejemplares_disponibles = 0 THEN 'Prestado'
    ELSE estado
END;
