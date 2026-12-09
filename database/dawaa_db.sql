-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: dawaa_db
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.22.04.5

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `doctors`
--

DROP TABLE IF EXISTS `doctors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `specialty` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clinic_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `consultation_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `doctors_user_id_foreign` (`user_id`),
  CONSTRAINT `doctors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctors`
--

LOCK TABLES `doctors` WRITE;
/*!40000 ALTER TABLE `doctors` DISABLE KEYS */;
INSERT INTO `doctors` VALUES (1,2,'الباطنة العامة','عيادة دوائي التخصصية - المنصورة','استشاري باطنة، خبرة 15 سنة.',250.00,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,3,'طب الأطفال','عيادة دوائي التخصصية - القاهرة','أخصائية أطفال وحديثي الولادة.',300.00,'2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `doctors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `medicines`
--

DROP TABLE IF EXISTS `medicines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `medicines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_ar` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `barcode` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `form` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `strength` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `requires_prescription` tinyint(1) NOT NULL DEFAULT '0',
  `warning` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `medicines_category_index` (`category`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `medicines`
--

LOCK TABLES `medicines` WRITE;
/*!40000 ALTER TABLE `medicines` DISABLE KEYS */;
INSERT INTO `medicines` VALUES (1,'أوجمنتين 1 جم','Augmentin 1g','628590039247','مضاد حيوي','أقراص','1 جم',96.50,1,'يُصرف بوصفة طبية فقط. ممنوع عند حساسية البنسلين.','دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,'بنادول إكسترا أحمر','Panadol Extra','628584196437','مسكنات','أقراص','500 مجم + 65 مجم',38.00,0,NULL,'دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(3,'أوميبرازول 20 ملغ','Omeprazole 20mg','628179792008','أمراض مزمنة / هضمي','كبسولات','20 مجم',52.00,0,NULL,'دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(4,'كونجستال أقراص','Congestal','628737159645','جهاز تنفسي وحساسية','أقراص','500 مجم',30.00,0,'قد يسبب النعاس.','دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(5,'فيتامين د3 (50,000 وحدة)','Vitamin D3','628633441244','فيتامينات','كبسولات','50000 وحدة',75.00,0,NULL,'دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(6,'كلاريتين 10 ملغ','Claritine 10mg','628779305049','جهاز تنفسي وحساسية','أقراص','10 مجم',60.00,0,NULL,'دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(7,'فنتولين بخاخ','Ventolin Inhaler','628895156656','جهاز تنفسي وحساسية','بخاخ','100 ميكروجرام',88.00,1,'يُصرف بوصفة طبية.','دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(8,'ميتفورمين 850 ملغ','Metformin 850mg','628537683213','أمراض مزمنة / هضمي','أقراص','850 مجم',45.00,1,'يُصرف بوصفة طبية لمرضى السكري.','دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(9,'أملوديبين 5 ملغ','Amlodipine 5mg','628321940255','أمراض مزمنة / هضمي','أقراص','5 مجم',40.00,1,'يُصرف بوصفة طبية لضغط الدم.','دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(10,'شراب كوفيديكس','Cofedex Syrup','628789030850','جهاز تنفسي وحساسية','شراب','120 مل',34.00,0,NULL,'دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(11,'سيتال 500 ملغ','Cetal 500mg','628310885400','مسكنات','أقراص','500 مجم',22.00,0,NULL,'دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(12,'زيثروماكس 500 ملغ','Zithromax 500mg','628852525037','مضاد حيوي','أقراص','500 مجم',120.00,1,'يُصرف بوصفة طبية.','دواء معتمد مسجل في هيئة الدواء المصرية.','2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `medicines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026_12_09_000001_create_dawaa_schema',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `kind` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_foreign` (`user_id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,6,'تم قبول طلبك وبدء التحضير','صيدلية الشفاء الحديثة بدأت تجهيز طلبك #ORD-NOON.','order',NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,6,'تم تسليم شحنة الأدوية بنجاح','تم تسليم الطلب #ORD-NOON وتأكيد الاستلام.','order',NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(3,6,'تم اعتماد مطابقة الوصفة الطبية','الوصفة RX-UJD6 تمت مطابقتها من الصيدلي.','prescription',NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(4,6,'تذكير بموعد تجديد مخزون الدواء','متبقي 5 أيام على انتهاء علبة أوميبرازول 20 ملغ.','reminder',NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(5,4,'طلب جديد بانتظار المراجعة','يوجد طلب جديد من سارة محمد المنصور.','order',NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(6,2,'وصفة جديدة تم إرسالها للصيدلية','الوصفة RX-UJD6 للمريض أحمد عبد الله عبد الرحمن.','prescription',NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `medicine_id` bigint unsigned DEFAULT NULL,
  `medicine_name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `unit_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `line_total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_medicine_id_foreign` (`medicine_id`),
  CONSTRAINT `order_items_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,2,'بنادول إكسترا أحمر',1,38.00,38.00,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,1,3,'أوميبرازول 20 ملغ',1,52.00,52.00,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(3,1,10,'شراب كوفيديكس',1,34.00,34.00,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(4,2,12,'زيثروماكس 500 ملغ',1,120.00,120.00,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(5,3,5,'فيتامين د3 (50,000 وحدة)',1,75.00,75.00,'2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_history`
--

DROP TABLE IF EXISTS `order_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_status_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_status_history_order_id_foreign` (`order_id`),
  KEY `order_status_history_created_by_foreign` (`created_by`),
  CONSTRAINT `order_status_history_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_status_history_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_history`
--

LOCK TABLES `order_status_history` WRITE;
/*!40000 ALTER TABLE `order_status_history` DISABLE KEYS */;
INSERT INTO `order_status_history` VALUES (1,1,'new','تم إنشاء الطلب',4,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,1,'review','تم قبول الطلب وبدء التحضير',4,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(3,1,'preparing','جاري تجهيز الأدوية',4,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(4,1,'ready','جاهز للتسليم',4,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(5,1,'delivered','تم تسليم الطلب',4,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(6,2,'new','تم إنشاء الطلب',5,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(7,2,'review','تم قبول الطلب للمراجعة',5,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(8,2,'preparing','جاري التجهيز',5,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(9,3,'new','تم إنشاء الطلب',7,'2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `order_status_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patient_id` bigint unsigned NOT NULL,
  `pharmacy_id` bigint unsigned NOT NULL,
  `fulfillment` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pickup',
  `payment_method` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `recipient_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_code_unique` (`code`),
  KEY `orders_patient_id_foreign` (`patient_id`),
  KEY `orders_pharmacy_id_foreign` (`pharmacy_id`),
  KEY `orders_status_index` (`status`),
  CONSTRAINT `orders_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_pharmacy_id_foreign` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'ORD-NOON',6,1,'delivery','cash','delivered',134.50,25.00,159.50,'أحمد عبد الله عبد الرحمن','01012345678','المنصورة، حي الجامعة، شارع أحمد ماهر، عمارة 12',NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,'ORD-UG2T',6,2,'pickup','online','preparing',120.00,0.00,120.00,'أحمد عبد الله عبد الرحمن','01012345678',NULL,NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(3,'ORD-QNRT',7,1,'delivery','cash','new',75.00,25.00,100.00,'سارة محمد المنصور','01112345678','القاهرة، مدينة نصر، شارع مصطفى النحاس',NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `patient_addresses`
--

DROP TABLE IF EXISTS `patient_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `patient_addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `label` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `patient_addresses_user_id_foreign` (`user_id`),
  CONSTRAINT `patient_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `patient_addresses`
--

LOCK TABLES `patient_addresses` WRITE;
/*!40000 ALTER TABLE `patient_addresses` DISABLE KEYS */;
INSERT INTO `patient_addresses` VALUES (1,6,'المنزل','المنصورة، حي الجامعة، شارع أحمد ماهر، عمارة 12، الدور الثالث','01012345678',1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,6,'العمل','المنصورة، شارع الجيش، برج النيل، الدور الخامس','01012345678',0,'2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `patient_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `patient_profiles`
--

DROP TABLE IF EXISTS `patient_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `patient_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blood_type` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `allergies` text COLLATE utf8mb4_unicode_ci,
  `chronic_conditions` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `area` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `patient_profiles_user_id_foreign` (`user_id`),
  CONSTRAINT `patient_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `patient_profiles`
--

LOCK TABLES `patient_profiles` WRITE;
/*!40000 ALTER TABLE `patient_profiles` DISABLE KEYS */;
INSERT INTO `patient_profiles` VALUES (1,6,'1992-04-18','male','O+','حساسية من الأموكسيسيلين (Amoxicillin) والبنسلين.','ارتفاع ضغط الدم الخفيف.','المنصورة','حي الجامعة','2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,7,'1998-09-02','female','A+','لا يوجد','لا يوجد','القاهرة','مدينة نصر','2026-12-08 23:20:11','2026-12-08 23:20:11'),(3,8,'1985-01-25','male','B+','حساسية موسمية من الأتربة.','سكري من النوع الثاني.','الإسكندرية','سموحة','2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `patient_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pharmacies`
--

DROP TABLE IF EXISTS `pharmacies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pharmacies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `area` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `is_open` tinyint(1) NOT NULL DEFAULT '1',
  `rating` decimal(2,1) NOT NULL DEFAULT '4.5',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pharmacies_user_id_foreign` (`user_id`),
  CONSTRAINT `pharmacies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pharmacies`
--

LOCK TABLES `pharmacies` WRITE;
/*!40000 ALTER TABLE `pharmacies` DISABLE KEYS */;
INSERT INTO `pharmacies` VALUES (1,4,'صيدلية الشفاء الحديثة','المنصورة','حي الجامعة','شارع الجمهورية، أمام مستشفى المنصورة العام','01234567890',25.00,1,4.8,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,5,'صيدلية الرحمة','القاهرة','مدينة نصر','شارع عباس العقاد، بجوار محطة المترو','01234567891',20.00,1,4.5,'2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `pharmacies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pharmacy_stocks`
--

DROP TABLE IF EXISTS `pharmacy_stocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pharmacy_stocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pharmacy_id` bigint unsigned NOT NULL,
  `medicine_id` bigint unsigned NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `quantity` int unsigned NOT NULL DEFAULT '0',
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pharmacy_stocks_pharmacy_id_medicine_id_unique` (`pharmacy_id`,`medicine_id`),
  KEY `pharmacy_stocks_medicine_id_foreign` (`medicine_id`),
  CONSTRAINT `pharmacy_stocks_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pharmacy_stocks_pharmacy_id_foreign` FOREIGN KEY (`pharmacy_id`) REFERENCES `pharmacies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pharmacy_stocks`
--

LOCK TABLES `pharmacy_stocks` WRITE;
/*!40000 ALTER TABLE `pharmacy_stocks` DISABLE KEYS */;
INSERT INTO `pharmacy_stocks` VALUES (1,1,1,96.50,40,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,1,2,40.50,12,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(3,1,3,57.00,60,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(4,1,4,30.00,0,0,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(5,1,5,77.50,8,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(6,1,6,65.00,90,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(7,1,7,88.00,30,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(8,1,8,47.50,6,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(9,1,9,45.00,55,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(10,1,10,34.00,25,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(11,1,11,24.50,14,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(12,1,12,125.00,100,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(13,2,1,96.50,40,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(14,2,2,40.50,12,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(15,2,3,57.00,60,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(16,2,4,30.00,0,0,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(17,2,5,77.50,8,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(18,2,6,65.00,90,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(19,2,7,88.00,30,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(20,2,8,47.50,6,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(21,2,9,45.00,55,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(22,2,10,34.00,25,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(23,2,11,24.50,14,1,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(24,2,12,125.00,100,1,'2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `pharmacy_stocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription_items`
--

DROP TABLE IF EXISTS `prescription_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `prescription_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `prescription_id` bigint unsigned NOT NULL,
  `medicine_id` bigint unsigned DEFAULT NULL,
  `medicine_name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dose` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instructions` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `prescription_items_prescription_id_foreign` (`prescription_id`),
  KEY `prescription_items_medicine_id_foreign` (`medicine_id`),
  CONSTRAINT `prescription_items_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE SET NULL,
  CONSTRAINT `prescription_items_prescription_id_foreign` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription_items`
--

LOCK TABLES `prescription_items` WRITE;
/*!40000 ALTER TABLE `prescription_items` DISABLE KEYS */;
INSERT INTO `prescription_items` VALUES (1,1,1,'أوجمنتين 1 جم','قرص كل 12 ساعة','7 أيام','بعد الأكل.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,1,4,'كونجستال أقراص','قرص كل 8 ساعات','5 أيام','عند الحاجة.','2026-12-08 23:20:11','2026-12-08 23:20:11'),(3,2,8,'ميتفورمين 850 ملغ','قرص مرتين يومياً','30 يوماً (علاج شهري)','مع الطعام.','2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `prescription_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescriptions`
--

DROP TABLE IF EXISTS `prescriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `prescriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `doctor_id` bigint unsigned NOT NULL,
  `patient_id` bigint unsigned NOT NULL,
  `diagnosis` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sent',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `prescriptions_code_unique` (`code`),
  KEY `prescriptions_doctor_id_foreign` (`doctor_id`),
  KEY `prescriptions_patient_id_foreign` (`patient_id`),
  KEY `prescriptions_status_index` (`status`),
  CONSTRAINT `prescriptions_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prescriptions_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescriptions`
--

LOCK TABLES `prescriptions` WRITE;
/*!40000 ALTER TABLE `prescriptions` DISABLE KEYS */;
INSERT INTO `prescriptions` VALUES (1,'RX-UJD6',2,6,'التهاب حاد في الجيوب الأنفية','راحة تامة وشرب سوائل دافئة.','sent','2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,'RX-RUDI',3,8,'متابعة روتينية / استشارة عامة','مراجعة بعد أسبوعين.','ready','2026-12-08 23:20:11','2026-12-08 23:20:11');
/*!40000 ALTER TABLE `prescriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `license_no` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'patient',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  UNIQUE KEY `users_license_no_unique` (`license_no`),
  KEY `users_role_index` (`role`),
  KEY `users_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'إدارة منصة دوائي','admin@dawaa.local','01000000001','DW-0001','$2y$12$Dj6juIhkQkdFFPjMXAcOsOjVXwqkQcBZHn/2pnWykA1MMvng3TZMS','admin','active',NULL,NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(2,'د. محمد مصطفى','d.mohamed@dawaa.local','01000000002','88402','$2y$12$Dj6juIhkQkdFFPjMXAcOsOjVXwqkQcBZHn/2pnWykA1MMvng3TZMS','doctor','active',NULL,NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(3,'د. نورهان الشريف','d.nourhan@dawaa.local','01000000003','88403','$2y$12$Dj6juIhkQkdFFPjMXAcOsOjVXwqkQcBZHn/2pnWykA1MMvng3TZMS','doctor','active',NULL,NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(4,'صيدلية الشفاء الحديثة','shifa@dawaa.local','01234567890','PH-4491','$2y$12$Dj6juIhkQkdFFPjMXAcOsOjVXwqkQcBZHn/2pnWykA1MMvng3TZMS','pharmacy','active',NULL,NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(5,'صيدلية الرحمة','rahma@dawaa.local','01234567891','PH-4492','$2y$12$Dj6juIhkQkdFFPjMXAcOsOjVXwqkQcBZHn/2pnWykA1MMvng3TZMS','pharmacy','active',NULL,NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(6,'أحمد عبد الله عبد الرحمن','ahmed@dawaa.local','01012345678',NULL,'$2y$12$Dj6juIhkQkdFFPjMXAcOsOjVXwqkQcBZHn/2pnWykA1MMvng3TZMS','patient','active',NULL,NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(7,'سارة محمد المنصور','sara@dawaa.local','01112345678',NULL,'$2y$12$Dj6juIhkQkdFFPjMXAcOsOjVXwqkQcBZHn/2pnWykA1MMvng3TZMS','patient','active',NULL,NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11'),(8,'محمود عبد العزيز إبراهيم','mahmoud@dawaa.local','01512345678',NULL,'$2y$12$Dj6juIhkQkdFFPjMXAcOsOjVXwqkQcBZHn/2pnWykA1MMvng3TZMS','patient','active',NULL,NULL,'2026-12-08 23:20:11','2026-12-08 23:20:11');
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

-- Dump completed on 2026-12-09  3:20:11
