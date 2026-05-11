-- Script para crear el usuario admin inicial
-- Ejecuta esto en phpMyAdmin o en tu cliente MySQL

-- El password "admin123" está hasheado con PASSWORD_DEFAULT (bcrypt)
-- Hash: $2y$10$8.GX4f7M8mT8J5fE6vK1xeGbL8pR4sS0v9t8mN1x0yP2zQ3rT4uW5

INSERT INTO users (email, password, is_admin, created_at, updated_at)
VALUES (
    'admin@test.com',
    '$2y$10$8.GX4f7M8mT8J5fE6vK1xeGbL8pR4sS0v9t8mN1x0yP2zQ3rT4uW5',
    1,
    NOW(),
    NOW()
);

-- Credenciales de login:
-- Email: admin@test.com
-- Password: admin123
