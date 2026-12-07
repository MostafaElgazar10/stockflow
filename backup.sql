-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: my_laravel
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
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
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `color_id` bigint unsigned DEFAULT NULL,
  `size_id` bigint unsigned DEFAULT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_cart_product_variant_unique` (`cart_id`,`product_id`,`color_id`,`size_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  KEY `cart_items_color_id_foreign` (`color_id`),
  KEY `cart_items_size_id_foreign` (`size_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_color_id_foreign` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_size_id_foreign` FOREIGN KEY (`size_id`) REFERENCES `sizes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carts_user_id_unique` (`user_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
INSERT INTO `carts` VALUES (1,1,'2026-11-19 11:35:08','2026-11-19 11:35:08'),(2,2,'2026-11-23 07:22:07','2026-11-23 07:22:07'),(3,12,'2026-12-05 17:26:44','2026-12-05 17:26:44');
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categories_parent_id_foreign` (`parent_id`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (38,'men','good','2026-11-19 10:48:21','2026-11-19 10:48:21',NULL,NULL),(39,'women','great','2026-11-19 10:48:40','2026-11-19 10:48:40',NULL,NULL),(40,'kids','wonderful','2026-11-19 10:49:02','2026-11-23 07:18:14',NULL,NULL),(41,'jeans','good','2026-11-19 10:49:41','2026-11-19 10:49:41',38,NULL),(42,'tshirt','good','2026-11-19 10:50:04','2026-11-19 10:50:04',38,NULL),(43,'jeans','good','2026-11-19 10:50:30','2026-11-19 10:50:30',40,NULL),(44,'jacket','great','2026-11-19 10:51:32','2026-11-19 10:51:32',40,NULL),(45,'treco','great','2026-11-19 10:52:03','2026-11-19 10:52:03',39,NULL),(46,'hoody','goooood','2026-11-19 10:52:33','2026-11-19 10:52:33',39,NULL),(47,'stocks','jkkg','2026-11-19 10:53:24','2026-11-19 10:53:24',40,NULL),(48,'pespol','good','2026-11-19 10:54:07','2026-11-19 10:54:07',38,NULL),(51,'shoes','نتالبيسيؤرلاىة','2026-12-02 09:33:54','2026-12-02 09:33:54',NULL,NULL);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category_images`
--

DROP TABLE IF EXISTS `category_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `category_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_images_category_id_foreign` (`category_id`),
  CONSTRAINT `category_images_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category_images`
--

LOCK TABLES `category_images` WRITE;
/*!40000 ALTER TABLE `category_images` DISABLE KEYS */;
INSERT INTO `category_images` VALUES (16,38,'categories/HQwgXATMbvrVwnqsOKGT2JtyZptP1H3iUHecwo6e.jpg','2026-11-19 10:48:21','2026-11-19 10:48:21'),(17,39,'categories/CqZiAwKwcHNoUgCEfL5ak2ma7XWY6Wyg0SfzkNr9.jpg','2026-11-19 10:48:40','2026-11-19 10:48:40'),(18,40,'categories/AzFA9UV0vRhcoLVf7FhBIlytvrmdbdXudtYz61dc.jpg','2026-11-19 10:49:02','2026-11-19 10:49:02'),(19,41,'categories/Uxp7x16oGzmXijDShyJPE0xNtq7Zv2yW65Kj46dA.jpg','2026-11-19 10:49:41','2026-11-19 10:49:41'),(20,42,'categories/7jiiY7jvD2SwY2MKu1PTdwAMAtDdpM7XAzdzv3v3.jpg','2026-11-19 10:50:04','2026-11-19 10:50:04'),(21,43,'categories/PvDF0RsJaWUxdE5OvmrEeYBiFzjs68nMRUnHDhSu.jpg','2026-11-19 10:50:30','2026-11-19 10:50:30'),(22,44,'categories/nk25wQH2bVGqV0hxSPmN1Lt0ANJdcYRNSZRkrs4x.jpg','2026-11-19 10:51:32','2026-11-19 10:51:32'),(23,45,'categories/i8o2wJP36enDO46RU44482DEWABe6ve9KnQBnpyv.jpg','2026-11-19 10:52:03','2026-11-19 10:52:03'),(24,46,'categories/aiDBrqYLWtYaULDKXT1IfvEwTjWvjf3QO5fKImOM.jpg','2026-11-19 10:52:33','2026-11-19 10:52:33'),(25,47,'categories/WArgRoI1b40IMcLA86DocJb4clhnbnDmoh6Xbpk6.jpg','2026-11-19 10:53:24','2026-11-19 10:53:24'),(26,48,'categories/HzVRcIOST4Q5qMbopbY8Myqxi0puDWOMoBbHW4Kd.jpg','2026-11-19 10:54:07','2026-11-19 10:54:07');
/*!40000 ALTER TABLE `category_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `color_product`
--

DROP TABLE IF EXISTS `color_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `color_product` (
  `product_id` bigint unsigned NOT NULL,
  `color_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`product_id`,`color_id`),
  KEY `color_product_color_id_foreign` (`color_id`),
  CONSTRAINT `color_product_color_id_foreign` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `color_product_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `color_product`
--

LOCK TABLES `color_product` WRITE;
/*!40000 ALTER TABLE `color_product` DISABLE KEYS */;
INSERT INTO `color_product` VALUES (50,1),(77,1),(79,1),(77,2),(78,2),(79,2),(80,2),(80,3),(78,4),(79,4),(80,4),(50,5),(77,5),(79,5);
/*!40000 ALTER TABLE `color_product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `colors`
--

DROP TABLE IF EXISTS `colors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `colors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hex_code` varchar(7) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `colors_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `colors`
--

LOCK TABLES `colors` WRITE;
/*!40000 ALTER TABLE `colors` DISABLE KEYS */;
INSERT INTO `colors` VALUES (1,'Black','#000000','2026-11-26 09:50:54','2026-11-26 09:50:54'),(2,'White','#FFFFFF','2026-11-26 09:50:54','2026-11-26 09:50:54'),(3,'Brown','#D9A477','2026-11-26 09:50:54','2026-11-26 09:50:54'),(4,'Beige','#C8B99F','2026-11-26 09:50:54','2026-11-26 09:50:54'),(5,'Grey','#A5A5A5','2026-11-26 09:50:55','2026-11-26 09:50:55');
/*!40000 ALTER TABLE `colors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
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
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collection_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `conversions_disk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint unsigned NOT NULL,
  `manipulations` json NOT NULL,
  `custom_properties` json NOT NULL,
  `generated_conversions` json NOT NULL,
  `responsive_images` json NOT NULL,
  `order_column` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_uuid_unique` (`uuid`),
  KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `media_order_column_index` (`order_column`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES (1,'App\\Models\\Product',43,'856a7bd7-2edd-4033-b5fd-49d7515cb677','product-images','test-product','test-product.jpg','image/jpeg','public','public',66590,'[]','[]','[]','[]',1,'2026-12-02 07:35:20','2026-12-02 07:35:20'),(3,'App\\Models\\Product',79,'ff661e0e-cc77-4c3c-8798-7f910dbbb610','product-images','service_3','service_3.jpg','image/jpeg','public','public',36270,'[]','[]','[]','[]',1,'2026-12-02 07:59:47','2026-12-02 07:59:47'),(9,'App\\Models\\Category',51,'df59bdf4-a96b-4dcf-a2cd-75f5fe27f580','category-images','bottle','bottle.png','image/png','public','public',2792,'[]','[]','[]','[]',1,'2026-12-02 09:33:54','2026-12-02 09:33:54'),(10,'App\\Models\\Category',51,'de45035d-29f1-4c41-b308-8f02c856febd','category-images','renew','renew.png','image/png','public','public',5657,'[]','[]','[]','[]',2,'2026-12-02 09:34:10','2026-12-02 09:34:10'),(11,'App\\Models\\Category',51,'4c1f0379-361e-4751-b4e5-d03ab98c4334','category-images','service_3','service_3.jpg','image/jpeg','public','public',36270,'[]','[]','[]','[]',3,'2026-12-02 09:34:20','2026-12-02 09:34:20'),(12,'App\\Models\\Category',51,'fa7ce626-b92d-4256-9036-f7c149f9bb09','category-images','service_5','service_5.jpg','image/jpeg','public','public',36505,'[]','[]','[]','[]',4,'2026-12-02 09:48:40','2026-12-02 09:48:40'),(13,'App\\Models\\Category',40,'b718f354-e7fa-4a35-af4e-5b41758a5861','category-images','header-bg','header-bg.jpg','image/jpeg','public','public',168208,'[]','[]','[]','[]',1,'2026-12-02 10:11:37','2026-12-02 10:11:37'),(15,'App\\Models\\Category',40,'cf8e0203-d7be-49a8-a15a-448a78920dbd','category-images','me','me.jpg','image/jpeg','public','public',66590,'[]','[]','[]','[]',2,'2026-12-02 10:12:41','2026-12-02 10:12:41'),(16,'App\\Models\\Product',79,'09b8c29f-0206-42c8-a8fa-57e75b9afe6c','product-images','header-bg','header-bg.jpg','image/jpeg','public','public',168208,'[]','[]','[]','[]',2,'2026-12-02 10:14:22','2026-12-02 10:14:22'),(17,'App\\Models\\Product',80,'19cb19b7-58ef-4650-9048-724fd0f997c3','product-images','about','about.jpg','image/jpeg','public','public',73770,'[]','[]','[]','[]',1,'2026-12-03 13:59:08','2026-12-03 13:59:08'),(21,'App\\Models\\Product',80,'2e674b2b-ae66-4ed7-8aea-924aaefdff3e','product-images','1-3','1-3.jpg','image/jpeg','public','public',35363,'[]','[]','[]','[]',2,'2026-12-03 14:06:28','2026-12-03 14:06:28'),(22,'App\\Models\\Product',67,'4298a863-b043-4364-932d-4c822fe849a6','product-images','blog-2','blog-2.jpg','image/jpeg','public','public',88748,'[]','[]','[]','[]',1,'2026-12-03 14:50:22','2026-12-03 14:50:22'),(23,'App\\Models\\Product',66,'e5dbd3cd-3023-4afc-b83b-3422c893f00c','product-images','1-5','1-5.jpg','image/jpeg','public','public',37115,'[]','[]','[]','[]',1,'2026-12-03 14:51:30','2026-12-03 14:51:30'),(24,'App\\Models\\Category',47,'3b7ba43e-58d1-4c9d-b6c5-76836f931d31','category-images','1(2)','1(2).jpg','image/jpeg','public','public',143927,'[]','[]','[]','[]',1,'2026-12-03 14:59:55','2026-12-03 14:59:55'),(25,'App\\Models\\Product',50,'1bb4fae7-2320-45ea-9085-8af8dd258bff','product-images','1','1.jpg','image/jpeg','public','public',60630,'[]','[]','[]','[]',1,'2026-12-03 15:01:16','2026-12-03 15:01:16'),(26,'App\\Models\\Product',50,'da253662-1592-4efe-b58f-ebeb6b240bc2','product-images','me','me.jpg','image/jpeg','public','public',66590,'[]','[]','[]','[]',2,'2026-12-03 15:02:37','2026-12-03 15:02:37'),(27,'App\\Models\\Product',50,'0fdadfb3-4aa7-457d-893c-f267a4f00405','product-images','4','4.jpg','image/jpeg','public','public',40450,'[]','[]','[]','[]',3,'2026-12-03 15:02:57','2026-12-03 15:02:57');
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_05_092800_create_products_table',2),(5,'2026_11_09_123158_create_categories_table',3),(6,'2026_11_09_132609_add_category_id_to_products_table',4),(7,'2026_11_10_083044_add_parent_id_to_categories_table',5),(8,'2026_11_10_083518_add_parent_id_to_categories_table',6),(9,'2026_11_16_122028_create_password_reset_tokens_table',7),(10,'2026_11_16_140335_add_image_to_products_table',8),(11,'2026_11_16_140414_add_image_to_categories_table',8),(12,'2026_11_16_141636_add_image_to_products_table',9),(13,'2026_11_16_142749_add_image_to_categories_table',10),(14,'2026_11_17_085002_change_images_column_to_json_in_products_table',11),(16,'2026_11_17_085747_change_image_to_images_in_products_table',12),(17,'2026_11_17_183328_create_product_images_table',13),(18,'2026_11_17_191147_create_category_images_table',14),(19,'2026_11_18_140204_add_role_to_users_table',15),(20,'2026_11_19_132748_create_carts_table',16),(21,'2026_11_19_132754_create_cart_items_table',16),(22,'2026_11_23_130826_add_is_active_to_products_table',17),(23,'2026_11_24_112015_create_orders_table',18),(24,'2026_11_24_112207_create_order_items_table',18),(25,'2026_11_25_093603_create_morph_images_table',19),(26,'2026_11_25_115607_create_tags_table',20),(27,'2026_11_25_115926_create_taggables_table',20),(28,'2026_11_26_114413_create_colors_table',21),(29,'2026_11_26_114420_create_sizes_table',21),(30,'2026_11_26_114427_create_product_variants_table',21),(31,'2026_11_26_132622_add_color_id_to_products_table',22),(32,'2026_11_26_134038_create_color_product_table',23),(33,'2026_11_30_092245_create_product_size_table',24),(35,'2026_12_01_083057_add_color_and_size_to_cart_items_table',25),(36,'2026_12_01_090044_update_cart_items_unique_index',26),(37,'2026_12_01_132827_create_media_table',27),(38,'2026_12_05_142853_create_permission_tables',28),(39,'2026_12_05_150800_remove_role_column_from_users_table',29),(40,'2026_12_05_163732_add_payment_status_to_orders_table',30),(41,'2026_12_05_163839_create_payments_table',31),(42,'2026_12_05_180912_add_stock_reservation_fields_to_orders_table',32);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1),(2,'App\\Models\\User',2),(2,'App\\Models\\User',3),(2,'App\\Models\\User',4),(2,'App\\Models\\User',5),(2,'App\\Models\\User',6),(2,'App\\Models\\User',7),(2,'App\\Models\\User',8),(2,'App\\Models\\User',9),(2,'App\\Models\\User',10),(2,'App\\Models\\User',11),(2,'App\\Models\\User',12),(2,'App\\Models\\User',13);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `morph_images`
--

DROP TABLE IF EXISTS `morph_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `morph_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `imageable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `imageable_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `morph_images_imageable_type_imageable_id_index` (`imageable_type`,`imageable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `morph_images`
--

LOCK TABLES `morph_images` WRITE;
/*!40000 ALTER TABLE `morph_images` DISABLE KEYS */;
INSERT INTO `morph_images` VALUES (1,'test/shoes.jpg','App\\Models\\Product',43,'2026-11-25 07:57:38','2026-11-25 07:57:38'),(2,'categories/tshirt.jpg','App\\Models\\Category',42,'2026-11-25 09:26:53','2026-11-25 09:26:53');
/*!40000 ALTER TABLE `morph_images` ENABLE KEYS */;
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
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,63,'jeans rank',NULL,NULL,5,1290.00,6450.00,'2026-11-24 09:36:19','2026-11-24 09:36:19'),(2,2,48,'hoody orange',NULL,NULL,5,1349.00,6745.00,'2026-11-24 09:46:18','2026-11-24 09:46:18'),(3,2,53,'shoes',NULL,NULL,4,1202.00,4808.00,'2026-11-24 09:46:18','2026-11-24 09:46:18'),(4,2,62,'jeans rank',NULL,NULL,3,1290.00,3870.00,'2026-11-24 09:46:18','2026-11-24 09:46:18'),(5,2,66,'ابغيييل',NULL,NULL,1,1203.00,1203.00,'2026-11-24 09:46:18','2026-11-24 09:46:18'),(6,2,67,'souuuuks',NULL,NULL,2,100.00,200.00,'2026-11-24 09:46:18','2026-11-24 09:46:18'),(7,3,63,'jeans rank',NULL,NULL,1,1290.00,1290.00,'2026-11-24 09:51:48','2026-11-24 09:51:48'),(8,3,66,'ابغيييل',NULL,NULL,1,1203.00,1203.00,'2026-11-24 09:51:48','2026-11-24 09:51:48'),(9,4,66,'ابغيييل',NULL,NULL,1,1203.00,1203.00,'2026-11-24 09:52:47','2026-11-24 09:52:47'),(10,5,67,'souuuuks',NULL,NULL,1,100.00,100.00,'2026-11-24 10:01:10','2026-11-24 10:01:10'),(11,6,66,'ابغيييل',NULL,NULL,1,1203.00,1203.00,'2026-11-24 10:04:30','2026-11-24 10:04:30'),(12,7,66,'ابغيييل',NULL,NULL,1,1203.00,1203.00,'2026-11-24 10:07:13','2026-11-24 10:07:13'),(13,8,67,'souuuuks',NULL,NULL,1,100.00,100.00,'2026-11-24 10:09:08','2026-11-24 10:09:08'),(14,9,54,'jeans rank',NULL,NULL,4,1290.00,5160.00,'2026-11-24 10:43:21','2026-11-24 10:43:21'),(15,10,67,'souuuuks',NULL,NULL,1,100.00,100.00,'2026-11-24 10:43:55','2026-11-24 10:43:55'),(16,11,60,'jeans rank',NULL,NULL,1,1290.00,1290.00,'2026-11-24 11:16:42','2026-11-24 11:16:42'),(17,11,61,'jeans rank',NULL,NULL,2,1290.00,2580.00,'2026-11-24 11:16:42','2026-11-24 11:16:42'),(18,11,67,'souuuuks',NULL,NULL,1,100.00,100.00,'2026-11-24 11:16:42','2026-11-24 11:16:42'),(19,12,67,'souuuuks',NULL,NULL,1,100.00,100.00,'2026-11-26 07:34:04','2026-11-26 07:34:04'),(20,13,67,'souuuuks',NULL,NULL,14,100.00,1400.00,'2026-11-26 07:43:03','2026-11-26 07:43:03'),(21,14,52,'jeans rank',NULL,NULL,6,1290.00,7740.00,'2026-11-30 07:39:44','2026-11-30 07:39:44'),(22,14,59,'jeans rank',NULL,NULL,1,1290.00,1290.00,'2026-11-30 07:39:44','2026-11-30 07:39:44'),(23,14,67,'souuuuks',NULL,NULL,6,100.00,600.00,'2026-11-30 07:39:44','2026-11-30 07:39:44'),(24,14,71,'t-shirt',NULL,NULL,1,1320.00,1320.00,'2026-11-30 07:39:44','2026-11-30 07:39:44'),(25,15,80,'jeans',NULL,NULL,2,1230.00,2460.00,'2026-11-30 11:07:12','2026-11-30 11:07:12'),(26,15,NULL,'jeans',NULL,NULL,4,960.00,3840.00,'2026-11-30 11:07:12','2026-11-30 11:07:12'),(27,16,71,'t-shirt',NULL,NULL,8,1320.00,10560.00,'2026-12-01 07:27:06','2026-12-01 07:27:06'),(28,16,78,'ومةنىتلاا',NULL,NULL,2,230.00,460.00,'2026-12-01 07:27:06','2026-12-01 07:27:06'),(29,16,NULL,'ةنمىتلاارا',NULL,NULL,1,3264.00,3264.00,'2026-12-01 07:27:06','2026-12-01 07:27:06'),(30,17,80,'jeans',NULL,NULL,1,1230.00,1230.00,'2026-12-01 07:44:22','2026-12-01 07:44:22'),(31,17,NULL,'ةنمىتلاارا',NULL,NULL,1,3264.00,3264.00,'2026-12-01 07:44:22','2026-12-01 07:44:22'),(32,18,77,'jeans','Black','L',1,3264.00,3264.00,'2026-12-01 09:27:33','2026-12-01 09:27:33'),(33,18,80,'jeans','White',NULL,1,1230.00,1230.00,'2026-12-01 09:27:33','2026-12-01 09:27:33'),(34,18,NULL,'ةنمىتلاارا','Black','M',1,3264.00,3264.00,'2026-12-01 09:27:33','2026-12-01 09:27:33'),(35,19,52,'jeans rank',NULL,NULL,1,1290.00,1290.00,'2026-12-01 09:31:33','2026-12-01 09:31:33'),(36,19,77,'jeans','Black','L',2,3264.00,6528.00,'2026-12-01 09:31:33','2026-12-01 09:31:33'),(37,20,79,'jeans','Black','M',1,4512.00,4512.00,'2026-12-02 10:17:16','2026-12-02 10:17:16'),(38,20,80,'jeans','White',NULL,1,1230.00,1230.00,'2026-12-02 10:17:16','2026-12-02 10:17:16'),(39,21,79,'jeans','Black','M',1,4512.00,4512.00,'2026-12-02 11:38:13','2026-12-02 11:38:13'),(40,21,80,'jeans','White',NULL,5,1230.00,6150.00,'2026-12-02 11:38:13','2026-12-02 11:38:13'),(41,22,50,'stocks white','Black','M',2,230.00,460.00,'2026-12-03 15:06:38','2026-12-03 15:06:38'),(42,22,50,'stocks white','Grey','28',2,230.00,460.00,'2026-12-03 15:06:38','2026-12-03 15:06:38'),(43,22,67,'souuuuks',NULL,NULL,1,32.00,32.00,'2026-12-03 15:06:38','2026-12-03 15:06:38'),(44,22,80,'jeans','White',NULL,1,4512.00,4512.00,'2026-12-03 15:06:38','2026-12-03 15:06:38'),(45,23,79,'jeans','Black','M',1,4512.00,4512.00,'2026-12-03 15:07:04','2026-12-03 15:07:04'),(46,23,80,'jeans','White','M',2,4512.00,9024.00,'2026-12-03 15:07:04','2026-12-03 15:07:04'),(47,24,79,'jeans','Black','M',1,4512.00,4512.00,'2026-12-05 17:36:28','2026-12-05 17:36:28'),(48,24,80,'jeans','White','M',1,4512.00,4512.00,'2026-12-05 17:36:28','2026-12-05 17:36:28'),(49,25,79,'jeans','Black','M',1,4512.00,4512.00,'2026-12-05 17:37:05','2026-12-05 17:37:05'),(50,25,80,'jeans','White','M',1,4512.00,4512.00,'2026-12-05 17:37:05','2026-12-05 17:37:05'),(51,26,79,'jeans','Black','M',1,4512.00,4512.00,'2026-12-05 17:46:29','2026-12-05 17:46:29'),(52,26,80,'jeans','White','M',1,4512.00,4512.00,'2026-12-05 17:46:29','2026-12-05 17:46:29'),(53,27,78,'ومةنىتلاا','White','S',1,230.00,230.00,'2026-12-05 17:50:46','2026-12-05 17:50:46'),(54,27,79,'jeans','Black','M',1,4512.00,4512.00,'2026-12-05 17:50:46','2026-12-05 17:50:46'),(55,28,80,'jeans','White','M',1,4512.00,4512.00,'2026-12-05 18:46:59','2026-12-05 18:46:59'),(56,29,80,'jeans','White','M',1,4512.00,4512.00,'2026-12-05 18:47:51','2026-12-05 18:47:51'),(57,30,80,'jeans','White','M',1,4512.00,4512.00,'2026-12-05 20:41:07','2026-12-05 20:41:07'),(58,31,80,'jeans','White','M',1,4512.00,4512.00,'2026-12-05 21:17:21','2026-12-05 21:17:21'),(59,32,79,'jeans','Black','M',1,4512.00,4512.00,'2026-12-05 21:23:02','2026-12-05 21:23:02'),(60,33,79,'jeans','Black','M',1,4512.00,4512.00,'2026-12-05 21:25:42','2026-12-05 21:25:42'),(61,34,79,'jeans','Black','M',1,4512.00,4512.00,'2026-12-06 06:29:43','2026-12-06 06:29:43');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `stock_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not_reserved',
  `payment_expires_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,2,'mohamed','01020832138','gomhoria street',6450.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 09:36:19','2026-11-24 09:36:19'),(2,1,'Mostafa','01020832138','gomhoria street',16826.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 09:46:18','2026-11-24 09:46:18'),(3,2,'mohamed','01020832138','gomhoria street',2493.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 09:51:48','2026-11-24 09:51:48'),(4,2,'mohamed','01020832138','gomhoria street',1203.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 09:52:47','2026-11-24 09:52:47'),(5,1,'Mostafa','01020832138','gomhoria street',100.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 10:01:10','2026-11-24 10:01:10'),(6,2,'mohamed','01020832138','gomhoria street',1203.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 10:04:30','2026-11-24 10:04:30'),(7,2,'mohamed','01020832138','gomhoria street',1203.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 10:07:13','2026-11-24 10:07:13'),(8,1,'Mostafa','01020832138','gomhoria street',100.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 10:09:08','2026-11-24 10:09:08'),(9,2,'mohamed','01020832138','gomhoria street',5160.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 10:43:21','2026-11-24 10:43:21'),(10,2,'mohamed','01020832138','gomhoria street',100.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 10:43:55','2026-11-24 10:43:55'),(11,2,'mohamed','01020832138','gomhoria street',3970.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-24 11:16:42','2026-11-24 11:16:42'),(12,1,'Mostafa','01020832138','gomhoria street',100.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-26 07:34:04','2026-11-26 07:34:04'),(13,1,'Mostafa','01020832138','gomhoria street',1400.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-26 07:43:03','2026-11-26 07:43:03'),(14,1,'Mostafa','01020832138','gomhoria street',10950.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-30 07:39:44','2026-11-30 07:39:44'),(15,1,'Mostafa','01020832138','gomhoria street',6300.00,'cod','unpaid','not_reserved',NULL,'pending','2026-11-30 11:07:12','2026-11-30 11:07:12'),(16,2,'mohamed','01020832138','gomhoria street',14284.00,'cod','unpaid','not_reserved',NULL,'pending','2026-12-01 07:27:06','2026-12-01 07:27:06'),(17,2,'mohamed','01020832138','gomhoria street',4494.00,'cod','unpaid','not_reserved',NULL,'pending','2026-12-01 07:44:22','2026-12-01 07:44:22'),(18,2,'mohamed','01020832138','gomhoria street',7758.00,'cod','unpaid','not_reserved',NULL,'pending','2026-12-01 09:27:33','2026-12-01 09:27:33'),(19,2,'mohamed','01020832138','gomhoria street',7818.00,'cod','unpaid','not_reserved',NULL,'pending','2026-12-01 09:31:33','2026-12-01 09:31:33'),(20,1,'Mostafa','01020832138','gomhoria street',5742.00,'cod','unpaid','not_reserved',NULL,'pending','2026-12-02 10:17:16','2026-12-02 10:17:16'),(21,1,'Mostafa','01020832138','gomhoria street',10662.00,'cod','unpaid','not_reserved',NULL,'pending','2026-12-02 11:38:13','2026-12-02 11:38:13'),(22,1,'Mostafa','01020832138','gomhoria street',5464.00,'cod','unpaid','not_reserved',NULL,'pending','2026-12-03 15:06:38','2026-12-03 15:06:38'),(23,1,'Mostafa','01020832138','gomhoria street',13536.00,'cod','unpaid','not_reserved',NULL,'pending','2026-12-03 15:07:04','2026-12-03 15:07:04'),(24,12,'mohamed','01020832138','gomhoria street',9024.00,'cod','unpaid','committed',NULL,'pending','2026-12-05 17:36:28','2026-12-05 17:36:28'),(25,12,'mohamed','01020832138','gomhoria street',9024.00,'card','failed','released','2026-12-05 17:52:05','pending','2026-12-05 17:37:05','2026-12-05 18:39:55'),(26,12,'mohamed','01020832138','gomhoria street',9024.00,'card','failed','released','2026-12-05 18:01:29','pending','2026-12-05 17:46:29','2026-12-05 18:39:55'),(27,12,'mohamed','01020832138','gomhoria street',4742.00,'card','failed','released','2026-12-05 18:05:46','pending','2026-12-05 17:50:46','2026-12-05 18:39:55'),(28,1,'Mostafa','01020832138','gomhoria street',4512.00,'card','failed','not_reserved','2026-12-05 19:01:59','pending','2026-12-05 18:46:59','2026-12-05 18:47:00'),(29,1,'Mostafa','01020832138','gomhoria street',4512.00,'wallet','failed','not_reserved','2026-12-05 19:02:51','pending','2026-12-05 18:47:51','2026-12-05 18:47:52'),(30,1,'Mostafa','01020832138','gomhoria street',4512.00,'cod','unpaid','committed',NULL,'pending','2026-12-05 20:41:07','2026-12-05 20:41:07'),(31,1,'Mostafa','01020832138','gomhoria street',4512.00,'card','unpaid','reserved','2026-12-05 21:32:20','pending','2026-12-05 21:17:20','2026-12-05 21:17:20'),(32,1,'Mostafa','01020832138','gomhoria street',4512.00,'card','unpaid','reserved','2026-12-05 21:38:02','pending','2026-12-05 21:23:02','2026-12-05 21:23:02'),(33,1,'Mostafa','01020832138','gomhoria street',4512.00,'card','unpaid','reserved','2026-12-05 21:40:42','pending','2026-12-05 21:25:42','2026-12-05 21:25:42'),(34,2,'mohamed','01020832138','gomhoria street',4512.00,'card','unpaid','reserved','2026-12-06 06:44:43','pending','2026-12-06 06:29:43','2026-12-06 06:29:43');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
INSERT INTO `password_reset_tokens` VALUES ('mostafa123@gmail.com','$2y$12$crr8oMq1qYKBkf3PaB4Z4.WP81Ku2ocgBXy6AQN9mky94OcAexOPy','2026-11-18 07:18:23'),('mostafa23@gmail.com','$2y$12$RrXjINClteZhsR8imMRqYu6fsO757M9NInRD3jmFXp.hR7fZ0f3la','2026-11-18 07:14:26');
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paymob',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EGP',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `provider_order_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider_transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `integration_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `failed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_order_id_foreign` (`order_id`),
  KEY `payments_status_index` (`status`),
  KEY `payments_provider_order_id_index` (`provider_order_id`),
  KEY `payments_provider_transaction_id_index` (`provider_transaction_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,25,'paymob','card',9024.00,'EGP','failed',NULL,NULL,'6091961',NULL,'2026-12-05 18:39:40','2026-12-05 17:37:06','2026-12-05 18:39:40'),(2,26,'paymob','card',9024.00,'EGP','failed',NULL,NULL,'6091961',NULL,'2026-12-05 18:39:40','2026-12-05 17:46:29','2026-12-05 18:39:40'),(3,27,'paymob','card',4742.00,'EGP','failed',NULL,NULL,'6091961',NULL,'2026-12-05 18:39:40','2026-12-05 17:50:46','2026-12-05 18:39:40'),(4,28,'paymob','card',4512.00,'EGP','failed',NULL,NULL,'6091961',NULL,'2026-12-05 18:47:00','2026-12-05 18:46:59','2026-12-05 18:47:00'),(5,29,'paymob','wallet',4512.00,'EGP','failed',NULL,NULL,'6092035',NULL,'2026-12-05 18:47:51','2026-12-05 18:47:51','2026-12-05 18:47:51'),(6,31,'paymob','card',4512.00,'EGP','pending',NULL,NULL,'6091961',NULL,NULL,'2026-12-05 21:17:21','2026-12-05 21:17:21'),(7,32,'paymob','card',4512.00,'EGP','pending',NULL,NULL,'6091961',NULL,NULL,'2026-12-05 21:23:02','2026-12-05 21:23:02'),(8,33,'paymob','card',4512.00,'EGP','pending',NULL,NULL,'6091961',NULL,NULL,'2026-12-05 21:25:42','2026-12-05 21:25:42'),(9,34,'paymob','card',4512.00,'EGP','pending',NULL,NULL,'6091961',NULL,NULL,'2026-12-06 06:29:43','2026-12-06 06:29:43');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (15,43,'products/l6utA53PtpP952oD6SpBvdlgBPFhxTgR3D7qLek5.jpg','2026-11-19 10:55:36','2026-11-19 10:55:36'),(16,44,'products/5EwHHlEsgo6E4kSNmqrKwhoJxUElAPTC0DaUiKq4.jpg','2026-11-19 10:56:23','2026-11-19 10:56:23'),(17,45,'products/Nt8njcob9MbOmexsWaO6IDoMulTGV2j6AsRGWK66.jpg','2026-11-19 10:57:07','2026-11-19 10:57:07'),(18,46,'products/kxq1nSb2NhXKNFoxv7tloZiWLnWi4OhASMyFqfwC.jpg','2026-11-19 10:57:53','2026-11-19 10:57:53'),(19,47,'products/FA2GsfBKvhrZykBWZy2icaxaTHXF31xMpMhpy4nD.jpg','2026-11-19 10:58:37','2026-11-19 10:58:37'),(20,48,'products/xKB2r9VoFlmVPzjAqTdeD518jyzlFcOARHJwCsVC.jpg','2026-11-19 10:59:23','2026-11-19 10:59:23'),(21,49,'products/x3iBRlHUEfylHZyAhy0JV9Z3XLcwiBAVMNwyM5vg.jpg','2026-11-19 11:02:27','2026-11-19 11:02:27'),(22,50,'products/kVYXYwy9d4PQtSZZsxgbRxfKHgfPBJSecTwVZt6t.jpg','2026-11-19 11:04:04','2026-11-19 11:04:04'),(23,51,'products/mdNltLwy2IcfgzizWwgTvJ6pdfJuhuuMxPU79Hlb.jpg','2026-11-19 11:45:18','2026-11-19 11:45:18'),(24,51,'products/wGwoA1BWGTKzGSRAq1OXNPTDvg5zDsfuIykkW23Q.jpg','2026-11-22 09:24:13','2026-11-22 09:24:13'),(25,52,'products/Wy7oaiI5xR8sd04uJpUr4lNyqbedU5L1MBjiYvVu.jpg','2026-11-22 09:31:55','2026-11-22 09:31:55'),(26,54,'products/xStAZDi0bWDu1v5L4TeU46cV4MTPdb8c3UKPSbrA.jpg','2026-11-22 10:08:28','2026-11-22 10:08:28'),(27,53,'products/ayBKowuLZXZQYVwjtCKYYK1dnuMWVydQkTFTbs2Q.jpg','2026-11-22 10:08:40','2026-11-22 10:08:40'),(34,61,'products/TEYT5ZFMTGleSV5MkOT3yrjdtpVnWJCZokVG2gQQ.jpg','2026-11-23 10:19:02','2026-11-23 10:19:02'),(35,60,'products/1YChhzDf8j4zrNIE9UalsY3APKWgTL54wpnwatVS.jpg','2026-11-23 10:19:18','2026-11-23 10:19:18'),(36,59,'products/HjU6E6HPte8ZyY2CaYXzdqW3wwfFjLvQbE4x1wvm.jpg','2026-11-23 10:20:50','2026-11-23 10:20:50'),(37,62,'products/6bHXWbR27937wARrLNhZHU9zPrrzCtWtKEwOUxzL.jpg','2026-11-23 10:21:03','2026-11-23 10:21:03'),(38,66,'products/5LbDiaRW3SWA7oWQ3cfG5MgcdEjvZ3K0KS22RprC.jpg','2026-11-23 11:36:16','2026-11-23 11:36:16'),(40,67,'products/AjIVxQ3Qvl1NKNfWWAs3Z7fW9BH1EkdCmKHmF4wa.jpg','2026-11-24 07:01:13','2026-11-24 07:01:13'),(44,67,'products/RRTAIVrXggp8EVz7RJ4h0sRUD2q439DBkF0X4wNU.jpg','2026-11-24 09:45:36','2026-11-24 09:45:36'),(46,63,'products/67dcecb6-725b-4e1a-883b-bc04a7e9ed48.jpg','2026-11-25 10:47:30','2026-11-25 10:47:30'),(48,78,'products/2941a713-5d91-4f33-9b30-2746489d6284.jpg','2026-11-26 10:34:18','2026-11-26 10:34:18'),(49,79,'products/50930860-6cd7-432e-8ef9-169e8a4c5f04.jpg','2026-11-26 12:05:45','2026-11-26 12:05:45'),(50,80,'products/d70dedd6-5a1d-4a58-92bf-6e95f2abcf8c.png','2026-11-29 10:32:24','2026-11-29 10:32:24'),(51,80,'products/1a8053c0-7d44-43cc-a8ba-0f01bf17dfc8.png','2026-11-29 10:35:35','2026-11-29 10:35:35'),(53,77,'products/aa09a7c1-23f5-4b68-83da-fa9f80cf0c0b.webp','2026-11-30 11:29:31','2026-11-30 11:29:31');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_size`
--

DROP TABLE IF EXISTS `product_size`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_size` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `size_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_size_product_id_size_id_unique` (`product_id`,`size_id`),
  KEY `product_size_size_id_foreign` (`size_id`),
  CONSTRAINT `product_size_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_size_size_id_foreign` FOREIGN KEY (`size_id`) REFERENCES `sizes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_size`
--

LOCK TABLES `product_size` WRITE;
/*!40000 ALTER TABLE `product_size` DISABLE KEYS */;
INSERT INTO `product_size` VALUES (33,50,2),(32,50,3),(30,50,6),(31,50,7),(29,66,2),(28,66,3),(26,66,7),(27,66,9),(24,67,2),(25,67,4),(6,77,3),(10,77,4),(3,78,1),(4,78,2),(13,79,2),(12,79,3),(14,79,4),(15,79,5),(22,80,2),(21,80,3),(23,80,4);
/*!40000 ALTER TABLE `product_size` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `color_id` bigint unsigned NOT NULL,
  `size_id` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_variants_product_id_color_id_size_id_unique` (`product_id`,`color_id`,`size_id`),
  KEY `product_variants_color_id_foreign` (`color_id`),
  KEY `product_variants_size_id_foreign` (`size_id`),
  CONSTRAINT `product_variants_color_id_foreign` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_variants_size_id_foreign` FOREIGN KEY (`size_id`) REFERENCES `sizes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,43,1,1,10,'2026-11-26 09:55:22','2026-11-26 09:55:22'),(2,77,4,3,10,'2026-11-26 10:29:13','2026-11-26 10:29:13'),(3,77,4,5,15,'2026-11-26 10:29:13','2026-11-26 10:29:13'),(4,77,1,3,10,'2026-11-26 10:29:13','2026-11-26 10:29:13'),(5,77,1,2,8,'2026-11-26 10:29:13','2026-11-26 10:29:13'),(6,77,5,2,8,'2026-11-26 10:29:13','2026-11-26 10:29:13'),(7,77,2,2,15,'2026-11-26 10:29:13','2026-11-26 10:29:13'),(8,78,4,3,12,'2026-11-26 10:34:18','2026-11-26 10:34:18'),(9,78,4,2,12,'2026-11-26 10:34:18','2026-11-26 10:34:18'),(10,78,4,1,15,'2026-11-26 10:34:18','2026-11-26 10:34:18'),(11,78,4,4,15,'2026-11-26 10:34:18','2026-11-26 10:34:18'),(12,78,4,5,12,'2026-11-26 10:34:18','2026-11-26 10:34:18');
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `images` json DEFAULT NULL,
  `color_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_color_id_foreign` (`color_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_color_id_foreign` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (43,'tshirt black','alksjlk',1200.00,6,1,'2026-11-19 10:55:36','2026-11-19 10:55:36',42,NULL,NULL),(44,'tshirt orange',NULL,1050.00,7,1,'2026-11-19 10:56:23','2026-11-19 10:56:23',42,NULL,NULL),(45,'jeans blue','good',670.00,7,1,'2026-11-19 10:57:07','2026-11-19 10:57:07',43,NULL,NULL),(46,'jacket black','jhhh',1340.00,7,1,'2026-11-19 10:57:53','2026-11-19 10:57:53',44,NULL,NULL),(47,'treco red','good',1249.00,3,1,'2026-11-19 10:58:37','2026-11-19 10:58:37',45,NULL,NULL),(48,'hoody orange','good',1349.00,4,1,'2026-11-19 10:59:23','2026-11-24 09:46:18',46,NULL,NULL),(49,'pespol red','great',1449.00,7,1,'2026-11-19 11:02:27','2026-11-19 11:02:27',48,NULL,NULL),(50,'stocks white','great',230.00,96,1,'2026-11-19 11:04:04','2026-12-03 15:06:38',47,NULL,NULL),(51,'jeans green','god',475.00,9,1,'2026-11-19 11:45:18','2026-11-22 09:24:12',43,NULL,NULL),(52,'jeans rank','123',1290.00,0,1,'2026-11-22 09:31:44','2026-12-01 09:31:33',41,NULL,NULL),(53,'shoes','.,nlk',1202.00,0,1,'2026-11-22 09:35:58','2026-11-24 09:46:18',44,NULL,NULL),(54,'jeans rank','rytyjgyu',1290.00,3,1,'2026-11-22 10:08:28','2026-11-24 10:43:21',41,NULL,NULL),(59,'jeans rank','2e21e21e',1290.00,6,1,'2026-11-22 11:13:32','2026-11-30 07:39:44',42,NULL,NULL),(60,'jeans rank','adqad',1290.00,6,1,'2026-11-22 11:40:57','2026-11-24 11:16:42',44,NULL,NULL),(61,'jeans rank','adqad',1290.00,5,1,'2026-11-22 11:43:59','2026-11-24 11:16:42',44,NULL,NULL),(62,'jeans rank','adqad',1290.00,4,1,'2026-11-22 11:44:07','2026-11-24 09:46:18',44,NULL,NULL),(63,'well','يضصي',430.00,15,1,'2026-11-22 11:44:27','2026-11-25 10:47:30',38,NULL,NULL),(66,'soihiu','مكتاعلغبف',32.00,7,1,'2026-11-23 11:36:16','2026-12-03 14:51:30',40,NULL,NULL),(67,'souuuuks','update',32.00,93,1,'2026-11-23 11:37:00','2026-12-03 15:06:38',38,NULL,NULL),(71,'t-shirt','ojihgfjhgdf',1320.00,7,1,'2026-11-25 10:33:19','2026-12-01 07:27:06',42,NULL,NULL),(77,'jeans','good',3264.00,63,1,'2026-11-26 10:29:13','2026-12-01 09:31:33',41,NULL,NULL),(78,'ومةنىتلاا','زطمكنمتا',230.00,64,1,'2026-11-26 10:34:18','2026-12-05 18:39:55',42,NULL,NULL),(79,'jeans','ةىنتلابفي',4512.00,8,1,'2026-11-26 12:05:45','2026-12-06 06:29:43',42,NULL,NULL),(80,'jeans','جيد',4512.00,0,1,'2026-11-29 10:32:22','2026-12-05 21:17:21',41,NULL,NULL);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'admin','web','2026-12-05 12:40:27','2026-12-05 12:40:27'),(2,'customer','web','2026-12-05 12:40:29','2026-12-05 12:40:29');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
INSERT INTO `sessions` VALUES ('iTZ7FjQ8IJhslBEzyV5fHL2T4hpgYHN4ifdc4pTU',2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0','eyJfdG9rZW4iOiJsTklSSDlsa0QyTVpSdzg2VjR1andxaDlUdHRVcEY4OU55QmdBZWlvIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MiwicGFzc3dvcmRfaGFzaF93ZWIiOiI4YmNlYmI3NmEzZDRmMTJkNDUyYzRiMTQ4M2M3ZmQ4Mjc1Mzk4MDI2YWNiZGQ1MDNmM2JjMDYzNGJjZmJjM2ViIn0=',1794917609);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sizes`
--

DROP TABLE IF EXISTS `sizes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sizes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sizes_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sizes`
--

LOCK TABLES `sizes` WRITE;
/*!40000 ALTER TABLE `sizes` DISABLE KEYS */;
INSERT INTO `sizes` VALUES (1,'S','2026-11-26 09:51:36','2026-11-26 09:51:36'),(2,'M','2026-11-26 09:51:36','2026-11-26 09:51:36'),(3,'L','2026-11-26 09:51:36','2026-11-26 09:51:36'),(4,'XL','2026-11-26 09:51:36','2026-11-26 09:51:36'),(5,'XXL','2026-11-26 09:51:36','2026-11-26 09:51:36'),(6,'28','2026-11-30 07:27:11','2026-11-30 07:27:11'),(7,'30','2026-11-30 07:27:11','2026-11-30 07:27:11'),(8,'32','2026-11-30 07:27:11','2026-11-30 07:27:11'),(9,'34','2026-11-30 07:27:11','2026-11-30 07:27:11'),(10,'36','2026-11-30 07:27:11','2026-11-30 07:27:11'),(11,'38','2026-11-30 07:27:11','2026-11-30 07:27:11');
/*!40000 ALTER TABLE `sizes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `taggables`
--

DROP TABLE IF EXISTS `taggables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `taggables` (
  `tag_id` bigint unsigned NOT NULL,
  `taggable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `taggable_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `taggables_tag_id_foreign` (`tag_id`),
  KEY `taggables_taggable_type_taggable_id_index` (`taggable_type`,`taggable_id`),
  CONSTRAINT `taggables_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `taggables`
--

LOCK TABLES `taggables` WRITE;
/*!40000 ALTER TABLE `taggables` DISABLE KEYS */;
INSERT INTO `taggables` VALUES (1,'App\\Models\\Product',43,NULL,NULL),(2,'App\\Models\\Product',43,NULL,NULL),(1,'App\\Models\\Category',42,NULL,NULL);
/*!40000 ALTER TABLE `taggables` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
INSERT INTO `tags` VALUES (1,'Summer','2026-11-25 10:08:24','2026-11-25 10:08:24'),(2,'Fashion','2026-11-25 10:09:33','2026-11-25 10:09:33');
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Mostafa','mostafa123@gmail.com',NULL,'$2y$12$7fjYEn7sQZ1RY3.p//QMkOTDHds6t8bFRa6FkxNjgaoTyZia8HU4i',NULL,'2026-11-16 09:39:55','2026-11-18 12:05:14'),(2,'mohamed','mohamed123@gmail.com',NULL,'$2y$12$.1xC8Yl44SIOEDO61gGWlOO4qM9vmTRENBBsKxRWF.cdIzVvYr7ka',NULL,'2026-11-16 10:03:28','2026-11-16 10:03:28'),(3,'Mostafa','mostafa23@gmail.com',NULL,'$2y$12$nxTaFOMMnoaeQuCWg.o3U.jB9hLAOGDNkJjxeAlLq2liP/3DDRGxK','yShpFCupKiBnBwfStC7geF3I8WXiOwm83rNO7OVC9RmnUWUoNtx517oRuWFX','2026-11-17 19:43:54','2026-11-18 06:45:21'),(4,'mostafa','mostafa423@gmail.com',NULL,'$2y$12$vd7XoKkMqX.EdmmYd5I6ye52iaHJT/0Qj09.0gpJWTwI9N53OzxKO',NULL,'2026-11-18 06:08:48','2026-11-18 06:08:48'),(5,'mostafa','mostafa003@gmail.com',NULL,'$2y$12$UNcsevr2C6rJZoprt2Qt8eQ4fM.M/qNeDzXkJY3szqxaaeCrSn/WW',NULL,'2026-11-18 07:35:30','2026-11-18 07:35:30'),(6,'mostafa','mostafa023@gmail.com',NULL,'$2y$12$fh7tS.Kd37k4ux5N3V7ICuUkWQIrDlwKCn5AYSVDnqKM1Zb.VIJbq',NULL,'2026-11-18 07:37:15','2026-11-18 07:37:15'),(7,'mostafa','mostafa923@gmail.com','2026-11-18 07:51:04','$2y$12$nhSgQ5QlFTp0ltUKikFsseYwyYmYNoxn01sqYimo78VTZHfstmJXS',NULL,'2026-11-18 07:49:28','2026-11-18 07:51:04'),(8,'mostafa','mostafa193@gmail.com',NULL,'$2y$12$d1Qc9ibIKWKAceSjxt29DueAz1f6kbLHGVePFFPIkBH00gOVbBOm6',NULL,'2026-11-18 08:01:40','2026-11-18 08:01:40'),(9,'mostafa','mostafa523@gmail.com',NULL,'$2y$12$Iqpl6DkWx0EdpQchVuliVu2XiSzz5A3pGsAs2Vz.sNyffQ7cuyUvu',NULL,'2026-11-18 09:42:03','2026-11-18 09:42:03'),(10,'mostafa','mostafa723@gmail.com',NULL,'$2y$12$jRfEizrSckFErfOFUOxHi.qdk/KrgQ/0eRI9DRCQOspKdYNEZFIl2',NULL,'2026-11-18 09:42:10','2026-11-18 09:42:10'),(11,'mostafa','mohamed1212@gmail.com',NULL,'$2y$12$Zvx6BDvp5VliWACndUDCgOFlPZUyumuyLiKQBUTlVkFu4Dc3C.nwS',NULL,'2026-11-18 09:45:15','2026-11-18 09:45:15'),(12,'mohamed','mohamed66@gmail.com',NULL,'$2y$12$4MiSUVEUPx1wyBMCPdjLfuQAyl7t8gr6QpsX//3v.7d9DLSO5sjuq',NULL,'2026-12-05 12:52:13','2026-12-05 12:52:13'),(13,'mostafa','mostafa666@gmail.com',NULL,'$2y$12$259M4s3xFXbnMWUshbIx8OMlbaFQ2HjkaMMTINqRcZ6wNbcOotDMW',NULL,'2026-12-05 13:22:15','2026-12-05 13:22:15');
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

-- Dump completed on 2026-12-06 11:01:55
