-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: studio_obrahon
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `studio_obrahon`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `studio_obrahon` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `studio_obrahon`;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_cat_order` (`category`,`display_order`),
  KEY `idx_featured` (`is_featured`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Monochrome Doodle Cup Stack','Customized Cups','Paper cups wrapped edge to edge in hand-drawn black-and-white line art, finished with a gold badge mark.',NULL,'uploads/products/customized-cups-01.jpg',0,1,'2026-12-06 14:24:15','2026-12-06 14:24:15');
INSERT INTO `products` VALUES (2,'Doodle Cup, Gold Seal Variant','Customized Cups','The same doodle wrap shown in a stacked pair, with the gold seal placed as the hero detail of the cup.',NULL,'uploads/products/customized-cups-02.jpg',0,2,'2026-12-06 14:24:15','2026-12-06 14:24:15');
INSERT INTO `products` VALUES (3,'Volt Energy Can Trio','Custom Cans','Three energy-drink cans with lightning-bolt marks, colour-coded in green, blue and violet for each flavour.',NULL,'uploads/products/custom-cans-01.jpg',1,1,'2026-12-06 14:24:15','2026-12-06 15:00:24');
INSERT INTO `products` VALUES (4,'Speed Unlimited Pixel Can','Custom Cans','A tall can with pixel-art typography and a shifting colour wrap built to stand out on a cooler shelf.',NULL,'uploads/products/custom-cans-02.jpg',0,2,'2026-12-06 14:24:15','2026-12-06 15:00:24');
INSERT INTO `products` VALUES (5,'\"What the Fluff?!\" Coffee Bag','Food Packaging','A coffee pouch covered in a full illustrated scene of skeletons and pastel creatures, with the product name as a bold headline.',NULL,'uploads/products/food-packaging-01.jpg',0,1,'2026-12-06 14:24:15','2026-12-06 14:24:15');
INSERT INTO `products` VALUES (6,'elmnt. Coffee Pouch Pair','Food Packaging','Two matte coffee pouches, Velvet Bloom and Golden Dawn, sharing one system with a playful lavender wordmark.',NULL,'uploads/products/food-packaging-02.jpg',0,2,'2026-12-06 14:24:15','2026-12-06 15:25:11');
INSERT INTO `products` VALUES (7,'Wazzap Café Brand Set','Packaging Set','A full café kit (shopping bags, cups, tags, sleeves and stickers) with one illustrated character language.',NULL,'uploads/products/packaging-set-01.jpg',1,1,'2026-12-06 14:24:15','2026-12-06 14:24:15');
INSERT INTO `products` VALUES (8,'SAN Bento Box Set','Packaging Set','Cream boxes with bold red Japanese-inspired type and illustrated lid panels, designed as a stackable set.',NULL,'uploads/products/packaging-set-02.jpg',0,2,'2026-12-06 14:24:15','2026-12-06 14:24:15');
INSERT INTO `products` VALUES (9,'\"Meet Me Somewhere Else\" Cup Carrier','Cup Holders & Sleeves','A two-cup takeaway carrier in sky blue with hand-lettered type and illustrated cups to match.',NULL,'uploads/products/cup-holders-sleeves-01.jpg',0,1,'2026-12-06 14:24:15','2026-12-06 14:24:15');
INSERT INTO `products` VALUES (10,'Good Compani Cup Carrier','Cup Holders & Sleeves','A maroon two-cup carrier with friendly character illustrations, paired with light-blue printed cups.',NULL,'uploads/products/cup-holders-sleeves-02.jpg',1,2,'2026-12-06 14:24:15','2026-12-06 14:24:15');
INSERT INTO `products` VALUES (11,'Legion Box Die-Line','Others','A flat box die-line with graffiti-style lettering in electric blue, showing how a design wraps every panel.',NULL,'uploads/products/others-01.jpg',0,1,'2026-12-06 14:24:15','2026-12-06 14:24:15');
INSERT INTO `products` VALUES (12,'Illustrated Matchbox Set','Others','Sliding matchboxes in orange, pink and yellow, each carrying its own hand-drawn character.',NULL,'uploads/products/others-02.jpg',0,2,'2026-12-06 14:24:15','2026-12-06 14:24:15');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$YwpdAQjDodkR.XCfzBkepuTL7J8zDapkVcrSfKvyP4o8C3U2Lu6Ga','2026-12-06 14:24:15');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
