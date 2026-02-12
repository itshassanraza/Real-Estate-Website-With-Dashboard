-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2025 at 11:17 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `garmnbhv_realestatenext`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(10) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `title`, `content`, `image`) VALUES
(10, 'About Our Company', '<div id=\"pgc-w5d0dcc3394ac1-0-0\" class=\"panel-grid-cell\">\r\n<div id=\"panel-w5d0dcc3394ac1-0-0-0\" class=\"so-panel widget widget_sow-editor panel-first-child panel-last-child\" data-index=\"0\">\r\n<div class=\"so-widget-sow-editor so-widget-sow-editor-base\">\r\n<div class=\"siteorigin-widget-tinymce textwidget\">\r\n<p class=\"text_all_p_tag_css\">Pramuasdkh Web Solution is a website design and Web development Company dedicated to provide web based solutions to all type of businesses. Located in Ahmedabad, Gujarat (India).</p>\r\n<p class=\"text_all_p_tag_css\">Pramukh Web Solution is a one stop solution for all your IT needs. It Provides full featured innovative and high quality cost effective IT web designing solutions ranging from customized web development, PHP web development, ASP.NET and all kind of programming to complete web solutions including web design, Web Development in PHP, eCommerce Solutions, Multimedia, and Print publication solutions, CSS/XHTML Web Design, Content Management, SEO (Web Promotion), Domain Registration, Web Hosting to businesses throughout the India.</p>\r\n<div id=\"pgc-w5d0dcc3394ac1-0-0\" class=\"panel-grid-cell\">\r\n<div id=\"panel-w5d0dcc3394ac1-0-0-0\" class=\"so-panel widget widget_sow-editor panel-first-child panel-last-child\" data-index=\"0\">\r\n<div class=\"so-widget-sow-editor so-widget-sow-editor-base\">\r\n<div class=\"siteorigin-widget-tinymce textwidget\">\r\n<p class=\"text_all_p_tag_css\">Pramukh Wasdasdewdsseb Solution is a website design and Web development Company dedicated to provide web based solutions to all type of businesses. Located in Ahmedabad, Gujarat (India).</p>\r\n<p class=\"text_all_p_tag_css\">Pramukh Web Solution is a one stop solution for all your IT needs. It Provides full featured innovative and high quality cost effective IT web designing solutions ranging from customized web development, PHP web development, ASP.NET and all kind of programming to complete web solutions including web design, Web Development in PHP, eCommerce Solutions, Multimedia, and Print publication solutions, CSS/XHTML Web Design, Content Management, SEO (Web Promotion), Domain Registration, Web Hosting to businesses throughout the India.</p>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>', 'condos-pool.png');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `aid` int(10) NOT NULL,
  `auser` varchar(50) NOT NULL,
  `aemail` varchar(50) NOT NULL,
  `apass` varchar(50) NOT NULL,
  `adob` date NOT NULL,
  `aphone` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`aid`, `auser`, `aemail`, `apass`, `adob`, `aphone`) VALUES
(6, 'final', 'final@gmail.com', 'final', '2020-04-29', '7979656578'),
(7, 'test', 'test@gmail.com', 'test', '2020-04-29', '8997979765'),
(8, 'check', 'check@gmail.com', 'check', '2020-04-29', '8979785688'),
(9, 'admin', 'admin@gmail.com', 'admin', '1999-12-06', '9878786545');

-- --------------------------------------------------------

--
-- Table structure for table `campaigns`
--

CREATE TABLE `campaigns` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`email_ids`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campaigns`
--

INSERT INTO `campaigns` (`id`, `name`, `email_ids`, `created_at`) VALUES
(1, 'sd', '[9]', '2025-05-22 16:46:11');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('New','Read','Replied','Closed') NOT NULL DEFAULT 'New',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Hassan Raza', 'hassanmahammad577@gmail.com', '3070303924', 'as', 'as', 'Read', '2025-05-21 22:55:23');

-- --------------------------------------------------------

--
-- Table structure for table `contact_settings`
--

CREATE TABLE `contact_settings` (
  `id` int(11) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(50) NOT NULL,
  `whatsapp` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `working_hours` varchar(255) DEFAULT NULL,
  `map_embed` text NOT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_settings`
--

INSERT INTO `contact_settings` (`id`, `address`, `phone`, `whatsapp`, `email`, `working_hours`, `map_embed`, `facebook`, `twitter`, `instagram`, `linkedin`, `updated_at`) VALUES
(1, 'Collins Street West, Victoria 8007, Australia', '+923070303924', '+923070303924', 'hassanmahammad577@gmail.com', 'Monday - Friday: 9:00 AM - 5:00 PM', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29921.88989279091!2d72.89392697798161!3d20.373147326844283!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be0d1d69db97345%3A0x8bc4433aecadadfd!2sROFEL%20ARTS%20%26%20COMMERCE%20COLLEGE!5e0!3m2!1sen!2sin!4v1585740130321!5m2!1sen!2sin', 'https://facebook.com/homelixt', 'https://twitter.com/homelixt', 'https://instagram.com/homelixt', 'https://linkedin.com/company/homelixt', '2025-05-22 18:23:30');

-- --------------------------------------------------------

--
-- Table structure for table `homepage_content`
--

CREATE TABLE `homepage_content` (
  `id` int(11) NOT NULL,
  `section_name` varchar(100) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homepage_content`
--

INSERT INTO `homepage_content` (`id`, `section_name`, `title`, `subtitle`, `description`, `button_text`, `button_link`, `image`, `created_at`, `updated_at`) VALUES
(1, 'hero', 'Discover Your Perfect Home', 'Find Your Dream Property', '', '', '', '1747935450_pexels-hikaique-65438.jpg', '2025-05-22 14:56:29', '2025-05-22 17:37:30'),
(2, 'featured', 'Featured Properties', 'OUR LISTINGS', 'Discover our curated selection of premium properties, including new listings and top-rated homes.', NULL, NULL, NULL, '2025-05-22 14:56:29', '2025-05-22 14:56:29'),
(3, 'about', 'About Homelixt', 'WHY US', 'We provide unparalleled expertise and personalized service to make your real estate journey seamless.', NULL, NULL, NULL, '2025-05-22 14:56:29', '2025-05-22 14:56:29'),
(4, 'cta', 'Ready to Find Your Dream Home?', '', 'Start your journey with Homelixt today. Browse properties or contact our team for personalized assistance.', '', '', '1747935392_pexels-gochrisgoxyz-1648838.jpg', '2025-05-22 14:56:29', '2025-05-22 17:36:32'),
(5, 'newsletter', 'Stay Updated With Real Estate Trends', '', 'Subscribe to our newsletter for exclusive property listings, market insights, and expert advice delivered straight to your inbox.', NULL, NULL, NULL, '2025-05-22 14:56:29', '2025-05-22 14:56:29'),
(6, 'milestone', 'Celebrate life\'s moments', 'YOUR JOURNEY', 'We\'ve helped thousands of clients find their perfect home and create lasting memories in spaces they love.', '10', '', NULL, '2025-05-22 15:26:19', '2025-05-22 17:15:40'),
(7, 'why_choose_us', 'Why Choose Homelixt', 'WHY US', 'We provide unparalleled expertise and personalized service to make your real estate journey seamless.', NULL, NULL, NULL, '2025-05-22 15:26:19', '2025-05-22 15:26:19'),
(8, 'how_it_works', 'How It Works', 'OUR PROCESS', 'Follow these simple steps to find and secure your dream property with ease.', NULL, NULL, NULL, '2025-05-22 15:26:19', '2025-05-22 15:26:19'),
(9, 'agents', 'Meet Our Expert Agents', 'OUR TEAM', 'Our dedicated team of real estate professionals is here to guide you every step of the way.', NULL, NULL, NULL, '2025-05-22 15:26:19', '2025-05-22 15:26:19'),
(10, 'video', 'Video Background', '', 'A beautiful video showcasing properties and neighborhoods.', NULL, '1747927980_215303_medium.mp4', NULL, '2025-05-22 15:26:19', '2025-05-22 15:33:00');

-- --------------------------------------------------------

--
-- Table structure for table `homepage_features`
--

CREATE TABLE `homepage_features` (
  `id` int(11) NOT NULL,
  `section_name` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homepage_features`
--

INSERT INTO `homepage_features` (`id`, `section_name`, `title`, `description`, `icon`, `image`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'why_choose_us', 'Expert Agents', 'Our experienced agents provide personalized guidance to find the perfect property for you.', 'fas fa-user-check', NULL, 1, '2025-05-22 15:26:19', '2025-05-22 15:26:19'),
(2, 'why_choose_us', 'Fast Transactions', 'Streamlined processes ensure quick and hassle-free property transactions.', 'fas fa-bolt', NULL, 2, '2025-05-22 15:26:19', '2025-05-22 15:26:19'),
(3, 'why_choose_us', 'Wide Network', 'Access an extensive network of listings across top cities and regions.', 'fas fa-globe', NULL, 3, '2025-05-22 15:26:19', '2025-05-22 15:26:19'),
(4, 'how_it_works', 'Search Properties', 'Use our advanced search tools to find properties that match your needs.', 'fas fa-search', NULL, 1, '2025-05-22 15:26:19', '2025-05-22 15:26:19'),
(5, 'how_it_works', 'Tour Properties', 'Schedule virtual or in-person tours to explore your favorite listings.', 'fas fa-home', NULL, 2, '2025-05-22 15:26:19', '2025-05-22 15:26:19'),
(6, 'how_it_works', 'Close the Deal', 'Our agents handle paperwork and negotiations for a smooth closing.', 'fas fa-key', NULL, 3, '2025-05-22 15:26:19', '2025-05-22 15:26:19');

-- --------------------------------------------------------

--
-- Table structure for table `milestone_images`
--

CREATE TABLE `milestone_images` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `milestone_images`
--

INSERT INTO `milestone_images` (`id`, `image`, `title`, `sort_order`, `created_at`) VALUES
(1, 'image-24.png', 'Property Exterior', 1, '2025-05-22 15:26:19'),
(2, 'image-40.png', 'Property Interior', 2, '2025-05-22 15:26:19'),
(3, 'image-49.png', 'Property Feature', 3, '2025-05-22 15:26:19');

-- --------------------------------------------------------

--
-- Table structure for table `newsletters`
--

CREATE TABLE `newsletters` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','unsubscribed') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletters`
--

INSERT INTO `newsletters` (`id`, `email`, `created_at`, `status`) VALUES
(9, 'hassanmahammad577@gmail.com', '2025-05-22 16:39:03', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `property`
--

CREATE TABLE `property` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `location` varchar(255) NOT NULL,
  `bedrooms` int(11) NOT NULL,
  `bathrooms` int(11) NOT NULL,
  `area_sqft` int(11) NOT NULL,
  `status` enum('Available','Sold','Pending') NOT NULL,
  `listing_type` enum('For Sale','For Rent') NOT NULL,
  `property_type` enum('House','Apartment','Plot','Commercial') NOT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `featured_image` varchar(255) NOT NULL,
  `gallery_images` text DEFAULT NULL,
  `features` text DEFAULT NULL,
  `additional_features` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property`
--

INSERT INTO `property` (`id`, `title`, `description`, `price`, `location`, `bedrooms`, `bathrooms`, `area_sqft`, `status`, `listing_type`, `property_type`, `is_featured`, `meta_title`, `meta_description`, `meta_keywords`, `featured_image`, `gallery_images`, `features`, `additional_features`, `created_at`, `updated_at`) VALUES
(103, 'Luxury Beachfront Villa', '<p>Stunning beachfront villa with panoramic ocean views. This elegant property features an infinity pool, private beach access, and modern architecture designed to maximize natural light and space.</p>', 1250000.00, 'Miami Beach, Florida', 5, 4, 3800, 'Available', 'For Sale', 'House', 1, 'Luxury Beachfront Villa in Miami Beach', 'Exclusive beachfront property with 5 bedrooms and spectacular ocean views', 'beachfront, luxury, villa, miami beach, oceanview', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Ocean view\",\"Private pool\",\"Beach access\",\"Smart home system\",\"Gourmet kitchen\"]', 'Heated pool\r\nWine cellar\r\nHome theater\r\nSecurity system\r\nElectric car charging station', '2025-05-08 09:22:36', '2025-05-22 13:12:36'),
(104, 'Modern Downtown Apartment', '<p>Sleek high-rise apartment in the heart of downtown. Floor-to-ceiling windows offer spectacular city views. Premium finishes throughout with state-of-the-art appliances and building amenities.</p>', 455000.00, 'Chicago, Illinois', 2, 2, 1200, 'Available', 'For Sale', 'Apartment', 1, 'Modern Downtown Chicago Apartment with City Views', 'Contemporary 2-bedroom apartment in prime downtown location', 'downtown, apartment, chicago, city view, modern', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"City view\",\"Hardwood floors\",\"Stainless steel appliances\",\"Fitness center\",\"24-hour doorman\"]', 'Rooftop terrace\r\nBusiness center\r\nPet friendly\r\nBike storage\r\nPackage receiving service', '2025-05-10 04:45:36', '2025-05-22 06:33:36'),
(105, 'Suburban Family Home', '<p>Spacious family home in a quiet suburban neighborhood. Featuring a large backyard, updated kitchen, and finished basement. Close to excellent schools, parks, and shopping centers.</p>', 625000.00, 'Charlotte, North Carolina', 4, 3, 2500, 'Pending', 'For Sale', 'House', 0, 'Spacious Family Home in Charlotte Suburbs', '4-bedroom suburban house with large yard in family-friendly neighborhood', 'suburban, family home, charlotte, backyard, schools', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Large backyard\",\"Updated kitchen\",\"Finished basement\",\"Garage\",\"Fireplace\"]', 'Fenced yard\r\nNear schools\r\nCentral air\r\nNew roof (2023)\r\nHardwood floors throughout', '2025-04-25 07:22:36', '2025-05-22 10:44:36'),
(106, 'Commercial Retail Space', '<p>Prime retail space in a high-traffic shopping district. Open floor plan with large display windows and customer parking. Perfect for retail businesses looking for visibility and foot traffic.</p>', 895000.00, 'Denver, Colorado', 0, 2, 1800, 'Available', 'For Sale', 'Commercial', 0, 'Prime Commercial Retail Space in Denver', 'High-visibility retail property in busy shopping district', 'commercial, retail, denver, business, investment', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"High foot traffic\",\"Corner location\",\"Ample parking\",\"Large display windows\",\"Loading dock\"]', 'Security system\r\nRecently renovated\r\nADA compliant\r\nZoned for retail/restaurant\r\nSignage opportunities', '2025-05-01 11:22:36', '2025-05-22 04:33:36'),
(107, 'Exclusive Penthouse Apartment', '<p>Breathtaking penthouse with 360-degree views. Featuring premium finishes, private elevator access, expansive terrace, and luxury amenities. The epitome of upscale urban living.</p>', 3200000.00, 'New York, New York', 3, 3, 2800, 'Available', 'For Sale', 'Apartment', 1, 'Exclusive Manhattan Penthouse with Panoramic Views', 'Luxury 3-bedroom penthouse in prime NYC location', 'penthouse, luxury, new york, manhattan, views', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"360-degree views\",\"Private elevator\",\"Marble bathrooms\",\"Chef\'s kitchen\",\"Expansive terrace\"]', 'Wine cooler\r\nSmart home system\r\nConcierge service\r\nPrivate parking\r\nBuilding gym & spa', '2025-05-12 03:22:36', '2025-05-22 09:43:36'),
(108, 'Waterfront Cottage', '<p>Charming waterfront cottage perfect for weekend getaways or year-round living. Features a private dock, updated interior, and cozy outdoor spaces ideal for enjoying the natural surroundings.</p>', 550000.00, 'Lake Tahoe, Nevada', 2, 1, 1100, 'Sold', 'For Sale', 'House', 0, 'Charming Waterfront Cottage on Lake Tahoe', 'Cozy 2-bedroom lakefront property with private dock', 'waterfront, cottage, lake tahoe, vacation home, lakeside', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Waterfront\",\"Private dock\",\"Stone fireplace\",\"Updated kitchen\",\"Outdoor deck\"]', 'Boat slip\r\nRecently renovated\r\nPanoramic lake views\r\nHiking trails nearby\r\nWood stove', '2025-04-17 05:22:36', '2025-05-22 06:33:36'),
(109, 'Luxury Apartment for Rent', '<p>High-end apartment available for rent in a prestigious building. Featuring premium finishes, building amenities, and a convenient location close to dining, shopping, and entertainment options.</p>', 3500.00, 'Los Angeles, California', 1, 1, 850, 'Available', 'For Rent', 'Apartment', 1, 'Luxury 1-Bedroom Apartment for Rent in LA', 'Premium rental in upscale Los Angeles neighborhood', 'rental, luxury, los angeles, apartment, furnished', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Pool access\",\"Fitness center\",\"Concierge\",\"Pet friendly\",\"In-unit laundry\"]', 'Furnished option available\r\nShort-term lease available\r\nUtilities included\r\nSecure parking\r\nRoof deck', '2025-05-19 08:22:36', '2025-05-22 12:53:36'),
(110, 'Investment Land Opportunity', '<p>Prime undeveloped land in a rapidly growing area. Excellent investment opportunity with multiple development possibilities. All utilities available at the property line.</p>', 375000.00, 'Austin, Texas', 0, 0, 43560, 'Available', 'For Sale', 'Plot', 0, 'Prime Development Land in Growing Austin Area', 'Investment opportunity with multiple development possibilities', 'land, investment, development, austin, commercial property', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Corner lot\",\"All utilities available\",\"Zoned for mixed-use\",\"Growing area\",\"Road frontage on two sides\"]', 'Environmental study completed\r\nSurvey available\r\nNo deed restrictions\r\nClose to highway access\r\nFast-growing neighborhood', '2025-05-05 09:22:36', '2025-05-22 05:33:36'),
(111, 'Coastal Retreat Villa', '<p>Elegant coastal villa with direct beach access. This stunning property features Mediterranean architecture, a private swimming pool, and lush landscaped gardens providing the perfect beachside lifestyle.</p>', 1850000.00, 'Santa Barbara, California', 4, 4, 3200, 'Available', 'For Sale', 'House', 1, 'Luxury Coastal Villa in Santa Barbara', 'Mediterranean-style beachfront property with 4 bedrooms and pool', 'coastal, luxury, villa, santa barbara, beachfront', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Beach access\",\"Private pool\",\"Mediterranean architecture\",\"Wine cellar\",\"Smart home integration\"]', 'Outdoor kitchen\r\nGuest house\r\nHome theater\r\nDrought-resistant landscaping\r\nSolar panels', '2025-04-15 04:22:36', '2025-05-22 09:36:36'),
(112, 'Downtown Loft Apartment', '<p>Industrial-chic loft in a converted warehouse. Exposed brick walls, high ceilings, and original wooden beams create an authentic urban living experience with modern amenities and finishes.</p>', 675000.00, 'Portland, Oregon', 1, 1, 1050, 'Available', 'For Sale', 'Apartment', 0, 'Industrial Loft in Portland\'s Arts District', 'Authentic converted warehouse loft with character and modern amenities', 'loft, industrial, portland, downtown, exposed brick', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Exposed brick\",\"High ceilings\",\"Original wooden beams\",\"Stainless steel appliances\",\"Open floor plan\"]', 'Rooftop access\r\nBike storage\r\nArt district location\r\nEnergy efficient\r\nPet friendly', '2025-03-28 06:45:36', '2025-05-22 11:18:36'),
(113, 'Mountain View Estate', '<p>Breathtaking estate nestled in the mountains with panoramic valley views. This secluded property features a main house, guest cabin, and extensive outdoor living spaces designed for both relaxation and entertainment.</p>', 4250000.00, 'Aspen, Colorado', 6, 5, 5800, 'Available', 'For Sale', 'House', 1, 'Mountain Estate with Panoramic Views in Aspen', 'Luxury mountain property with guest cabin and outdoor entertainment areas', 'mountain, estate, aspen, views, luxury home', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Mountain views\",\"Guest cabin\",\"Stone fireplace\",\"Heated driveway\",\"Wine cellar\"]', 'Ski room\r\nOutdoor hot tub\r\nHome automation\r\nBackup generator\r\nHeated floors', '2025-02-12 10:30:36', '2025-05-22 04:20:36'),
(114, 'Midtown Office Space', '<p>Premium office space in a Class A building located in the heart of the business district. Modern, efficient layout with conference rooms, executive offices, and shared amenities perfect for growing businesses.</p>', 1250000.00, 'Atlanta, Georgia', 0, 3, 2500, 'Available', 'For Sale', 'Commercial', 0, 'Class A Office Space in Atlanta\'s Business District', 'Premium commercial property ideal for business headquarters', 'office, commercial, atlanta, business district, investment', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Conference rooms\",\"Executive offices\",\"Shared reception area\",\"High-speed internet infrastructure\",\"Building security\"]', 'Parking garage access\r\nBuilding amenities\r\nCentral location\r\nRecently renovated\r\nEnergy efficient', '2025-04-05 05:15:36', '2025-05-22 12:22:36'),
(115, 'Urban Studio Apartment', '<p>Efficient studio apartment in a vibrant neighborhood. Thoughtful design maximizes the space with built-in storage solutions and multi-functional areas, perfect for young professionals or investors.</p>', 2100.00, 'Seattle, Washington', 0, 1, 550, 'Available', 'For Rent', 'Apartment', 0, 'Modern Studio Apartment in Downtown Seattle', 'Efficiently designed rental in prime urban location', 'studio, rental, seattle, downtown, compact living', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Built-in storage\",\"Murphy bed\",\"Urban location\",\"Building amenities\",\"Public transit access\"]', 'Utilities included\r\nFurnished option\r\nBike storage\r\nRooftop access\r\nPet friendly', '2025-05-01 07:40:36', '2025-05-22 03:15:36'),
(116, 'Suburban Ranch Home', '<p>Well-maintained ranch-style home on a corner lot in a family-friendly neighborhood. Single-level living with an open floor plan, updated kitchen, and large backyard with mature trees.</p>', 485000.00, 'Columbus, Ohio', 3, 2, 1900, 'Pending', 'For Sale', 'House', 0, 'Single-Level Ranch Home in Columbus', 'Family-friendly 3-bedroom home with updates and large yard', 'ranch, single-level, columbus, family home, corner lot', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Corner lot\",\"Single-level living\",\"Open floor plan\",\"Updated kitchen\",\"Large backyard\"]', 'Mature trees\r\nTwo-car garage\r\nNew HVAC (2024)\r\nPatio\r\nNear schools and parks', '2025-03-10 09:22:36', '2025-05-22 06:35:36'),
(117, 'Waterfront Commercial Lot', '<p>Prime development opportunity on the waterfront with commercial zoning. This rare property offers excellent visibility, water access, and flexible zoning for various business ventures including restaurant, retail, or mixed-use.</p>', 1750000.00, 'Tampa, Florida', 0, 0, 21780, 'Available', 'For Sale', 'Plot', 1, 'Prime Waterfront Commercial Property in Tampa', 'Development opportunity with water access and commercial zoning', 'commercial, waterfront, tampa, development, investment property', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Waterfront access\",\"Commercial zoning\",\"Corner location\",\"High visibility\",\"All utilities available\"]', 'Environmental clearance\r\nSurvey completed\r\nDock possibilities\r\nGrowing area\r\nHighway access', '2025-04-22 04:18:36', '2025-05-22 10:40:36'),
(118, 'Renovated Historic Townhouse', '<p>Beautifully restored 19th-century townhouse combining historic charm with modern conveniences. Original architectural details preserved throughout with thoughtfully updated systems and finishes.</p>', 1350000.00, 'Boston, Massachusetts', 3, 2, 2200, 'Available', 'For Sale', 'House', 1, 'Restored Historic Townhouse in Boston', 'Meticulously renovated 19th-century home with original details', 'historic, townhouse, boston, restored, architectural details', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Original hardwood floors\",\"Restored moldings\",\"Marble fireplaces\",\"Updated systems\",\"Chef\'s kitchen\"]', 'Period details\r\nPrivate garden\r\nBasement storage\r\nEnergy efficient updates\r\nSmart home features', '2025-02-28 05:35:36', '2025-05-22 04:18:36'),
(119, 'Luxury High-Rise Condo', '<p>Sophisticated condo on the 25th floor with wrap-around balcony offering breathtaking city and harbor views. Premium finishes and building amenities provide a five-star living experience.</p>', 1950000.00, 'San Francisco, California', 2, 2, 1750, 'Available', 'For Sale', 'Apartment', 1, 'Luxury Sky-High Condo with Panoramic Views', 'Premium San Francisco high-rise property with wrap-around balcony', 'luxury, condo, san francisco, high-rise, views', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Panoramic views\",\"Wrap-around balcony\",\"Premium finishes\",\"Building concierge\",\"Private elevator lobby\"]', 'Wine refrigerator\r\nSmart home integration\r\nValet parking\r\nSpa and fitness center\r\n24-hour security', '2025-04-10 11:20:36', '2025-05-22 05:15:36'),
(120, 'Countryside Farmhouse', '<p>Charming historic farmhouse on 5 acres with original character and thoughtful modern updates. Property includes a renovated barn, organic garden plots, and picturesque countryside views.</p>', 495000.00, 'Burlington, Vermont', 4, 2, 2400, 'Available', 'For Sale', 'House', 0, 'Historic Farmhouse on 5 Acres in Vermont', 'Country living with renovated farmhouse and outbuildings', 'farmhouse, vermont, countryside, acreage, historic', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"5 acres\",\"Renovated barn\",\"Original hardwood floors\",\"Wood-burning fireplace\",\"Country kitchen\"]', 'Organic garden\r\nFruit trees\r\nCreek access\r\nMountain views\r\nSolar panels', '2025-03-18 06:25:36', '2025-05-22 09:22:36'),
(121, 'Modern Industrial Office', '<p>Trendy office space in a renovated industrial building ideal for creative businesses. Open concept design with flexible workspace areas, exposed ductwork, and abundant natural light.</p>', 8500.00, 'Austin, Texas', 0, 2, 3200, 'Available', 'For Rent', 'Commercial', 0, 'Creative Office Space in Austin\'s Tech District', 'Industrial-style commercial rental for innovative businesses', 'office, industrial, austin, creative space, commercial rental', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Open concept\",\"Polished concrete floors\",\"Exposed ductwork\",\"Loading dock\",\"High-speed internet\"]', 'Shared conference rooms\r\nKitchen area\r\n24/7 access\r\nBike storage\r\nShower facilities', '2025-05-02 04:35:36', '2025-05-22 11:40:36'),
(122, 'Desert Modern Home', '<p>Architectural masterpiece harmonizing with the desert landscape. Indoor-outdoor living spaces, sustainable design features, and stunning mountain views create a unique living experience.</p>', 1250000.00, 'Scottsdale, Arizona', 3, 3, 2800, 'Available', 'For Sale', 'House', 1, 'Architectural Desert Home with Mountain Views', 'Sustainable modern design embracing the Arizona landscape', 'desert, modern, scottsdale, sustainable, architectural', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Mountain views\",\"Indoor-outdoor living\",\"Sustainable design\",\"Negative-edge pool\",\"Desert landscaping\"]', 'Solar power\r\nRainwater harvesting\r\nEnergy efficient\r\nSmart home technology\r\nOutdoor kitchen', '2025-03-25 05:15:36', '2025-05-22 06:30:36'),
(123, 'Lakefront Cabin', '<p>Cozy cabin with 100 feet of private lake frontage. This secluded retreat offers rustic charm with modern comforts, a private dock, and ample outdoor space perfect for recreation and relaxation.</p>', 425000.00, 'Lake Placid, New York', 2, 1, 950, 'Pending', 'For Sale', 'House', 0, 'Rustic Lakefront Cabin with Private Dock', 'Secluded lake retreat with modern amenities and natural beauty', 'cabin, lakefront, lake placid, waterfront, retreat', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"100ft lake frontage\",\"Private dock\",\"Stone fireplace\",\"Screened porch\",\"Boat lift\"]', 'Recently updated\r\nYear-round access\r\nFishing rights\r\nHiking trails nearby\r\nUpdated heating system', '2025-02-20 09:22:36', '2025-05-22 04:15:36'),
(124, 'Downtown Retail Space', '<p>Prime corner retail location in a high-foot-traffic shopping district. Large display windows, flexible floor plan, and excellent visibility make this an ideal space for retail or service businesses.</p>', 750000.00, 'Nashville, Tennessee', 0, 1, 1500, 'Available', 'For Sale', 'Commercial', 0, 'High-Traffic Retail Space in Nashville Shopping District', 'Premium commercial property for retail or service businesses', 'retail, commercial, nashville, storefront, business opportunity', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Corner location\",\"High foot traffic\",\"Large display windows\",\"Storage area\",\"Loading zone\"]', 'Signage rights\r\nRecently renovated\r\nFlexible floor plan\r\nPublic parking nearby\r\nCentral shopping district', '2025-04-12 06:15:36', '2025-05-22 09:35:36'),
(125, 'Oceanfront Penthouse', '<p>Spectacular penthouse with direct ocean views from every room. This luxury residence features expansive terraces, floor-to-ceiling windows, and premium finishes throughout for the ultimate coastal lifestyle.</p>', 5750000.00, 'Malibu, California', 3, 3, 3500, 'Available', 'For Sale', 'Apartment', 1, 'Luxury Malibu Penthouse with Panoramic Ocean Views', 'Premium beachfront residence with expansive outdoor living', 'penthouse, oceanfront, malibu, luxury, beach', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Ocean views\",\"Expansive terraces\",\"Floor-to-ceiling windows\",\"Gourmet kitchen\",\"Private elevator access\"]', 'Beachfront access\r\nBuilding concierge\r\nSmart home technology\r\nWine room\r\nSpa-like bathrooms', '2025-03-15 10:40:36', '2025-05-22 05:25:36'),
(126, 'Mixed-Use Development Opportunity', '<p>Strategic parcel with mixed-use zoning in a rapidly developing area. Excellent potential for retail, residential, or combined use development with all utilities and approvals in place.</p>', 2350000.00, 'Raleigh, North Carolina', 0, 0, 87120, 'Available', 'For Sale', 'Plot', 0, 'Prime Mixed-Use Development Land in Growing Raleigh Area', 'Strategic investment opportunity with flexible zoning options', 'development, mixed-use, raleigh, commercial, investment', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Mixed-use zoning\",\"Corner location\",\"All utilities\",\"Environmental clearance\",\"Traffic study completed\"]', 'Development plans available\r\nTax incentive zone\r\nGrowing area\r\nHighway visibility\r\nPublic transit access', '2025-04-05 04:20:36', '2025-05-22 09:35:36'),
(127, 'Victorian Bed & Breakfast', '<p>Established bed and breakfast in a meticulously restored Victorian mansion. This turnkey business opportunity includes period furnishings, established clientele, and updated systems throughout.</p>', 1950000.00, 'Savannah, Georgia', 7, 7, 4800, 'Available', 'For Sale', 'Commercial', 1, 'Historic Victorian B&B in Savannah\'s Historic District', 'Turnkey hospitality business with established clientele', 'bed and breakfast, victorian, savannah, historic, business opportunity', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Historic district location\",\"Turnkey operation\",\"Period details\",\"Updated systems\",\"Commercial kitchen\"]', 'Established website\r\nOnline booking system\r\nAntique furnishings included\r\nSeparate owner\'s quarters\r\nGarden courtyard', '2025-03-10 05:15:36', '2025-05-22 09:22:36'),
(128, 'Contemporary Mountain Condo', '<p>Modern ski-in/ski-out condo with stunning slope views. This fully furnished property offers contemporary design, premium finishes, and excellent rental income potential in a premier resort location.</p>', 895000.00, 'Park City, Utah', 2, 2, 1200, 'Available', 'For Sale', 'Apartment', 0, 'Ski-In/Ski-Out Condo in Park City Resort', 'Contemporary mountain property with rental income potential', 'ski, condo, park city, mountain, investment property', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Ski-in/ski-out access\",\"Mountain views\",\"Fireplace\",\"Furnished\",\"Resort amenities\"]', 'Rental history\r\nHot tub access\r\nUnderground parking\r\nStorage locker\r\nConcierge services', '2025-02-22 10:30:36', '2025-05-22 06:15:36'),
(129, 'Historic Downtown Loft', '<p>Character-filled loft in a converted historic building. This unique property blends original architectural elements with modern design and comfort in a vibrant downtown location close to dining and entertainment.</p>', 3200.00, 'Denver, Colorado', 1, 1, 950, 'Available', 'For Rent', 'Apartment', 0, 'Authentic Historic Loft in Denver\'s Arts District', 'Character-rich rental with original architectural elements', 'loft, historic, denver, rental, downtown', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Exposed brick\",\"High ceilings\",\"Original hardwood floors\",\"Industrial windows\",\"Building security\"]', 'Laundry on-site\r\nSecure bike storage\r\nPet friendly\r\nCentral location\r\nFitness center access', '2025-05-03 04:15:36', '2025-05-22 05:35:36'),
(130, 'Mediterranean Villa Estate', '<p>Luxurious Mediterranean-inspired estate on a private 2-acre lot. This exceptional property features detailed craftsmanship, resort-style pool area, guest house, and spectacular landscaping.</p>', 3950000.00, 'Naples, Florida', 5, 6, 6500, 'Available', 'For Sale', 'House', 1, 'Exclusive Mediterranean Estate in Naples', 'Resort-like luxury property with guest house and premium features', 'mediterranean, estate, naples, luxury, villa', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"2-acre private lot\",\"Resort-style pool\",\"Guest house\",\"Wine cellar\",\"Home theater\"]', 'Summer kitchen\r\nMarble flooring\r\nCustom millwork\r\nSmart home technology\r\nMotor court', '2025-03-20 10:20:36', '2025-05-22 04:45:36'),
(131, 'Urban Micro Apartment', '<p>Innovative micro apartment with space-saving design elements. This affordable urban living option features convertible furniture, built-in storage, and access to shared amenities in a central location.</p>', 1800.00, 'Washington, DC', 0, 1, 380, 'Available', 'For Rent', 'Apartment', 0, 'Efficient Micro Apartment in Downtown DC', 'Innovative urban living with space-maximizing design', 'micro apartment, efficient, washington dc, affordable, urban', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Convertible furniture\",\"Built-in storage\",\"Building amenities\",\"Central location\",\"Public transit access\"]', 'Utilities included\r\nShared workspace\r\nRooftop access\r\nPet friendly\r\nBike storage', '2025-04-28 09:22:36', '2025-05-22 04:30:36'),
(132, 'Equestrian Estate', '<p>Premier equestrian property on 15 acres featuring a custom main residence, state-of-the-art stables, riding arena, and pastures. Ideal for serious equestrians or hobby horse owners.</p>', 2750000.00, 'Lexington, Kentucky', 4, 3, 4200, 'Available', 'For Sale', 'House', 1, 'Luxury Equestrian Estate in Kentucky Horse Country', 'Premium horse property with custom residence and facilities', 'equestrian, estate, lexington, horse property, acreage', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"15 acres\",\"8-stall barn\",\"Riding arena\",\"Custom home\",\"Fenced pastures\"]', 'Tack room\r\nHay storage\r\nTraining facilities\r\nLiving quarters in barn\r\nSpring-fed pond', '2025-02-10 05:35:36', '2025-05-22 11:20:36'),
(133, 'Downtown Restaurant Space', '<p>Turnkey restaurant opportunity in a bustling downtown location. Fully equipped kitchen, bar area, and dining room with established clientele and excellent reviews, ready for new ownership.</p>', 1250000.00, 'Charleston, South Carolina', 0, 2, 2800, 'Available', 'For Sale', 'Commercial', 0, 'Established Restaurant Business in Historic Charleston', 'Turnkey hospitality opportunity with equipment and clientele', 'restaurant, commercial, charleston, business opportunity, turnkey', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Fully equipped kitchen\",\"Bar area\",\"Dining room\",\"Outdoor seating\",\"Walk-in refrigerators\"]', 'Liquor license transferable\r\nPoint of sale system\r\nEstablished social media presence\r\nHistoric building\r\nRecent health inspections', '2025-04-15 06:20:36', '2025-05-22 09:30:36'),
(134, 'Urban Development Parcel', '<p>Strategic urban parcel ready for development with approved plans for a mixed-use project. Prime location in a rapidly growing neighborhood with favorable zoning and incentives.</p>', 4250000.00, 'Philadelphia, Pennsylvania', 0, 0, 130680, 'Available', 'For Sale', 'Plot', 0, 'Prime Development Opportunity in Growing Philadelphia District', 'Urban parcel with approved plans for mixed-use project', 'development, urban, philadelphia, investment, commercial land', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Approved development plans\",\"Mixed-use zoning\",\"Environmental clearance\",\"Central location\",\"All utilities\"]', 'Tax incentive zone\r\nFeasibility studies completed\r\nTraffic study available\r\nPublic transit proximity\r\nGrowing neighborhood', '2025-03-05 04:15:36', '2025-05-22 06:30:36'),
(135, 'Waterfront Modern Home', '<p>Striking contemporary home with direct water access and infinity-edge pool. This architectural masterpiece features walls of glass, open concept living, and premium finishes throughout.</p>', 3850000.00, 'Seattle, Washington', 4, 4, 4100, 'Available', 'For Sale', 'House', 1, 'Contemporary Waterfront Estate with Seattle Skyline Views', 'Architectural masterpiece with premium features and water access', 'waterfront, modern, seattle, contemporary, luxury', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Water frontage\",\"Infinity pool\",\"Walls of glass\",\"Private dock\",\"Rooftop terrace\"]', 'Smart home technology\r\nGeothermal heating\r\nHome theater\r\nWine cellar\r\nElevator', '2025-03-15 05:35:36', '2025-05-22 04:15:36'),
(136, 'Classic Colonial Home', '<p>Stately colonial in an established neighborhood featuring traditional architecture, mature landscaping, and thoughtful updates. This well-maintained family home offers timeless appeal and modern comfort.</p>', 725000.00, 'Richmond, Virginia', 4, 3, 3200, 'Pending', 'For Sale', 'House', 0, 'Classic Colonial Home in Historic Richmond Neighborhood', 'Traditional family residence with updates and mature landscaping', 'colonial, traditional, richmond, family home, classic architecture', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Colonial architecture\",\"Formal dining room\",\"Updated kitchen\",\"Brick exterior\",\"Mature landscaping\"]', 'Two-car garage\r\nFinished basement\r\nNew HVAC (2023)\r\nHardwood floors\r\nScreened porch', '2025-02-18 10:20:36', '2025-05-22 06:30:36'),
(137, 'Luxury Student Housing', '<p>Purpose-built student apartment complex near major university. This fully-leased investment property offers strong returns with premium amenities that attract higher rents and maintain high occupancy.</p>', 6500000.00, 'Ann Arbor, Michigan', 24, 18, 18000, 'Available', 'For Sale', 'Commercial', 0, 'Premium Student Housing Investment Near University of Michigan', 'Fully-leased residential complex with strong returns', 'student housing, investment, ann arbor, commercial, multi-family', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"24 units\",\"Fully leased\",\"Study lounges\",\"Fitness center\",\"High-speed internet throughout\"]', 'On-site management\r\nSecure access\r\nBike storage\r\nLaundry facilities\r\nClose to campus', '2025-04-10 04:15:36', '2025-05-22 09:30:36'),
(138, 'Golf Course Condo', '<p>Tastefully updated condo overlooking the 18th fairway in a premier golf community. This turnkey property features golf course views, recent updates, and access to club amenities.</p>', 450000.00, 'Hilton Head, South Carolina', 2, 2, 1350, 'Available', 'For Sale', 'Apartment', 0, 'Updated Golf Course Condo in Premier Hilton Head Community', 'Turnkey property with course views and club amenities', 'golf course, condo, hilton head, resort, vacation property', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Golf course views\",\"Updated kitchen\",\"Screened lanai\",\"Club membership available\",\"Community pool\"]', 'Furnished option\r\nRental history\r\nTennis courts\r\nBeach access\r\nRecently renovated', '2025-03-25 06:15:36', '2025-05-22 04:40:36'),
(139, 'Industrial Warehouse Space', '<p>Modern warehouse facility with office space and state-of-the-art logistics features. This versatile industrial property offers excellent highway access, loading docks, and ample parking.</p>', 12500.00, 'Dallas, Texas', 0, 2, 12000, 'Available', 'For Rent', 'Commercial', 0, 'Modern Industrial Warehouse with Office Space in Dallas', 'Versatile commercial rental with premium logistics features', 'warehouse, industrial, dallas, commercial rental, logistics', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Loading docks\",\"Office space\",\"High ceilings\",\"Climate controlled\",\"Security system\"]', 'Highway access\r\nFenced yard\r\nAmple parking\r\nZoned industrial\r\nRecently constructed', '2025-05-01 05:30:36', '2025-05-22 04:15:36'),
(140, 'Riverfront Luxury Estate', '<p>Prestigious estate on 3 acres of riverfront property featuring custom architecture, resort-style amenities, and meticulous craftsmanship throughout. A perfect balance of luxury and natural beauty.</p>', 4950000.00, 'Greenwich, Connecticut', 6, 7, 8500, 'Available', 'For Sale', 'House', 1, 'Exclusive Riverfront Estate in Greenwich', 'Ultra-luxury property with custom features and natural beauty', 'riverfront, estate, greenwich, luxury, waterfront', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"3-acre riverfront\",\"Infinity pool\",\"Boat dock\",\"Wine cellar\",\"Home theater\"]', 'Guest house\r\nOutdoor kitchen\r\nTennis court\r\nSmart home technology\r\nElevator', '2025-02-28 09:35:36', '2025-05-22 06:20:36'),
(141, 'Desert Land Investment', '<p>Strategic 10-acre parcel in the path of development with commercial potential. This investment opportunity offers excellent appreciation potential in a rapidly growing region.</p>', 750000.00, 'Henderson, Nevada', 0, 0, 435600, 'Available', 'For Sale', 'Plot', 0, 'Commercial Development Land Near Las Vegas', 'Strategic investment with high appreciation potential', 'land, commercial, henderson, investment, development opportunity', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"10 acres\",\"Commercial zoning\",\"Growing area\",\"Utilities nearby\",\"Highway visibility\"]', 'Development plans available\r\nEnvironmental study completed\r\nDrone footage available\r\nFlat topography\r\nNo flood zone', '2025-04-20 04:20:36', '2025-05-22 09:15:36'),
(142, 'Coastal Cottage', '<p>Charming beach cottage just steps from the ocean. This delightful property features casual coastal style, a spacious deck, and the perfect location for beach living or vacation rental income.</p>', 595000.00, 'Outer Banks, North Carolina', 3, 2, 1500, 'Available', 'For Sale', 'House', 0, 'Beach Cottage Steps from the Ocean in Outer Banks', 'Casual coastal property with rental income potential', 'beach cottage, coastal, outer banks, vacation home, oceanfront', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Ocean proximity\",\"Deck space\",\"Coastal decor\",\"Updated kitchen\",\"Outdoor shower\"]', 'Rental history\r\nStorm shutters\r\nStorage shed\r\nParking underneath\r\nBeach access', '2025-03-10 06:35:36', '2025-05-22 09:20:36'),
(143, 'Downtown Luxury Apartment', '<p>Exclusive apartment in a full-service building with sweeping city views. This sophisticated urban residence features premium finishes, building amenities, and an excellent central location.</p>', 4500.00, 'Chicago, Illinois', 2, 2, 1650, 'Available', 'For Rent', 'Apartment', 1, 'Premium Luxury Rental in Chicago\'s Gold Coast', 'High-end apartment with city views and full service amenities', 'luxury, rental, chicago, downtown, high-rise', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"City views\",\"Concierge service\",\"Hardwood floors\",\"Chef\'s kitchen\",\"Building amenities\"]', 'Parking available\r\nPet friendly\r\nIn-unit laundry\r\nFitness center\r\nRoof deck', '2025-04-28 05:15:36', '2025-05-22 06:30:36'),
(144, 'Historic Brownstone', '<p>Beautifully preserved brownstone in a coveted historic district. This exceptional property retains its original architectural details while offering thoughtful modern updates for contemporary living.</p>', 2950000.00, 'Brooklyn, New York', 5, 3, 3600, 'Available', 'For Sale', 'House', 1, 'Meticulously Restored Brownstone in Brooklyn Heights', 'Historic property combining period details with modern amenities', 'brownstone, historic, brooklyn, townhouse, period details', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Original millwork\",\"Marble fireplaces\",\"Period moldings\",\"Garden level\",\"Roof deck\"]', 'Renovated kitchen\r\nUpdated systems\r\nGarden access\r\nHigh ceilings\r\nCentral air conditioning', '2025-03-05 10:20:36', '2025-05-22 05:15:36'),
(145, 'Retail Plaza Investment', '<p>Fully-leased retail plaza with established tenants and strong income. This turnkey investment property offers stable returns with national and local tenants on long-term leases.</p>', 4250000.00, 'Phoenix, Arizona', 0, 4, 15000, 'Available', 'For Sale', 'Commercial', 0, 'Stabilized Retail Investment Property in Growing Phoenix Suburb', 'Fully-leased commercial plaza with strong returns', 'retail, investment, phoenix, commercial, income property', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Fully leased\",\"National tenants\",\"Long-term leases\",\"High traffic location\",\"Ample parking\"]', 'Recent renovations\r\nTriple net leases\r\nStrong CAP rate\r\nProperty management in place\r\nExpansion potential', '2025-04-15 04:35:36', '2025-05-22 09:15:36'),
(146, 'Lakefront Building Lot', '<p>Premium building site with 150 feet of lake frontage and spectacular views. This shovel-ready property includes approved building plans and all necessary permits for your dream home.</p>', 875000.00, 'Lake Tahoe, Nevada', 0, 0, 43560, 'Available', 'For Sale', 'Plot', 1, 'Premier Lakefront Building Site with Approved Plans', 'Shovel-ready property for custom luxury home', 'lakefront, building lot, lake tahoe, waterfront, luxury homesite', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"150ft lake frontage\",\"Approved building plans\",\"All permits in place\",\"Level building site\",\"Utilities to site\"]', 'Private dock rights\r\nPanoramic views\r\nSheltered bay\r\nSurvey completed\r\nArchitectural renderings available', '2025-03-22 06:15:36', '2025-05-22 10:30:36'),
(147, 'Art Deco Apartment', '<p>Stunning Art Deco apartment in a historic building with preserved original details. This unique property offers vintage charm with tasteful updates in a vibrant cultural district.</p>', 2750.00, 'Miami Beach, Florida', 1, 1, 850, 'Available', 'For Rent', 'Apartment', 0, 'Vintage Art Deco Apartment in South Beach', 'Character-rich rental with period details and updates', 'art deco, vintage, miami beach, rental, historic district', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Original Art Deco details\",\"Terrazzo floors\",\"Updated kitchen\",\"Period tile work\",\"Building security\"]', 'Walk to beach\r\nCentral location\r\nLaundry on-site\r\nUtilities included\r\nFurnished option', '2025-05-05 04:20:36', '2025-05-22 05:15:36'),
(148, 'Mountain Lodge Retreat', '<p>Secluded timber-frame lodge on 20 wooded acres offering privacy and mountain views. This custom-built retreat features rustic-luxury design and outdoor living spaces integrated with nature.</p>', 1850000.00, 'Asheville, North Carolina', 4, 3, 3800, 'Available', 'For Sale', 'House', 0, 'Custom Timber Lodge on 20 Private Acres', 'Secluded mountain retreat with rustic-luxury features', 'mountain, lodge, asheville, timber frame, acreage', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"20 wooded acres\",\"Timber frame construction\",\"Stone fireplace\",\"Mountain views\",\"Wrap-around deck\"]', 'Hiking trails\r\nStream on property\r\nSolar power\r\nGuest apartment\r\nWorkshop/studio', '2025-02-18 05:35:36', '2025-05-22 10:20:36'),
(149, 'Office Condominium', '<p>Professional office condominium in a well-maintained business park. This move-in ready space offers an efficient layout, recent updates, and a professional environment perfect for small to medium businesses.</p>', 425000.00, 'Bellevue, Washington', 0, 2, 1500, 'Available', 'For Sale', 'Commercial', 0, 'Professional Office Condo in Prime Bellevue Location', 'Move-in ready commercial space for business owners', 'office, commercial, bellevue, professional, business space', 'property_images/f1.png', '[\"property_images/f1.png\",\"property_images/g1.png\",\"property_images/f2.png\"]', '[\"Move-in ready\",\"Conference room\",\"Reception area\",\"Break room\",\"Private offices\"]', 'Covered parking\r\nBuilding security\r\nRecently updated\r\nBuilding amenities\r\nNetworking opportunities', '2025-04-10 09:20:36', '2025-05-22 06:15:36'),
(150, 'Oceanview Hillside Lot', '<p>Premium hillside property with panoramic ocean views and approved architectural plans. This rare development opportunity offers the chance to build your dream home in a prestigious coastal community.</p>', 1250000.00, 'Laguna Beach, California', 0, 0, 21780, 'Available', 'For Sale', 'Plot', 0, 'Premium Ocean View Building Site in Laguna Beach', 'Hillside property with approved plans and stunning views', 'ocean view, building lot, laguna beach, development, luxury homesite', 'property_images/f2.png', '[\"property_images/f2.png\",\"property_images/g1.png\",\"property_images/f1.png\"]', '[\"Ocean views\",\"Approved architectural plans\",\"All utilities on site\",\"Graded pad\",\"Gated community\"]', 'Geological reports\r\nSurvey completed\r\nRendering available\r\nNo HOA\r\nAward-winning school district', '2025-03-15 06:30:36', '2025-05-22 04:45:36');

-- --------------------------------------------------------

--
-- Table structure for table `property_inquiries`
--

CREATE TABLE `property_inquiries` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `property_title` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','contacted','closed') NOT NULL DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_inquiries`
--

INSERT INTO `property_inquiries` (`id`, `property_id`, `property_title`, `name`, `email`, `phone`, `message`, `status`, `created_at`) VALUES
(1, 59, 'Exclusive Penthouse Apartment', 'Hassan Raza', 'hassanmahammad577@gmail.com', '03070303924', 'I\'m interested in this property. Please contact me with more information.', 'new', '2025-05-21 21:16:31');

-- --------------------------------------------------------

--
-- Table structure for table `sent_emails`
--

CREATE TABLE `sent_emails` (
  `id` int(11) NOT NULL,
  `campaign_id` int(11) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `email_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`email_ids`)),
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `rating` int(11) DEFAULT 5,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `position`, `message`, `image`, `rating`, `status`, `created_at`, `updated_at`) VALUES
(4, 'Daniel Reed', 'Software Engineer at Google', 'Emily made the home-buying process surprisingly stress-free. She was transparent, reliable, and truly had our best interest at heart.', '01.jpg', 5, 1, '2025-05-22 19:21:43', '2025-05-22 20:49:43'),
(5, 'Sarah Kim', 'Marketing Manager at Amazon', 'Jason helped us sell our condo in Brooklyn above asking price — in just 6 days. Highly recommended!', '02.jpg', 5, 1, '2025-05-22 19:22:46', '2025-05-22 20:49:58'),
(6, 'Laura Jennings', 'Nurse Practitioner', 'Carlos walked us through every step and answered all our late-night questions. We felt truly taken care of.', '02.jpg', 4, 1, '2025-05-22 19:23:12', '2025-05-22 20:50:01'),
(7, 'David Nguyen', 'Small Business Owner', 'Megan is a powerhouse. She knows the coastal Florida market inside out and helped us land our vacation home.', '01.jpg', 5, 1, '2025-05-22 19:23:37', '2025-05-22 20:49:49');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `uid` int(50) NOT NULL,
  `uname` varchar(100) NOT NULL,
  `uemail` varchar(100) NOT NULL,
  `uphone` varchar(20) NOT NULL,
  `upass` varchar(50) NOT NULL,
  `utype` varchar(50) NOT NULL,
  `uimage` varchar(300) NOT NULL,
  `bio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`uid`, `uname`, `uemail`, `uphone`, `upass`, `utype`, `uimage`, `bio`) VALUES
(14, 'admin', 'admin@gmail.com', '9876543210', 'admin', 'user', '3.jpg', NULL),
(22, 'Emily Carter', 'emily.carter@urbanestates.com', '(213) 555-0198', 'disha', 'agent', '02.jpg', 'Emily is a seasoned real estate agent with 10+ years of experience helping families find their dream homes across Los Angeles. She\'s known for her integrity and negotiation skills.'),
(28, 'Jason Thompson', 'jason.thompson@metrokeyrealty.com', '(646) 555-0241', '$2y$10$pkMgoeHMLf08ipvkCX2pyOh/iiSiMkdyKgbp/HE5URy', 'agent', '01.jpg', 'Jason specializes in Manhattan high-rises and Brooklyn brownstones. He brings deep market insights and a no-nonsense approach to every deal.'),
(29, 'Megan Walker', 'megan.walker@coastalnestrealty.com', '(904) 555-0144', '$2y$10$Lsrm6IOlEBNnZBa7SHij4.WxGDyxqSfoA27ZSLvdrSL', 'agent', '02.jpg', 'Megan serves the Jacksonville and coastal Florida areas, focusing on waterfront properties and investment homes. She\'s known for her energy and commitment to clients');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_settings`
--
ALTER TABLE `contact_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_content`
--
ALTER TABLE `homepage_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_features`
--
ALTER TABLE `homepage_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `milestone_images`
--
ALTER TABLE `milestone_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletters`
--
ALTER TABLE `newsletters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `property`
--
ALTER TABLE `property`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `property_inquiries`
--
ALTER TABLE `property_inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sent_emails`
--
ALTER TABLE `sent_emails`
  ADD PRIMARY KEY (`id`),
  ADD KEY `campaign_id` (`campaign_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `aid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `campaigns`
--
ALTER TABLE `campaigns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_settings`
--
ALTER TABLE `contact_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `homepage_content`
--
ALTER TABLE `homepage_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `homepage_features`
--
ALTER TABLE `homepage_features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `milestone_images`
--
ALTER TABLE `milestone_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `newsletters`
--
ALTER TABLE `newsletters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `property`
--
ALTER TABLE `property`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT for table `property_inquiries`
--
ALTER TABLE `property_inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sent_emails`
--
ALTER TABLE `sent_emails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `uid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sent_emails`
--
ALTER TABLE `sent_emails`
  ADD CONSTRAINT `sent_emails_ibfk_1` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
