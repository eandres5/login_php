CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    direccion VARCHAR(255),
    telefono VARCHAR(20),
    rol ENUM('admin','usuario') DEFAULT 'usuario',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- usuario administrador creado desde base de datos para el sistema
INSERT INTO usuarios (nombre, correo, contrasena, direccion, telefono, rol)
VALUES ('Administrador', 'admin@admin.com', '$2y$10$6nhINJcIiTgs4ZEDPuvh3ufkfVqt7GBPURhkhQtjQF5h4oYVJbFdK', 'administrador', '0987654321','admin');

-- contrasena admin123