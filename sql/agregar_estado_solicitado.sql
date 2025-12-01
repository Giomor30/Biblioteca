-- ============================================
-- AGREGAR ESTADO "Solicitado" A PRÉSTAMOS
-- ============================================

USE biblioteca;

-- Modificar el ENUM para incluir "Solicitado"
ALTER TABLE prestamos MODIFY COLUMN estado ENUM('Solicitado', 'Activo', 'Devuelto', 'Vencido', 'Perdido') DEFAULT 'Solicitado';

