CREATE DATABASE IF NOT EXISTS techhub_store;
USE techhub_store;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('cliente', 'admin') DEFAULT 'cliente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    categoria VARCHAR(50),
    imagen VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE carritos (
    id_carrito INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

CREATE TABLE ordenes (
    id_orden INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    fecha_orden TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

CREATE TABLE detalles_orden (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_orden INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_orden) REFERENCES ordenes(id_orden),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@techhub.cl', '123456', 'admin'),
('Cliente Demo', 'cliente@techhub.cl', '123456', 'cliente');

INSERT INTO productos (nombre, descripcion, precio, stock, categoria, imagen) VALUES
('Notebook Lenovo IdeaPad', 'Notebook para estudio y trabajo.', 499990, 10, 'Notebooks', 'notebook.jpg'),
('Mouse Gamer RGB', 'Mouse gamer con luces RGB.', 19990, 25, 'Accesorios', 'mouse.jpg'),
('Tablet Samsung 10 pulgadas', 'Tablet ideal para clases y entretenimiento.', 249990, 8, 'Tablets', 'tablet.jpg'),
('Teclado Mecánico', 'Teclado mecánico retroiluminado.', 39990, 15, 'Accesorios', 'teclado.jpg');