-- ============================================
-- DATOS DE PRUEBA PARA EL SISTEMA DE BIBLIOTECA
-- ============================================
-- Ejecutar este script después de database.sql
-- USE biblioteca;

-- ============================================
-- AUTORES
-- ============================================
INSERT INTO autores (nombre, apellido, nacionalidad, fecha_nacimiento, biografia) VALUES
('Gabriel', 'García Márquez', 'Colombiana', '1927-03-06', 'Escritor, guionista, editor y periodista colombiano. Premio Nobel de Literatura en 1982.'),
('Mario', 'Vargas Llosa', 'Peruana', '1936-03-28', 'Escritor peruano, Premio Nobel de Literatura en 2010.'),
('Isabel', 'Allende', 'Chilena', '1942-08-02', 'Escritora chilena, una de las novelistas más leídas del mundo.'),
('Julio', 'Cortázar', 'Argentina', '1914-08-26', 'Escritor, traductor e intelectual argentino.'),
('Jorge Luis', 'Borges', 'Argentina', '1899-08-24', 'Escritor, poeta y ensayista argentino, una de las figuras clave de la literatura del siglo XX.'),
('Pablo', 'Neruda', 'Chilena', '1904-07-12', 'Poeta chileno, Premio Nobel de Literatura en 1971.'),
('Octavio', 'Paz', 'Mexicana', '1914-03-31', 'Poeta, ensayista y diplomático mexicano, Premio Nobel de Literatura en 1990.'),
('Carlos', 'Fuentes', 'Mexicana', '1928-11-11', 'Escritor, intelectual y diplomático mexicano, uno de los autores más destacados de su país.');

-- ============================================
-- USUARIOS (además del admin que ya existe)
-- ============================================
INSERT INTO usuarios (nombre, email, password, rol, telefono, direccion, activo) VALUES
('María González', 'maria.gonzalez@biblioteca.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bibliotecario', '555-0101', 'Calle Principal 123', 1),
('Juan Pérez', 'juan.perez@biblioteca.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '555-0102', 'Avenida Central 456', 1),
('Ana Martínez', 'ana.martinez@biblioteca.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '555-0103', 'Calle Secundaria 789', 1),
('Carlos Rodríguez', 'carlos.rodriguez@biblioteca.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lector', '555-0104', 'Boulevard Norte 321', 1),
('Laura Sánchez', 'laura.sanchez@biblioteca.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bibliotecario', '555-0105', 'Plaza Mayor 654', 1);

-- ============================================
-- LIBROS
-- ============================================
INSERT INTO libros (titulo, isbn, autor_id, editorial, año_publicacion, categoria, descripcion, ejemplares_totales, ejemplares_disponibles, ubicacion, estado) VALUES
('Cien años de soledad', '978-84-376-0494-7', 1, 'Editorial Sudamericana', 1967, 'Novela', 'La obra maestra de García Márquez que narra la historia de la familia Buendía.', 5, 3, 'Estantería A-1', 'Disponible'),
('El amor en los tiempos del cólera', '978-84-376-0495-4', 1, 'Editorial Sudamericana', 1985, 'Novela', 'Historia de amor que se desarrolla a lo largo de más de 50 años.', 3, 2, 'Estantería A-1', 'Disponible'),
('La ciudad y los perros', '978-84-376-0123-6', 2, 'Editorial Seix Barral', 1963, 'Novela', 'Primera novela de Vargas Llosa, ambientada en un colegio militar.', 4, 1, 'Estantería A-2', 'Disponible'),
('La casa de los espíritus', '978-84-376-0456-5', 3, 'Editorial Plaza & Janés', 1982, 'Novela', 'Saga familiar que abarca varias generaciones en Chile.', 3, 2, 'Estantería A-3', 'Disponible'),
('Rayuela', '978-84-376-0124-3', 4, 'Editorial Sudamericana', 1963, 'Novela', 'Novela experimental que puede leerse de múltiples formas.', 2, 0, 'Estantería A-4', 'Prestado'),
('Ficciones', '978-84-376-0125-0', 5, 'Editorial Sur', 1944, 'Cuentos', 'Colección de cuentos que incluye "El jardín de senderos que se bifurcan".', 3, 2, 'Estantería B-1', 'Disponible'),
('Veinte poemas de amor y una canción desesperada', '978-84-376-0126-7', 6, 'Editorial Nascimento', 1924, 'Poesía', 'Primera obra importante de Neruda.', 4, 3, 'Estantería B-2', 'Disponible'),
('El laberinto de la soledad', '978-84-376-0127-4', 7, 'Fondo de Cultura Económica', 1950, 'Ensayo', 'Análisis profundo de la identidad mexicana.', 2, 1, 'Estantería B-3', 'Disponible'),
('La región más transparente', '978-84-376-0128-1', 8, 'Fondo de Cultura Económica', 1958, 'Novela', 'Primera novela de Fuentes sobre la Ciudad de México.', 3, 2, 'Estantería A-5', 'Disponible'),
('Crónica de una muerte anunciada', '978-84-376-0496-1', 1, 'Editorial La Oveja Negra', 1981, 'Novela', 'Relato sobre un asesinato que todos sabían que iba a ocurrir.', 4, 3, 'Estantería A-1', 'Disponible');

-- ============================================
-- PRÉSTAMOS
-- ============================================
-- Préstamos activos
INSERT INTO prestamos (libro_id, usuario_id, bibliotecario_id, fecha_prestamo, fecha_devolucion_esperada, estado, observaciones) VALUES
(5, 3, 2, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'Activo', 'Préstamo regular'),
(1, 4, 2, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'Activo', 'Primera vez que pide este libro'),
(7, 3, 2, DATE_SUB(CURDATE(), INTERVAL 8 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Vencido', 'Préstamo vencido, requiere seguimiento'),
(2, 4, 2, DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 13 DAY), 'Activo', NULL);

-- Préstamos devueltos
INSERT INTO prestamos (libro_id, usuario_id, bibliotecario_id, fecha_prestamo, fecha_devolucion_esperada, fecha_devolucion_real, estado, observaciones) VALUES
(3, 3, 2, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'Devuelto', 'Devuelto a tiempo'),
(6, 4, 2, DATE_SUB(CURDATE(), INTERVAL 15 DAY), DATE_SUB(CURDATE(), INTERVAL 0 DAY), DATE_SUB(CURDATE(), INTERVAL 0 DAY), 'Devuelto', 'Devuelto el mismo día de vencimiento'),
(8, 3, 2, DATE_SUB(CURDATE(), INTERVAL 25 DAY), DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_SUB(CURDATE(), INTERVAL 8 DAY), 'Devuelto', 'Devuelto antes de tiempo');

