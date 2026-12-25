-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: castlix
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
-- Table structure for table `age_groups`
--

DROP TABLE IF EXISTS `age_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `age_groups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(255) NOT NULL,
  `min_age` int(10) unsigned NOT NULL,
  `max_age` int(10) unsigned NOT NULL,
  `is_child_group` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `age_groups`
--

LOCK TABLES `age_groups` WRITE;
/*!40000 ALTER TABLE `age_groups` DISABLE KEYS */;
INSERT INTO `age_groups` VALUES (1,'18-20',18,20,0,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'21-23',21,23,0,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'24-26',24,26,0,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,'27-30',27,30,0,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(5,'30+',31,65,0,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(6,'0-5',0,5,1,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(7,'6-12',6,12,1,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(8,'13-17',13,17,1,1,'2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `age_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audition_applications`
--

DROP TABLE IF EXISTS `audition_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audition_applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `casting_call_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `applicant_name` varchar(255) NOT NULL,
  `age` int(10) unsigned NOT NULL,
  `city` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `portfolio_link` varchar(255) DEFAULT NULL,
  `audition_video_url` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','shortlisted','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audition_applications_casting_call_id_foreign` (`casting_call_id`),
  KEY `audition_applications_user_id_foreign` (`user_id`),
  CONSTRAINT `audition_applications_casting_call_id_foreign` FOREIGN KEY (`casting_call_id`) REFERENCES `casting_calls` (`id`) ON DELETE CASCADE,
  CONSTRAINT `audition_applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audition_applications`
--

LOCK TABLES `audition_applications` WRITE;
/*!40000 ALTER TABLE `audition_applications` DISABLE KEYS */;
/*!40000 ALTER TABLE `audition_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blogs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(80) NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `excerpt` text NOT NULL,
  `content` longtext NOT NULL,
  `author_name` varchar(120) NOT NULL DEFAULT 'CASTLIX Editorial',
  `published_at` date DEFAULT NULL,
  `meta_title` varchar(180) DEFAULT NULL,
  `meta_description` varchar(500) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blogs_slug_unique` (`slug`),
  KEY `blogs_status_published_at_index` (`status`,`published_at`),
  KEY `blogs_category_status_index` (`category`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blogs`
--

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
INSERT INTO `blogs` VALUES (1,'How to Record a Standout Self-Tape Audition at Home','how-to-record-standout-self-tape-audition','Audition Guide','https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=85','Master framing, natural lighting, clean audio, and eye-line discipline so casting directors remember your performance in the first ten seconds.','<p>A great self-tape feels effortless—yet every memorable audition relies on clear technical fundamentals so nothing distracts from your acting.</p><h3>1. Frame and Eye-Line</h3><p>Shoot horizontally in 1080p from mid-chest up. Place your off-camera reader just beside the camera lens so your gaze connects cleanly without staring straight down the barrel.</p><h3>2. Lighting &amp; Sound</h3><p>Face a soft window or ring light with a neutral, uncluttered wall behind you. Record in a quiet room so every vocal nuance lands clearly.</p><h3>3. Slate &amp; Delivery</h3><p>Open with a relaxed, confident slate (name, height, age, city) only if requested, then dive straight into the scene. Keep takes grounded, specific, and true to the brief.</p>','Aarav Mehra','2026-12-23','How to Record a Standout Self-Tape Audition — CASTLIX','Learn framing, lighting, audio, and delivery tips from CASTLIX casting directors for standout self-tape auditions.','published','2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'5 Essential Looks Every Model Portfolio Needs in 2026','5-essential-looks-model-portfolio-2026','Casting Tips','https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=1200&q=85','From raw natural-light digitals to editorial couture and commercial lifestyle frames, discover what agencies look for before booking talent.','<p>Casting directors and brand creative leads spend less than fifteen seconds scanning a digital comp card. Your portfolio needs range without clutter.</p><h3>The Core Five Frames</h3><ul><li><strong>Clean Digitals:</strong> Unretouched daylight headshot and full-length profile in fitted neutral attire.</li><li><strong>Commercial Smile:</strong> Warm, approachable expression ideal for TVCs and lifestyle brands.</li><li><strong>Editorial Close-Up:</strong> High-contrast studio portrait showcasing bone structure and gaze.</li><li><strong>Runway / Silhouette:</strong> Full-body movement shot demonstrating posture and proportions.</li><li><strong>Character / Athleisure:</strong> Dynamic styling that proves versatility across categories.</li></ul>','Nandini Kapoor','2026-12-19','5 Essential Looks Every Model Portfolio Needs — CASTLIX','Build a versatile modelling portfolio with the five core frames casting directors expect.','published','2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'Inside OTT & Brand Casting Trends Across India','ott-and-brand-casting-trends-india','Industry News','https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1200&q=85','Regional authenticity, bilingual performers, and hyper-real commercial casting are reshaping how studios discover fresh screen faces from Pune to Mumbai.','<p>Streaming originals and pan-India ad films have transformed casting briefs. Today, authenticity in dialect, lived-in body language, and multi-city scouting matter more than ever.</p><h3>Regional Hubs Taking Center Stage</h3><p>Talent from Pune, Bangalore, Ahmedabad, and Hyderabad are booking national leads directly via digital auditions and curated shortlist decks—eliminating traditional geography barriers.</p><p>Keep your CASTLIX profile updated with accurate language tags, recent reels, and clean portraits so producers can shortlist you immediately.</p>','Vikramaditya Rao','2026-12-13','OTT & Brand Casting Trends Across India — CASTLIX','Explore how digital shortlists and regional talent hubs are transforming casting across India.','published','2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,'Preparing Child Artists for Their First Commercial Shoot','preparing-child-artists-first-commercial-shoot','Behind the Scenes','https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=1200&q=85','A parent and guardian guide to keeping young performers relaxed, expressive, and confident during auditions and studio shoot days.','<p>Child artists shine brightest when a film set feels playful and pressure-free. Preparation starts with turning lines into natural conversation rather than stiff memorization.</p><h3>Tips for Parents</h3><p>Arrive well-rested, pack comfortable clothes and snacks, and let the casting director guide the child directly on camera so expressions stay spontaneous and joyful.</p>','Simran Sethi','2026-12-07','Preparing Child Artists for Their First Shoot — CASTLIX','Practical parent guidance for confident, stress-free child artist auditions and commercial shoots.','published','2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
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
  PRIMARY KEY (`key`)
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `casting_calls`
--

DROP TABLE IF EXISTS `casting_calls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `casting_calls` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `city_id` bigint(20) unsigned NOT NULL,
  `age_range` varchar(255) NOT NULL,
  `gender_requirement` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `requirements` text NOT NULL,
  `audition_deadline` date NOT NULL,
  `status` enum('open','closed') NOT NULL DEFAULT 'open',
  `banner_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `casting_calls_slug_unique` (`slug`),
  KEY `casting_calls_city_id_foreign` (`city_id`),
  CONSTRAINT `casting_calls_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `casting_calls`
--

LOCK TABLES `casting_calls` WRITE;
/*!40000 ALTER TABLE `casting_calls` DISABLE KEYS */;
INSERT INTO `casting_calls` VALUES (1,'Lead Female Protagonist — Pune OTT Crime Thriller','lead-female-protagonist-pune-ott-crime-thriller','Web Series',5,'23-29','Female','Seeking a charismatic, strong-willed female lead to play an investigative journalist in an 8-episode bilingual OTT thriller shooting across Pune and Lonavala.','Fluent Hindi, Marathi & English, natural screen presence, prior theatre or OTT credits preferred. Auditions at our Pimple Saudagar, Pune studio.','2027-01-19','open','https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1200&q=80','2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'Luxury Festive Jewellery Brand Shoot — Pune','luxury-festive-jewellery-brand-shoot-pune','TVC/Ad',5,'22-28','Female & Male Models','Heritage festive jewellery digital & TVC campaign shooting at luxury heritage sets in Koregaon Park and Baner, Pune.','Fresh commercial faces with expressive eyes and graceful posture. Share 3 unedited daylight portraits and an intro video.','2027-01-12','open','https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1200&q=80','2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'Expressive Child Artist — Pune Family Beverage Ad','expressive-child-artist-pune-family-beverage-ad','TVC/Ad',5,'6-10','Boy or Girl','Warm, high-energy national commercial for a leading family nutrition brand with a 2-day indoor studio shoot in Pune.','Comfortable with Hindi and English lines, playful energy, and parent/guardian consent for our Pimple Saudagar audition.','2027-01-08','open','https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80','2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,'Indie Feature Film — Parallel Male Lead (Pune)','indie-feature-film-parallel-male-lead-pune','Film',5,'26-34','Male','Festival-bound Hindi-Marathi feature film exploring urban life in Pune, shooting across Kothrud, Camp, and Mulshi.','Strong theatre or indie cinema background. Attach showreel and schedule a look test with our Pune casting desk.','2027-01-24','open','https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=1200&q=80','2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `casting_calls` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cities_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` VALUES (1,'Mumbai','mumbai',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'Bangalore','bangalore',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'Delhi','delhi',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,'Ahmedabad','ahmedabad',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(5,'Pune','pune',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(6,'Hyderabad','hyderabad',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(7,'Chennai','chennai',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(8,'Kolkata','kolkata',1,'2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,'Reebok','images/clients/reebok.svg','https://www.reebok.com',1,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'adidas','images/clients/adidas.svg','https://www.adidas.co.in',2,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'SONY','images/clients/sony.svg','https://www.sony.co.in',3,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,'VIDEOCON','images/clients/videocon.svg',NULL,4,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(5,'Tanishq','images/clients/tanishq.svg','https://www.tanishq.co.in',5,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(6,'Netflix','images/clients/netflix.svg','https://www.netflix.com',6,1,'2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enquiries`
--

DROP TABLE IF EXISTS `enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `enquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `enquiry_type` enum('general','talent_booking','shortlist_booking','portfolio_shoot') NOT NULL DEFAULT 'general',
  `talent_profile_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`talent_profile_ids`)),
  `message` text NOT NULL,
  `status` enum('new','contacted','closed') NOT NULL DEFAULT 'new',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `enquiries_user_id_foreign` (`user_id`),
  CONSTRAINT `enquiries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enquiries`
--

LOCK TABLES `enquiries` WRITE;
/*!40000 ALTER TABLE `enquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `enquiries` ENABLE KEYS */;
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
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(50) NOT NULL DEFAULT 'talent_models',
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'talent_models','How do I get my CASTLIX profile published after registering?','Once you register as Talent, complete your portfolio stats, add clear natural-light headshots, and save your profile. Our casting team reviews new profiles within 48 hours before publishing them to the live directory.',1,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'talent_models','Do I need a professional portfolio shoot before joining?','No. Clear, unedited natural-light portraits and a short smartphone intro video are enough to start. You can also book a studio portfolio shoot through CASTLIX.',2,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'child_artists','How does CASTLIX ensure safety for child artists?','All child artist profiles and auditions require verified parent or legal guardian involvement. Our studio sessions adhere strictly to child-friendly shoot hours and guardian presence.',1,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,'child_artists','What age groups qualify under Child Artists?','Child Artists cover ages 0 to 17 across brackets 0–5, 6–12, and 13–17 years.',2,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(5,'casting_directors','Can I shortlist artists without creating an account first?','Yes! You can heart and shortlist talent immediately as a guest, and submit a consolidated booking brief from the My Shortlist page. If you register or log in later, your guest shortlist automatically syncs to your account.',1,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(6,'casting_directors','Does CASTLIX coordinate self-tapes and look tests?','Yes. Share your script sides or campaign moodboard with our casting desk and we arrange custom self-tapes, availability checks, and studio look tests across 8 cities.',2,1,'2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000001_create_cities_table',1),(5,'2026_01_01_000002_create_age_groups_table',1),(6,'2026_01_01_000003_create_talent_profiles_table',1),(7,'2026_01_01_000004_create_talent_galleries_table',1),(8,'2026_01_01_000005_create_shortlists_table',1),(9,'2026_01_01_000006_create_casting_calls_table',1),(10,'2026_01_01_000007_create_audition_applications_table',1),(11,'2026_01_01_000008_create_success_stories_table',1),(12,'2026_01_01_000009_create_enquiries_table',1),(13,'2026_01_01_000010_create_site_settings_and_faqs_tables',1),(14,'2026_01_01_000011_upgrade_cms_tables',1),(15,'2026_01_01_000012_create_testimonials_table',1),(16,'2026_01_01_000013_create_clients_table',1),(17,'2026_01_01_000014_create_blogs_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  `eyebrow_text` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) NOT NULL,
  `subtitle` text DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `section_1_title` varchar(255) DEFAULT NULL,
  `section_1_body` longtext DEFAULT NULL,
  `section_1_image` varchar(255) DEFAULT NULL,
  `section_2_title` varchar(255) DEFAULT NULL,
  `section_2_body` longtext DEFAULT NULL,
  `extra_blocks` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra_blocks`)),
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(500) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'about','Our Story & Vision — Pune','Where Extraordinary Faces Meet Iconic Productions','Headquartered in Pimple Saudagar, Pune with talent hubs across 8 major Indian cities, CASTLIX bridges emerging performers and seasoned screen artists with leading filmmakers, OTT platforms, and luxury fashion houses.',NULL,'Digital Precision. Pune Studio Representation.','Traditional casting slows down creative teams. From our casting and portfolio studio at 21 Vantage, Pimple Saudagar, Pune, CASTLIX combines curated artist scouting, verified high-resolution portfolios, and real-time digital shortlisting so casting directors can discover the exact face, age profile, language fluency, and city availability in seconds.','https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1000&q=85','Pune Base with Pan-India Scouting Network','Anchored in Pimple Saudagar, Pune and connected across Mumbai, Delhi, Bangalore, Chennai, Hyderabad, Ahmedabad, and Kolkata, our casting directors discover, mentor, and represent diverse talent for cinema, commercials, and brands.','{\"stat_1_value\":\"500+\",\"stat_1_label\":\"Curated Profiles\",\"stat_2_value\":\"Pune\",\"stat_2_label\":\"Studio Headquarters\",\"stat_3_value\":\"120+\",\"stat_3_label\":\"Campaigns Cast\"}','About Us — CASTLIX Pune Casting & Production Agency','Learn about CASTLIX in Pimple Saudagar, Pune — connecting actors, models, and child artists with leading Indian filmmakers and commercial brands.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'casting-directors','Built for Filmmakers & Brand Producers','Cast Faster with Curated Precision','Browse verified actors, models, and child artists in Pune and across India. Filter by age group, city, and category — shortlist your favourites and book auditions in one click.',NULL,'Precision Search & Instant Shortlists','01 / Smart Filtering: Narrow down candidates instantly using our dual-range age slider, curated age brackets, multi-city popup selector (defaulting to Pune), and category views.\n\n02 / Live Shortlisting: Heart profiles as you browse — even before signing in — and submit one consolidated booking or audition brief to our Pune coordinators.',NULL,'Self-Tapes, Look Tests & Production Coordination','Need custom self-tapes, look tests, or studio space in Pune? Our Pimple Saudagar and pan-India casting teams manage scheduling, contracts, and shoot logistics end to end.',NULL,'For Casting Directors — CASTLIX Pune Talent Agency','Tools and curated artist decks designed in Pune for casting directors, ad agencies, and production houses.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'modelling-portfolio-shoots-pune','Pune Studio • Portfolios & Lookbooks','Modelling Portfolio Shoots in Pune','Editorial headshots, commercial lookbooks, and casting-ready digital portfolios shot at our Pimple Saudagar studio in Pune.',NULL,'Studio Sessions Designed for Working Casting Briefs','Every frame in a CASTLIX portfolio is lit and styled for real casting directors—never overly airbrushed snapshots.\n\nPackages cover natural-light digitals, commercial expressions, high-fashion editorial lighting, and curated outfit transitions guided by our creative team in Pune.',NULL,'From Shoot Day to Live Roster Visibility','After your shoot at 21 Vantage, Pimple Saudagar, we sequence your strongest portraits, calibrate your vital stats, and publish your profile directly to our searchable CASTLIX talent directory for brand producers and ad agencies.','{\"cta_route\":\"contact\",\"cta_label\":\"Book Portfolio Shoot in Pune\",\"highlights\":[\"Studio lighting setup at Pimple Saudagar, Pune\",\"Multiple wardrobe & look changes with posing direction\",\"Unedited casting digitals + colour-graded portfolio stills\",\"Direct profile onboarding to the CASTLIX roster\"]}','Modelling Portfolio Shoots in Pune — CASTLIX Studio','Book a modelling portfolio shoot in Pune with CASTLIX at Pimple Saudagar. Studio headshots, lookbooks, posing direction, and direct roster onboarding.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,'casting-for-brands-pune','Commercial & Brand Production • Pune','Casting for Brands in Pune','Fast, curated shortlists of commercial faces, lifestyle models, and regional performers for TVCs, digital ads, and fashion campaigns.',NULL,'End-to-End Commercial & D2C Casting','Whether you are shooting a festive jewellery film in Koregaon Park, an automotive TVC around Pune, or a D2C skincare launch, CASTLIX delivers pre-vetted talent decks matched to your brief within hours.\n\nManage shortlists online, request custom self-tapes, and coordinate studio look tests with a dedicated producer.',NULL,'Brand Partnerships & Campaign Coordination','We partner with advertising agencies, creative directors, and in-house brand teams on talent sourcing, usage buyouts, call sheets, and on-set artist coordination across Pune and West India.','{\"cta_route\":\"talent.index\",\"cta_label\":\"Browse Verified Talent\",\"highlights\":[\"Same-day digital casting decks tailored to brand briefs\",\"Verified Pune & pan-India commercial models and actors\",\"Custom self-tape auditions & look-test coordination\",\"Transparent scheduling and production desk support\"]}','Casting for Brands in Pune — CASTLIX Productions','Hire commercial models and actors for brand shoots, TVCs, and digital ads in Pune with CASTLIX. Curated shortlists and audition coordination.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(5,'child-artists-pune','Parent-Supervised Kid Casting • Pune','Child Artists Casting in Pune','Safe, camera-confident young performers (ages 0–17) in Pune for family commercials, ed-tech films, print campaigns, and OTT stories.',NULL,'Expressive Young Talent with Guardian-First Safety','Casting child artists requires warmth, patience, and strict compliance. Every minor profile on CASTLIX is onboarded with verified parent or legal guardian consent.\n\nOur Pune team evaluates natural camera comfort across 0–5, 6–12, and 13–17 age groups so brands and filmmakers cast authentic performances effortlessly.',NULL,'Supportive Auditions & School-Friendly Schedules','Auditions at our Pimple Saudagar studio are scheduled around school hours with guardian supervision, clear call times, and playful workshops that help kids shine naturally on camera.','{\"cta_route\":\"talent.child-artists\",\"cta_label\":\"Explore Child Artists\",\"highlights\":[\"Strict guardian consent & safe studio protocols\",\"Dedicated 0\\u20135, 6\\u201312, and 13\\u201317 age brackets\",\"Experienced in FMCG TVCs, school\\/ed-tech & kids apparel shoots\",\"Friendly on-camera coaching at our Pune studio\"]}','Child Artists Casting in Pune — CASTLIX Kids Roster','Discover trained child artists in Pune for TV commercials, print shoots, and web series. Safe, parent-supervised casting by CASTLIX.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(6,'actors-and-models-pune','Screen & Runway Roster • Pune','Actors and Models in Pune','Discover trained Marathi, Hindi, and English screen actors, commercial talent, and editorial runway models based in Pune.',NULL,'Curated Screen Actors & Editorial Models','Pune is home to exceptional theatre talent, FTII-inspired storytellers, and fresh fashion faces. Our directory brings together male and female actors, commercial print models, and multi-lingual performers ready for feature films, web series, and music videos.\n\nFilter seamlessly by age slider, category, and city availability.',NULL,'Join CASTLIX or Shortlist for Your Next Production','Talent based in Pune can register to build a verified CASTLIX profile, while casting directors can shortlist multiple artists in one click and request consolidated auditions.','{\"cta_route\":\"register\",\"cta_label\":\"Register as Pune Talent\",\"highlights\":[\"Fluent Marathi, Hindi & English screen performers\",\"Verified heights, portfolios, skills & showreels\",\"Instant Shortlist tool for casting directors & agencies\",\"Regular open casting calls for Pune & nearby shoots\"]}','Actors and Models in Pune — CASTLIX Talent Directory','Browse verified actors and models in Pune on CASTLIX. Filter by age, look, and language fluency for films, OTT series, and fashion campaigns.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(7,'privacy-policy','Legal & Compliance','Privacy Policy','How CASTLIX collects, protects, and uses artist portfolios and casting client data.',NULL,'1. Information We Collect & How We Use It','CASTLIX Digital Casting & Productions respects the privacy of every actor, model, parent/guardian of child artists, and casting director using our platform.\n\nWe collect account details (name, email, phone number, city), talent portfolio media (headshots, galleries, showreels, measurements), and project enquiry details submitted voluntarily.\n\nTalent profiles marked as published are showcased to verified casting directors and production houses for legitimate casting, commercial, and production opportunities. Contact details are never publicly exposed without consent.',NULL,'2. Child Artist Protection','Profiles for minors under 18 require parent or legal guardian consent and supervision for all auditions and shoots.',NULL,'Privacy Policy — CASTLIX','Read the CASTLIX Digital Casting & Productions privacy policy.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(8,'terms-and-conditions','Legal & Compliance','Terms & Conditions','Guidelines governing talent representation, audition submissions, and casting bookings on CASTLIX.',NULL,'1. Authenticity of Portfolios','By accessing or registering on CASTLIX, you agree to abide by these Terms & Conditions governing talent representation, audition applications, and digital casting tools.\n\nAll talent registrants warrant that uploaded photographs, showreels, age, and vital statistics are accurate and free of third-party copyright infringement.',NULL,'2. Casting Bookings & Conduct','Casting directors and production clients agree to use shortlisted talent data solely for bona fide production evaluations and bookings coordinated via CASTLIX.',NULL,'Terms & Conditions — CASTLIX','Terms and conditions for using the CASTLIX platform.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shortlists`
--

DROP TABLE IF EXISTS `shortlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shortlists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `talent_profile_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shortlists_user_id_talent_profile_id_unique` (`user_id`,`talent_profile_id`),
  UNIQUE KEY `shortlists_session_id_talent_profile_id_unique` (`session_id`,`talent_profile_id`),
  KEY `shortlists_talent_profile_id_foreign` (`talent_profile_id`),
  KEY `shortlists_session_id_index` (`session_id`),
  CONSTRAINT `shortlists_talent_profile_id_foreign` FOREIGN KEY (`talent_profile_id`) REFERENCES `talent_profiles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `shortlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shortlists`
--

LOCK TABLES `shortlists` WRITE;
/*!40000 ALTER TABLE `shortlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `shortlists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `label` varchar(255) DEFAULT NULL,
  `type` varchar(30) NOT NULL DEFAULT 'text',
  `value` longtext DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (1,'hero_eyebrow','Hero Eyebrow Text','text','CASTING • CREATIVITY • PRODUCTION','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'hero_title','Hero Title (Line 1)','text','Every Face Has a Story.','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'hero_title_highlight','Hero Title (Line 2)','text','Every Talent Has a Future.','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,'hero_tagline','Hero Subheading (Gold Italic)','text','Where Talent Meets Opportunity.','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(5,'hero_subtitle','Hero Subtitle','textarea','Discover talent. Create possibilities. Produce extraordinary work across feature films, OTT originals, luxury fashion campaigns, and commercials.','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(6,'hero_image','Hero Portrait Image','image','images/hero-collage.jpg','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(7,'hero_primary_btn_text','Primary Button Text','text','Explore Talent','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(8,'hero_primary_btn_link','Primary Button Link','url','/talent','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(9,'hero_secondary_btn_text','Secondary Button Text','text','Our Work','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(10,'hero_secondary_btn_link','Secondary Button Link','url','/success-stories','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(11,'discover_heading','Discover Section Heading','text','Discover Our Talent','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(12,'discover_subtitle','Discover Section Subtitle','text','A world of diverse faces, unique personalities and exceptional talent.','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(13,'discover_women_image','Women Category Cover Image','image','https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=900&q=85','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(14,'discover_men_image','Men Category Cover Image','image','https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=900&q=85','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(15,'discover_kids_image','Kids Category Cover Image','image','https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=900&q=85','hero','2026-12-25 15:50:19','2026-12-25 15:50:19'),(16,'services_heading','Services Heading','text','Our Services','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(17,'services_subtitle','Services Subtitle','text','From casting to production – we bring your vision to life.','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(18,'service_1_title','Service 1 Title','text','Casting (Kids & Adults)','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(19,'service_1_description','Service 1 Description','text','Feature films, OTT series, TVCs & digital campaigns.','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(20,'service_1_icon','Service 1 Custom Icon/Image (Optional)','image','','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(21,'service_2_title','Service 2 Title','text','Model Portfolios','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(22,'service_2_description','Service 2 Description','text','Editorial studio shoots & curated lookbooks.','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(23,'service_2_icon','Service 2 Custom Icon/Image (Optional)','image','','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(24,'service_3_title','Service 3 Title','text','Digital Casting','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(25,'service_3_description','Service 3 Description','text','Instant self-tape shortlists & remote auditions.','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(26,'service_3_icon','Service 3 Custom Icon/Image (Optional)','image','','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(27,'service_4_title','Service 4 Title','text','Productions','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(28,'service_4_description','Service 4 Description','text','End-to-end commercial & visual production.','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(29,'service_4_icon','Service 4 Custom Icon/Image (Optional)','image','','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(30,'services_studio_image','Studio Director Chair Image','image','images/castlix-studio.jpg','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(31,'our_work_heading','Our Work Heading','text','Our Work','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(32,'our_work_subtitle','Our Work Subtitle','textarea','Campaigns, films and featured talent projects we’re proud of across India.','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(33,'join_cta_eyebrow','Join CTA Eyebrow','text','Talent Onboarding','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(34,'join_cta_title','Join CTA Title','text','Join CASTLIX','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(35,'join_cta_subtitle','Join CTA Subtitle','textarea','For Models, Actors, Child Artists & Fresh Faces ready for the spotlight.','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(36,'join_cta_btn_text','Join CTA Button Text','text','Register Now','services','2026-12-25 15:50:19','2026-12-25 15:50:19'),(37,'site_logo','Site Logo','image','images/castlix-logo.png','branding','2026-12-25 15:50:19','2026-12-25 15:50:19'),(38,'footer_tagline','Footer Tagline','text','Talent. Vision. Production.','branding','2026-12-25 15:50:19','2026-12-25 15:50:19'),(39,'whatsapp_number','Primary WhatsApp Number (digits with country code)','text','919005004840','contact','2026-12-25 15:50:19','2026-12-25 15:50:19'),(40,'whatsapp_message','Pre-filled WhatsApp Message','textarea','Hello CASTLIX, I would like to enquire about casting and talent.','contact','2026-12-25 15:50:19','2026-12-25 15:50:19'),(41,'contact_email','Contact Email','text','contact.castlix@gmail.com','contact','2026-12-25 15:50:19','2026-12-25 15:50:19'),(42,'contact_phone','Phone Number','text','+91 9005004840','contact','2026-12-25 15:50:19','2026-12-25 15:50:19'),(43,'address','Studio Address','textarea','3rd Floor 308, 21 Vantage, PK Chowk near Life Ville, Pimple Saudagar, Pune','contact','2026-12-25 15:50:19','2026-12-25 15:50:19'),(44,'operating_hours','Operating Hours','text','Mon – Sat, 10:00 AM – 7:30 PM IST','contact','2026-12-25 15:50:19','2026-12-25 15:50:19'),(45,'social_instagram','Instagram URL','url','','social','2026-12-25 15:50:19','2026-12-25 15:50:19'),(46,'social_youtube','YouTube URL','url','','social','2026-12-25 15:50:19','2026-12-25 15:50:19'),(47,'social_facebook','Facebook URL','url','https://www.facebook.com/share/p/1NZkhdXvyQ/','social','2026-12-25 15:50:19','2026-12-25 15:50:19'),(48,'social_linkedin','LinkedIn URL','url','','social','2026-12-25 15:50:19','2026-12-25 15:50:19'),(49,'seo_meta_title','Global Meta Title','text','CASTLIX — Digital Casting Agency & Portfolio Studio in Pune','seo','2026-12-25 15:50:19','2026-12-25 15:50:19'),(50,'seo_meta_description','Global Meta Description','textarea','CASTLIX is Pune’s luxury digital casting agency and portfolio studio at Pimple Saudagar. Your talent. Our spotlight.','seo','2026-12-25 15:50:19','2026-12-25 15:50:19'),(51,'google_site_verification','Google Search Console Verification Code','text','','seo','2026-12-25 15:50:19','2026-12-25 15:50:19'),(52,'google_analytics_id','Google Analytics (GA4) Measurement ID','text','','seo','2026-12-25 15:50:19','2026-12-25 15:50:19'),(53,'clients_heading','Clients Section Heading','text','Our Clients','clients','2026-12-25 15:50:19','2026-12-25 15:50:19'),(54,'clients_autoplay','Enable Clients Autoplay','boolean','1','clients','2026-12-25 15:50:19','2026-12-25 15:50:19'),(55,'clients_interval','Clients Slide Interval (ms)','text','3500','clients','2026-12-25 15:50:19','2026-12-25 15:50:19'),(56,'clients_per_view','Clients Slides Per View (Desktop)','text','4','clients','2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `success_stories`
--

DROP TABLE IF EXISTS `success_stories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `success_stories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `client_brand` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `description` longtext NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `success_stories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `success_stories`
--

LOCK TABLES `success_stories` WRITE;
/*!40000 ALTER TABLE `success_stories` DISABLE KEYS */;
INSERT INTO `success_stories` VALUES (1,'Aurelia Heritage Couture — Autumn Campaign','aurelia-heritage-couture-autumn-campaign','Aurelia Couture','Luxury Fashion Print & Film','https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=1000&q=80','CASTLIX cast 12 editorial models across Mumbai and Delhi for a 4-day palace shoot, delivering cohesive luxury visuals featured across Vogue India and flagship billboards.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'Monsoon Chronicles — Streaming Original Series','monsoon-chronicles-streaming-original-series','CineWave Studios','OTT Web Series','https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1000&q=80','Full ensemble casting of 34 principal and supporting characters completed within 21 days using CASTLIX digital shortlists and self-tape auditions.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'Sparkle Kids Festive Campaign','sparkle-kids-festive-campaign','Kalyan Kids & Festive','National TVC','https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=1000&q=80','End-to-end child talent scouting, parent workshops, and on-set coordination resulting in one of the highest-recalled Diwali commercials of the season.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,'Velocity Pro — Athleisure Launch Film','velocity-pro-athleisure-launch-film','Velocity Active','Commercial Production','https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1000&q=80','Cast 8 athletic models and parkour performers in Bangalore & Mumbai for a high-octane 60-second launch anthem.',1,'2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `success_stories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `talent_galleries`
--

DROP TABLE IF EXISTS `talent_galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `talent_galleries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `talent_profile_id` bigint(20) unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `talent_galleries_talent_profile_id_foreign` (`talent_profile_id`),
  CONSTRAINT `talent_galleries_talent_profile_id_foreign` FOREIGN KEY (`talent_profile_id`) REFERENCES `talent_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `talent_galleries`
--

LOCK TABLES `talent_galleries` WRITE;
/*!40000 ALTER TABLE `talent_galleries` DISABLE KEYS */;
INSERT INTO `talent_galleries` VALUES (1,1,'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,1,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,2,'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,2,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(5,3,'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(6,3,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(7,4,'https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(8,4,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(9,5,'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(10,5,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(11,6,'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(12,6,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(13,7,'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(14,7,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(15,8,'https://images.unsplash.com/photo-1504257432389-52343af06ae3?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(16,8,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(17,9,'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(18,9,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(19,10,'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(20,10,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(21,11,'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(22,11,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(23,12,'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(24,12,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(25,13,'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(26,13,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(27,14,'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(28,14,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(29,15,'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(30,15,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(31,16,'https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=800&q=85',1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(32,16,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',2,'2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `talent_galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `talent_profiles`
--

DROP TABLE IF EXISTS `talent_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `talent_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `category` enum('male_actor','female_actor','male_model','female_model','child_artist') NOT NULL,
  `age` int(10) unsigned NOT NULL,
  `city_id` bigint(20) unsigned NOT NULL,
  `height` varchar(50) DEFAULT NULL,
  `languages` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`languages`)),
  `skills` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`skills`)),
  `bio` text DEFAULT NULL,
  `showreel_url` varchar(255) DEFAULT NULL,
  `cover_photo` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `talent_profiles_slug_unique` (`slug`),
  KEY `talent_profiles_user_id_foreign` (`user_id`),
  KEY `talent_profiles_city_id_foreign` (`city_id`),
  KEY `talent_profiles_category_is_published_index` (`category`,`is_published`),
  KEY `talent_profiles_age_city_id_index` (`age`,`city_id`),
  CONSTRAINT `talent_profiles_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`),
  CONSTRAINT `talent_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `talent_profiles`
--

LOCK TABLES `talent_profiles` WRITE;
/*!40000 ALTER TABLE `talent_profiles` DISABLE KEYS */;
INSERT INTO `talent_profiles` VALUES (1,3,'Ananya Sharma','ananya-sharma','female','female_actor',24,1,'5\'7\"','[\"Hindi\",\"English\",\"Punjabi\"]','[\"Method Acting\",\"Kathak\",\"Voice Modulation\",\"Drama\"]','FTII-trained screen actress featured in acclaimed OTT thrillers and national jewellery campaigns. Strong emotional range and fluent Hindi-English diction.','https://www.youtube.com/watch?v=dQw4w9WgXcQ','https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=800&q=85',1,1,'Ananya Sharma — CASTLIX Representation','FTII-trained screen actress featured in acclaimed OTT thrillers and national jewellery campaigns. Strong emotional range and fluent Hindi-English dict...','2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,NULL,'Meera Nair','meera-nair','female','female_actor',28,2,'5\'6\"','[\"Malayalam\",\"Tamil\",\"Hindi\",\"English\"]','[\"Bharatanatyam\",\"Theatre\",\"Improvisation\"]','Bilingual leading actress working across South Indian cinema and pan-India web originals with 6 years of stage and screen experience.',NULL,'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=85',1,1,'Meera Nair — CASTLIX Representation','Bilingual leading actress working across South Indian cinema and pan-India web originals with 6 years of stage and screen experience.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,NULL,'Tara Sengupta','tara-sengupta','female','female_actor',31,8,'5\'5\"','[\"Bengali\",\"Hindi\",\"English\"]','[\"Classical Singing\",\"Character Roles\",\"Period Drama\"]','Critically acclaimed indie feature film actor known for nuanced character portrayals and period drama performances.',NULL,'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=800&q=85',1,0,'Tara Sengupta — CASTLIX Representation','Critically acclaimed indie feature film actor known for nuanced character portrayals and period drama performances.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,NULL,'Riya Kulkarni','riya-kulkarni','female','female_actor',21,5,'5\'6\"','[\"Marathi\",\"Hindi\",\"English\"]','[\"Comedy Timing\",\"Contemporary Dance\",\"TVCs\"]','Youthful, expressive performer with 15+ digital commercials and Marathi theatre credits.',NULL,'https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?auto=format&fit=crop&w=800&q=85',1,0,'Riya Kulkarni — CASTLIX Representation','Youthful, expressive performer with 15+ digital commercials and Marathi theatre credits.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(5,NULL,'Kabir Malhotra','kabir-malhotra','male','male_actor',29,1,'6\'0\"','[\"Hindi\",\"English\",\"Urdu\"]','[\"Action Choreography\",\"Horse Riding\",\"Intense Drama\"]','Leading OTT actor and former Prithvi Theatre regular, specializing in intense thriller leads and action-driven narratives.','https://www.youtube.com/watch?v=dQw4w9WgXcQ','https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=800&q=85',1,1,'Kabir Malhotra — CASTLIX Representation','Leading OTT actor and former Prithvi Theatre regular, specializing in intense thriller leads and action-driven narratives.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(6,NULL,'Siddharth Iyer','siddharth-iyer','male','male_actor',26,7,'5\'11\"','[\"Tamil\",\"Telugu\",\"Hindi\",\"English\"]','[\"Martial Arts\",\"Guitar\",\"Screenwriting\"]','Dynamic multi-lingual actor featured in major automotive TVCs and streaming romantic dramas.',NULL,'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=85',1,0,'Siddharth Iyer — CASTLIX Representation','Dynamic multi-lingual actor featured in major automotive TVCs and streaming romantic dramas.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(7,NULL,'Devansh Joshi','devansh-joshi','male','male_actor',34,3,'5\'10\"','[\"Hindi\",\"English\",\"Haryanvi\"]','[\"Dialect Coaching\",\"NSD Theatre\",\"Antagonist Roles\"]','National School of Drama alumnus recognized for commanding antagonist and investigative officer roles.',NULL,'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&q=85',1,0,'Devansh Joshi — CASTLIX Representation','National School of Drama alumnus recognized for commanding antagonist and investigative officer roles.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(8,NULL,'Arjun Reddy','arjun-reddy','male','male_actor',23,6,'5\'11\"','[\"Telugu\",\"Hindi\",\"English\"]','[\"Parkour\",\"Freestyle Dance\",\"Youth Leads\"]','Fresh, athletic screen presence suited for college dramas, music videos, and youth lifestyle commercials.',NULL,'https://images.unsplash.com/photo-1504257432389-52343af06ae3?auto=format&fit=crop&w=800&q=85',1,0,'Arjun Reddy — CASTLIX Representation','Fresh, athletic screen presence suited for college dramas, music videos, and youth lifestyle commercials.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(9,NULL,'Zoya Qureshi','zoya-qureshi','female','female_model',22,1,'5\'9\"','[\"Hindi\",\"English\"]','[\"Runway\",\"High-Fashion Editorial\",\"Beauty Campaigns\"]','Lakme Fashion Week runway model and face of multiple luxury couture and skincare editorials.',NULL,'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=800&q=85',1,0,'Zoya Qureshi — CASTLIX Representation','Lakme Fashion Week runway model and face of multiple luxury couture and skincare editorials.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(10,NULL,'Niharika Verma','niharika-verma','female','female_model',25,3,'5\'8\"','[\"Hindi\",\"English\",\"Punjabi\"]','[\"Bridal Couture\",\"Jewellery Print\",\"E-commerce\"]','Premier bridal and heritage jewellery campaign model with extensive print and digital lookbook experience.',NULL,'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=800&q=85',1,0,'Niharika Verma — CASTLIX Representation','Premier bridal and heritage jewellery campaign model with extensive print and digital lookbook experience.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(11,NULL,'Kaveri Patel','kaveri-patel','female','female_model',20,4,'5\'8\"','[\"Gujarati\",\"Hindi\",\"English\"]','[\"Commercial Print\",\"Resort Wear\",\"Fitness Modeling\"]','Emerging editorial and resort-wear model bringing effortless elegance to print and lifestyle commercials.',NULL,'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=800&q=85',1,0,'Kaveri Patel — CASTLIX Representation','Emerging editorial and resort-wear model bringing effortless elegance to print and lifestyle commercials.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(12,NULL,'Vikramaditya Singh','vikramaditya-singh','male','male_model',26,3,'6\'2\"','[\"Hindi\",\"English\"]','[\"Menswear Couture\",\"Watch & Luxury Print\",\"Runway\"]','Top menswear editorial and sherwani campaign model featured across GQ India and India Couture Week.',NULL,'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=800&q=85',1,0,'Vikramaditya Singh — CASTLIX Representation','Top menswear editorial and sherwani campaign model featured across GQ India and India Couture Week.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(13,NULL,'Neil D’Souza','neil-dsouza','male','male_model',24,1,'6\'1\"','[\"English\",\"Hindi\",\"Konkani\"]','[\"Athleisure\",\"Streetwear\",\"TVC Commercials\"]','Commercial fitness and streetwear model partnered with leading global sportswear brands.',NULL,'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=800&q=85',1,0,'Neil D’Souza — CASTLIX Representation','Commercial fitness and streetwear model partnered with leading global sportswear brands.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(14,NULL,'Aadhya Kapoor','aadhya-kapoor','female','child_artist',7,1,'4\'1\"','[\"Hindi\",\"English\"]','[\"Expressive Dialogue\",\"Classical Dance\",\"Print Shoots\"]','Spontaneous and camera-friendly child artist seen in 8+ national FMCG and festive jewellery television commercials.',NULL,'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=800&q=85',1,1,'Aadhya Kapoor — CASTLIX Representation','Spontaneous and camera-friendly child artist seen in 8+ national FMCG and festive jewellery television commercials.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(15,NULL,'Vivaan Khanna','vivaan-khanna','male','child_artist',10,2,'4\'6\"','[\"English\",\"Hindi\",\"Kannada\"]','[\"Memory & Monologues\",\"Cricket\",\"Voiceover\"]','Confident young performer with strong comedic timing and experience in family web series and ed-tech ads.',NULL,'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?auto=format&fit=crop&w=800&q=85',1,0,'Vivaan Khanna — CASTLIX Representation','Confident young performer with strong comedic timing and experience in family web series and ed-tech ads.','2026-12-25 15:50:19','2026-12-25 15:50:19'),(16,NULL,'Ira Deshpande','ira-deshpande','female','child_artist',14,5,'5\'1\"','[\"Marathi\",\"Hindi\",\"English\"]','[\"Teen Drama\",\"Swimming\",\"Theatre\"]','Teen actor experienced in coming-of-age streaming shows and regional feature films.',NULL,'https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=800&q=85',1,0,'Ira Deshpande — CASTLIX Representation','Teen actor experienced in coming-of-age streaming shows and regional feature films.','2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `talent_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team_members`
--

DROP TABLE IF EXISTS `team_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `team_members` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_members`
--

LOCK TABLES `team_members` WRITE;
/*!40000 ALTER TABLE `team_members` DISABLE KEYS */;
INSERT INTO `team_members` VALUES (1,'Aarav Mehra','Founder & Chief Casting Director','Pune','Leads feature film, OTT original, and flagship brand casting from our Pimple Saudagar, Pune studio with over 14 years of casting direction experience.','https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=700&q=80',NULL,1,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'Nandini Kapoor','Head of Fashion & Model Division','Pune / Mumbai','Curates editorial, runway, and luxury couture campaigns for India’s foremost fashion houses and magazines.','https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=80',NULL,2,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'Vikramaditya Rao','Executive Producer — TVCs & OTT','Pune / Bangalore','Oversees national commercial productions, regional talent scouting, and look-test operations.','https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=700&q=80',NULL,3,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(4,'Simran Sethi','Child Talent & Workshop Lead','Pune','Directs on-camera confidence workshops and safe, parent-supervised auditions for child artists at our Pune studio.','https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=700&q=80',NULL,4,1,'2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `team_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_name` varchar(255) NOT NULL,
  `role_company` varchar(255) DEFAULT NULL,
  `quote` text NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Rhea Deshmukh','Creative Producer, Pune Brand Studio','CASTLIX made our casting process seamless and professional.','https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=500&q=80',1,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'Vikram Malhotra','Executive Producer, CineWave Studios','From curated digital shortlists to final look tests, the precision and speed of the CASTLIX team elevated our entire OTT series production.','https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=500&q=80',2,1,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'Anjali Singhania','Creative Director, Aurelia Couture','Every model we booked through CASTLIX brought editorial poise and camera readiness to our luxury festive campaign.','https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=500&q=80',3,1,'2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','casting_director','talent') NOT NULL DEFAULT 'talent',
  `company_name` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Aarav Mehra (Admin)','admin@castlix.com','+91 98200 11111',NULL,'$2y$12$dMZMABdoZpzrDSfiOg24hOGfUFJcSc/wPvimjFMjzijKJ5DycLVBW','admin',NULL,1,NULL,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(2,'Rohan Deshmukh','director@castlix.com','+91 98200 22222',NULL,'$2y$12$ALV/NhxaFzl2zysSsoM83upgsnD/9/oZkKZiqABy4yLQJBAKcexL.','casting_director','Dharma & Co. Productions',1,NULL,'2026-12-25 15:50:19','2026-12-25 15:50:19'),(3,'Ananya Sharma','talent@castlix.com','+91 98200 33333',NULL,'$2y$12$/0ZmeEQSgy/35viyzqB8oOWToQSY.62tSds9WjXRQS5J3ee1zwEOS','talent',NULL,1,NULL,'2026-12-25 15:50:19','2026-12-25 15:50:19');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'castlix'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-25 21:20:20
