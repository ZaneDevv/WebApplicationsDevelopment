SET NAMES utf8mb4;

DROP DATABASE IF EXISTS tienda;
CREATE DATABASE IF NOT EXISTS tienda
DEFAULT CHARACTER SET utf8mb4
DEFAULT COLLATE utf8mb4_unicode_ci;

USE tienda;

CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'cliente') NOT NULL DEFAULT 'cliente'
);

CREATE TABLE categorias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT
);

CREATE TABLE productos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT UNSIGNED NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    precio_oferta DECIMAL(10,2),
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    imagen VARCHAR(255),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias (id) ON UPDATE CASCADE
);

CREATE TABLE pedidos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    provincia VARCHAR(100) NOT NULL,
    localidad VARCHAR(100) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    coste_total DECIMAL(12,2) NOT NULL,
    estado ENUM('pendiente', 'confirmado', 'pagado',
    'enviado', 'entregado', 'cancelado')
    NOT NULL DEFAULT 'pendiente',
    fecha_pedido DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
);

CREATE TABLE lineas_pedidos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT UNSIGNED NOT NULL,
    producto_id INT UNSIGNED NOT NULL,
    unidades SMALLINT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    UNIQUE (pedido_id, producto_id),
    FOREIGN KEY (pedido_id) REFERENCES pedidos (id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos (id)
);

CREATE TABLE pagos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT UNSIGNED NOT NULL,
    metodo ENUM('tarjeta', 'paypal', 'transferencia') NOT NULL,
    importe DECIMAL(12,2) NOT NULL,
    estado ENUM('pendiente', 'completado', 'fallido', 'reembolsado')
    NOT NULL DEFAULT 'pendiente',
    referencia VARCHAR(100),
    fecha_pago DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pedido_id) REFERENCES pedidos (id)
);

INSERT INTO categorias (nombre, descripcion) VALUES ('Portátiles', 'Ordenadores portátiles de todas las gamas');
INSERT INTO categorias (nombre, descripcion) VALUES ('Periféricos', 'Teclados, ratones y monitores');
INSERT INTO categorias (nombre, descripcion) VALUES ('Almacenamiento', 'Discos duros, SSD y memorias USB');
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (1, 'Portátil Aero 14', 'Pantalla de 14 pulgadas, 16 GB de RAM', 849.90, 799.90, 12);
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (1, 'Portátil Nova 15', 'Pantalla de 15,6 pulgadas, 8 GB de RAM', 599.00, NULL, 5);
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (2, 'Teclado mecánico K1', 'Switches rojos, distribución española', 59.95, NULL, 40);
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (2, 'Ratón inalámbrico M2', 'Sensor óptico de 4000 ppp', 24.50, 19.90, 60);
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (3, 'SSD externo 1 TB', 'USB-C, hasta 1000 MB/s', 89.00, NULL, 25);
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (3, 'Memoria USB 64 GB', 'USB 3.2', 9.99, NULL, 100);