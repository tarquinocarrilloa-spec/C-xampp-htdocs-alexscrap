-- =====================================================================
--  SCRIPT SQL — scraparte_normalizado_v5.sql (Desde Cero)
--  Crea la base de datos limpia con la categoría conectada directamente a producto.
-- =====================================================================

DROP DATABASE IF EXISTS libScrapArteDB;

CREATE DATABASE libScrapArteDB
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_spanish_ci;

USE libScrapArteDB;

-- 1. Tabla Categoria
CREATE TABLE categoria (
    idcategoria INT AUTO_INCREMENT PRIMARY KEY,
    nombrecat VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT
) ENGINE=InnoDB;

-- 2. Tabla Proveedor
CREATE TABLE proveedor (
    idproveedor INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    contacto VARCHAR(100),
    telefono VARCHAR(30),
    email VARCHAR(100),
    direccion TEXT
) ENGINE=InnoDB;

-- 3. Tabla Producto (con idcategoria directo)
CREATE TABLE producto (
    idproducto INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    nombreproducto VARCHAR(150) NOT NULL,
    marca VARCHAR(100),
    imagen VARCHAR(255),
    precio_costo DECIMAL(10,2) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    stock_minimo INT NOT NULL DEFAULT 5,
    idcategoria INT NOT NULL,
    idproveedor INT,
    CONSTRAINT fk_prod_cat FOREIGN KEY (idcategoria) 
        REFERENCES categoria(idcategoria) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_prod_prov FOREIGN KEY (idproveedor) 
        REFERENCES proveedor(idproveedor) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT chk_prod_stock CHECK (stock >= 0),
    CONSTRAINT chk_prod_stockmin CHECK (stock_minimo >= 0)
) ENGINE=InnoDB;

CREATE INDEX idx_prod_cat ON producto(idcategoria);
CREATE INDEX idx_prod_prov ON producto(idproveedor);

-- 4. Tabla Cliente
CREATE TABLE cliente (
    idcliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    telefono VARCHAR(30),
    email VARCHAR(100),
    direccion TEXT
) ENGINE=InnoDB;

-- 5. Tabla Venta
CREATE TABLE venta (
    idventa INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    idcliente INT NOT NULL,
    CONSTRAINT fk_venta_cli FOREIGN KEY (idcliente) 
        REFERENCES cliente(idcliente) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE INDEX idx_venta_cli ON venta(idcliente);

-- 6. Tabla Detalle de Venta
CREATE TABLE detalle_venta (
    iddetalle INT AUTO_INCREMENT PRIMARY KEY,
    idventa INT NOT NULL,
    idproducto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_venta FOREIGN KEY (idventa) 
        REFERENCES venta(idventa) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detalle_prod FOREIGN KEY (idproducto) 
        REFERENCES producto(idproducto) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_detalle_cantidad CHECK (cantidad > 0)
) ENGINE=InnoDB;

CREATE INDEX idx_detalle_venta ON detalle_venta(idventa);
CREATE INDEX idx_detalle_prod ON detalle_venta(idproducto);

-- 7. Vista del Catálogo Actualizada
CREATE VIEW vista_catalogo AS
SELECT
    p.idproducto, p.codigo, p.nombreproducto, p.marca, p.imagen,
    p.precio_costo, p.precio, p.stock, p.stock_minimo,
    CASE
        WHEN p.stock = 0 THEN 'AGOTADO'
        WHEN p.stock <= p.stock_minimo THEN 'STOCK BAJO'
        ELSE 'DISPONIBLE'
    END AS estado_stock,
    c.idcategoria, c.nombrecat,
    pr.idproveedor, pr.nombre AS proveedor_nombre
FROM producto p
JOIN categoria c        ON p.idcategoria = c.idcategoria
LEFT JOIN proveedor pr  ON p.idproveedor = pr.idproveedor;