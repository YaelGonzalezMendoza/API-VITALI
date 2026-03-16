-- Ejecuta en la base de datos 'vitali' si la tabla no existe.
-- Para comprobar: SHOW TABLES FROM vitali LIKE 'password_reset_codes';

CREATE TABLE IF NOT EXISTS password_reset_codes (
    email VARCHAR(255) NOT NULL PRIMARY KEY,
    code VARCHAR(10) NOT NULL,
    created_at TIMESTAMP NULL
);
