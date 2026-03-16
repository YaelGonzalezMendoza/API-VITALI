-- Ejecuta en la base vitali si no usas migraciones o falla la migración.
-- Añade columna para nombre de medicamento en texto y hace id_medicamento opcional.

ALTER TABLE detalles_receta
ADD COLUMN medicamento_nombre VARCHAR(255) NULL AFTER id_medicamento;

ALTER TABLE detalles_receta
MODIFY COLUMN id_medicamento BIGINT UNSIGNED NULL;
