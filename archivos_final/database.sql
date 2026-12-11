
--  Base de datos: comercio
--  Importar desde phpMyAdmin (pestaña "Importar") o por consola:
--      mysql -u root < database.sql

--  Usuario de demostración:
--      usuario:     empleado1
--      contraseña:  1234567@


CREATE DATABASE IF NOT EXISTS `comercio`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `comercio`;

-- Tablas 

CREATE TABLE `usuarios` (
  `id`            INT(11)      NOT NULL AUTO_INCREMENT,
  `denominacion`  VARCHAR(50)  NOT NULL,
  `email`         VARCHAR(100) NOT NULL,
  `password`      VARCHAR(255) NOT NULL,
  `fecha_alta`    DATETIME     DEFAULT NULL,
  `fecha_edicion` DATETIME     DEFAULT NULL,
  `fecha_baja`    DATETIME     DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `denominacion` (`denominacion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `categorias` (
  `id`            INT(11)     NOT NULL AUTO_INCREMENT,
  `denominacion`  VARCHAR(50) NOT NULL,
  `fecha_alta`    DATETIME    DEFAULT NULL,
  `fecha_edicion` DATETIME    DEFAULT NULL,
  `fecha_baja`    DATETIME    DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `denominacion` (`denominacion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `productos` (
  `id`            INT(11)        NOT NULL AUTO_INCREMENT,
  `codigo_barras` VARCHAR(30)    NOT NULL,
  `denominacion`  VARCHAR(100)   NOT NULL,
  `id_categoria`  INT(11)        NOT NULL,
  `precio`        DECIMAL(10,2)  NOT NULL,
  `stock`         INT(11)        NOT NULL DEFAULT 0,
  `stock_minimo`  INT(11)        NOT NULL DEFAULT 0,
  `fecha_alta`    DATETIME       DEFAULT NULL,
  `fecha_edicion` DATETIME       DEFAULT NULL,
  `fecha_baja`    DATETIME       DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo_barras` (`codigo_barras`),
  KEY `id_categoria` (`id_categoria`),
  CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `ventas` (
  `id`                   INT(11)       NOT NULL AUTO_INCREMENT,
  `id_usuario`           INT(11)       NOT NULL,
  `fecha`                DATETIME      NOT NULL,
  `subtotal`             DECIMAL(10,2) NOT NULL,
  `descuento_porcentaje` DECIMAL(5,2)  NOT NULL DEFAULT 0.00,
  `total`                DECIMAL(10,2) NOT NULL,
  `paga_con`             DECIMAL(10,2) NOT NULL,
  `vuelto`               DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `detalleventas` (
  `id`              INT(11)       NOT NULL AUTO_INCREMENT,
  `id_venta`        INT(11)       NOT NULL,
  `id_producto`     INT(11)       NOT NULL,
  `cantidad`        INT(11)       NOT NULL,
  `precio_unitario` DECIMAL(10,2) NOT NULL,
  `subtotal`        DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_venta` (`id_venta`),
  KEY `id_producto` (`id_producto`),
  CONSTRAINT `detalleventas_ibfk_1` FOREIGN KEY (`id_venta`)    REFERENCES `ventas` (`id`),
  CONSTRAINT `detalleventas_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `movimientosstock` (
  `id`             INT(11)                        NOT NULL AUTO_INCREMENT,
  `id_producto`    INT(11)                        NOT NULL,
  `id_usuario`     INT(11)                        NOT NULL,
  `id_venta`       INT(11)                        DEFAULT NULL,
  `tipo`           ENUM('alta','venta','ajuste')  NOT NULL,
  `cantidad`       INT(11)                        NOT NULL,
  `stock_anterior` INT(11)                        NOT NULL,
  `stock_nuevo`    INT(11)                        NOT NULL,
  `motivo`         VARCHAR(150)                   NOT NULL,
  `fecha`          DATETIME                       NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_producto` (`id_producto`),
  KEY `id_usuario` (`id_usuario`),
  KEY `id_venta` (`id_venta`),
  CONSTRAINT `movimientosstock_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`),
  CONSTRAINT `movimientosstock_ibfk_2` FOREIGN KEY (`id_usuario`)  REFERENCES `usuarios` (`id`),
  CONSTRAINT `movimientosstock_ibfk_3` FOREIGN KEY (`id_venta`)    REFERENCES `ventas` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `usuarios` (`denominacion`, `email`, `password`, `fecha_alta`) VALUES
('empleado1', 'empleado1@example.com', '$2y$10$VqTB/5Lspzk6ZdfcTgpj7us33JXt74owmE9ogUzgpLrahoSx0Aml.', NOW());