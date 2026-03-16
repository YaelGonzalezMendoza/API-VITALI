-- Ejecuta en la base vitali. Añade las columnas que falten en detalles_receta.
-- Si alguna sentencia da error "Duplicate column name", esa columna ya existe: coméntala o omítela.

-- Nombre del medicamento en texto (cuando no se usa catálogo)
ALTER TABLE detalles_receta ADD COLUMN medicamento_nombre VARCHAR(255) NULL AFTER id_medicamento;

-- id_medicamento opcional
ALTER TABLE detalles_receta MODIFY COLUMN id_medicamento BIGINT UNSIGNED NULL;

-- Dosis, frecuencia, duración e indicaciones (ejecuta solo las que falten)
ALTER TABLE detalles_receta ADD COLUMN dosis VARCHAR(255) NULL;
ALTER TABLE detalles_receta ADD COLUMN frecuencia VARCHAR(255) NULL;
ALTER TABLE detalles_receta ADD COLUMN duracion VARCHAR(255) NULL;
ALTER TABLE detalles_receta ADD COLUMN indicaciones TEXT NULL;
