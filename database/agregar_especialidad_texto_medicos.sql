-- Ejecuta en la base de datos vitali.
-- Añade el campo para que el médico escriba su especialidad libremente.
-- id_especialidad pasa a ser opcional (nullable).

ALTER TABLE medicos
ADD COLUMN especialidad_texto VARCHAR(255) NULL AFTER id_especialidad;

ALTER TABLE medicos
MODIFY COLUMN id_especialidad BIGINT UNSIGNED NULL;
