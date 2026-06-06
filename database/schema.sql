CREATE DATABASE IF NOT EXISTS control_asistencia
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE control_asistencia;

CREATE TABLE IF NOT EXISTS docentes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(120) NOT NULL,
    apellidos VARCHAR(120) NOT NULL,
    dni VARCHAR(15) NOT NULL,
    correo VARCHAR(150) NULL,
    telefono VARCHAR(30) NULL,
    especialidad VARCHAR(160) NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY docentes_dni_unique (dni)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE,
    role VARCHAR(20) NOT NULL DEFAULT 'admin',
    docente_id INT UNSIGNED NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS clases_dictadas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    docente_id INT UNSIGNED NOT NULL,
    asignatura VARCHAR(180) NOT NULL,
    tema VARCHAR(220) NULL,
    fecha DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_termino TIME NOT NULL,
    aula VARCHAR(40) NOT NULL,
    numero_horas TINYINT UNSIGNED NOT NULL,
    firma VARCHAR(160) NULL,
    firma_termino VARCHAR(160) NULL,
    observaciones TEXT NULL,
    justificacion_dni VARCHAR(15) NULL,
    justificacion_nombres VARCHAR(120) NULL,
    justificacion_apellidos VARCHAR(120) NULL,
    justificacion_telefono VARCHAR(30) NULL,
    justificacion_motivo TEXT NULL,
    justificacion_clase VARCHAR(180) NULL,
    justificacion_aula VARCHAR(40) NULL,
    justificacion_archivo_path VARCHAR(255) NULL,
    justificacion_archivo_nombre VARCHAR(180) NULL,
    justificacion_archivo_tipo VARCHAR(120) NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX clases_docente_fecha_index (docente_id, fecha),
    CONSTRAINT clases_docente_fk FOREIGN KEY (docente_id)
        REFERENCES docentes(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS justificaciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    docente_id INT UNSIGNED NULL,
    dni VARCHAR(15) NOT NULL,
    nombres VARCHAR(120) NOT NULL,
    apellidos VARCHAR(120) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    tipo VARCHAR(20) NOT NULL DEFAULT 'permiso',
    motivo TEXT NOT NULL,
    clase_a_dictar VARCHAR(180) NOT NULL,
    aula VARCHAR(40) NOT NULL,
    fecha_justificacion DATE NOT NULL,
    archivo_path VARCHAR(255) NULL,
    archivo_nombre VARCHAR(180) NULL,
    archivo_tipo VARCHAR(120) NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX justificaciones_fecha_index (fecha_justificacion),
    CONSTRAINT justificaciones_docente_fk FOREIGN KEY (docente_id)
        REFERENCES docentes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notificaciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(50) NOT NULL DEFAULT 'justificacion',
    titulo VARCHAR(255) NOT NULL,
    mensaje TEXT NOT NULL,
    clase_id INT UNSIGNED NULL,
    justificacion_id INT UNSIGNED NULL,
    leida BOOLEAN DEFAULT FALSE,
    created_at DATETIME NOT NULL,
    INDEX notificaciones_leida_index (leida),
    INDEX notificaciones_created_at_index (created_at),
    CONSTRAINT notificaciones_clase_fk FOREIGN KEY (clase_id)
        REFERENCES clases_dictadas(id)
        ON DELETE SET NULL,
    CONSTRAINT notificaciones_justificacion_fk FOREIGN KEY (justificacion_id)
        REFERENCES justificaciones(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
