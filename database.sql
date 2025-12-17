-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: travel_booking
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
-- Current Database: `travel_booking`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `travel_booking` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `travel_booking`;

--
-- Table structure for table `activities`
--

DROP TABLE IF EXISTS `activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `location` varchar(100) NOT NULL,
  `category` enum('sightseeing','adventure','cultural','food','relaxation','sports') NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration_hours` decimal(4,1) DEFAULT 2.0,
  `image` varchar(255) DEFAULT 'default_activity.jpg',
  `rating` decimal(2,1) DEFAULT 0.0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activities`
--

LOCK TABLES `activities` WRITE;
/*!40000 ALTER TABLE `activities` DISABLE KEYS */;
INSERT INTO `activities` VALUES (1,'Eiffel Tower Skip-the-Line Tour','Paris, France','sightseeing','Skip the long lines and enjoy a guided tour of the iconic Eiffel Tower. Learn about its history while enjoying breathtaking views of Paris from the top. Includes access to the 2nd floor and summit.',85.00,2.5,'eiffel.jpg',0.0,'2025-12-10 12:04:21'),(2,'Louvre Museum Guided Tour','Paris, France','cultural','Discover the world\'s largest art museum with an expert guide. See the Mona Lisa, Venus de Milo, and other masterpieces while learning about art history.',65.00,3.0,'louvre.jpg',0.0,'2025-12-10 12:04:21'),(3,'Paris Food & Wine Walking Tour','Paris, France','food','Taste your way through Paris! Visit local bakeries, cheese shops, and wine bars in the Marais district. Includes 8 tastings and wine pairings.',95.00,4.0,'paris-food.jpg',0.0,'2025-12-10 12:04:21'),(4,'Tokyo Street Food Night Tour','Tokyo, Japan','food','Explore Tokyo\'s vibrant night food scene in Shinjuku and Shibuya. Try ramen, yakitori, takoyaki, and more at local spots known only to locals.',110.00,3.5,'tokyo-food.jpg',0.0,'2025-12-10 12:04:21'),(5,'Mount Fuji Day Trip','Tokyo, Japan','sightseeing','Full-day excursion to Mount Fuji including the 5th Station, Oshino Hakkai village, and a traditional lunch. Stunning views guaranteed!',150.00,10.0,'fuji.jpg',0.0,'2025-12-10 12:04:21'),(6,'Traditional Tea Ceremony Experience','Tokyo, Japan','cultural','Learn the ancient art of Japanese tea ceremony in a traditional tatami room. Includes matcha preparation and Japanese sweets.',55.00,1.5,'tea.jpg',0.0,'2025-12-10 12:04:21'),(7,'Bali Rice Terraces & Temples Tour','Bali, Indonesia','sightseeing','Visit the stunning Tegallalang rice terraces and ancient Tirta Empul temple. Includes lunch with panoramic views and hotel transfers.',75.00,8.0,'bali-rice.jpg',0.0,'2025-12-10 12:04:21'),(8,'Bali Spa & Wellness Day','Bali, Indonesia','relaxation','Ultimate relaxation package including Balinese massage, flower bath, body scrub, and facial. Set in a tranquil jungle spa setting.',120.00,4.0,'bali-spa.jpg',0.0,'2025-12-10 12:04:21'),(9,'Bali White Water Rafting Adventure','Bali, Indonesia','adventure','Thrilling rafting experience on the Ayung River through pristine jungle scenery. Suitable for beginners, includes safety gear and lunch.',65.00,5.0,'bali-rafting.jpg',0.0,'2025-12-10 12:04:21'),(10,'Balinese Cooking Class','Bali, Indonesia','food','Learn to cook authentic Balinese dishes! Start with a market visit, then prepare 5 traditional dishes. Take home recipe cards.',45.00,4.0,'bali-cooking.jpg',0.0,'2025-12-10 12:04:21'),(11,'Sagrada Familia Fast Track Tour','Barcelona, Spain','sightseeing','Skip the lines at Gaud├¡\'s masterpiece. Expert guide explains the symbolism and architecture of this UNESCO World Heritage site.',70.00,2.0,'sagrada.jpg',0.0,'2025-12-10 12:04:21'),(12,'Barcelona Tapas & Wine Evening','Barcelona, Spain','food','Discover Barcelona\'s tapas culture in the Gothic Quarter. Visit 4 authentic tapas bars with local wines and cava.',85.00,3.5,'barcelona-tapas.jpg',0.0,'2025-12-10 12:04:21'),(13,'Flamenco Show & Dinner','Barcelona, Spain','cultural','Experience passionate flamenco in an intimate tablao setting. Includes 3-course Catalan dinner and drinks.',95.00,2.5,'flamenco.jpg',0.0,'2025-12-10 12:04:21'),(14,'NYC Helicopter Tour','New York, USA','adventure','See Manhattan from above! Fly over the Statue of Liberty, Central Park, Empire State Building, and Brooklyn Bridge.',250.00,0.5,'nyc-heli.jpg',0.0,'2025-12-10 12:04:21'),(15,'Broadway Show & Backstage Tour','New York, USA','cultural','Premium seats to a hit Broadway show plus exclusive backstage access. Meet cast members and see behind the scenes.',180.00,4.0,'broadway.jpg',0.0,'2025-12-10 12:04:21'),(16,'Central Park Bike Tour','New York, USA','sports','Explore Central Park by bike with a local guide. Visit Bethesda Fountain, Strawberry Fields, and the Reservoir.',45.00,2.0,'central-park.jpg',0.0,'2025-12-10 12:04:21'),(17,'Sunset Dolphin Cruise','Maldives','adventure','Sail into the sunset while spotting playful dolphins. Includes champagne, canap├®s, and snorkeling equipment.',95.00,2.5,'dolphin.jpg',0.0,'2025-12-10 12:04:21'),(18,'Private Island Snorkeling','Maldives','adventure','Exclusive snorkeling trip to a pristine private sandbank. See tropical fish, sea turtles, and coral reefs.',150.00,4.0,'snorkel.jpg',0.0,'2025-12-10 12:04:21'),(19,'Maldivian Spa Retreat','Maldives','relaxation','Overwater spa experience with traditional Maldivian treatments. Includes massage, body wrap, and facial.',200.00,3.0,'maldives-spa.jpg',0.0,'2025-12-10 12:04:21');
/*!40000 ALTER TABLE `activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_reviews`
--

DROP TABLE IF EXISTS `activity_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `activity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `activity_id` (`activity_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `activity_reviews_ibfk_1` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `activity_reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_reviews`
--

LOCK TABLES `activity_reviews` WRITE;
/*!40000 ALTER TABLE `activity_reviews` DISABLE KEYS */;
INSERT INTO `activity_reviews` VALUES (1,1,2,5,'Amazing experience! The skip-the-line access saved us hours and our guide was incredibly knowledgeable.','2025-12-10 12:04:21'),(2,1,2,4,'Great tour, views were spectacular. A bit crowded at the top but worth it.','2025-12-10 12:04:21'),(3,3,2,5,'Best food tour ever! The cheese and wine pairings were perfect.','2025-12-10 12:04:21'),(4,4,2,5,'Incredible night out in Tokyo. Our guide knew all the hidden gems.','2025-12-10 12:04:21'),(5,7,2,5,'The rice terraces were breathtaking. Highly recommend!','2025-12-10 12:04:21');
/*!40000 ALTER TABLE `activity_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin_logs`
--

DROP TABLE IF EXISTS `admin_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `admin_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_logs`
--

LOCK TABLES `admin_logs` WRITE;
/*!40000 ALTER TABLE `admin_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `admin_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `booking_type` enum('hotel','flight','activity','package') NOT NULL,
  `item_id` int(11) NOT NULL,
  `check_in` date DEFAULT NULL,
  `check_out` date DEFAULT NULL,
  `travel_date` date DEFAULT NULL,
  `guests` int(11) DEFAULT 1,
  `passengers` int(11) DEFAULT 1,
  `seat_preference` enum('window','aisle','middle','no_preference') DEFAULT 'no_preference',
  `total_price` decimal(10,2) NOT NULL,
  `points_earned` int(11) DEFAULT 0,
  `points_used` int(11) DEFAULT 0,
  `status` enum('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,4,'flight',7,NULL,NULL,'2025-12-14',1,1,'no_preference',1200.00,120,0,'confirmed','2025-12-14 19:45:58','2025-12-14 19:45:58'),(2,4,'hotel',1,'2025-12-14','2025-12-18',NULL,1,1,'no_preference',1400.00,140,0,'confirmed','2025-12-14 20:00:24','2025-12-14 20:00:24'),(3,4,'hotel',1,'2025-12-14','2025-12-18',NULL,1,1,'no_preference',1400.00,140,0,'confirmed','2025-12-14 20:09:37','2025-12-14 20:09:37'),(4,4,'hotel',1,'2025-12-14','2025-12-18',NULL,1,1,'no_preference',1400.00,140,0,'confirmed','2025-12-14 20:11:09','2025-12-14 20:11:09'),(5,4,'hotel',1,'2025-12-14','2025-12-31',NULL,1,1,'no_preference',6545.00,654,0,'confirmed','2025-12-14 20:41:32','2025-12-14 20:41:32'),(6,4,'hotel',8,'2025-12-14','2025-12-24',NULL,1,1,'no_preference',8360.00,836,0,'confirmed','2025-12-14 20:43:03','2025-12-14 20:43:03'),(7,4,'flight',11,NULL,NULL,'2025-12-14',1,1,'no_preference',779.00,77,0,'confirmed','2025-12-14 20:43:37','2025-12-14 20:43:37'),(8,4,'activity',3,'2025-12-25',NULL,NULL,1,1,'no_preference',90.25,9,0,'confirmed','2025-12-14 21:56:24','2025-12-14 21:56:24');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_verifications`
--

DROP TABLE IF EXISTS `email_verifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email_verifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `token` varchar(100) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `email_verifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_verifications`
--

LOCK TABLES `email_verifications` WRITE;
/*!40000 ALTER TABLE `email_verifications` DISABLE KEYS */;
INSERT INTO `email_verifications` VALUES (1,3,'4f7a8886ef495a86907ad935bb42209138bf1b0561a25f9ae9b94e121c37d45a','2025-12-10 02:42:41','2025-12-09 01:42:41'),(2,4,'bbcff518c7f6a56e3d9a0d97574a01d703695ebd5e6c3eae71049e179a24e64b','2025-12-15 20:42:23','2025-12-14 19:42:23');
/*!40000 ALTER TABLE `email_verifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `flights`
--

DROP TABLE IF EXISTS `flights`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `flights` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `airline` varchar(100) NOT NULL,
  `flight_number` varchar(20) NOT NULL,
  `origin` varchar(100) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `departure_time` datetime NOT NULL,
  `arrival_time` datetime NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `seats_available` int(11) DEFAULT 100,
  `class` enum('economy','business','first') DEFAULT 'economy',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flights`
--

LOCK TABLES `flights` WRITE;
/*!40000 ALTER TABLE `flights` DISABLE KEYS */;
INSERT INTO `flights` VALUES (1,'Air France','AF1234','Paris, France','New York, USA','2025-12-13 20:59:57','2025-12-14 04:59:57',450.00,45,'economy','2025-12-10 11:59:57'),(2,'Air France','AF1235','Paris, France','New York, USA','2025-12-14 02:59:57','2025-12-14 10:59:57',520.00,20,'economy','2025-12-10 11:59:57'),(3,'Air France','AF2001','Paris, France','Tokyo, Japan','2025-12-15 22:59:57','2025-12-16 10:59:57',780.00,30,'economy','2025-12-10 11:59:57'),(4,'Air France','AF2002','Paris, France','Tokyo, Japan','2025-12-15 22:59:57','2025-12-16 10:59:57',1850.00,8,'business','2025-12-10 11:59:57'),(5,'British Airways','BA456','London, UK','Paris, France','2025-12-12 21:59:57','2025-12-12 23:59:57',120.00,60,'economy','2025-12-10 11:59:57'),(6,'British Airways','BA789','London, UK','New York, USA','2025-12-14 23:59:57','2025-12-15 07:59:57',380.00,50,'economy','2025-12-10 11:59:57'),(7,'British Airways','BA790','London, UK','New York, USA','2025-12-14 23:59:57','2025-12-15 07:59:57',1200.00,11,'business','2025-12-10 11:59:57'),(8,'Delta','DL100','New York, USA','Paris, France','2025-12-17 08:59:57','2025-12-17 20:59:57',480.00,40,'economy','2025-12-10 11:59:57'),(9,'Delta','DL200','New York, USA','London, UK','2025-12-14 10:59:57','2025-12-14 22:59:57',420.00,55,'economy','2025-12-10 11:59:57'),(10,'American Airlines','AA555','New York, USA','Tokyo, Japan','2025-12-18 01:59:57','2025-12-18 15:59:57',950.00,25,'economy','2025-12-10 11:59:57'),(11,'Japan Airlines','JL001','Tokyo, Japan','Paris, France','2025-12-14 22:59:57','2025-12-15 10:59:57',820.00,34,'economy','2025-12-10 11:59:57'),(12,'Japan Airlines','JL002','Tokyo, Japan','New York, USA','2025-12-16 05:59:57','2025-12-16 19:59:57',890.00,28,'economy','2025-12-10 11:59:57'),(13,'ANA','NH100','Tokyo, Japan','Bali, Indonesia','2025-12-13 20:59:57','2025-12-14 03:59:57',350.00,42,'economy','2025-12-10 11:59:57'),(14,'Garuda Indonesia','GA200','Bali, Indonesia','Tokyo, Japan','2025-12-19 02:59:57','2025-12-19 09:59:57',320.00,38,'economy','2025-12-10 11:59:57'),(15,'Garuda Indonesia','GA300','Bali, Indonesia','Singapore','2025-12-12 18:59:57','2025-12-12 21:59:57',180.00,50,'economy','2025-12-10 11:59:57'),(16,'Vueling','VY100','Barcelona, Spain','Paris, France','2025-12-12 19:59:57','2025-12-12 21:59:57',95.00,70,'economy','2025-12-10 11:59:57'),(17,'Iberia','IB200','Barcelona, Spain','New York, USA','2025-12-17 00:59:57','2025-12-17 09:59:57',520.00,32,'economy','2025-12-10 11:59:57');
/*!40000 ALTER TABLE `flights` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_availability`
--

DROP TABLE IF EXISTS `hotel_availability`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hotel_availability` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `rooms_available` int(11) DEFAULT 10,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_hotel_date` (`hotel_id`,`date`),
  CONSTRAINT `hotel_availability_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_availability`
--

LOCK TABLES `hotel_availability` WRITE;
/*!40000 ALTER TABLE `hotel_availability` DISABLE KEYS */;
INSERT INTO `hotel_availability` VALUES (1,1,'2025-12-09',5),(2,1,'2025-12-10',5),(3,2,'2025-12-09',10),(4,2,'2025-12-10',10);
/*!40000 ALTER TABLE `hotel_availability` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_reviews`
--

DROP TABLE IF EXISTS `hotel_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hotel_reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `hotel_id` (`hotel_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `hotel_reviews_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE,
  CONSTRAINT `hotel_reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_reviews`
--

LOCK TABLES `hotel_reviews` WRITE;
/*!40000 ALTER TABLE `hotel_reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `hotel_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotels`
--

DROP TABLE IF EXISTS `hotels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hotels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `location` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `stars` int(11) DEFAULT 3,
  `price_per_night` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT 'default_hotel.jpg',
  `amenities` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotels`
--

LOCK TABLES `hotels` WRITE;
/*!40000 ALTER TABLE `hotels` DISABLE KEYS */;
INSERT INTO `hotels` VALUES (1,'Grand Hotel Paris','Paris, France','Elegant 5-star hotel in the heart of Paris, steps away from the Eiffel Tower. Experience luxury accommodation with stunning city views and world-class service.',5,350.00,'default_hotel.jpg','[\"wifi\", \"pool\", \"spa\", \"restaurant\", \"bar\", \"gym\", \"parking\"]','2025-12-09 02:04:09'),(2,'Bali Beach Resort','Bali, Indonesia','Tropical paradise resort with private beach access. Perfect for relaxation and adventure with beautiful ocean views and authentic Balinese hospitality.',4,180.00,'default_hotel.jpg','[\"wifi\", \"pool\", \"spa\", \"restaurant\", \"bar\", \"breakfast\"]','2025-12-09 02:04:09'),(3,'Tokyo Central Inn','Tokyo, Japan','Modern hotel in Shibuya district. Ideal location for exploring Tokyo with easy access to shopping, dining, and entertainment.',3,120.00,'default_hotel.jpg','[\"wifi\", \"restaurant\", \"ac\"]','2025-12-09 02:04:09'),(4,'Barcelona Seaside Hotel','Barcelona, Spain','Charming beachfront hotel on Barceloneta beach. Enjoy Mediterranean vibes with rooftop terrace and stunning sea views.',4,200.00,'default_hotel.jpg','[\"wifi\", \"pool\", \"restaurant\", \"bar\", \"parking\"]','2025-12-09 02:04:09'),(5,'New York City Lodge','New York, USA','Boutique hotel in Manhattan, close to Times Square and Central Park. Experience the energy of NYC with comfort and style.',4,280.00,'default_hotel.jpg','[\"wifi\", \"gym\", \"restaurant\", \"bar\"]','2025-12-09 02:04:09'),(6,'Alpine Chalet Zurich','Zurich, Switzerland','Cozy mountain retreat with breathtaking Alpine views. Perfect for skiing in winter and hiking in summer.',4,250.00,'default_hotel.jpg','[\"wifi\", \"spa\", \"restaurant\", \"parking\", \"breakfast\"]','2025-12-09 02:04:09'),(7,'Budget Stay London','London, UK','Affordable accommodation in central London. Clean, comfortable rooms with easy access to major attractions.',2,75.00,'default_hotel.jpg','[\"wifi\", \"breakfast\"]','2025-12-09 02:04:09'),(8,'Luxury Maldives Villa','Maldives','Exclusive overwater villa with private pool. Ultimate luxury experience in crystal clear waters with personalized butler service.',5,800.00,'default_hotel.jpg','[\"wifi\", \"pool\", \"spa\", \"restaurant\", \"bar\", \"breakfast\"]','2025-12-09 02:04:09'),(9,'Grand Hotel Paris','Paris, France','Elegant 5-star hotel in the heart of Paris, steps away from the Eiffel Tower. Experience luxury accommodation with stunning city views and world-class service.',5,350.00,'default_hotel.jpg','[\"wifi\", \"pool\", \"spa\", \"restaurant\", \"bar\", \"gym\", \"parking\"]','2025-12-10 11:51:58'),(10,'Bali Beach Resort','Bali, Indonesia','Tropical paradise resort with private beach access. Perfect for relaxation and adventure with beautiful ocean views and authentic Balinese hospitality.',4,180.00,'default_hotel.jpg','[\"wifi\", \"pool\", \"spa\", \"restaurant\", \"bar\", \"breakfast\"]','2025-12-10 11:51:58'),(11,'Tokyo Central Inn','Tokyo, Japan','Modern hotel in Shibuya district. Ideal location for exploring Tokyo with easy access to shopping, dining, and entertainment.',3,120.00,'default_hotel.jpg','[\"wifi\", \"restaurant\", \"ac\"]','2025-12-10 11:51:58'),(12,'Barcelona Seaside Hotel','Barcelona, Spain','Charming beachfront hotel on Barceloneta beach. Enjoy Mediterranean vibes with rooftop terrace and stunning sea views.',4,200.00,'default_hotel.jpg','[\"wifi\", \"pool\", \"restaurant\", \"bar\", \"parking\"]','2025-12-10 11:51:58'),(13,'New York City Lodge','New York, USA','Boutique hotel in Manhattan, close to Times Square and Central Park. Experience the energy of NYC with comfort and style.',4,280.00,'default_hotel.jpg','[\"wifi\", \"gym\", \"restaurant\", \"bar\"]','2025-12-10 11:51:58'),(14,'Alpine Chalet Zurich','Zurich, Switzerland','Cozy mountain retreat with breathtaking Alpine views. Perfect for skiing in winter and hiking in summer.',4,250.00,'default_hotel.jpg','[\"wifi\", \"spa\", \"restaurant\", \"parking\", \"breakfast\"]','2025-12-10 11:51:58'),(15,'Budget Stay London','London, UK','Affordable accommodation in central London. Clean, comfortable rooms with easy access to major attractions.',2,75.00,'default_hotel.jpg','[\"wifi\", \"breakfast\"]','2025-12-10 11:51:58'),(16,'Luxury Maldives Villa','Maldives','Exclusive overwater villa with private pool. Ultimate luxury experience in crystal clear waters with personalized butler service.',5,800.00,'default_hotel.jpg','[\"wifi\", \"pool\", \"spa\", \"restaurant\", \"bar\", \"breakfast\"]','2025-12-10 11:51:58');
/*!40000 ALTER TABLE `hotels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `loyalty_settings`
--

DROP TABLE IF EXISTS `loyalty_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `loyalty_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loyalty_settings`
--

LOCK TABLES `loyalty_settings` WRITE;
/*!40000 ALTER TABLE `loyalty_settings` DISABLE KEYS */;
INSERT INTO `loyalty_settings` VALUES (1,'points_per_euro','10'),(2,'silver_threshold','1000'),(3,'gold_threshold','5000'),(4,'platinum_threshold','15000'),(5,'bronze_discount','0'),(6,'silver_discount','5'),(7,'gold_discount','10'),(8,'platinum_discount','15');
/*!40000 ALTER TABLE `loyalty_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `package_items`
--

DROP TABLE IF EXISTS `package_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `package_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package_id` int(11) NOT NULL,
  `item_type` enum('hotel','flight','activity') NOT NULL,
  `item_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `package_id` (`package_id`),
  CONSTRAINT `package_items_ibfk_1` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `package_items`
--

LOCK TABLES `package_items` WRITE;
/*!40000 ALTER TABLE `package_items` DISABLE KEYS */;
INSERT INTO `package_items` VALUES (1,1,'hotel',1),(2,1,'activity',1),(3,1,'activity',2),(4,1,'activity',3),(5,2,'hotel',3),(6,2,'activity',4),(7,2,'activity',5),(8,2,'activity',6),(9,3,'hotel',2),(10,3,'activity',7),(11,3,'activity',8),(12,3,'activity',9),(13,3,'activity',10),(14,4,'hotel',5),(15,4,'activity',14),(16,4,'activity',15),(17,4,'activity',16),(18,5,'hotel',4),(19,5,'activity',11),(20,5,'activity',12),(21,5,'activity',13),(22,6,'hotel',8),(23,6,'activity',17),(24,6,'activity',18),(25,6,'activity',19);
/*!40000 ALTER TABLE `package_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `packages`
--

DROP TABLE IF EXISTS `packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `packages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL,
  `duration_days` int(11) DEFAULT 7,
  `image` varchar(255) DEFAULT 'default_package.jpg',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `packages`
--

LOCK TABLES `packages` WRITE;
/*!40000 ALTER TABLE `packages` DISABLE KEYS */;
INSERT INTO `packages` VALUES (1,'Romantic Paris Getaway','Paris, France','Experience the magic of Paris with this romantic package. Includes luxury accommodation near the Eiffel Tower, skip-the-line museum access, Seine river cruise, and a gourmet dining experience. Perfect for couples and honeymoons.',1299.00,5,'paris-package.jpg',1,'2025-12-10 12:20:47'),(2,'Tokyo Explorer','Tokyo, Japan','Immerse yourself in Japanese culture with this comprehensive Tokyo package. From ancient temples to neon-lit streets, experience the best of traditional and modern Japan. Includes guided tours, food experiences, and convenient central accommodation.',1899.00,7,'tokyo-package.jpg',1,'2025-12-10 12:20:47'),(3,'Bali Paradise Escape','Bali, Indonesia','Relax and rejuvenate in tropical Bali. This package includes beachfront resort accommodation, spa treatments, rice terrace tours, temple visits, and authentic cooking classes. The perfect blend of adventure and relaxation.',1499.00,7,'bali-package.jpg',1,'2025-12-10 12:20:47'),(4,'New York City Break','New York, USA','Experience the Big Apple like never before! This action-packed package includes Broadway show tickets, Statue of Liberty access, Central Park bike tour, and accommodation in Manhattan. See all the iconic NYC landmarks.',1699.00,5,'nyc-package.jpg',1,'2025-12-10 12:20:47'),(5,'Barcelona Beach & Culture','Barcelona, Spain','Sun, sea, and stunning architecture await in Barcelona. Enjoy beachfront hotels, Sagrada Familia tours, tapas experiences, and flamenco shows. The perfect Mediterranean escape.',1199.00,5,'barcelona-package.jpg',1,'2025-12-10 12:20:47'),(6,'Maldives Luxury Retreat','Maldives','Ultimate luxury in paradise. Stay in an overwater villa, enjoy private beach dining, dolphin cruises, and world-class spa treatments. An unforgettable escape to crystal clear waters.',3499.00,7,'maldives-package.jpg',1,'2025-12-10 12:20:47');
/*!40000 ALTER TABLE `packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `token` varchar(100) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rewards`
--

DROP TABLE IF EXISTS `rewards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rewards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `points_cost` int(11) NOT NULL,
  `reward_type` enum('discount','upgrade','freebie') DEFAULT 'discount',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rewards`
--

LOCK TABLES `rewards` WRITE;
/*!40000 ALTER TABLE `rewards` DISABLE KEYS */;
INSERT INTO `rewards` VALUES (1,'Ôé¼10 Discount','Get Ôé¼10 off your next booking',500,'discount',1,'2025-12-10 12:28:26'),(2,'Ôé¼25 Discount','Get Ôé¼25 off your next booking',1000,'discount',1,'2025-12-10 12:28:26'),(3,'Ôé¼50 Discount','Get Ôé¼50 off your next booking',2000,'discount',1,'2025-12-10 12:28:26'),(4,'Room Upgrade','Free room upgrade on your next hotel stay',1500,'upgrade',1,'2025-12-10 12:28:26'),(5,'Free Airport Transfer','Complimentary airport pickup or dropoff',800,'freebie',1,'2025-12-10 12:28:26'),(6,'Spa Voucher','1-hour spa treatment at participating hotels',3000,'freebie',1,'2025-12-10 12:28:26'),(7,'Business Class Upgrade','Upgrade to business class on your next flight',5000,'upgrade',1,'2025-12-10 12:28:26'),(8,'VIP Lounge Access','1-day airport lounge access pass',1200,'freebie',1,'2025-12-10 12:28:26');
/*!40000 ALTER TABLE `rewards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_preferences`
--

DROP TABLE IF EXISTS `user_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_preferences` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `preferred_seat` enum('window','aisle','middle','no_preference') DEFAULT 'no_preference',
  `favorite_destination` varchar(100) DEFAULT NULL,
  `newsletter` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `user_preferences_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_preferences`
--

LOCK TABLES `user_preferences` WRITE;
/*!40000 ALTER TABLE `user_preferences` DISABLE KEYS */;
INSERT INTO `user_preferences` VALUES (1,1,'no_preference',NULL,0),(2,2,'no_preference',NULL,0),(3,3,'no_preference',NULL,0),(4,4,'no_preference',NULL,0);
/*!40000 ALTER TABLE `user_preferences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `tier` enum('bronze','silver','gold','platinum') DEFAULT 'bronze',
  `points` int(11) DEFAULT 0,
  `is_verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin@travelease.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Admin User',NULL,'admin','platinum',50000,1,'2025-12-09 01:41:35','2025-12-09 01:41:35'),(2,'user@test.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Test User',NULL,'user','bronze',0,1,'2025-12-09 01:41:38','2025-12-09 01:41:38'),(3,'sa123.odm@gmail.com','$2y$10$8k3sjzKc8gWkYfA2KSAy9u47vDqeWIT0fSJ0XBwAVLHspGBpdWLe.','sa',NULL,'user','bronze',0,0,'2025-12-09 01:42:41','2025-12-09 01:42:41'),(4,'test1@gmail.com','$2y$10$wU.MfPbweiRwaY.5rguUG.6XNHaoy9jpVPHCZ14ObVPsFXRaCFR5e','test',NULL,'user','silver',2116,0,'2025-12-14 19:42:23','2025-12-14 21:56:24'),(5,'admin@admin.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Admin',NULL,'admin','platinum',10000,0,'2025-12-15 22:23:52','2025-12-15 22:23:52');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `item_type` enum('hotel','flight','activity','package') NOT NULL,
  `item_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_wishlist` (`user_id`,`item_type`,`item_id`),
  CONSTRAINT `wishlists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-17  1:06:50
