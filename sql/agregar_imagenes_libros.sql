
ALTER TABLE libros 
ADD COLUMN imagen_url VARCHAR(255) NULL AFTER descripcion;

-- Índice para búsquedas rápidas
CREATE INDEX idx_imagen ON libros(imagen_url);

