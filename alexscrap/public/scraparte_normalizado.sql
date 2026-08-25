-- =====================================================================
--  SCRIPT SQL — scraparte_normalizado.sql
--  Sistema   : ScrapArte - Librería Creativa (Librería Scrap Arte Bolivia)
--  Versión   : 5.0 — CATEGORIA 1─N PRODUCTO directa (se quitó la tabla
--                    intermedia "subcategoria": en el diagrama de
--                    phpMyAdmin quedaba fuera de vista y complicaba la
--                    relación sin necesidad). Igual que v4.1 en todo
--                    lo demás (código, imagen, stock_minimo, usuario en
--                    cada movimiento de inventario).
--  Motor     : MySQL 5.7+ / MariaDB 10.3+   |  Encoding: utf8mb4
-- =====================================================================
--  Este archivo se puede volver a ejecutar tal cual (reemplaza
--  versiones anteriores). Si tu base YA tiene datos que no quieres
--  perder, usa en cambio "scraparte_migracion_v5.sql", que actualiza
--  la estructura sin borrar nada.
--
--  ⚠ Este script hace DROP DATABASE + CREATE DATABASE — borra todo.
-- =====================================================================
--
--  QUÉ CAMBIÓ RESPECTO A v4.1:
--
--  1) CATEGORIA — PRODUCTO ahora es una relación directa 1─N:
--     producto.idcategoria referencia a categoria.idcategoria con una
--     FK explícita. Se eliminó la tabla "subcategoria": no se estaba
--     mostrando conectada con claridad en el diagrama y duplicaba el
--     nivel de categorización sin necesidad real. Cada producto
--     pertenece ahora a UNA categoría, directamente.
--
--  2) categoria.nombrecat es UNIQUE — no se pueden crear dos
--     categorías con el mismo nombre (a nivel de base de datos, y
--     también se valida antes en el formulario).
--
--  3) producto.codigo sigue siendo UNIQUE (ya lo era desde v4.0) y
--     ahora la aplicación además avisa con un mensaje claro
--     ("Este producto ya está registrado") antes de intentar guardar,
--     en vez de dejar que falle por la restricción de la base.
--
--  4) Se agregaron CHECK (stock >= 0) y CHECK (stock_minimo >= 0) en
--     producto, como respaldo a nivel de base de datos (además de la
--     lógica en Inventario/Venta que ya impedía stock negativo).
--
-- =====================================================================
--  RELACIONES DEL MODELO (todas con FK real, visibles en el
--  Diseñador de phpMyAdmin):
--
--    CLIENTE   1───N VENTA
--    USUARIO   1───N VENTA
--    VENTA     1───N DETALLEVENTA
--    PRODUCTO  1───N DETALLEVENTA
--    CATEGORIA 1───N PRODUCTO
--    PROVEEDOR 1───N PRODUCTO
--    PRODUCTO  1───N INVENTARIO
--    USUARIO   1───N INVENTARIO
-- =====================================================================

DROP DATABASE IF EXISTS libScrapArteDB;

CREATE DATABASE libScrapArteDB
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_spanish_ci;

USE libScrapArteDB;

-- =============================================
-- TABLA: cliente
-- =============================================
CREATE TABLE cliente (
    idcliente  INT          AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(100) NOT NULL,
    apellido   VARCHAR(100) NOT NULL,
    telefono   VARCHAR(20)  DEFAULT NULL,
    direccion  VARCHAR(255) DEFAULT NULL,
    email      VARCHAR(100) DEFAULT NULL,
    creado_en  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLA: usuario
-- =============================================
CREATE TABLE usuario (
    idusuario  INT          AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(100) NOT NULL,
    usuario    VARCHAR(50)  NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,          -- bcrypt
    rol        ENUM('ADMIN','VENDEDOR','EMPLEADO') NOT NULL DEFAULT 'VENDEDOR',
    activo     TINYINT(1)   NOT NULL DEFAULT 1,
    creado_en  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLA: categoria
-- nombrecat es UNIQUE: no se pueden crear categorías duplicadas.
-- =============================================
CREATE TABLE categoria (
    idcategoria INT          AUTO_INCREMENT PRIMARY KEY,
    nombrecat   VARCHAR(100) NOT NULL,
    descripcion TEXT         DEFAULT NULL,
    activo      TINYINT(1)   NOT NULL DEFAULT 1,
    creado_en   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT uq_categoria_nombre UNIQUE (nombrecat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLA: proveedor
-- =============================================
CREATE TABLE proveedor (
    idproveedor INT          AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    telefono    VARCHAR(20)  DEFAULT NULL,
    direccion   VARCHAR(255) DEFAULT NULL,
    email       VARCHAR(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLA: producto
-- Relación directa CATEGORIA 1─N PRODUCTO (idcategoria NOT NULL).
-- codigo es UNIQUE → evita productos duplicados.
-- =============================================
CREATE TABLE producto (
    idproducto     INT             AUTO_INCREMENT PRIMARY KEY,
    codigo         VARCHAR(30)     DEFAULT NULL,
    nombreproducto VARCHAR(150)    NOT NULL,
    marca          VARCHAR(100)    DEFAULT NULL,
    descripcion    TEXT            DEFAULT NULL,
    imagen         VARCHAR(255)    DEFAULT NULL,
    precio_costo   DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    precio         DECIMAL(10,2)   NOT NULL,
    stock          INT             NOT NULL DEFAULT 0,
    stock_minimo   INT             NOT NULL DEFAULT 5,
    idcategoria    INT             NOT NULL,
    idproveedor    INT             NOT NULL,
    creado_en      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT uq_prod_codigo UNIQUE (codigo),
    CONSTRAINT fk_prod_cat  FOREIGN KEY (idcategoria) REFERENCES categoria(idcategoria)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_prod_prov FOREIGN KEY (idproveedor) REFERENCES proveedor(idproveedor)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_prod_stock     CHECK (stock >= 0),
    CONSTRAINT chk_prod_stockmin  CHECK (stock_minimo >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLA: venta
-- =============================================
CREATE TABLE venta (
    idventa     INT           AUTO_INCREMENT PRIMARY KEY,
    fecha       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    observacion TEXT          DEFAULT NULL,
    idcliente   INT           NOT NULL,
    idusuario   INT           NOT NULL,

    CONSTRAINT fk_venta_cli FOREIGN KEY (idcliente) REFERENCES cliente(idcliente)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_venta_usr FOREIGN KEY (idusuario) REFERENCES usuario(idusuario)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLA: detalleventa
-- =============================================
CREATE TABLE detalleventa (
    iddetalle      INT           AUTO_INCREMENT PRIMARY KEY,
    idventa        INT           NOT NULL,
    idproducto     INT           NOT NULL,
    cantidad       INT           NOT NULL CHECK (cantidad > 0),
    preciounitario DECIMAL(10,2) NOT NULL,
    subtotal       DECIMAL(10,2) NOT NULL,

    CONSTRAINT fk_det_venta FOREIGN KEY (idventa)    REFERENCES venta(idventa)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_det_prod  FOREIGN KEY (idproducto) REFERENCES producto(idproducto)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLA: inventario (movimientos: ENTRADA / SALIDA / AJUSTE)
-- =============================================
CREATE TABLE inventario (
    idinventario INT          AUTO_INCREMENT PRIMARY KEY,
    idproducto   INT          NOT NULL,
    tipo         ENUM('ENTRADA','SALIDA','AJUSTE') NOT NULL DEFAULT 'ENTRADA',
    cantidad     INT          NOT NULL,
    stockactual  INT          NOT NULL,
    referencia   VARCHAR(100) DEFAULT NULL,
    idusuario    INT          DEFAULT NULL,
    fecha        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_inv_prod FOREIGN KEY (idproducto) REFERENCES producto(idproducto)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_inv_usr  FOREIGN KEY (idusuario)  REFERENCES usuario(idusuario)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- ÍNDICES
-- =============================================
CREATE INDEX idx_prod_cat    ON producto(idcategoria);
CREATE INDEX idx_prod_prov   ON producto(idproveedor);
CREATE INDEX idx_prod_nombre ON producto(nombreproducto);
CREATE INDEX idx_venta_cli   ON venta(idcliente);
CREATE INDEX idx_venta_usr   ON venta(idusuario);
CREATE INDEX idx_venta_fecha ON venta(fecha);
CREATE INDEX idx_det_venta   ON detalleventa(idventa);
CREATE INDEX idx_det_prod    ON detalleventa(idproducto);
CREATE INDEX idx_inv_prod    ON inventario(idproducto);
CREATE INDEX idx_inv_fecha   ON inventario(fecha);

-- =====================================================================
-- VISTA: vista_catalogo — cruce producto → categoría → proveedor con
-- el estado de stock ya calculado. Útil para reportes rápidos desde
-- phpMyAdmin sin escribir el JOIN cada vez.
-- =====================================================================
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

-- =====================================================================
-- DATOS INICIALES  (el usuario ADMIN se crea vía setup.php)
-- =====================================================================
INSERT INTO categoria (nombrecat, descripcion) VALUES
('Lápices y Bolígrafos',  'Lápices, bolígrafos y plumas de escritura'),
('Pinturas',              'Pinturas acrílicas, acuarelas, óleos y gouaches'),
('Papeles y Cartulinas',  'Hojas, cartulinas, papel scrapbook y kraft'),
('Pinceles y Espátulas',  'Herramientas de pintura y dibujo'),
('Tijeras y Cutters',     'Herramientas de corte'),
('Pegamentos y Cintas',   'Adhesivos, washi tape y cintas decorativas'),
('Sellos y Tintas',       'Sellos, tampones y tintas para stamping'),
('Materiales Scrap',      'Materiales de scrapbooking y manualidades'),
('Cuadernos y Libretas',  'Cuadernos, libretas y agendas'),
('Otros',                 'Productos varios');

-- FIN — recuerda ejecutar setup.php después para crear el usuario admin
