-- Base de datos para el sistema de biblioteca
CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4;
USE biblioteca;

-- Libros disponibles en la biblioteca
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    isbn VARCHAR(20),
    categoria VARCHAR(100),
    cantidad_total INT NOT NULL DEFAULT 1,
    cantidad_disponible INT NOT NULL DEFAULT 1
);

-- Usuarios / socios de la biblioteca
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    telefono VARCHAR(30),
    fecha_registro DATE NOT NULL DEFAULT (CURRENT_DATE)
);

-- Préstamos de libros a usuarios
CREATE TABLE prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libro_id INT NOT NULL,
    usuario_id INT NOT NULL,
    fecha_prestamo DATE NOT NULL,
    fecha_devolucion_esperada DATE NOT NULL,
    fecha_devolucion_real DATE DEFAULT NULL,
    estado ENUM('prestado','devuelto') NOT NULL DEFAULT 'prestado',
    FOREIGN KEY (libro_id) REFERENCES libros(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Datos de ejemplo (opcional, podés borrar estas líneas)
INSERT INTO libros (titulo, autor, isbn, categoria, cantidad_total, cantidad_disponible) VALUES
('Cien años de soledad', 'Gabriel García Márquez', '9780307474728', 'Novela', 3, 3),
('El principito', 'Antoine de Saint-Exupéry', '9780156012195', 'Infantil', 2, 2);

INSERT INTO usuarios (nombre, email, telefono) VALUES
('Juan Pérez', 'juan.perez@correo.com', '351-1234567');
