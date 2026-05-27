-- Script para crear o actualizar el usuario admin inicial
-- Ejecuta esto en phpMyAdmin o en tu cliente MySQL

INSERT INTO users (email, password, is_admin, created_at, updated_at)
VALUES (
    'admin@test.com',
    'admin123',
    1,
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    is_admin = 1,
    updated_at = VALUES(updated_at);

-- Credenciales de login:
-- Email: admin@test.com
-- Password: admin123
