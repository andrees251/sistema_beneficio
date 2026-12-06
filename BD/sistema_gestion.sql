-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: localhost    Database: sistema_gestion
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `beneficio`
--

DROP TABLE IF EXISTS `beneficio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `beneficio` (
  `idbeneficio` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `estado` tinyint DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`idbeneficio`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `beneficio`
--

LOCK TABLES `beneficio` WRITE;
/*!40000 ALTER TABLE `beneficio` DISABLE KEYS */;
INSERT INTO `beneficio` VALUES (1,'Beca ','2026-01-01','2026-12-31',0,'Descuento del 50% por excelencia académica'),(2,'Apoyo Alimentario','2026-02-01','2026-11-30',1,'Entrega de vales de alimentación'),(3,'Útiles Escolares','2026-03-01','2026-12-15',1,'Entrega de kit escolar'),(4,'Transporte Escolar','2026-01-15','2026-12-15',1,'Subsidio de transporte'),(5,'Beneficio Deportivo','2026-04-01','2026-10-31',0,'Apoyo para actividades deportivas'),(6,'Beca Académica 2','2026-01-01','2026-12-31',0,''),(7,'Beca Académica 222','2026-01-01','2026-12-31',1,''),(8,'hdwasudhnwñawdm','2026-07-16','2028-11-17',1,'');
/*!40000 ALTER TABLE `beneficio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `beneficio_producto`
--

DROP TABLE IF EXISTS `beneficio_producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `beneficio_producto` (
  `idproductos` int NOT NULL,
  `idbeneficio` int NOT NULL,
  `cantidad` int DEFAULT NULL,
  PRIMARY KEY (`idproductos`,`idbeneficio`),
  KEY `fk_productos_has_beneficio_beneficio1_idx` (`idbeneficio`),
  KEY `fk_productos_has_beneficio_productos1_idx` (`idproductos`),
  CONSTRAINT `fk_productos_has_beneficio_beneficio1` FOREIGN KEY (`idbeneficio`) REFERENCES `beneficio` (`idbeneficio`),
  CONSTRAINT `fk_productos_has_beneficio_productos1` FOREIGN KEY (`idproductos`) REFERENCES `productos` (`idproductos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `beneficio_producto`
--

LOCK TABLES `beneficio_producto` WRITE;
/*!40000 ALTER TABLE `beneficio_producto` DISABLE KEYS */;
INSERT INTO `beneficio_producto` VALUES (2,3,15),(4,1,12);
/*!40000 ALTER TABLE `beneficio_producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalle_venta`
--

DROP TABLE IF EXISTS `detalle_venta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detalle_venta` (
  `idproductos` int NOT NULL,
  `idventa` int NOT NULL,
  `cantidad` int DEFAULT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL,
  `fecha_entrega` date DEFAULT NULL,
  PRIMARY KEY (`idproductos`,`idventa`),
  KEY `fk_productos_has_venta_venta1_idx` (`idventa`),
  KEY `fk_productos_has_venta_productos_idx` (`idproductos`),
  CONSTRAINT `fk_productos_has_venta_productos` FOREIGN KEY (`idproductos`) REFERENCES `productos` (`idproductos`),
  CONSTRAINT `fk_productos_has_venta_venta1` FOREIGN KEY (`idventa`) REFERENCES `venta` (`idventa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalle_venta`
--

LOCK TABLES `detalle_venta` WRITE;
/*!40000 ALTER TABLE `detalle_venta` DISABLE KEYS */;
INSERT INTO `detalle_venta` VALUES (1,7,5,8.50,NULL),(1,9,1,8.50,NULL),(1,10,1,8.50,NULL),(1,12,5,8.50,NULL),(2,13,5,1.50,NULL),(4,6,12,85.00,NULL),(4,8,3,85.00,NULL),(4,11,1,85.00,NULL);
/*!40000 ALTER TABLE `detalle_venta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `historial`
--

DROP TABLE IF EXISTS `historial`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `historial` (
  `historial_id` int NOT NULL AUTO_INCREMENT,
  `beneficio_id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `fecha_inscripto` date DEFAULT NULL,
  `estado` enum('Pendiente','Aprobado','Rechazado') DEFAULT NULL,
  PRIMARY KEY (`historial_id`,`beneficio_id`,`usuario_id`),
  KEY `fk_beneficio_has_usuarios_beneficio1_idx` (`beneficio_id`),
  KEY `fk_beneficio_has_usuarios_usuarios1_idx` (`usuario_id`),
  CONSTRAINT `fk_beneficio_has_usuarios_beneficio1` FOREIGN KEY (`beneficio_id`) REFERENCES `beneficio` (`idbeneficio`),
  CONSTRAINT `fk_beneficio_has_usuarios_usuarios1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`idusuario`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historial`
--

LOCK TABLES `historial` WRITE;
/*!40000 ALTER TABLE `historial` DISABLE KEYS */;
INSERT INTO `historial` VALUES (1,1,1,'2026-01-20',NULL),(1,2,1,'2026-07-07','Rechazado'),(2,2,2,'2026-02-15',NULL),(2,2,3,'2026-07-18','Rechazado'),(3,2,6,'2026-07-21','Rechazado'),(3,3,3,'2026-03-02',NULL),(4,2,12,'2026-07-22','Pendiente'),(4,4,4,'2026-01-28',NULL),(5,1,5,'2026-02-10',NULL),(5,3,1,'2026-07-07','Rechazado'),(6,3,8,'2026-07-21','Pendiente'),(7,4,1,'2026-07-07','Rechazado'),(13,4,12,'2026-12-03','Pendiente'),(14,7,12,'2026-12-04','Pendiente'),(15,8,12,'2026-12-04','Pendiente');
/*!40000 ALTER TABLE `historial` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productos`
--

DROP TABLE IF EXISTS `productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productos` (
  `idproductos` int NOT NULL AUTO_INCREMENT,
  `nombre_prod` varchar(45) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `stock_inicial` int DEFAULT NULL,
  `stock_actual` int DEFAULT NULL,
  PRIMARY KEY (`idproductos`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productos`
--

LOCK TABLES `productos` WRITE;
/*!40000 ALTER TABLE `productos` DISABLE KEYS */;
INSERT INTO `productos` VALUES (1,'Cuaderno A4',8.50,100,73),(2,'Lápiz HB',1.50,300,245),(3,'Mochila Escolar',65.00,40,32),(4,'Calculadora Científica',85.00,25,4),(5,'Uniforme Escolar',120.00,50,40);
/*!40000 ALTER TABLE `productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `idusuario` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) DEFAULT NULL,
  `apellido` varchar(45) DEFAULT NULL,
  `dni` varchar(8) DEFAULT NULL,
  `telefono` varchar(45) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `direccion` varchar(45) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `rol` enum('admin','vendedor','usuario') DEFAULT NULL,
  PRIMARY KEY (`idusuario`),
  UNIQUE KEY `dni_UNIQUE` (`dni`),
  UNIQUE KEY `email_UNIQUE` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Juan','Pérez','12345678','987654321','juan@escuela.edu','Av. Los Pinos 123','hash123','admin'),(2,'María','Gómez','23456789','987654322','maria@escuela.edu','Jr. Lima 456','hash123','vendedor'),(3,'Carlos','Rojas','34567890','987654323','carlos@escuela.edu','Av. Central 789','hash123','usuario'),(4,'Ana','Torres','45678901','987654324','ana@escuela.edu','Calle Sol 321','hash123','usuario'),(5,'Luis','Mendoza','56789012','987654325','luis@escuela.edu','Av. Primavera 654','hash123','vendedor'),(6,'andres','sandoval','46559654','3408332211','andress.sandoval@gmail.com','calle 123','$2y$10$U1SHa39SFbBT3IBRplrWguPZJQ8isgvKWIewLlLO9Y8C5TV/oJLDm','admin'),(7,'juan','lopez','32112345','3408776655','juan@gmail.com','calle 444','$2y$10$I6haWcLOsQbm6K./ZCaKNuE4UCxL8Og/xMfVvcRzOVa1pDBTbACNK','vendedor'),(8,'jose','lopez','11111111','3408675444','jose@gmail.com','calle 777','$2y$10$jhTr734TyS/gHxNFraE1o.WsuDhbEE5TWbdcMr0XK2WbIz5dGNnd2','usuario'),(9,'profesores','Neldo y Rosalba','10000000','3400000000','admin@gmail.com','calle 1234','$2y$10$y6E8rEzjXcenxKDPBy/Ka.1jYFfxbcG1G1/Giq3HjXoMgJb32UHH2','admin'),(11,'profesores','Neldo y Rosalba','10000001','3400000000','vendedor@gmail.com','calle 1234','$2y$10$WvEymtxWa00.3UEqsDzLTeha6uoiYvsWgX3iXQW7YOiMt4mROZ1a.','vendedor'),(12,'profesores','Neldo y Rosalba','10000011','3400000000','usuario@gmail.com','calle 1234','$2y$10$/hoG0piVuv364PNiev3NPOIip.QzMKEW0EOahyYmmz53RvxR2aKG.','usuario');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `venta`
--

DROP TABLE IF EXISTS `venta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `venta` (
  `idventa` int NOT NULL AUTO_INCREMENT,
  `monto` decimal(10,2) DEFAULT NULL,
  `estado_venta` enum('Pagada','Pendiente','Entregada','Cancelada','Registrada') DEFAULT NULL,
  `fecha_venta` date DEFAULT NULL,
  `idusuario` int NOT NULL,
  PRIMARY KEY (`idventa`),
  KEY `fk_venta_usuarios1_idx` (`idusuario`),
  CONSTRAINT `fk_venta_usuarios1` FOREIGN KEY (`idusuario`) REFERENCES `usuarios` (`idusuario`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `venta`
--

LOCK TABLES `venta` WRITE;
/*!40000 ALTER TABLE `venta` DISABLE KEYS */;
INSERT INTO `venta` VALUES (1,17.00,'Entregada','2026-03-10',1),(2,65.00,'Pendiente','2026-03-12',2),(3,120.00,'Pagada','2026-03-15',3),(4,85.00,'Cancelada','2026-03-18',4),(5,137.00,'Entregada','2026-03-20',5),(6,1020.00,'Pagada','2026-07-21',6),(7,42.50,'Registrada','2026-07-21',6),(8,255.00,'Registrada','2026-07-21',7),(9,8.50,'Registrada','2026-07-21',7),(10,8.50,'Registrada','2026-07-21',7),(11,95.00,'Pagada','2026-08-01',11),(12,42.00,'Pagada','2026-12-04',11),(13,7.50,'Registrada','2026-12-04',11);
/*!40000 ALTER TABLE `venta` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-05  8:01:08
