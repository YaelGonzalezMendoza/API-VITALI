-- Ejecuta este SQL en tu base de datos 'vitali' para que funcione el envío del correo de recuperación.
-- En MySQL (HeidiSQL, phpMyAdmin, o línea de comandos):

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    email VARCHAR(255) NOT NULL PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL
);
