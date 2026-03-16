-- Usuarios que tienen rol "Médico" pero NO tienen fila en la tabla medicos.
-- Ejecuta esto en MySQL (base vitali) para ver quiénes faltan:
--
-- SELECT u.id, u.nombre, u.apellido_paterno, u.correo_electronico, r.nombre AS rol
-- FROM usuarios u
-- INNER JOIN roles r ON r.id = u.id_rol
-- LEFT JOIN medicos m ON m.id_usuario = u.id
-- WHERE LOWER(r.nombre) LIKE '%médico%' OR LOWER(r.nombre) LIKE '%medico%'
--   AND m.id IS NULL;

-- Insertar en "medicos" para cada usuario médico que aún no tenga fila.
-- Necesitas un id_especialidad válido (ej: 1 para Cardiologia). Ajusta el 1 si hace falta.
INSERT INTO medicos (id_usuario, id_especialidad, cedula_profesional, nombre_clinica, verificado)
SELECT u.id, 1, NULL, NULL, 0
FROM usuarios u
INNER JOIN roles r ON r.id = u.id_rol
LEFT JOIN medicos m ON m.id_usuario = u.id
WHERE (LOWER(r.nombre) LIKE '%médico%' OR LOWER(r.nombre) LIKE '%medico%')
  AND m.id IS NULL;
