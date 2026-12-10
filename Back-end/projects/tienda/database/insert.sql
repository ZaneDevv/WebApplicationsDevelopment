INSERT INTO categorias (nombre, descripcion) VALUES ('Portátiles', 'Ordenadores portátiles de todas las gamas');
INSERT INTO categorias (nombre, descripcion) VALUES ('Periféricos', 'Teclados, ratones y monitores');
INSERT INTO categorias (nombre, descripcion) VALUES ('Almacenamiento', 'Discos duros, SSD y memorias USB');

INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (1, 'Portátil Aero 14', 'Pantalla de 14 pulgadas, 16 GB de RAM', 849.90, 799.90, 12);
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (1, 'Portátil Nova 15', 'Pantalla de 15,6 pulgadas, 8 GB de RAM', 599.00, NULL, 5);
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (2, 'Teclado mecánico K1', 'Switches rojos, distribución española', 59.95, NULL, 40);
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (2, 'Ratón inalámbrico M2', 'Sensor óptico de 4000 ppp', 24.50, 19.90, 60);
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (3, 'SSD externo 1 TB', 'USB-C, hasta 1000 MB/s', 89.00, NULL, 25);
INSERT INTO productos (categoria_id, nombre, descripcion, precio, precio_oferta, stock) VALUES (3, 'Memoria USB 64 GB', 'USB 3.2', 9.99, NULL, 100);