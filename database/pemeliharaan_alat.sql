-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: pemeliharaan_alat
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
-- Table structure for table `assets`
--

DROP TABLE IF EXISTS `assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint(20) unsigned NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `status` enum('normal','dalam_perbaikan','dalam_kendala') NOT NULL DEFAULT 'normal',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `assets_code_unique` (`code`),
  KEY `assets_branch_id_foreign` (`branch_id`),
  KEY `assets_location_index` (`location`),
  KEY `assets_status_index` (`status`),
  CONSTRAINT `assets_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=138 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assets`
--

LOCK TABLES `assets` WRITE;
/*!40000 ALTER TABLE `assets` DISABLE KEYS */;
INSERT INTO `assets` VALUES (1,3,'MTP-KND-001','Mitsubishi L300 Pickup','Kendaraan Operasional','Parkiran','Mitsubishi L300 (Mobil)','normal',NULL,'2026-12-26 02:56:59','2026-12-26 02:56:59'),(2,3,'MTP-KND-002','Daihatsu Grandmax Blindvan','Kendaraan Operasional','Parkiran','Daihatsu Grandmax (Mobil)','normal',NULL,'2026-12-26 02:56:59','2026-12-26 02:56:59'),(3,3,'MTP-KND-003','Daihatsu Grandmax Pickup','Kendaraan Operasional','Parkiran','Daihatsu Grandmax','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(4,3,'MTP-OUT-001','Mesin Digital Printing Outdoor 01','Mesin Printing Outdoor','Outdoor','Times Seiko 510','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(5,3,'MTP-OUT-002','Mesin Digital Printing Outdoor 02','Mesin Printing Outdoor','Outdoor','Splash Konica 512i','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(6,3,'MTP-OUT-003','Mesin Digital Printing Outdoor 03','Mesin Printing Outdoor','Outdoor','Splash Konica 512i','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(7,3,'MTP-OUT-004','Mesin Digital Printing Outdoor 04','Mesin Printing Outdoor','Outdoor','Splash Konica 512i','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(8,3,'MTP-IND-001','Mesin Digital Printing Indoor 01','Mesin Printing Indoor','Indoor','Splash','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(9,3,'MTP-IND-002','Mesin Digital Printing Indoor 02','Mesin Printing Indoor','Indoor','Splash','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(10,3,'MTP-IND-003','Mesin Digital Printing Indoor 03','Mesin Printing Indoor','Indoor','Splash','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(11,3,'MTP-MLT-001','Mesin Printing Docu 01','Mesin Printing Docu','Multimedia','Fuji Xerox','normal',NULL,'2026-12-26 02:56:59','2026-12-26 02:56:59'),(12,3,'MTP-MLT-002','Mesin Printing Docu 02','Mesin Printing Docu','Multimedia','Fuji Xerox','normal',NULL,'2026-12-26 02:56:59','2026-12-26 02:56:59'),(13,3,'MTP-MLT-003','Mesin Printing Docu 03','Mesin Printing Docu','Multimedia','Fuji Xerox','normal',NULL,'2026-12-26 02:56:59','2026-12-26 02:56:59'),(14,3,'MTP-MLT-004','Mesin Printing DTF 01','Mesin Printing DTF','Multimedia','Times','normal',NULL,'2026-12-26 02:56:59','2026-12-26 02:56:59'),(15,3,'MTP-MLT-005','Mesin Printing DTF 02','Mesin Printing DTF','Multimedia','Times','normal',NULL,'2026-12-26 02:56:59','2026-12-26 02:56:59'),(16,3,'MTP-MLT-006','Mesin Printing UV','Mesin Printing UV','Multimedia','Times','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(17,3,'MTP-MLT-007','Mesin CNC Plasma','Mesin CNC Plasma','Multimedia','Denkai','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(18,3,'MTP-MLT-008','Mesin CNC Router','Mesin CNC Router','Multimedia','Denkai','normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(19,3,'MTP-DSN-001','Komputer (PC) 01','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(20,3,'MTP-DSN-002','Komputer (PC) 02','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(21,3,'MTP-DSN-003','Komputer (PC) 03','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(22,3,'MTP-DSN-004','Komputer (PC) 04','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(23,3,'MTP-DSN-005','Komputer (PC) 05','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(24,3,'MTP-DSN-006','Komputer (PC) 06','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(25,3,'MTP-DSN-007','Komputer (PC) 07','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(26,3,'MTP-DSN-008','Komputer (PC) 08','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(27,3,'MTP-DSN-009','Komputer (PC) 09','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(28,3,'MTP-DSN-010','Komputer (PC) 10','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(29,3,'MTP-DSN-011','Komputer (PC) 11','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(30,3,'MTP-DSN-012','Komputer (PC) 12','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(31,3,'MTP-DSN-013','Komputer (PC) 13','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(32,3,'MTP-DSN-014','Komputer (PC) 14','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(33,3,'MTP-DSN-015','Komputer (PC) 15','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(34,3,'MTP-DSN-016','Komputer (PC) 16','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(35,3,'MTP-DSN-017','Komputer (PC) 17','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(36,3,'MTP-ADM-001','Komputer (PC) 01','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(37,3,'MTP-ADM-002','Komputer (PC) 02','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(38,3,'MTP-ADM-003','Komputer (PC) 03','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(39,3,'MTP-ADM-004','Komputer (PC) 04','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(40,3,'MTP-ADM-005','Komputer (PC) 05','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(41,3,'MTP-ADM-006','Komputer (PC) 06','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(42,3,'MTP-ADM-007','Komputer (PC) 07','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(43,3,'MTP-ADM-008','Komputer (PC) 08','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 02:56:59','2026-12-26 03:25:36'),(60,1,'BJB-MLT-001','Komputer (PC)','Komputer Multimedia','Multimedia','LG','normal',NULL,'2026-12-26 03:13:15','2026-12-26 03:13:15'),(61,1,'BJB-MLT-002','Mesin Fotokopi & Printer Warna A3','Mesin Fotokopi & Printer A3','Multimedia','Fuji Xerox DocuCentre-VI C3372','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(62,1,'BJB-MLT-003','Mesin Cutting Sticker / Print & Cut (A3)','Mesin Cutting Sticker A3','Multimedia','Silhouette Cameo 4','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(63,1,'BJB-MLT-004','Printer Inkjet','Printer Multimedia','Multimedia','Epson','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(64,1,'BJB-MLT-005','Mesin Laminating (A3) 01','Mesin Laminating A3','Multimedia','TOPAS FGK-330','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(65,1,'BJB-MLT-006','Mesin Laminating (A3) 02','Mesin Laminating A3','Multimedia','TOPAS FGK-330','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(66,1,'BJB-MLT-007','Stapler Jilid Tengah Heavy Duty','Alat Finishing Jilid','Multimedia',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(67,1,'BJB-MLT-008','Mesin Jilid Spiral Kawat (Lubang Kotak 3:1)','Mesin Jilid Spiral Kawat','Multimedia','Topas TD-200','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(68,1,'BJB-MLT-009','Mesin Jilid Spiral Kawat (Lubang Bulat 2:1)','Mesin Jilid Spiral Kawat','Multimedia','Topas TD-202R','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(69,1,'BJB-MLT-010','Mesin Creasing / Rel Lipat Kertas Manual','Alat Finishing Kertas','Multimedia',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(70,1,'BJB-MLT-011','AC (Pendingin Ruangan)','Pendingin Ruangan (AC)','Multimedia','Panasonic','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(71,1,'BJB-MLT-012','Mesin Heat Press Mug Twin (Double Moulding)','Mesin Press Mug','Multimedia','INNOVATEC','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(72,1,'BJB-MLT-013','Mesin Stempel Flash (Lampu Blitz)','Mesin Stempel Flash','Multimedia','Fast Print','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(73,1,'BJB-MLT-014','Alat Pemotong Busa Karet Stempel Flash','Alat Pemotong Karet Stempel','Multimedia','Fast Print','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(74,1,'BJB-MLT-015','Mesin Plong / Pemotong ID Card (Die Cutter)','Mesin Pemotong ID Card','Multimedia','No. 8251','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(75,1,'BJB-OUT-001','Mesin Digital Printing Outdoor (3,2m)','Mesin Printing Outdoor','Outdoor',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(76,1,'BJB-OUT-002','Mesin Seaming / Lem Lipat Banner Otomatis','Mesin Seaming Banner','Outdoor',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(77,1,'BJB-OUT-003','Komputer (PC) Operator','Komputer Operator Outdoor','Outdoor',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(78,1,'BJB-OUT-004','Stabilizer Listrik (5000VA)','Stabilizer Listrik','Outdoor','Krisbow Pro SVC-5000VA','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(79,1,'BJB-OUT-005','AC (Pendingin Ruangan)','Pendingin Ruangan (AC)','Outdoor','Panasonic','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(80,1,'BJB-OUT-006','Exhaust Fan / Blower Dinding','Ventilasi / Exhaust Fan','Outdoor','Panasonic','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(81,1,'BJB-OUT-007','Kipas Angin','Kipas Angin Outdoor','Outdoor',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(82,1,'BJB-IND-001','Mesin Digital Printing Indoor (Eco-Solvent)','Mesin Printing Indoor','Indoor',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(83,1,'BJB-IND-002','Mesin Laminasi Dingin Roll (Motor / Pedal)','Mesin Laminasi Dingin','Indoor','INNOVATEC','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(84,1,'BJB-IND-003','Alat Press Mata Ayam / Eyelet Spanduk','Alat Press Mata Ayam','Indoor',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(85,1,'BJB-IND-004','Komputer (PC) Operator / SPK','Komputer Operator Indoor','Indoor',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(86,1,'BJB-IND-005','Printer Inkjet A3+ (Mesin Indoor)','Printer Indoor A3+','Indoor','Epson L1300','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(87,1,'BJB-IND-006','Monitor PC 01','Monitor Indoor','Indoor','LG','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(88,1,'BJB-IND-007','Monitor PC 02','Monitor Indoor','Indoor',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(89,1,'BJB-DSN-001','Komputer (PC) 01','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(90,1,'BJB-DSN-002','Komputer (PC) 02','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(91,1,'BJB-DSN-003','Komputer (PC) 03','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(92,1,'BJB-DSN-004','Komputer (PC) 04','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(93,1,'BJB-ADM-001','Komputer (PC) 01','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(94,1,'BJB-ADM-002','Komputer (PC) 02','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(95,1,'BJB-ADM-003','Monitor PC','Monitor Admin','Admin','Philips','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(96,1,'BJB-ADM-004','Mesin Cutting Sticker (Cutting Plotter)','Mesin Cutting Plotter','Admin','Rhinotec','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(97,1,'BJB-ADM-005','Printer Inkjet','Printer Admin','Admin','Epson L110','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(98,1,'BJB-ADM-006','AC (Pendingin Ruangan)','Pendingin Ruangan (AC)','Admin','Sharp','normal',NULL,'2026-12-26 03:13:16','2026-12-26 03:13:16'),(99,4,'LAG-DSN-001','Komputer (PC) & Monitor 01','Komputer Desain','Desain','Monitor Dahua (Keyboard Mekanikal)','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(100,4,'LAG-DSN-002','Komputer (PC) & Monitor 02','Komputer Desain','Desain','Monitor LG — i3-3220 / RAM 8 GB / GT 730 / SSD 256 GB + HDD 1 TB','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(101,4,'LAG-DSN-003','Komputer (PC) & Monitor 03','Komputer Desain','Desain','Monitor Philips — i5-2400 / RAM 8 GB / Win 10 Pro','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(102,4,'LAG-DSN-004','AC (Pendingin Ruangan)','Pendingin Ruangan (AC)','Desain','Sharp (LED Display)','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(103,4,'LAG-ADM-001','Komputer (PC)','Komputer Admin','Admin','Vurrion / Warro','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(104,4,'LAG-ADM-002','Printer Inkjet Multifungsi (Print, Scan, Copy)','Printer Multifungsi Admin','Admin','Epson L360','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(105,4,'LAG-DSA-001','AC (Pendingin Ruangan)','Pendingin Ruangan (AC)','Desain & Administrasi','LG','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(106,4,'LAG-OUT-001','Mesin Digital Printing Outdoor (3,2m)','Mesin Printing Outdoor','Outdoor','TAIMES','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(107,4,'LAG-OUT-002','Mesin Seaming / Lem Lipat Banner Otomatis','Mesin Seaming Banner','Outdoor',NULL,'normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(108,4,'LAG-OUT-003','Alat Press Mata Ayam / Eyelet Spanduk','Alat Press Mata Ayam','Outdoor',NULL,'normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(109,4,'LAG-OUT-004','Komputer (PC) & Monitor Operator','Komputer Operator Outdoor','Outdoor','Monitor LG','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(110,4,'LAG-OUT-005','Blower / Kipas Pengering Spanduk','Blower Pengering Spanduk','Outdoor',NULL,'normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(111,4,'LAG-OUT-006','Kipas Angin Berdiri (Stand Fan)','Kipas Angin Outdoor','Outdoor','Cosmos','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(112,4,'LAG-OUT-007','AC (Pendingin Ruangan) 01','Pendingin Ruangan (AC)','Outdoor','Sharp','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(113,4,'LAG-OUT-008','AC (Pendingin Ruangan) 02','Pendingin Ruangan (AC)','Outdoor','Sharp','normal',NULL,'2026-12-26 03:20:02','2026-12-26 03:20:02'),(114,2,'BJM-ADM-001','Monitor PC','Monitor Admin','Admin','Asus','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(115,2,'BJM-ADM-002','Komputer (PC)','Komputer Admin','Admin',NULL,'normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(116,2,'BJM-DSN-001','Printer Inkjet','Printer Desain','Desain','Epson','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(117,2,'BJM-DSN-002','Monitor PC 01','Monitor Desain','Desain','Samsung','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(118,2,'BJM-DSN-003','Monitor PC 02','Monitor Desain','Desain','LG','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(119,2,'BJM-DSN-004','Monitor PC 03','Monitor Desain','Desain','LG','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(120,2,'BJM-DSN-005','Komputer (PC) 01','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(121,2,'BJM-DSN-006','Komputer (PC) 02','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(122,2,'BJM-DSN-007','Komputer (PC) 03','Komputer Desain','Desain',NULL,'normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(123,2,'BJM-DSN-008','AC (Pendingin Ruangan)','Pendingin Ruangan (AC)','Desain','Sharp','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(124,2,'BJM-OUT-001','Mesin Digital Printing Outdoor (3,2m)','Mesin Printing Outdoor','Outdoor',NULL,'normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(125,2,'BJM-OUT-002','Mesin Seaming / Lem Lipat Banner Otomatis','Mesin Seaming Banner','Outdoor',NULL,'normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(126,2,'BJM-OUT-003','Alat Press Mata Ayam / Eyelet Spanduk','Alat Press Mata Ayam','Outdoor',NULL,'normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(127,2,'BJM-OUT-004','Kipas Angin Berdiri (Stand Fan)','Kipas Angin Outdoor','Outdoor','Cosmos','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(128,2,'BJM-OUT-005','Komputer (PC) & Monitor Operator','Komputer Operator Outdoor','Outdoor','Monitor Dell','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(129,2,'BJM-OUT-006','Stabilizer Listrik (Stavolt)','Stabilizer Listrik','Outdoor',NULL,'normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(130,2,'BJM-OUT-007','AC (Pendingin Ruangan)','Pendingin Ruangan (AC)','Outdoor','Daikin (AC 1)','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(131,2,'BJM-RMN-001','AC (Pendingin Ruangan)','Pendingin Ruangan (AC)','Ruangan Mbak Nia','Sharp','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(132,2,'BJM-RMN-002','Printer Inkjet (Tangki Infus)','Printer Infus','Ruangan Mbak Nia','Canon PIXMA G1010 / G2010','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(133,2,'BJM-RMN-003','Printer Inkjet Multifungsi (Infus Modif)','Printer Multifungsi','Ruangan Mbak Nia','Brother MFC-J200','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(134,2,'BJM-RMN-004','Genset (Generator Set)','Generator Set (Genset)','Ruangan Mbak Nia','Shark (Beroda & Electric Starter)','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(135,2,'BJM-RMN-005','Stabilizer Listrik (Stavolt)','Stabilizer Listrik','Ruangan Mbak Nia','Analog (di belakang genset)','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(136,2,'BJM-IND-001','Mesin Fotokopi & Printer Warna A3','Mesin Fotokopi & Printer A3','Indoor / Produksi','Fuji Xerox ApeosPort-VII C3373','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57'),(137,2,'BJM-IND-002','Monitor PC','Monitor Indoor','Indoor','LG','normal',NULL,'2026-12-26 03:22:57','2026-12-26 03:22:57');
/*!40000 ALTER TABLE `assets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branches` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `manager_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `branches_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branches`
--

LOCK TABLES `branches` WRITE;
/*!40000 ALTER TABLE `branches` DISABLE KEYS */;
INSERT INTO `branches` VALUES (1,'BJB','Cabang Banjarbaru','Banjarbaru','Jl. A. Yani Km. 34 No. 12, Loktabat Utara',NULL,'Eddy Syarwani','2026-12-26 02:56:59','2026-12-26 04:06:52'),(2,'BJM','Cabang Banjarmasin','Banjarmasin','Jl. Brigjend H. Hasan Basry No. 88, Kayu Tangi',NULL,'Handoko Atmo Sudiyarsana','2026-12-26 02:56:59','2026-12-26 04:06:52'),(3,'MTP','Cabang Martapura','Martapura','Jl. A. Yani No. 45, Cindai Alus',NULL,'Ahmad Mujahid','2026-12-26 02:56:59','2026-12-26 04:06:52'),(4,'LAG','Cabang Liang Anggang','Banjarbaru','Jl. Jurusan Pelaihari Km. 20, Liang Anggang',NULL,'Jum\'ati Normila','2026-12-26 02:56:59','2026-12-26 04:06:52');
/*!40000 ALTER TABLE `branches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('hadirin-cache-reports_photo_pruned_daily','a:2:{s:13:\"deleted_count\";i:0;s:11:\"freed_bytes\";i:0;}',1798343938);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_18_120001_create_branches_table',1),(5,'2026_11_18_120002_create_assets_table',1),(6,'2026_11_18_120003_create_reports_table',1),(7,'2026_11_18_120004_add_branch_id_to_users_table',1),(8,'2026_11_26_090355_add_photo_to_reports_table',1),(9,'2026_12_23_191310_add_profile_photo_to_users_table',1),(10,'2026_12_26_091800_create_notifications_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `report_number` varchar(255) NOT NULL,
  `branch_id` bigint(20) unsigned NOT NULL,
  `asset_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `reporter_name` varchar(255) NOT NULL,
  `issue_description` text NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `photo_cleaned_at` datetime DEFAULT NULL,
  `status` enum('menunggu','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  `technician_id` bigint(20) unsigned DEFAULT NULL,
  `repair_notes` text DEFAULT NULL,
  `replaced_parts` varchar(255) DEFAULT NULL,
  `repair_cost` decimal(12,2) DEFAULT NULL,
  `reported_at` datetime NOT NULL,
  `processed_at` datetime DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reports_report_number_unique` (`report_number`),
  KEY `reports_branch_id_foreign` (`branch_id`),
  KEY `reports_asset_id_foreign` (`asset_id`),
  KEY `reports_user_id_foreign` (`user_id`),
  KEY `reports_technician_id_foreign` (`technician_id`),
  KEY `reports_status_resolved_at_index` (`status`,`resolved_at`),
  KEY `reports_status_index` (`status`),
  CONSTRAINT `reports_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`),
  CONSTRAINT `reports_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reports_technician_id_foreign` FOREIGN KEY (`technician_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reports`
--

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('1r4fzTHNwj0frOVHe45KqOrGooPdCz4Q6LaHYERQ',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJxTDNFV0loNmpqTDRVTTdLOEFUSTZaZWprWWRPRTZvMm52dmZMTDhhIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3BlbWVsaWhhcmFhbmFsYXQiLCJyb3V0ZSI6InBlbWVsaWhhcmFhbmFsYXQuZGFzaGJvYXJkIn0sImF1dGhfcm9sZSI6InN1cGVyX2FkbWluIiwiYXV0aF91c2VyIjp7ImlkIjoxLCJuYW1lIjoiQWRtaW4gUHVzYXQiLCJlbWFpbCI6InN1cGVyYWRtaW5AcGVydXNhaGFhbi5jby5pZCIsIm5payI6IlNBLTIwMjYtMDAxIiwiZGl2aXNpb24iOiJBZG1pbiBQZW1lbGloYXJhYW4gQWxhdCIsImxva2FzaV9pZCI6bnVsbCwiYnJhbmNoX25hbWUiOiJTZW11YSBDYWJhbmcgKFB1c2F0KSIsInJvbGVfbGFiZWwiOiJBZG1pbiIsInByb2ZpbGVfcGhvdG8iOm51bGx9fQ==',1798261016),('2oF44KrXlo52pRlBWt2uNq1FlkhudOHSCKUzH866',NULL,'127.0.0.1','Symfony','eyJfdG9rZW4iOiJCdkR1eFB4cjhySjBXeTYxcnIwdkZ3dE9SaFRJOXVYeElBYXlvZzhzIiwiYXV0aF9yb2xlIjoic3VwZXJfYWRtaW4iLCJhdXRoX3VzZXIiOnsiaWQiOjEsIm5hbWUiOiJBZG1pbiBQdXNhdCIsImVtYWlsIjoic3VwZXJhZG1pbkBwZXJ1c2FoYWFuLmNvLmlkIiwibmlrIjoiU0EtMjAyNi0wMDEiLCJkaXZpc2lvbiI6IkFkbWluIFBlbWVsaWhhcmFhbiBBbGF0IiwibG9rYXNpX2lkIjpudWxsLCJicmFuY2hfbmFtZSI6IlNlbXVhIENhYmFuZyAoUHVzYXQpIiwicm9sZV9sYWJlbCI6IkFkbWluIiwicHJvZmlsZV9waG90byI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798259851),('DHkhWEaZgvBY5dxnvUSLpAPsaXHJUwuVCxY4Jo8W',NULL,'127.0.0.1','Symfony','eyJfdG9rZW4iOiJxdGl1NTNYR2JJQzR1ZmlRaXNVaE1ZRDR5YmJKSFFSb1M2bVlzN1pFIiwiYXV0aF9yb2xlIjoic3VwZXJfYWRtaW4iLCJhdXRoX3VzZXIiOnsiaWQiOjEsIm5hbWUiOiJBZG1pbiBQdXNhdCIsImVtYWlsIjoic3VwZXJhZG1pbkBwZXJ1c2FoYWFuLmNvLmlkIiwibmlrIjoiU0EtMjAyNi0wMDEiLCJkaXZpc2lvbiI6IkFkbWluIFBlbWVsaWhhcmFhbiBBbGF0IiwibG9rYXNpX2lkIjpudWxsLCJicmFuY2hfbmFtZSI6IlNlbXVhIENhYmFuZyAoUHVzYXQpIiwicm9sZV9sYWJlbCI6IkFkbWluIiwicHJvZmlsZV9waG90byI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798257538),('DmdRPh9VyxIk3AoOqZbYJkJipt2uwIEuAZ98lfiY',NULL,'127.0.0.1','Symfony','eyJfdG9rZW4iOiJvdVpiNUdqTVZ5MUJTYXltTDk4WVYwdkt0NndFUkxNa1R6REh6YXVYIiwiYXV0aF9yb2xlIjoidGVrbmlzaSIsImF1dGhfdXNlciI6eyJpZCI6MiwibmFtZSI6IlRla25pc2kgQmFuamFyYmFydSIsImVtYWlsIjoidGVrbmlzaS5iYW5qYXJiYXJ1QHBlcnVzYWhhYW4uY28uaWQiLCJyb2xlIjoidGVrbmlzaSIsIm5payI6IlRFSy1CSkItMDAxIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3QiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798260486),('E6vEOqTrft9PAdVfx86h3bhErfRI1UDr4Pa8l2Rz',7,'127.0.0.1','Symfony','eyJfdG9rZW4iOiI4NkNzT212TGd4WEJua3JzREpZUnZsenZyOHczaU56cUdVYmpOWGpTIiwiYXV0aF9yb2xlIjoia2FyeWF3YW4iLCJhdXRoX3VzZXIiOnsiaWQiOjcsIm5hbWUiOiJBYmR1bCBBeml6IiwiZW1haWwiOiJhYmR1bC5heml6QHJlc3R1Z3VydS5jby5pZCIsInJvbGUiOiJrYXJ5YXdhbiIsIm5payI6IkswMDQxUkcxNyJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0XC9wZW1lbGloYXJhYW5hbGF0Iiwicm91dGUiOiJwZW1lbGloYXJhYW5hbGF0LmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1798261615),('FTt5xNWYsiDGoHrP1QkXaYbntlqT0RYhQxzX4Ws9',2,'127.0.0.1','Symfony','eyJfdG9rZW4iOiJwNmI3UGhTZzI3Y3ROdVZRbDBqSGh0Y04zTUltS1JIVFBhMVlPdUUxIiwiYXV0aF9yb2xlIjoidGVrbmlzaSIsImF1dGhfdXNlciI6eyJpZCI6MiwibmFtZSI6IlRla25pc2kgQmFuamFyYmFydSIsImVtYWlsIjoidGVrbmlzaS5iYW5qYXJiYXJ1QHBlcnVzYWhhYW4uY28uaWQiLCJyb2xlIjoidGVrbmlzaSIsIm5payI6IlRFSy1CSkItMDAxIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3RcL3BlbWVsaWhhcmFhbmFsYXQiLCJyb3V0ZSI6InBlbWVsaWhhcmFhbmFsYXQuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798259379),('JBQ255GERo7hvgpo8bfOfxTJHmdwUI2VpqP6PAHp',2,'127.0.0.1','Symfony','eyJfdG9rZW4iOiJ2WGdka2hKbHFDTFhQUlZRc0dNakVjVUxqdVVZMXBVM3BtYm1qVXhCIiwiYXV0aF9yb2xlIjoidGVrbmlzaSIsImF1dGhfdXNlciI6eyJpZCI6MiwibmFtZSI6IlRla25pc2kgQmFuamFyYmFydSIsImVtYWlsIjoidGVrbmlzaS5iYW5qYXJiYXJ1QHBlcnVzYWhhYW4uY28uaWQiLCJyb2xlIjoidGVrbmlzaSIsIm5payI6IlRFSy1CSkItMDAxIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3RcL3BlbWVsaWhhcmFhbmFsYXQiLCJyb3V0ZSI6InBlbWVsaWhhcmFhbmFsYXQuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798259854),('kVZwCrFLgKQaFIwhKhcXwcMXkfPTxnBNnUXocRGK',2,'127.0.0.1','Symfony','eyJfdG9rZW4iOiJZSEoxZno2czlxc1RoeUlITEo1cEpGT2VFMDhETFFPbFBRUVc3eDBSIiwiYXV0aF9yb2xlIjoidGVrbmlzaSIsImF1dGhfdXNlciI6eyJpZCI6MiwibmFtZSI6IlRla25pc2kgQmFuamFyYmFydSIsImVtYWlsIjoidGVrbmlzaS5iYW5qYXJiYXJ1QHBlcnVzYWhhYW4uY28uaWQiLCJyb2xlIjoidGVrbmlzaSIsIm5payI6IlRFSy1CSkItMDAxIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3RcL3BlbWVsaWhhcmFhbmFsYXQiLCJyb3V0ZSI6InBlbWVsaWhhcmFhbmFsYXQuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798260353),('L8oAsDZxR4IhTvpxtGi19a8KeuC36Orq9ea6gWDr',NULL,'127.0.0.1','Symfony','eyJfdG9rZW4iOiJVSlhabmpnUklCUW9NQ0tyZzFRUEVmemNlVWdKaTlxYkMxTWdSMVowIiwiYXV0aF9yb2xlIjoic3VwZXJfYWRtaW4iLCJhdXRoX3VzZXIiOnsiaWQiOjEsIm5hbWUiOiJBZG1pbiBQdXNhdCIsImVtYWlsIjoic3VwZXJhZG1pbkBwZXJ1c2FoYWFuLmNvLmlkIiwibmlrIjoiU0EtMjAyNi0wMDEiLCJkaXZpc2lvbiI6IkFkbWluIFBlbWVsaWhhcmFhbiBBbGF0IiwibG9rYXNpX2lkIjpudWxsLCJicmFuY2hfbmFtZSI6IlNlbXVhIENhYmFuZyAoUHVzYXQpIiwicm9sZV9sYWJlbCI6IkFkbWluIiwicHJvZmlsZV9waG90byI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798257880),('oOFBz3YzkMEINH9DNcw6QLnlF8u4J9Ze7OfUhhnE',NULL,'127.0.0.1','Symfony','eyJfdG9rZW4iOiJyTGVwS0pvOUlKSHhqVnlOZTRpME9PSlAzcG1CNnNGTGVuMW9kT2ZOIiwiYXV0aF9yb2xlIjoic3VwZXJfYWRtaW4iLCJhdXRoX3VzZXIiOnsiaWQiOjEsIm5hbWUiOiJBZG1pbiBQdXNhdCIsImVtYWlsIjoic3VwZXJhZG1pbkBwZXJ1c2FoYWFuLmNvLmlkIiwibmlrIjoiU0EtMjAyNi0wMDEiLCJkaXZpc2lvbiI6IkFkbWluIFBlbWVsaWhhcmFhbiBBbGF0IiwibG9rYXNpX2lkIjpudWxsLCJicmFuY2hfbmFtZSI6IlNlbXVhIENhYmFuZyAoUHVzYXQpIiwicm9sZV9sYWJlbCI6IkFkbWluIiwicHJvZmlsZV9waG90byI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798260342);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nik` varchar(50) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'karyawan',
  `device_id` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `division` varchar(100) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `branch_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_nik_unique` (`nik`),
  KEY `users_branch_id_foreign` (`branch_id`),
  CONSTRAINT `users_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (6,'K0032RG11','Eddy Syarwani','eddy.syarwani@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','manajer','dev-k0032rg11',1,'Supervisor',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(7,'K0041RG17','Abdul Aziz','abdul.aziz@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0041rg17',1,'Op Outdoor',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(8,'K0234RG26','Ahmad Rifa\'i Raqib','ahmad.rifai.raqib@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0234rg26',1,'Desainer',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(9,'K0207RG24','Ahmad Zaini','ahmad.zaini@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0207rg24',1,'Ass Op Outdoor',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(10,'K0109RG22','Aya Shofia','aya.shofia@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0109rg22',1,'Admin',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(11,'K0009RG14','Dina Noviana','dina.noviana@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0009rg14',1,'Admin',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(12,'K0052RG15','Gusti Aditya Rakhman','gusti.aditya.rakhman@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0052rg15',1,'Multigrafika',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(13,'K0068RG13','Junaidi Malik','junaidi.malik@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0068rg13',1,'Op Handycraft',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(14,'K0126RG23','M Fajar Irwanda','m.fajar.irwanda@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0126rg23',1,'Desainer',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(15,'K0056RG20','M Rahman','m.rahman@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0056rg20',1,'Multigrafika',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(16,'K0065RG15','M Rifian Noor','m.rifian.noor@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0065rg15',1,'Driver',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(17,'K0066RG17','M Tovan Fernadi','m.tovan.fernadi@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0066rg17',1,'Driver',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(18,'K0211RG24','M. Ali Yusni','m.ali.yusni@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0211rg24',1,'Desainer',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(19,'K0043RG19','Muhammad Fathul Mubin','muhammad.fathul.mubin@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0043rg19',1,'Op Indoor',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(20,'K0108RG22','Muhammad Nasrudin','muhammad.nasrudin@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0108rg22',1,'Ass Op Outdoor',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(21,'K0208RG24','Nur Syifa','nur.syifa@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0208rg24',1,'Desainer',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(22,'K0076RG17','Ramadhani','ramadhani@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0076rg17',1,'Ass Op Outdoor',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(23,'K0227RG26','Rifqi Nazih','rifqi.nazih@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0227rg26',1,'Desainer',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(24,'K0223RG25','Riky Ridho','riky.ridho@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0223rg25',1,'Desainer',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(25,'K0017RG19','Yeni Dwi Wulansari','yeni.dwi.wulansari@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0017rg19',1,'Admin',NULL,NULL,NULL,1,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(26,'K0089RG21','Hairil Anwar','hairil.anwar@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','super_admin','dev-k0089rg21',1,'Manager',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(27,'K0003RG16','Irma Dyah Saniscara','irma.dyah.saniscara@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','super_admin','dev-k0003rg16',1,'Admin',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(28,'K0005RG19','Nor Aisyah','nor.aisyah@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','super_admin','dev-k0005rg19',1,'Admin',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(29,'K0215RG25','Yuliat Ananda','yuliat.ananda@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','super_admin','dev-k0215rg25',1,'Gudang',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(30,'K0021RG14','Ahmad Mujahid','ahmad.mujahid@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','manajer','dev-k0021rg14',1,'Supervisor',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(31,'K0214RG25','Alif Rizki Sya\'ban','alif.rizki.syaban@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0214rg25',1,'Desainer',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(32,'K0219RG25','Bustomi','bustomi@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0219rg25',1,'Multigrafika',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(33,'K0100RG21','Dini Rahman','dini.rahman@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0100rg21',1,'Desainer',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(34,'K0200RG24','Egy Dinda Wulandari','egy.dinda.wulandari@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0200rg24',1,'Admin',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(35,'K0107RG22','Firdaus','firdaus@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0107rg22',1,'Ass Op Outdoor',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(36,'K0221RG25','Indah Lestari','indah.lestari@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0221rg25',1,'Desainer',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(37,'K0093RG21','Mahmud','mahmud@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0093rg21',1,'Desainer',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(38,'K0069RG17','Muhammad Akbar','muhammad.akbar@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0069rg17',1,'Op Outdoor',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(39,'K0220RG25','Muhammad Fadil','muhammad.fadil@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0220rg25',1,'Ass Op Outdoor',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(40,'K0123RG23','Muhammad Nofal','muhammad.nofal@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0123rg23',1,'Multigrafika',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(41,'K0075RG14','Muhammad Riezky','muhammad.riezky@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0075rg14',1,'Op Indoor',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(42,'K0212RG25','Muhammad Sayuti Aditia','muhammad.sayuti.aditia@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0212rg25',1,'Desainer',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(43,'K0120RG23','Nazwah Fahiroh','nazwah.fahiroh@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0120rg23',1,'Desainer',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(44,'K0121RG23','Rizky Mahdini','rizky.mahdini@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0121rg23',1,'Admin',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(45,'K0048RG10','Sam\'anuddin','samanuddin@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0048rg10',1,'Op Outdoor',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(46,'K0232RG26','Siti Saidah','siti.saidah@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0232rg26',1,'Admin',NULL,NULL,NULL,3,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(47,'K0098RG21','Jum\'ati Normila','jumati.normila@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','manajer','dev-k0098rg21',1,'Supervisor',NULL,NULL,NULL,4,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(48,'K0047RG10','Budi','budi@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0047rg10',1,'Op Outdoor',NULL,NULL,NULL,4,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(49,'K0110RG23','Darian Ramadhan','darian.ramadhan@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0110rg23',1,'Desainer',NULL,NULL,NULL,4,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(50,'K0031RG18','Siti Fairuz Khalilah','siti.fairuz.khalilah@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0031rg18',1,'Admin',NULL,NULL,NULL,4,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(51,'K0209RG24','Handoko Atmo Sudiyarsana','handoko.atmo.sudiyarsana@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','manajer','dev-k0209rg24',1,'Supervisor',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(52,'K0205RG24','Afdila Hidayah','afdila.hidayah@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0205rg24',1,'Admin',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(53,'K0028RG18','Jauhar Rabbani','jauhar.rabbani@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0028rg18',1,'Desainer',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(54,'K0046RG15','M Husaini','m.husaini@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0046rg15',1,'Op Indoor',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(55,'K0236RG26','Monica Frilia','monica.frilia@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0236rg26',1,'Desainer',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(56,'K0237RG26','Muhammad Ikram Alfarabi','muhammad.ikram.alfarabi@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0237rg26',1,'Ass Op Outdoor',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(57,'K0092RG21','Muhammad Iqbal','muhammad.iqbal@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0092rg21',1,'Desainer',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(58,'K0233RG26','Normeilita Azhiza Abidin','normeilita.azhiza.abidin@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0233rg26',1,'Admin',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(59,'K0203RG24','Nur Lisdasifa','nur.lisdasifa@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0203rg24',1,'Desainer',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(60,'K0044RG19','Rahmatillah','rahmatillah@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0044rg19',1,'Op Outdoor',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(61,'K0045RG12','Syahruji','syahruji@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0045rg12',1,'Op Outdoor',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(62,'K0073RG19','Taufik Rahman','taufik.rahman@restuguru.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-k0073rg19',1,'Ass Op Outdoor',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53'),(63,'PKL-2026-081','Ahmad Fauzi','ahmad.fauzi@perusahaan.co.id',NULL,'$2y$12$v04k8OpW3ykKO/JzawkPj.aK9KH8ha7Tl621hFgICUAH75mxO68iO','karyawan','dev-pkl-2026-081',1,'IT Development',NULL,NULL,NULL,2,'2026-12-26 04:06:53','2026-12-26 04:06:53');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'pemeliharaan_alat'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-26 13:06:56
