CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('usuario', 'administrador') NOT NULL DEFAULT 'usuario'
);

CREATE TABLE talleres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    cupos INT NOT NULL
);

CREATE TABLE solicitudes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    taller_id INT NOT NULL,
    estado ENUM('pendiente', 'aprobada', 'rechazada') NOT NULL DEFAULT 'pendiente',

    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (taller_id) REFERENCES talleres(id)
);

INSERT INTO talleres (nombre, descripcion, cupos) VALUES
('Programación Web', 'Introducción al desarrollo de aplicaciones web', 5),
('Base de Datos', 'Fundamentos de bases de datos y SQL', 3),
('Ciberseguridad', 'Conceptos básicos de seguridad informática', 4),
('Inteligencia Artificial', 'Introducción a la inteligencia artificial', 2);

-- Usuario administrador de prueba.
-- Correo: admin@caso2.com | Contraseña: Admin123!
INSERT INTO usuarios (nombre, correo, password, rol) VALUES
('Administrador', 'admin@caso2.com', '$2b$12$fRN4xaDoSIFD3J7UCsaOGuOxa6uHg93E2FLJ0LSmaIg8QSHcQS0M.', 'administrador');