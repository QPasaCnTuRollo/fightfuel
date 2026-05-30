-- phpMyAdmin SQL Dump
-- Base de datos: appnutricion
-- Proyecto: FightFuel - TFG

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
CREATE DATABASE IF NOT EXISTS appnutricion;
USE appnutricion;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ============================================================
-- PROCEDIMIENTOS
-- ============================================================

DELIMITER $$

DROP PROCEDURE IF EXISTS `informe_ventas_guerreros`$$
CREATE PROCEDURE `informe_ventas_guerreros` ()
BEGIN
    DECLARE acabado INT DEFAULT FALSE;
    DECLARE v_nombre VARCHAR(50);
    DECLARE v_gasto DECIMAL(10,2);

    DECLARE cur_ventas CURSOR FOR
        SELECT u.Nombre, SUM(v.total)
        FROM usuarios u
        INNER JOIN ventas v ON u.CodUsuario = v.CodUsuario
        GROUP BY u.CodUsuario;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET acabado = TRUE;

    OPEN cur_ventas;

    bucle_lectura: LOOP
        FETCH cur_ventas INTO v_nombre, v_gasto;
        IF acabado THEN
            LEAVE bucle_lectura;
        END IF;
        SELECT v_nombre AS Guerrero, v_gasto AS Total_Gastado;
    END LOOP;

    CLOSE cur_ventas;
END$$

-- ============================================================
-- FUNCIONES
-- ============================================================

DROP FUNCTION IF EXISTS `calcular_imc`$$
CREATE FUNCTION `calcular_imc` (`peso` DECIMAL(5,2), `altura_cm` INT)
RETURNS DECIMAL(5,2) DETERMINISTIC
BEGIN
    IF altura_cm = 0 THEN
        RETURN 0;
    END IF;
    RETURN peso / ( (altura_cm / 100) * (altura_cm / 100) );
END$$

DELIMITER ;

-- ============================================================
-- TABLA: datos
-- ============================================================

DROP TABLE IF EXISTS `datos`;
CREATE TABLE IF NOT EXISTS `datos` (
  `CodDato` int NOT NULL AUTO_INCREMENT,
  `CodUsuario` int DEFAULT NULL,
  `Peso` decimal(5,2) DEFAULT NULL,
  `Altura` int DEFAULT NULL,
  `Actividad` enum('Sedentario','Moderado','Avanzado') DEFAULT NULL,
  `Objetivo` enum('Definicion','Volumen','Fuerza') DEFAULT NULL,
  `Fecha` date DEFAULT NULL,
  PRIMARY KEY (`CodDato`),
  KEY `CodUsuario` (`CodUsuario`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ============================================================
-- TABLA: productos
-- ============================================================

DROP TABLE IF EXISTS `productos`;
CREATE TABLE IF NOT EXISTS `productos` (
  `CodProd` int NOT NULL,
  `Marca` varchar(50) DEFAULT NULL,
  `Descripción` varchar(50) DEFAULT NULL,
  `Precio` decimal(10,2) DEFAULT NULL,
  `stock` int DEFAULT NULL,
  `imagen` varchar(200) DEFAULT NULL,
  `categorias` varchar(100) DEFAULT NULL,
  `tallas` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`CodProd`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `productos` (`CodProd`, `Marca`, `Descripción`, `Precio`, `stock`, `imagen`, `categorias`, `tallas`) VALUES
(1,  'Venum', 'Kimono BJJ Blanco',     129.95, 50, 'Kimonoblanco.png',          'BJJ,MMA',                  'A1,A2,A3'),
(2,  'Venum', 'Kimono BJJ Negro',      109.95, 50, 'Kimononegro.png',           'BJJ,MMA',                  'A1,A2,A3'),
(3,  'Venum', 'Guantillas Venum',       49.95, 50, 'GuantillasnegrosVenum.png', 'MMA',                      'S,M,L'),
(4,  'Leone', 'Guantillas Leone',       59.95, 50, 'GuantillasgrisesLeone.png', 'MMA',                      'S,M,L'),
(5,  'Leone', 'Espinilleras Leone',     69.95, 50, 'EspinillerasLeone.png',     'Muay Thai,MMA',            'M,L'),
(6,  'Venum', 'Espinilleras Venum',     69.95, 50, 'EspinillerasVenum.png',     'Muay Thai,MMA',            'M,L'),
(7,  'Venum', 'Casco Boxeo Venum',      99.95, 50, 'CascoBoxeoVenum.png',       'Boxeo',                    'Unica'),
(8,  'Nike',  'Botas grises Nike',     114.95, 50, 'BotasgrisesNike.png',       'Boxeo',                    '40,41,42,43,44,45'),
(9,  'Nike',  'Botas negras Nike',     114.95, 50, 'BotasnegrasNike.png',       'Boxeo',                    '40,41,42,43,44,45'),
(10, 'Nike',  'Botas blancas Nike',    114.95, 50, 'BotasblancasNike.png',      'Boxeo',                    '40,41,42,43,44,45'),
(11, 'Venum', 'Bucal Venum',            14.95, 50, 'BucalverdeVenum.png',       'BJJ,Boxeo,Muay Thai,MMA',  'Unica'),
(12, 'Budha', 'Bucal Budha',            19.95, 50, 'BucalzombieBudha.png',      'BJJ,Boxeo,Muay Thai,MMA',  'Unica'),
(13, 'Leone', 'Bucal dorado Leone',     14.95, 50, 'BucaldoradoLeone.png',      'BJJ,Boxeo,Muay Thai,MMA',  'Unica'),
(14, 'Leone', 'Bucal negro Leone',      14.95, 50, 'BucalnegroLeone.png',       'BJJ,Boxeo,Muay Thai,MMA',  'Unica'),
(15, 'Venum', 'Guantes Venum',          69.95, 50, 'GuantesnegrosVenum.png',    'Boxeo,Muay Thai,MMA',      '10oz,12oz,14oz,16oz'),
(16, 'Budha', 'Guantes Budha',          45.95, 50, 'GuantesdemonioBudha.png',   'Boxeo,Muay Thai,MMA',      '10oz,12oz,14oz,16oz');

-- ============================================================
-- TABLA: usuarios
-- ============================================================

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `CodUsuario` int NOT NULL AUTO_INCREMENT,
  `DNI` varchar(9) NOT NULL,
  `Nombre` varchar(50) DEFAULT NULL,
  `Apellido` varchar(50) DEFAULT NULL,
  `Apellido2` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contrasenia` varchar(200) DEFAULT NULL,
  `FechaNac` date DEFAULT NULL,
  `genero` enum('M','F') DEFAULT NULL,
  `foto` varchar(200) DEFAULT 'default.png',
  `rol` enum('usuario','admin') DEFAULT 'usuario',
  PRIMARY KEY (`CodUsuario`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `usuarios` (`CodUsuario`, `DNI`, `Nombre`, `Apellido`, `Apellido2`, `email`, `contrasenia`, `FechaNac`, `genero`, `foto`, `rol`) VALUES
(1, '00000000A', 'Admin',  'Principal', '',       'admin@admin.com',       '21232f297a57a5a743894a0e4a801fc3', '2000-01-01', 'M', 'default.png',     'admin'),
(2, '12345678B', 'Carlos', 'Vega',      'Ruiz',   'carlosvega@gmail.com',  'df55013670508f7f83d73c9c9bd72c73', '1998-04-12', 'M', 'user_carlos.png', 'usuario'),
(3, '23456789C', 'Lucia',  'Mendez',    'Soto',   'luciamendez@gmail.com', 'df55013670508f7f83d73c9c9bd72c73', '2001-07-23', 'F', 'user_lucia.png',  'usuario'),
(4, '34567890D', 'Adrian', 'Torres',    'Diaz',   'adriantorres@gmail.com','df55013670508f7f83d73c9c9bd72c73', '1995-11-30', 'M', 'user_adrian.png', 'usuario'),
(5, '45678901E', 'Marta',  'Jimenez',   'Lopez',  'martajimenez@gmail.com','df55013670508f7f83d73c9c9bd72c73', '1999-02-14', 'F', 'user_marta.png',  'usuario'),
(6, '56789012F', 'Pablo',  'Navarro',   'Sanz',   'pablonavarro@gmail.com','df55013670508f7f83d73c9c9bd72c73', '2003-09-08', 'M', 'user_pablo.png',  'usuario'),
(7, '67890123G', 'Hugo',   'Castro',    'Vidal',  'hugocastro@gmail.com',  'df55013670508f7f83d73c9c9bd72c73', '1997-06-19', 'M', 'user_hugo.png',   'usuario');

-- ============================================================
-- DISPARADORES (TRIGGERS)
-- ============================================================

DROP TRIGGER IF EXISTS `limpiar_datos_usuario`;
DELIMITER $$
CREATE TRIGGER `limpiar_datos_usuario` BEFORE INSERT ON `usuarios` FOR EACH ROW
BEGIN
    SET NEW.DNI = UPPER(NEW.DNI);
    SET NEW.genero = UPPER(NEW.genero);
END$$
DELIMITER ;

-- ============================================================
-- TABLA: ventas
-- ============================================================

DROP TABLE IF EXISTS `ventas`;
CREATE TABLE IF NOT EXISTS `ventas` (
  `CodVenta` int NOT NULL AUTO_INCREMENT,
  `CodProd` int DEFAULT NULL,
  `CodUsuario` int DEFAULT NULL,
  `FechaVenta` date DEFAULT NULL,
  `cantidad` int DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`CodVenta`),
  KEY `CodProd` (`CodProd`)
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `ventas` (`CodVenta`, `CodProd`, `CodUsuario`, `FechaVenta`, `cantidad`, `total`) VALUES
(1,  8,  2, '2026-01-08', 1, 114.95),
(2,  14, 3, '2026-01-12', 2, 29.90),
(3,  7,  4, '2026-01-18', 1, 99.95),
(4,  1,  5, '2026-01-22', 1, 129.95),
(5,  15, 2, '2026-01-28', 1, 69.95),
(6,  11, 6, '2026-02-02', 3, 44.85),
(7,  3,  7, '2026-02-07', 1, 49.95),
(8,  9,  3, '2026-02-11', 1, 114.95),
(9,  16, 4, '2026-02-15', 2, 91.90),
(10, 12, 5, '2026-02-19', 1, 19.95),
(11, 5,  2, '2026-02-24', 1, 69.95),
(12, 2,  6, '2026-03-01', 1, 109.95),
(13, 13, 7, '2026-03-05', 4, 59.80),
(14, 10, 3, '2026-03-10', 1, 114.95),
(15, 6,  4, '2026-03-15', 1, 69.95),
(16, 4,  5, '2026-03-20', 2, 119.90),
(17, 15, 6, '2026-03-26', 1, 69.95),
(18, 11, 2, '2026-04-01', 2, 29.90),
(19, 8,  7, '2026-04-06', 1, 114.95),
(20, 1,  3, '2026-04-12', 1, 129.95),
(21, 7,  4, '2026-04-18', 1, 99.95),
(22, 14, 5, '2026-04-24', 1, 14.95),
(23, 16, 6, '2026-04-30', 1, 45.95),
(24, 12, 7, '2026-05-05', 2, 39.90),
(25, 3,  2, '2026-05-10', 1, 49.95),
(26, 9,  4, '2026-05-15', 1, 114.95),
(27, 15, 5, '2026-05-20', 1, 69.95);

DROP TRIGGER IF EXISTS `restar_stock_venta`;
DELIMITER $$
CREATE TRIGGER `restar_stock_venta` AFTER INSERT ON `ventas` FOR EACH ROW
BEGIN
    UPDATE productos
    SET stock = stock - NEW.cantidad
    WHERE CodProd = NEW.CodProd;
END$$
DELIMITER ;

-- ============================================================
-- EVENTOS
-- ============================================================

DELIMITER $$

DROP EVENT IF EXISTS `mantenimiento_datos_anual`$$
CREATE EVENT `mantenimiento_datos_anual`
ON SCHEDULE EVERY 1 YEAR STARTS '2026-02-22 18:51:14'
ON COMPLETION NOT PRESERVE ENABLE
DO
    DELETE FROM datos WHERE Fecha < DATE_SUB(NOW(), INTERVAL 1 YEAR)$$

DROP EVENT IF EXISTS `reponer_stock_semanal`$$
CREATE EVENT `reponer_stock_semanal`
ON SCHEDULE EVERY 1 WEEK STARTS CURRENT_TIMESTAMP
ON COMPLETION NOT PRESERVE ENABLE
DO
BEGIN
    UPDATE productos SET stock = stock + 50;
END$$

DELIMITER ;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
