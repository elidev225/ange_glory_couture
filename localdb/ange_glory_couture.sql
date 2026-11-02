-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Nov 02, 2026 at 03:34 PM
-- Server version: 8.0.44
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ange_glory_couture`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `subject_type`, `subject_id`, `description`, `created_at`) VALUES
(1, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-17 20:47:24'),
(2, 1, 'updated', NULL, NULL, 'Paramètres du site modifiés', '2026-10-17 20:56:02'),
(3, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-17 21:00:29'),
(4, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-17 21:10:34'),
(5, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-17 21:13:36'),
(6, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-17 22:39:33'),
(7, 1, 'updated', 'App\\Models\\ProductCollection', 2, 'Collection modifiée : Mariée', '2026-10-17 22:40:49'),
(8, 1, 'updated', 'App\\Models\\ProductCollection', 1, 'Collection modifiée : Nouveautés', '2026-10-17 22:41:04'),
(9, 1, 'updated', 'App\\Models\\Product', 1, 'Modèle modifié : Robe Aurore (exemple)', '2026-10-17 22:50:19'),
(10, 1, 'updated', 'App\\Models\\Product', 2, 'Modèle modifié : Robe Céleste (exemple)', '2026-10-17 22:50:52'),
(11, 1, 'updated', 'App\\Models\\Product', 2, 'Modèle modifié : Robe Céleste (exemple)', '2026-10-17 22:51:04'),
(12, 1, 'updated', 'App\\Models\\Product', 3, 'Modèle modifié : Ensemble Iris (exemple)', '2026-10-17 22:51:36'),
(13, 1, 'updated', 'App\\Models\\Product', 3, 'Modèle modifié : Ensemble Iris (exemple)', '2026-10-17 22:51:41'),
(14, 1, 'updated', 'App\\Models\\Product', 4, 'Modèle modifié : Robe Lumière (exemple)', '2026-10-17 22:52:12'),
(15, 1, 'updated', 'App\\Models\\ProductCollection', 1, 'Collection modifiée : Nouveautés', '2026-10-17 22:53:14'),
(16, 1, 'updated', 'App\\Models\\ProductCollection', 2, 'Collection modifiée : Mariée', '2026-10-17 22:53:40'),
(17, 1, 'updated', 'App\\Models\\ProductCollection', 3, 'Collection modifiée : Soirée', '2026-10-17 22:53:59'),
(18, 1, 'updated', 'App\\Models\\ProductCollection', 4, 'Collection modifiée : Cocktail', '2026-10-17 22:57:03'),
(19, 1, 'updated', 'App\\Models\\ProductCollection', 4, 'Collection modifiée : Cocktail', '2026-10-17 22:59:15'),
(20, 1, 'updated', NULL, NULL, 'Paramètres du site modifiés', '2026-10-17 23:04:14'),
(21, 1, 'updated', 'App\\Models\\ProductCollection', 1, 'Collection modifiée : Nouveautés', '2026-10-17 23:07:03'),
(22, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-17 23:26:15'),
(23, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-18 00:32:18'),
(24, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-18 12:05:14'),
(25, 1, 'updated', 'App\\Models\\CustomRequest', 1, 'Demande sur mesure de Test : Nouvelle', '2026-10-18 12:07:51'),
(26, 1, 'updated', 'App\\Models\\CustomRequest', 1, 'Demande sur mesure de Test : Nouvelle', '2026-10-18 12:07:59'),
(27, 1, 'updated', 'App\\Models\\CustomRequest', 1, 'Demande sur mesure de Test : Acceptée', '2026-10-18 12:08:15'),
(28, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-18 21:18:02'),
(29, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-19 14:38:13'),
(30, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-25 13:17:43'),
(31, 1, 'login', NULL, NULL, 'Connexion à l’admin', '2026-10-25 13:23:01');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('ange-glory-couture-cache-50163ba21522b31c5616f2f28f6f557a', 'i:2;', 1792420723),
('ange-glory-couture-cache-50163ba21522b31c5616f2f28f6f557a:timer', 'i:1792420723;', 1792420723),
('ange-glory-couture-cache-593d2a5a0d6391349f4c2cfa0f4b33e9', 'i:1;', 1792934323),
('ange-glory-couture-cache-593d2a5a0d6391349f4c2cfa0f4b33e9:timer', 'i:1792934323;', 1792934323),
('ange-glory-couture-cache-6165c5242c83564f077fbd61feb6cd04', 'i:1;', 1792358342),
('ange-glory-couture-cache-6165c5242c83564f077fbd61feb6cd04:timer', 'i:1792358342;', 1792358342),
('ange-glory-couture-cache-b637d283f3de52671ed164dce6934844', 'i:1;', 1792934641),
('ange-glory-couture-cache-b637d283f3de52671ed164dce6934844:timer', 'i:1792934641;', 1792934641),
('ange-glory-couture-cache-site-settings', 'a:31:{s:13:\"contact.email\";s:26:\"angeglorycouture@gmail.com\";s:13:\"contact.phone\";s:0:\"\";s:16:\"contact.whatsapp\";s:0:\"\";s:15:\"contact.address\";a:2:{s:2:\"en\";s:29:\"Studio in Quebec City, Canada\";s:2:\"fr\";s:26:\"Atelier à Québec, Canada\";}s:13:\"contact.hours\";a:2:{s:2:\"en\";s:32:\"Monday to Friday · 9 am to 5 pm\";s:2:\"fr\";s:32:\"Lundi au vendredi · 9 h à 17 h\";}s:25:\"notifications.admin_email\";s:26:\"angeglorycouture@gmail.com\";s:15:\"social.facebook\";s:0:\"\";s:16:\"social.instagram\";s:0:\"\";s:13:\"social.tiktok\";s:0:\"\";s:14:\"social.youtube\";s:0:\"\";s:16:\"social.pinterest\";s:0:\"\";s:17:\"home.announcement\";a:2:{s:2:\"en\";s:52:\"Free consultation by appointment · Studio in Canada\";s:2:\"fr\";s:58:\"Consultation gratuite sur rendez-vous · Atelier au Canada\";}s:16:\"home.hero_kicker\";a:2:{s:2:\"en\";s:33:\"Made-to-measure couture · Canada\";s:2:\"fr\";s:28:\"Couture sur mesure · Canada\";}s:15:\"home.hero_title\";a:2:{s:2:\"en\";s:64:\"Reveal your radiance for the most beautiful moments of your life\";s:2:\"fr\";s:63:\"Révélez votre éclat pour les plus beaux moments de votre vie\";}s:14:\"home.hero_text\";a:2:{s:2:\"en\";s:129:\"We create made-to-measure pieces that help women feel valued, confident and radiant at the most important moments of their lives.\";s:2:\"fr\";s:163:\"Nous créons des pièces sur mesure qui permettent aux femmes de se sentir valorisées, confiantes et rayonnantes lors des moments les plus importants de leur vie.\";}s:15:\"home.hero_image\";s:49:\"site/mwKQKN9xA2gIAmRPkw7W0DpT5SEMjYDTkMs9c7uF.jpg\";s:15:\"home.hero_video\";N;s:12:\"home.marquee\";a:2:{s:2:\"en\";s:62:\"Made to measure, Bridal, Evening, Cocktail, Ceremony, Handmade\";s:2:\"fr\";s:62:\"Sur mesure, Mariage, Soirée, Cocktail, Cérémonie, Fait main\";}s:10:\"home.quote\";a:2:{s:2:\"en\";s:140:\"Every woman deserves a piece that reflects who she is: designed for her, fitted to her, and making her shine on the day all eyes are on her.\";s:2:\"fr\";s:161:\"Chaque femme mérite une pièce qui lui ressemble : pensée pour elle, ajustée à elle, et qui la fait rayonner le jour où tous les regards se posent sur elle.\";}s:17:\"home.quote_author\";a:2:{s:2:\"en\";s:32:\"Ange Glory, founder and designer\";s:2:\"fr\";s:36:\"Ange Glory, fondatrice et créatrice\";}s:21:\"home.studio_video_url\";s:0:\"\";s:16:\"home.studio_text\";a:2:{s:2:\"en\";s:49:\"Every stitch, every adjustment, designed for you.\";s:2:\"fr\";s:50:\"Chaque point, chaque ajustement, pensé pour vous.\";}s:11:\"about.title\";a:2:{s:2:\"en\";s:9:\"Our story\";s:2:\"fr\";s:14:\"Notre histoire\";}s:10:\"about.body\";a:2:{s:2:\"en\";s:354:\"Ange Glory is a fashion designer and the founder of Ange Glory Couture.\r\n\r\nHer mission: to celebrate women and give them confidence through high-end, made-to-measure evening and ceremony wear.\r\n\r\nFrom the consultation to the fittings, every piece is designed for the woman who will wear it, with carefully chosen fabrics and constant attention to detail.\";s:2:\"fr\";s:374:\"Ange Glory est créatrice de mode et fondatrice d\'Ange Glory Couture.\r\n\r\nSa mission : valoriser les femmes et leur donner confiance grâce à des tenues de soirée et de cérémonie haut de gamme, conçues sur mesure.\r\n\r\nDe la consultation aux essayages, chaque pièce est pensée pour celle qui la portera, avec des tissus choisis avec soin et un souci du détail constant.\";}s:11:\"about.image\";s:49:\"site/rYIWzSENVL5BNNiqrJWNpM1UytF9PDOdorXpk63x.jpg\";s:18:\"search.suggestions\";a:2:{s:2:\"en\";s:46:\"Wedding dress, Evening, Cocktail, New arrivals\";s:2:\"fr\";s:47:\"Robe de mariée, Soirée, Cocktail, Nouveautés\";}s:22:\"whatsapp.order_message\";a:2:{s:2:\"en\";s:114:\"Hello Ange Glory, I just placed order :reference for the “:model” design. I would like to discuss it with you.\";s:2:\"fr\";s:127:\"Bonjour Ange Glory, je viens de passer la commande :reference pour le modèle « :model ». J’aimerais en discuter avec vous.\";}s:24:\"whatsapp.general_message\";a:2:{s:2:\"en\";s:56:\"Hello Ange Glory, I am contacting you from your website.\";s:2:\"fr\";s:55:\"Bonjour Ange Glory, je vous contacte depuis votre site.\";}s:13:\"process.steps\";a:4:{i:0;a:2:{s:4:\"text\";a:2:{s:2:\"en\";s:53:\"We talk about your event, your style and your wishes.\";s:2:\"fr\";s:66:\"Nous échangeons sur votre événement, votre style et vos envies.\";}s:5:\"title\";a:2:{s:2:\"en\";s:17:\"Free consultation\";s:2:\"fr\";s:21:\"Consultation gratuite\";}}i:1;a:2:{s:4:\"text\";a:2:{s:2:\"en\";s:76:\"Ange Glory sketches your piece and guides you through the choice of fabrics.\";s:2:\"fr\";s:74:\"Ange Glory dessine votre pièce et vous guide dans le choix des matières.\";}s:5:\"title\";a:2:{s:2:\"en\";s:29:\"Sketches and fabric selection\";s:2:\"fr\";s:27:\"Croquis et choix des tissus\";}}i:2;a:2:{s:4:\"text\";a:2:{s:2:\"en\";s:66:\"Every detail is adjusted to your measurements until it is perfect.\";s:2:\"fr\";s:67:\"Chaque détail est ajusté à vos mesures jusqu’à la perfection.\";}s:5:\"title\";a:2:{s:2:\"en\";s:8:\"Fittings\";s:2:\"fr\";s:9:\"Essayages\";}}i:3;a:2:{s:4:\"text\";a:2:{s:2:\"en\";s:54:\"Your one-of-a-kind piece is ready for your big moment.\";s:2:\"fr\";s:55:\"Votre pièce unique est prête pour votre grand moment.\";}s:5:\"title\";a:2:{s:2:\"en\";s:19:\"Pick-up or delivery\";s:2:\"fr\";s:20:\"Retrait ou livraison\";}}}s:9:\"faq.items\";a:3:{i:0;a:2:{s:1:\"a\";a:2:{s:2:\"en\";s:99:\"Usually several weeks depending on the design. The exact timeline is given during the consultation.\";s:2:\"fr\";s:114:\"Comptez en général plusieurs semaines selon le modèle. Le délai exact vous est donné lors de la consultation.\";}s:1:\"q\";a:2:{s:2:\"en\";s:43:\"How long does a made-to-measure piece take?\";s:2:\"fr\";s:56:\"Combien de temps faut-il pour une création sur mesure ?\";}}i:1;a:2:{s:1:\"a\";a:2:{s:2:\"en\";s:68:\"Yes, the first consultation is free, at the studio or by video call.\";s:2:\"fr\";s:72:\"Non, la première consultation est gratuite, à l’atelier ou en visio.\";}s:1:\"q\";a:2:{s:2:\"en\";s:25:\"Is the consultation free?\";s:2:\"fr\";s:34:\"La consultation est-elle payante ?\";}}i:2;a:2:{s:1:\"a\";a:2:{s:2:\"en\";s:121:\"Every piece is unique: the price depends on the design, fabrics and finishes. You receive a quote after the consultation.\";s:2:\"fr\";s:139:\"Chaque pièce est unique : le prix dépend du modèle, des tissus et des finitions choisis. Un devis vous est remis après la consultation.\";}s:1:\"q\";a:2:{s:2:\"en\";s:29:\"Why are prices not displayed?\";s:2:\"fr\";s:45:\"Pourquoi les prix ne sont-ils pas affichés ?\";}}}s:3:\"seo\";a:6:{s:4:\"home\";a:2:{s:5:\"title\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}s:11:\"description\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}}s:5:\"about\";a:2:{s:5:\"title\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}s:11:\"description\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}}s:5:\"posts\";a:2:{s:5:\"title\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}s:11:\"description\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}}s:7:\"contact\";a:2:{s:5:\"title\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}s:11:\"description\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}}s:7:\"process\";a:2:{s:5:\"title\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}s:11:\"description\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}}s:11:\"collections\";a:2:{s:5:\"title\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}s:11:\"description\";a:2:{s:2:\"en\";s:0:\"\";s:2:\"fr\";s:0:\"\";}}}}', 2107685647);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `collections`
--

CREATE TABLE `collections` (
  `id` bigint UNSIGNED NOT NULL,
  `name` json NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` json DEFAULT NULL,
  `cover_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `is_highlighted` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `collections`
--

INSERT INTO `collections` (`id`, `name`, `slug`, `description`, `cover_path`, `video_url`, `is_published`, `is_highlighted`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, '{\"en\": \"New arrivals\", \"fr\": \"Nouveautés\"}', 'nouveautes', '{\"en\": \"Pure elegance. Flowing, luminous dresses designed for weddings, ceremonies and grand celebrations.\\r\\n\\r\\nDrapes, lace and clean silhouettes: every piece can be adapted to your figure, in length, fabric, colour and every last detail.\", \"fr\": \"L’élégance à l’état pur. Des robes fluides et lumineuses, pensées pour les mariages, les cérémonies et les grandes célébrations.\\r\\n\\r\\nDrapés, dentelles et silhouettes épurées : chaque pièce peut être adaptée à votre silhouette, en longueur, en tissu, en couleur et dans ses moindres détails.\"}', 'collections/1dEnVtqCvO02i5RsGq4DPEEgKK428sSpZuv3u9sj.jpg', NULL, 1, 1, 0, '2026-10-17 19:07:50', '2026-10-17 23:07:03'),
(2, '{\"en\": \"Bridal\", \"fr\": \"Mariée\"}', 'mariee', '{\"en\": \"\", \"fr\": \"\"}', 'collections/ulvzHgir3QmUm72K88bFh0rIaF0zDDC4oHaN4hQi.jpg', NULL, 1, 0, 1, '2026-10-17 19:07:50', '2026-10-17 23:07:03'),
(3, '{\"en\": \"Evening\", \"fr\": \"Soirée\"}', 'soiree', '{\"en\": \"\", \"fr\": \"\"}', 'collections/gHgupV48dcc16lJF1jwM4k3AFjm0NbgLGe13ILVK.jpg', NULL, 1, 0, 2, '2026-10-17 19:07:50', '2026-10-17 23:07:03'),
(4, '{\"en\": \"Cocktail\", \"fr\": \"Cocktail\"}', 'cocktail', '{\"en\": \"\", \"fr\": \"\"}', 'collections/HZFFPVBcaz8wjCrKPxTca7sLW6Mp2U7L3PUusTIK.jpg', NULL, 1, 0, 3, '2026-10-17 19:07:50', '2026-10-17 23:07:03');

-- --------------------------------------------------------

--
-- Table structure for table `collection_product`
--

CREATE TABLE `collection_product` (
  `collection_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `collection_product`
--

INSERT INTO `collection_product` (`collection_id`, `product_id`, `sort_order`) VALUES
(1, 1, 0),
(1, 2, 1),
(2, 1, 0),
(3, 2, 0),
(3, 3, 0),
(3, 4, 0),
(4, 3, 0),
(4, 4, 0);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unread',
  `locale` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `locale` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `custom_requests`
--

CREATE TABLE `custom_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `customer_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occasion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `locale` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `custom_requests`
--

INSERT INTO `custom_requests` (`id`, `customer_id`, `name`, `email`, `phone`, `occasion`, `event_date`, `description`, `status`, `admin_notes`, `locale`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Test', 'test@email.com', '099900998', 'Mariage', '2026-10-31', 'Test', 'accepted', 'Note teste le client veux', 'fr', '2026-10-18 12:06:45', '2026-10-18 12:08:15');

-- --------------------------------------------------------

--
-- Table structure for table `custom_request_attachments`
--

CREATE TABLE `custom_request_attachments` (
  `id` bigint UNSIGNED NOT NULL,
  `custom_request_id` bigint UNSIGNED NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `custom_request_attachments`
--

INSERT INTO `custom_request_attachments` (`id`, `custom_request_id`, `path`, `original_name`, `created_at`, `updated_at`) VALUES
(1, 1, 'custom-requests/IY3PxpJfF3RHcXl9AMcXmcjEp2EqI57hZFYrgFtY.jpg', 'IMG_0062.jpeg', '2026-10-18 12:06:45', '2026-10-18 12:06:45');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_codes`
--

CREATE TABLE `login_codes` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `expires_at` timestamp NOT NULL,
  `consumed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_codes`
--

INSERT INTO `login_codes` (`id`, `email`, `code_hash`, `attempts`, `expires_at`, `consumed_at`, `created_at`, `updated_at`) VALUES
(1, 'kouadioelise69@gmail.com', '$2y$12$1JWwjHdeznCY7KxdNo3H8OPQSd21B.aPU4sw91UW2meUG1wwRCLOq', 0, '2026-10-18 12:25:28', NULL, '2026-10-18 12:10:28', '2026-10-18 12:10:28');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_17_184600_create_customers_table', 1),
(5, '2026_10_17_184601_create_login_codes_table', 1),
(6, '2026_10_17_184602_create_product_collections_table', 1),
(7, '2026_10_17_184603_create_products_table', 1),
(8, '2026_10_17_184604_create_product_images_table', 1),
(9, '2026_10_17_184605_create_posts_table', 1),
(10, '2026_10_17_184606_create_post_images_table', 1),
(11, '2026_10_17_184607_create_testimonials_table', 1),
(12, '2026_10_17_184608_create_contact_messages_table', 1),
(13, '2026_10_17_184609_create_custom_requests_table', 1),
(14, '2026_10_17_184610_create_custom_request_attachments_table', 1),
(15, '2026_10_17_184611_create_orders_table', 1),
(16, '2026_10_17_184612_create_order_status_changes_table', 1),
(17, '2026_10_17_184613_create_whatsapp_clicks_table', 1),
(18, '2026_10_17_184614_create_visits_table', 1),
(19, '2026_10_17_184615_create_settings_table', 1),
(20, '2026_10_17_184616_create_activity_logs_table', 1),
(21, '2026_10_17_184617_add_role_to_users_table', 1),
(22, '2026_10_17_184618_create_collection_product_table', 1),
(23, '2026_10_17_230201_add_sort_order_to_collection_product_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `event_date` date DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `locale` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `whatsapp_opened_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_status_changes`
--

CREATE TABLE `order_status_changes` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `from_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `customer_notified` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint UNSIGNED NOT NULL,
  `title` json NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` json DEFAULT NULL,
  `body` json DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `slug`, `excerpt`, `body`, `event_date`, `location`, `cover_path`, `video_url`, `is_published`, `created_at`, `updated_at`) VALUES
(1, '{\"en\": \"Runway show (example)\", \"fr\": \"Défilé (exemple)\"}', 'defile-exemple', '{\"en\": \"Example news item to replace from the admin.\", \"fr\": \"Actualité d’exemple à remplacer depuis l’admin.\"}', '{\"en\": \"Tell the story of the event here, add photos and a video.\", \"fr\": \"Racontez ici l’événement, ajoutez des photos et une vidéo.\"}', '2026-10-03', 'Québec', NULL, NULL, 1, '2026-10-17 19:07:50', '2026-10-17 19:07:50');

-- --------------------------------------------------------

--
-- Table structure for table `post_images`
--

CREATE TABLE `post_images` (
  `id` bigint UNSIGNED NOT NULL,
  `post_id` bigint UNSIGNED NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` json NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` json DEFAULT NULL,
  `fabrics` json DEFAULT NULL,
  `colors` json DEFAULT NULL,
  `lead_time` json DEFAULT NULL,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `views_count` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `fabrics`, `colors`, `lead_time`, `video_url`, `is_published`, `is_featured`, `sort_order`, `views_count`, `created_at`, `updated_at`) VALUES
(1, '{\"en\": \"Aurore dress (example)\", \"fr\": \"Robe Aurore (exemple)\"}', 'robe-aurore-exemple', '{\"en\": \"Example design, to be replaced with a real creation from the admin.\", \"fr\": \"Modèle d’exemple à remplacer par une vraie création depuis l’admin.\"}', '{\"en\": \"Satin, lace\", \"fr\": \"Satin, dentelle\"}', '{\"en\": \"\", \"fr\": \"\"}', '{\"en\": \"\", \"fr\": \"\"}', NULL, 1, 1, 0, 4, '2026-10-17 19:07:50', '2026-10-18 11:57:38'),
(2, '{\"en\": \"Céleste dress (example)\", \"fr\": \"Robe Céleste (exemple)\"}', 'robe-celeste-exemple', '{\"en\": \"Example design, to be replaced with a real creation from the admin.\", \"fr\": \"Modèle d’exemple à remplacer par une vraie création depuis l’admin.\"}', '{\"en\": \"Satin, lace\", \"fr\": \"Satin, dentelle\"}', '{\"en\": \"\", \"fr\": \"\"}', '{\"en\": \"\", \"fr\": \"\"}', NULL, 1, 1, 1, 1, '2026-10-17 19:07:50', '2026-10-17 23:37:07'),
(3, '{\"en\": \"Iris set (example)\", \"fr\": \"Ensemble Iris (exemple)\"}', 'ensemble-iris-exemple', '{\"en\": \"Example design, to be replaced with a real creation from the admin.\", \"fr\": \"Modèle d’exemple à remplacer par une vraie création depuis l’admin.\"}', '{\"en\": \"Satin, lace\", \"fr\": \"Satin, dentelle\"}', '{\"en\": \"\", \"fr\": \"\"}', '{\"en\": \"\", \"fr\": \"\"}', NULL, 1, 1, 2, 2, '2026-10-17 19:07:50', '2026-10-18 12:09:40'),
(4, '{\"en\": \"Lumière dress (example)\", \"fr\": \"Robe Lumière (exemple)\"}', 'robe-lumiere-exemple', '{\"en\": \"Example design, to be replaced with a real creation from the admin.\", \"fr\": \"Modèle d’exemple à remplacer par une vraie création depuis l’admin.\"}', '{\"en\": \"Satin, lace\", \"fr\": \"Satin, dentelle\"}', '{\"en\": \"\", \"fr\": \"\"}', '{\"en\": \"\", \"fr\": \"\"}', NULL, 1, 1, 3, 1, '2026-10-17 19:07:50', '2026-10-17 23:37:18');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `path`, `is_primary`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'products/h9WV84RcKwFnkrwVmOl1Ttaz06NJAgi1at3RIfwC.jpg', 1, 1, '2026-10-17 22:50:19', '2026-10-17 22:50:19'),
(2, 1, 'products/YJs6pmU735nQ0jg0B6yONVILPW1wDspPC4fVqltM.jpg', 0, 2, '2026-10-17 22:50:19', '2026-10-17 22:50:19'),
(3, 2, 'products/OfwtM5EFmDEfzVJ392D4pPQ6kS3ODltOjMxpkGcu.jpg', 0, 1, '2026-10-17 22:50:52', '2026-10-17 22:51:04'),
(4, 2, 'products/ipDhc7VOknulA9zUU3VUbyeI2eBV1Zus1QGqJ1TR.jpg', 1, 2, '2026-10-17 22:50:52', '2026-10-17 22:51:04'),
(5, 2, 'products/0XxkInQOpP1bkToZJdNshutREgaPDQW7Re7FFe7P.jpg', 0, 3, '2026-10-17 22:50:52', '2026-10-17 22:51:04'),
(6, 2, 'products/WpAIuxqB9JSpZ3fJkv5VgKodMWuO4LuhWNOaEfu5.jpg', 0, 4, '2026-10-17 22:50:52', '2026-10-17 22:51:04'),
(7, 3, 'products/GGBidTwmzxj0OH4MBjTMo9tPP7supBXLcXq3SwcT.jpg', 1, 1, '2026-10-17 22:51:36', '2026-10-17 22:51:41'),
(8, 3, 'products/UXcIK8tivtGCPdBtASbGSSs173fdMCAL1RqiFAzc.jpg', 0, 2, '2026-10-17 22:51:36', '2026-10-17 22:51:41'),
(9, 4, 'products/mkGSbjekuWKXTM1FOWBtAdUO0UVCBh5zpePzxb1p.jpg', 1, 1, '2026-10-17 22:52:12', '2026-10-17 22:52:12'),
(10, 4, 'products/1Mc13RxtlnuYOrZ7GIckRneYykt0fjjK2BffJnDW.jpg', 0, 2, '2026-10-17 22:52:12', '2026-10-17 22:52:12');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5Ih5TkLtY03n6Lb0fh4J3WCtFiHIymLND0HWuJeB', NULL, '192.168.2.14', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.0.1 Safari/605.1.15', 'eyJfdG9rZW4iOiJqV3p6aDF1ZTZ3eDJBN29WRjJSRlVUSzFJUzFsYXcyOWVzYjBRb0JRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMi4xMzo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1793020974),
('CJaE0RaDpkBmgqUiAVlVVDt6P6F0uqXa33e829Y9', 1, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.6.2 Safari/605.1.15', 'eyJfdG9rZW4iOiIzUTBVdUo4YkFpaVhyeUw0QVB0UUF2UFJCZWZHOENVTmN6dGRqd1JuIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1792985429),
('fBPM1OqDhAbVwGqRk9Fa5eIJdvofT9DM6GoKNWH9', NULL, '192.168.2.20', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_1) AppleWebKit/601.2.4 (KHTML, like Gecko) Version/9.0.1 Safari/601.2.4 facebookexternalhit/1.1 Facebot Twitterbot/1.0', 'eyJfdG9rZW4iOiJqTFozb2xSeWJXcDVpSU9Ec1Iza1NlOWVCc2c2UnV1bUVubUl3aVpWIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMi4xMzo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1792985114),
('oJcv5yQyllXxuN0Di4LuS8BhRq41vkmt8hhBd46c', NULL, '192.168.2.14', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_1) AppleWebKit/601.2.4 (KHTML, like Gecko) Version/9.0.1 Safari/601.2.4 facebookexternalhit/1.1 Facebot Twitterbot/1.0', 'eyJfdG9rZW4iOiJOdm1adjc2ZEZtWUxDanZSU0JCNmRRQmZ3bjM2RDlJYTNkTkJHbEozIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMi4xMzo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1793020818),
('rsVsULCibcSFNj7V7lLN95aWQQhENtqs33zt0KjQ', NULL, '192.168.2.20', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'eyJfdG9rZW4iOiJpRTF5eGlmOFhvMXg3MGRLSTJEUWU4cFpRRjlOeWRGaGl1aUp1eXg5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMi4xMzo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1792994021),
('TG8bbRcUNZGS8aPVeD5vGJNITB58PDoxDkljJkf1', NULL, '192.168.2.13', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_1) AppleWebKit/601.2.4 (KHTML, like Gecko) Version/9.0.1 Safari/601.2.4 facebookexternalhit/1.1 Facebot Twitterbot/1.0', 'eyJfdG9rZW4iOiJibTFOam9PTGhtclllQmt6U3JZS3FpRmhDMjRydGlFdUNYdklpbnpYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMi4xMzo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1793322871),
('YBchc1yFiAPxy2rj3CiYR7ZJwapJ2QlJhrHxPMXv', 1, '192.168.2.20', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.6.1 Mobile/15E148 Safari/604.1', 'eyJfdG9rZW4iOiJ0YlpJVVEyTkNQSVlCVEtPQjFyWENZZWE1eFp5SDB2SmkyaWcxbWJYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMi4xMzo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1792985121);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'contact.email', '\"angeglorycouture@gmail.com\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(2, 'contact.phone', '\"\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(3, 'contact.whatsapp', '\"\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(4, 'contact.address', '{\"en\": \"Studio in Quebec City, Canada\", \"fr\": \"Atelier à Québec, Canada\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(5, 'contact.hours', '{\"en\": \"Monday to Friday · 9 am to 5 pm\", \"fr\": \"Lundi au vendredi · 9 h à 17 h\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(6, 'notifications.admin_email', '\"angeglorycouture@gmail.com\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(7, 'social.facebook', '\"\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(8, 'social.instagram', '\"\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(9, 'social.tiktok', '\"\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(10, 'social.youtube', '\"\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(11, 'social.pinterest', '\"\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(12, 'home.announcement', '{\"en\": \"Free consultation by appointment · Studio in Canada\", \"fr\": \"Consultation gratuite sur rendez-vous · Atelier au Canada\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(13, 'home.hero_kicker', '{\"en\": \"Made-to-measure couture · Canada\", \"fr\": \"Couture sur mesure · Canada\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(14, 'home.hero_title', '{\"en\": \"Reveal your radiance for the most beautiful moments of your life\", \"fr\": \"Révélez votre éclat pour les plus beaux moments de votre vie\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(15, 'home.hero_text', '{\"en\": \"We create made-to-measure pieces that help women feel valued, confident and radiant at the most important moments of their lives.\", \"fr\": \"Nous créons des pièces sur mesure qui permettent aux femmes de se sentir valorisées, confiantes et rayonnantes lors des moments les plus importants de leur vie.\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(16, 'home.hero_image', '\"site/mwKQKN9xA2gIAmRPkw7W0DpT5SEMjYDTkMs9c7uF.jpg\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(17, 'home.hero_video', NULL, '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(18, 'home.marquee', '{\"en\": \"Made to measure, Bridal, Evening, Cocktail, Ceremony, Handmade\", \"fr\": \"Sur mesure, Mariage, Soirée, Cocktail, Cérémonie, Fait main\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(19, 'home.quote', '{\"en\": \"Every woman deserves a piece that reflects who she is: designed for her, fitted to her, and making her shine on the day all eyes are on her.\", \"fr\": \"Chaque femme mérite une pièce qui lui ressemble : pensée pour elle, ajustée à elle, et qui la fait rayonner le jour où tous les regards se posent sur elle.\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(20, 'home.quote_author', '{\"en\": \"Ange Glory, founder and designer\", \"fr\": \"Ange Glory, fondatrice et créatrice\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(21, 'home.studio_video_url', '\"\"', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(22, 'home.studio_text', '{\"en\": \"Every stitch, every adjustment, designed for you.\", \"fr\": \"Chaque point, chaque ajustement, pensé pour vous.\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(23, 'about.title', '{\"en\": \"Our story\", \"fr\": \"Notre histoire\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(24, 'about.body', '{\"en\": \"Ange Glory is a fashion designer and the founder of Ange Glory Couture.\\r\\n\\r\\nHer mission: to celebrate women and give them confidence through high-end, made-to-measure evening and ceremony wear.\\r\\n\\r\\nFrom the consultation to the fittings, every piece is designed for the woman who will wear it, with carefully chosen fabrics and constant attention to detail.\", \"fr\": \"Ange Glory est créatrice de mode et fondatrice d\'Ange Glory Couture.\\r\\n\\r\\nSa mission : valoriser les femmes et leur donner confiance grâce à des tenues de soirée et de cérémonie haut de gamme, conçues sur mesure.\\r\\n\\r\\nDe la consultation aux essayages, chaque pièce est pensée pour celle qui la portera, avec des tissus choisis avec soin et un souci du détail constant.\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(25, 'about.image', '\"site/rYIWzSENVL5BNNiqrJWNpM1UytF9PDOdorXpk63x.jpg\"', '2026-10-17 20:56:02', '2026-10-17 23:04:14'),
(26, 'search.suggestions', '{\"en\": \"Wedding dress, Evening, Cocktail, New arrivals\", \"fr\": \"Robe de mariée, Soirée, Cocktail, Nouveautés\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(27, 'whatsapp.order_message', '{\"en\": \"Hello Ange Glory, I just placed order :reference for the “:model” design. I would like to discuss it with you.\", \"fr\": \"Bonjour Ange Glory, je viens de passer la commande :reference pour le modèle « :model ». J’aimerais en discuter avec vous.\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(28, 'whatsapp.general_message', '{\"en\": \"Hello Ange Glory, I am contacting you from your website.\", \"fr\": \"Bonjour Ange Glory, je vous contacte depuis votre site.\"}', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(29, 'process.steps', '[{\"text\": {\"en\": \"We talk about your event, your style and your wishes.\", \"fr\": \"Nous échangeons sur votre événement, votre style et vos envies.\"}, \"title\": {\"en\": \"Free consultation\", \"fr\": \"Consultation gratuite\"}}, {\"text\": {\"en\": \"Ange Glory sketches your piece and guides you through the choice of fabrics.\", \"fr\": \"Ange Glory dessine votre pièce et vous guide dans le choix des matières.\"}, \"title\": {\"en\": \"Sketches and fabric selection\", \"fr\": \"Croquis et choix des tissus\"}}, {\"text\": {\"en\": \"Every detail is adjusted to your measurements until it is perfect.\", \"fr\": \"Chaque détail est ajusté à vos mesures jusqu’à la perfection.\"}, \"title\": {\"en\": \"Fittings\", \"fr\": \"Essayages\"}}, {\"text\": {\"en\": \"Your one-of-a-kind piece is ready for your big moment.\", \"fr\": \"Votre pièce unique est prête pour votre grand moment.\"}, \"title\": {\"en\": \"Pick-up or delivery\", \"fr\": \"Retrait ou livraison\"}}]', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(30, 'faq.items', '[{\"a\": {\"en\": \"Usually several weeks depending on the design. The exact timeline is given during the consultation.\", \"fr\": \"Comptez en général plusieurs semaines selon le modèle. Le délai exact vous est donné lors de la consultation.\"}, \"q\": {\"en\": \"How long does a made-to-measure piece take?\", \"fr\": \"Combien de temps faut-il pour une création sur mesure ?\"}}, {\"a\": {\"en\": \"Yes, the first consultation is free, at the studio or by video call.\", \"fr\": \"Non, la première consultation est gratuite, à l’atelier ou en visio.\"}, \"q\": {\"en\": \"Is the consultation free?\", \"fr\": \"La consultation est-elle payante ?\"}}, {\"a\": {\"en\": \"Every piece is unique: the price depends on the design, fabrics and finishes. You receive a quote after the consultation.\", \"fr\": \"Chaque pièce est unique : le prix dépend du modèle, des tissus et des finitions choisis. Un devis vous est remis après la consultation.\"}, \"q\": {\"en\": \"Why are prices not displayed?\", \"fr\": \"Pourquoi les prix ne sont-ils pas affichés ?\"}}]', '2026-10-17 20:56:02', '2026-10-17 20:56:02'),
(31, 'seo', '{\"home\": {\"title\": {\"en\": \"\", \"fr\": \"\"}, \"description\": {\"en\": \"\", \"fr\": \"\"}}, \"about\": {\"title\": {\"en\": \"\", \"fr\": \"\"}, \"description\": {\"en\": \"\", \"fr\": \"\"}}, \"posts\": {\"title\": {\"en\": \"\", \"fr\": \"\"}, \"description\": {\"en\": \"\", \"fr\": \"\"}}, \"contact\": {\"title\": {\"en\": \"\", \"fr\": \"\"}, \"description\": {\"en\": \"\", \"fr\": \"\"}}, \"process\": {\"title\": {\"en\": \"\", \"fr\": \"\"}, \"description\": {\"en\": \"\", \"fr\": \"\"}}, \"collections\": {\"title\": {\"en\": \"\", \"fr\": \"\"}, \"description\": {\"en\": \"\", \"fr\": \"\"}}}', '2026-10-17 20:56:02', '2026-10-17 20:56:02');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `occasion` json DEFAULT NULL,
  `quote` json NOT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` tinyint UNSIGNED NOT NULL DEFAULT '5',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `occasion`, `quote`, `photo_path`, `rating`, `is_published`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Exemple', '{\"en\": \"Wedding\", \"fr\": \"Mariage\"}', '{\"en\": \"Example testimonial: replace it with a real client’s words from the admin.\", \"fr\": \"Témoignage d’exemple : remplacez-le par les mots d’une vraie cliente depuis l’admin.\"}', NULL, 5, 1, 0, '2026-10-17 19:07:50', '2026-10-17 19:07:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'editor',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Ange Glory', 'angeglorycouture@gmail.com', NULL, '$2y$12$Kj6zYUd7c43TUxInw7z7OOETKoEqGHbpKfuc6rAnDMXo4vy4YDNJO', 'admin', 1, '2026-10-25 13:23:01', 'u7iGJU6PZ5cDd5ZFFg9uEtzNG7vmh3A8R3XpozT5ssZ3loajTBYin8q8Zwbb', '2026-10-17 19:07:50', '2026-10-25 13:23:01');

-- --------------------------------------------------------

--
-- Table structure for table `visits`
--

CREATE TABLE `visits` (
  `id` bigint UNSIGNED NOT NULL,
  `visitor_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `route_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `referrer_host` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `locale` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visits`
--

INSERT INTO `visits` (`id`, `visitor_hash`, `path`, `route_name`, `product_id`, `referrer_host`, `device`, `country`, `locale`, `created_at`) VALUES
(1, '7e11d5efd21c8d8823780fb67e99df5aecc96cd500698a0ba038716ed2d10f6e', '/', 'home', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 19:08:09'),
(2, '7e11d5efd21c8d8823780fb67e99df5aecc96cd500698a0ba038716ed2d10f6e', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 19:08:09'),
(3, '7e11d5efd21c8d8823780fb67e99df5aecc96cd500698a0ba038716ed2d10f6e', '/collections/nouveautes', 'collections.show', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 19:08:09'),
(4, '7e11d5efd21c8d8823780fb67e99df5aecc96cd500698a0ba038716ed2d10f6e', '/modeles/robe-aurore-exemple', 'products.show', 1, NULL, 'desktop', NULL, 'fr', '2026-10-17 19:08:09'),
(5, '7e11d5efd21c8d8823780fb67e99df5aecc96cd500698a0ba038716ed2d10f6e', '/processus', 'process', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 19:08:09'),
(6, '7e11d5efd21c8d8823780fb67e99df5aecc96cd500698a0ba038716ed2d10f6e', '/a-propos', 'about', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 19:08:09'),
(7, '7e11d5efd21c8d8823780fb67e99df5aecc96cd500698a0ba038716ed2d10f6e', '/actualites', 'posts.index', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 19:08:09'),
(8, '7e11d5efd21c8d8823780fb67e99df5aecc96cd500698a0ba038716ed2d10f6e', '/actualites/defile-exemple', 'posts.show', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 19:08:09'),
(9, '7e11d5efd21c8d8823780fb67e99df5aecc96cd500698a0ba038716ed2d10f6e', '/contact', 'contact', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 19:08:09'),
(10, '7e11d5efd21c8d8823780fb67e99df5aecc96cd500698a0ba038716ed2d10f6e', '/recherche', 'search', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 19:08:09'),
(11, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', 'CA', 'en', '2026-10-17 20:31:45'),
(12, 'ed2e6ee26b2778558917f3a87c854c14376d8d614740bf5b13403b7f7d5252a2', '/', 'home', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:32:04'),
(13, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', 'CA', 'en', '2026-10-17 20:32:11'),
(14, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:32:29'),
(15, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:32:29'),
(16, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/actualites/defile-exemple', 'posts.show', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:32:47'),
(17, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:32:53'),
(18, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections/mariee', 'collections.show', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:33:00'),
(19, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:33:04'),
(20, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections/nouveautes', 'collections.show', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:33:05'),
(21, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:33:07'),
(22, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:33:09'),
(23, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:33:33'),
(24, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:34:16'),
(25, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:34:19'),
(26, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/processus', 'process', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:34:22'),
(27, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/a-propos', 'about', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:34:31'),
(28, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/contact', 'contact', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:34:32'),
(29, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/processus', 'process', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:34:42'),
(30, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/processus', 'process', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:34:47'),
(31, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/a-propos', 'about', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:34:49'),
(32, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:34:49'),
(33, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/processus', 'process', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:34:51'),
(34, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:34:51'),
(35, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/actualites', 'posts.index', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:34:52'),
(36, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/actualites/defile-exemple', 'posts.show', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:34:54'),
(37, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:34:57'),
(38, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 20:35:00'),
(39, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:35:02'),
(40, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:36:10'),
(41, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/recherche', 'search', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:37:56'),
(42, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:38:04'),
(43, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections/mariee', 'collections.show', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:38:15'),
(44, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:38:20'),
(45, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 20:38:22'),
(46, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', 'CA', 'en', '2026-10-17 20:39:01'),
(47, 'c7f0e46e110156b16eca6ef2ba85cdc4aadd84f3fdbca99b8034b1e1a3b7b01e', '/', 'home', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-17 20:44:36'),
(48, 'c7f0e46e110156b16eca6ef2ba85cdc4aadd84f3fdbca99b8034b1e1a3b7b01e', '/', 'home', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-17 20:45:11'),
(49, 'c7f0e46e110156b16eca6ef2ba85cdc4aadd84f3fdbca99b8034b1e1a3b7b01e', '/', 'home', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-17 20:45:12'),
(50, 'c7f0e46e110156b16eca6ef2ba85cdc4aadd84f3fdbca99b8034b1e1a3b7b01e', '/', 'home', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-17 20:45:27'),
(51, 'c7f0e46e110156b16eca6ef2ba85cdc4aadd84f3fdbca99b8034b1e1a3b7b01e', '/', 'home', NULL, NULL, 'mobile', 'CA', 'fr', '2026-10-17 20:45:35'),
(52, 'c7f0e46e110156b16eca6ef2ba85cdc4aadd84f3fdbca99b8034b1e1a3b7b01e', '/', 'home', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-17 20:45:39'),
(53, 'c7f0e46e110156b16eca6ef2ba85cdc4aadd84f3fdbca99b8034b1e1a3b7b01e', '/', 'home', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-17 20:46:48'),
(54, '78afe13026317c1aad3b27f76d3c410d54f1be4dc8d4933b935cbf2f4589bb01', '/', 'home', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-17 20:51:26'),
(55, '78afe13026317c1aad3b27f76d3c410d54f1be4dc8d4933b935cbf2f4589bb01', '/', 'home', NULL, NULL, 'mobile', 'CA', 'fr', '2026-10-17 20:51:52'),
(56, '78afe13026317c1aad3b27f76d3c410d54f1be4dc8d4933b935cbf2f4589bb01', '/', 'home', NULL, NULL, 'mobile', 'CA', 'fr', '2026-10-17 20:56:06'),
(57, '78afe13026317c1aad3b27f76d3c410d54f1be4dc8d4933b935cbf2f4589bb01', '/', 'home', NULL, NULL, 'mobile', 'CA', 'fr', '2026-10-17 20:56:09'),
(58, '78afe13026317c1aad3b27f76d3c410d54f1be4dc8d4933b935cbf2f4589bb01', '/', 'home', NULL, NULL, 'mobile', 'CA', 'fr', '2026-10-17 20:56:28'),
(59, '442e175b372936ed4f67c04cfa5d66fcc2f9a2fed45ee3eed1a0cb3dfc085321', '/', 'home', NULL, NULL, 'mobile', NULL, 'en', '2026-10-17 21:09:08'),
(60, '442e175b372936ed4f67c04cfa5d66fcc2f9a2fed45ee3eed1a0cb3dfc085321', '/', 'home', NULL, NULL, 'mobile', NULL, 'en', '2026-10-17 21:09:11'),
(61, '442e175b372936ed4f67c04cfa5d66fcc2f9a2fed45ee3eed1a0cb3dfc085321', '/', 'home', NULL, NULL, 'mobile', NULL, 'en', '2026-10-17 21:09:13'),
(62, 'd256e2224a69b4a9bfafec7f1339b05237beaa73e03c643ee86fbe18bf383fdd', '/', 'home', NULL, NULL, 'mobile', NULL, 'en', '2026-10-17 21:09:32'),
(63, 'ed2e6ee26b2778558917f3a87c854c14376d8d614740bf5b13403b7f7d5252a2', '/', 'home', NULL, NULL, 'desktop', NULL, 'en', '2026-10-17 22:37:56'),
(64, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 22:38:02'),
(65, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 22:38:48'),
(66, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/', 'home', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 22:38:48'),
(67, '67dd2a6b9ecbf298187ca7103ca2f720d436606719d4a641b7db7d2172bc8fa0', '/actualites', 'posts.index', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-17 22:39:01'),
(68, '4fe47311d2de4ebac322a917994877db0ca1a8991849c8d775f55da1a96a8f94', '/', 'home', NULL, NULL, 'desktop', 'CA', 'en', '2026-10-17 23:15:10'),
(69, '0c45723168f9425f67803e36bcb09fd0c626eca0d9d7432dabe7543901932f94', '/', 'home', NULL, NULL, 'desktop', 'CA', 'en', '2026-10-17 23:16:28'),
(70, 'dd79907567e10aeb703fbc9f707416458b69ee5ec3852d343541258a96d03718', '/', 'home', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-17 23:16:36'),
(71, '60de642e49ce7ee1bc09d507cbf55bfee6dd179fd4c86706613b7b93e1410403', '/', 'home', NULL, NULL, 'desktop', 'CA', 'en', '2026-10-17 23:17:35'),
(72, '1a4cfacc8a7cab6fae93aabd6a591ae0c313eb46c01406f400752e353493e0a5', '/', 'home', NULL, NULL, 'desktop', 'US', 'fr', '2026-10-17 23:19:42'),
(73, '4e3bf9028abfb40929773291b675567cac3ce022e33172b256f70f6572236396', '/', 'home', NULL, NULL, 'desktop', 'US', 'fr', '2026-10-17 23:19:43'),
(74, 'c0eedaccfa0753ca35b92279fd3963aad6ef5b0c505b06efa0b0ce69675a5736', '/', 'home', NULL, 'www.facebook.com', 'desktop', 'US', 'en', '2026-10-17 23:19:45'),
(75, 'e44671f68ee4c5c54140b668591bb9fdb8a9f7c45f033f2425edb0b29cf7ccf8', '/', 'home', NULL, NULL, 'desktop', 'US', 'fr', '2026-10-17 23:19:46'),
(76, 'b5804a051befc40b9d184bfcae897cfb9887bd7c3fe1a4c1cc9adf0525f11959', '/', 'home', NULL, NULL, 'desktop', 'US', 'fr', '2026-10-17 23:19:46'),
(77, 'ee9db86048f356f6e8c7037b7440d9c606f0d484fd34f7c9e6a396feb9316b88', '/', 'home', NULL, NULL, 'desktop', 'US', 'fr', '2026-10-17 23:20:19'),
(78, '93a21f64d2399a15df9b75d4b7272e216202e2400822e6247103df80c23106ef', '/', 'home', NULL, NULL, 'desktop', 'US', 'fr', '2026-10-17 23:20:29'),
(79, '423e0483bf6dda7efcd426eeac67e80459a70f389d111e08529d44d29f08fc00', '/', 'home', NULL, NULL, 'desktop', 'CA', 'en', '2026-10-17 23:21:33'),
(80, '423e0483bf6dda7efcd426eeac67e80459a70f389d111e08529d44d29f08fc00', '/', 'home', NULL, NULL, 'desktop', 'CA', 'en', '2026-10-17 23:21:38'),
(81, '423e0483bf6dda7efcd426eeac67e80459a70f389d111e08529d44d29f08fc00', '/', 'home', NULL, NULL, 'desktop', 'CA', 'fr', '2026-10-17 23:24:55'),
(82, '423e0483bf6dda7efcd426eeac67e80459a70f389d111e08529d44d29f08fc00', '/', 'home', NULL, NULL, 'desktop', 'CA', 'fr', '2026-10-17 23:25:57'),
(83, '423e0483bf6dda7efcd426eeac67e80459a70f389d111e08529d44d29f08fc00', '/', 'home', NULL, NULL, 'desktop', 'CA', 'fr', '2026-10-17 23:26:03'),
(84, '0c45723168f9425f67803e36bcb09fd0c626eca0d9d7432dabe7543901932f94', '/', 'home', NULL, NULL, 'desktop', 'CA', 'en', '2026-10-17 23:48:40'),
(85, 'f4bc77a4ca895f7c5ac53cdaf5d1a10fe6e73e5bfe68507ae16e57d3cb9989f1', '/', 'home', NULL, 'l.instagram.com', 'mobile', 'CA', 'en', '2026-10-18 00:28:42'),
(86, 'f4bc77a4ca895f7c5ac53cdaf5d1a10fe6e73e5bfe68507ae16e57d3cb9989f1', '/processus', 'process', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-18 00:29:17'),
(87, 'f4bc77a4ca895f7c5ac53cdaf5d1a10fe6e73e5bfe68507ae16e57d3cb9989f1', '/collections', 'collections.index', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-18 00:29:34'),
(88, '28493dc2db93baed75a15ae5f7f27c0b242b55241791f3bb374fe5c6c9a00fd4', '/', 'home', NULL, 'l.instagram.com', 'mobile', 'CA', 'en', '2026-10-18 00:41:50'),
(89, '868176791e4d464dc08a7334512eab10d5e620b04f426935bd8484bc9b884fcd', '/', 'home', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-18 00:50:54'),
(90, 'b81b8be6c779e5e7b0820365756a32110893b93825f042c0c83bc33341599f2f', '/', 'home', NULL, NULL, 'mobile', 'CA', 'en', '2026-10-18 01:28:40'),
(91, '29d6b528539fb0571b1b364dae61a1769868bac64917a5bae92e931bedc39c96', '/', 'home', NULL, NULL, 'desktop', 'CA', 'fr', '2026-10-18 12:09:25'),
(92, '29d6b528539fb0571b1b364dae61a1769868bac64917a5bae92e931bedc39c96', '/collections/soiree', 'collections.show', NULL, NULL, 'desktop', 'CA', 'fr', '2026-10-18 12:09:33'),
(93, '29d6b528539fb0571b1b364dae61a1769868bac64917a5bae92e931bedc39c96', '/modeles/ensemble-iris-exemple', 'products.show', 3, NULL, 'desktop', 'CA', 'fr', '2026-10-18 12:09:40'),
(94, '29d6b528539fb0571b1b364dae61a1769868bac64917a5bae92e931bedc39c96', '/collections', 'collections.index', NULL, NULL, 'desktop', 'CA', 'fr', '2026-10-18 12:09:58'),
(95, '29d6b528539fb0571b1b364dae61a1769868bac64917a5bae92e931bedc39c96', '/collections', 'collections.index', NULL, NULL, 'desktop', 'CA', 'fr', '2026-10-18 12:09:58'),
(96, 'd564b8d7cc1ad19fc02bfcd4e0ef122e4dbf72c7aaf617ac7679867adda2a453', '/', 'home', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-18 12:14:07'),
(97, 'd564b8d7cc1ad19fc02bfcd4e0ef122e4dbf72c7aaf617ac7679867adda2a453', '/collections', 'collections.index', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-18 12:14:07'),
(98, 'd564b8d7cc1ad19fc02bfcd4e0ef122e4dbf72c7aaf617ac7679867adda2a453', '/collections/nouveautes', 'collections.show', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-18 12:14:07'),
(99, 'd564b8d7cc1ad19fc02bfcd4e0ef122e4dbf72c7aaf617ac7679867adda2a453', '/processus', 'process', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-18 12:14:07'),
(100, 'd564b8d7cc1ad19fc02bfcd4e0ef122e4dbf72c7aaf617ac7679867adda2a453', '/actualites', 'posts.index', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-18 12:14:07'),
(101, 'd564b8d7cc1ad19fc02bfcd4e0ef122e4dbf72c7aaf617ac7679867adda2a453', '/contact', 'contact', NULL, NULL, 'desktop', NULL, 'fr', '2026-10-18 12:14:07'),
(102, '29d6b528539fb0571b1b364dae61a1769868bac64917a5bae92e931bedc39c96', '/', 'home', NULL, NULL, 'desktop', 'CA', 'en', '2026-10-18 12:24:37'),
(103, 'b034627d95bb028b50457dd99aff7c0e0d89840a6248ae626d127d0f9b6e1692', '/', 'home', NULL, NULL, 'mobile', 'CI', 'fr', '2026-10-18 21:16:21'),
(104, 'cb0dd09037bbc81a82df42936fdb44c58b323d34b45be477e9a9fde462751771', '/', 'home', NULL, NULL, 'desktop', 'CI', 'fr', '2026-10-18 21:17:54'),
(105, '2141d896b5cb539de3d6593af0bb9cf9cb3fd27a2d3ae0bed875b147ee09a205', '/', 'home', NULL, NULL, 'desktop', 'CI', 'fr', '2026-10-19 14:32:52'),
(106, '2141d896b5cb539de3d6593af0bb9cf9cb3fd27a2d3ae0bed875b147ee09a205', '/processus', 'process', NULL, NULL, 'desktop', 'CI', 'fr', '2026-10-19 14:33:23'),
(107, '2141d896b5cb539de3d6593af0bb9cf9cb3fd27a2d3ae0bed875b147ee09a205', '/collections', 'collections.index', NULL, NULL, 'desktop', 'CI', 'fr', '2026-10-19 14:34:20'),
(108, '2141d896b5cb539de3d6593af0bb9cf9cb3fd27a2d3ae0bed875b147ee09a205', '/collections', 'collections.index', NULL, NULL, 'desktop', 'CI', 'fr', '2026-10-19 14:34:40'),
(109, '2141d896b5cb539de3d6593af0bb9cf9cb3fd27a2d3ae0bed875b147ee09a205', '/collections', 'collections.index', NULL, NULL, 'desktop', 'CI', 'fr', '2026-10-19 14:34:53'),
(110, '2141d896b5cb539de3d6593af0bb9cf9cb3fd27a2d3ae0bed875b147ee09a205', '/collections/cocktail', 'collections.show', NULL, NULL, 'desktop', 'CI', 'fr', '2026-10-19 14:35:01'),
(111, 'c83da88abc015e959407aa34995d8c0350b88a3243dd0c30499a833d8f4c5844', '/', 'home', NULL, NULL, 'desktop', NULL, 'en', '2026-10-19 21:46:33'),
(112, 'ab230769f7c75a1083c2a04b434e0d4d4c1d134945cb6fa60029359eeba7c267', '/', 'home', NULL, NULL, 'desktop', NULL, 'en', '2026-10-25 13:15:01'),
(113, 'ab230769f7c75a1083c2a04b434e0d4d4c1d134945cb6fa60029359eeba7c267', '/', 'home', NULL, NULL, 'desktop', NULL, 'en', '2026-10-25 13:15:05'),
(114, '648c24d67f22056c6359a04afc26e002a4951591d72d9084117f82ed38a5b94e', '/', 'home', NULL, NULL, 'mobile', NULL, 'en', '2026-10-26 05:53:41'),
(115, '7c1b6e55ac1991462e819c5bcdce845ac8b549d0f5360a36d9503f9eb7453bb5', '/', 'home', NULL, NULL, 'desktop', NULL, 'en', '2026-10-26 13:22:54');

-- --------------------------------------------------------

--
-- Table structure for table `whatsapp_clicks`
--

CREATE TABLE `whatsapp_clicks` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `customer_id` bigint UNSIGNED DEFAULT NULL,
  `order_id` bigint UNSIGNED DEFAULT NULL,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `visitor_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`),
  ADD KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  ADD KEY `activity_logs_created_at_index` (`created_at`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `collections`
--
ALTER TABLE `collections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `collections_slug_unique` (`slug`);

--
-- Indexes for table `collection_product`
--
ALTER TABLE `collection_product`
  ADD PRIMARY KEY (`collection_id`,`product_id`),
  ADD KEY `collection_product_product_id_foreign` (`product_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_messages_status_index` (`status`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `custom_requests`
--
ALTER TABLE `custom_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `custom_requests_customer_id_foreign` (`customer_id`),
  ADD KEY `custom_requests_status_index` (`status`);

--
-- Indexes for table `custom_request_attachments`
--
ALTER TABLE `custom_request_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `custom_request_attachments_custom_request_id_foreign` (`custom_request_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_codes`
--
ALTER TABLE `login_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `login_codes_email_index` (`email`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_reference_unique` (`reference`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_product_id_foreign` (`product_id`),
  ADD KEY `orders_status_index` (`status`);

--
-- Indexes for table `order_status_changes`
--
ALTER TABLE `order_status_changes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_status_changes_order_id_foreign` (`order_id`),
  ADD KEY `order_status_changes_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`),
  ADD KEY `posts_is_published_event_date_index` (`is_published`,`event_date`);

--
-- Indexes for table `post_images`
--
ALTER TABLE `post_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_images_post_id_foreign` (`post_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_is_published_is_featured_index` (`is_published`,`is_featured`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visits_product_id_foreign` (`product_id`),
  ADD KEY `visits_visitor_hash_index` (`visitor_hash`),
  ADD KEY `visits_created_at_index` (`created_at`);

--
-- Indexes for table `whatsapp_clicks`
--
ALTER TABLE `whatsapp_clicks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `whatsapp_clicks_product_id_foreign` (`product_id`),
  ADD KEY `whatsapp_clicks_customer_id_foreign` (`customer_id`),
  ADD KEY `whatsapp_clicks_order_id_foreign` (`order_id`),
  ADD KEY `whatsapp_clicks_created_at_index` (`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `collections`
--
ALTER TABLE `collections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `custom_requests`
--
ALTER TABLE `custom_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `custom_request_attachments`
--
ALTER TABLE `custom_request_attachments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_codes`
--
ALTER TABLE `login_codes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_status_changes`
--
ALTER TABLE `order_status_changes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `post_images`
--
ALTER TABLE `post_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `visits`
--
ALTER TABLE `visits`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `whatsapp_clicks`
--
ALTER TABLE `whatsapp_clicks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `collection_product`
--
ALTER TABLE `collection_product`
  ADD CONSTRAINT `collection_product_collection_id_foreign` FOREIGN KEY (`collection_id`) REFERENCES `collections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collection_product_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `custom_requests`
--
ALTER TABLE `custom_requests`
  ADD CONSTRAINT `custom_requests_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `custom_request_attachments`
--
ALTER TABLE `custom_request_attachments`
  ADD CONSTRAINT `custom_request_attachments_custom_request_id_foreign` FOREIGN KEY (`custom_request_id`) REFERENCES `custom_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_status_changes`
--
ALTER TABLE `order_status_changes`
  ADD CONSTRAINT `order_status_changes_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_status_changes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `post_images`
--
ALTER TABLE `post_images`
  ADD CONSTRAINT `post_images_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `visits`
--
ALTER TABLE `visits`
  ADD CONSTRAINT `visits_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `whatsapp_clicks`
--
ALTER TABLE `whatsapp_clicks`
  ADD CONSTRAINT `whatsapp_clicks_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `whatsapp_clicks_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `whatsapp_clicks_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
