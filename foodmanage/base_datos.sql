

DROP DATABASE IF EXISTS foodmanage;
CREATE DATABASE foodmanage CHARACTER SET utf8mb4;
USE foodmanage;


CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);


CREATE TABLE proveedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100)
);


CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    proveedor_id INT NOT NULL,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id)
);


CREATE TABLE compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATE NOT NULL,
    producto_id INT NOT NULL,
    cantidad DECIMAL(10,2) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);


CREATE TABLE ingresos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATE NOT NULL,
    importe DECIMAL(10,2) NOT NULL,
    notas VARCHAR(200)
);



-- Usuario: admin@foodmanage.com   Contraseña: admin123
INSERT INTO usuarios (nombre, email, password) VALUES
('Administrador', 'admin@foodmanage.com', '$2y$10$gaDGMbz041uvROpPhd.zle.67mN7dAKqbvX.yDAyecOjtEtipVE4i');

INSERT INTO proveedores (nombre, telefono, email) VALUES
('Cárnicas Hernández', '923112233', 'pedidos@carnicas.es'),
('Pescados del Norte', '942556677', 'ventas@pescados.es'),
('Huerta Charra', '923445566', 'info@huerta.es'),
('Bebidas Tormes', '923990011', 'comercial@bebidas.es');

INSERT INTO productos (nombre, precio, proveedor_id) VALUES
('Solomillo de ternera', 24.50, 1),
('Pechuga de pollo', 6.20, 1),
('Merluza', 12.90, 2),
('Gambas', 18.50, 2),
('Tomate', 1.85, 3),
('Patata', 0.95, 3),
('Agua mineral (caja)', 3.60, 4),
('Vino tinto (caja)', 42.00, 4);

INSERT INTO compras (fecha, producto_id, cantidad, precio, total) VALUES
(CURDATE() - INTERVAL 6 DAY, 1, 5, 24.50, 122.50),
(CURDATE() - INTERVAL 5 DAY, 3, 8, 12.90, 103.20),
(CURDATE() - INTERVAL 4 DAY, 5, 20, 1.85, 37.00),
(CURDATE() - INTERVAL 3 DAY, 7, 10, 3.60, 36.00),
(CURDATE() - INTERVAL 2 DAY, 2, 12, 6.20, 74.40),
(CURDATE() - INTERVAL 1 DAY, 8, 2, 42.00, 84.00);

INSERT INTO ingresos (fecha, importe, notas) VALUES
(CURDATE() - INTERVAL 6 DAY, 1850.00, ''),
(CURDATE() - INTERVAL 5 DAY, 2100.50, ''),
(CURDATE() - INTERVAL 4 DAY, 1640.00, ''),
(CURDATE() - INTERVAL 3 DAY, 2950.00, 'Comida de empresa'),
(CURDATE() - INTERVAL 2 DAY, 3200.00, 'Sábado'),
(CURDATE() - INTERVAL 1 DAY, 2780.00, 'Domingo');
