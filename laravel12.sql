-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2025 at 11:21 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel12`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `details` longtext DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `order_level` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `role_id`, `name`, `email`, `email_verified_at`, `password`, `address`, `mobile`, `image`, `details`, `gender`, `order_level`, `status`, `remember_token`, `created_at`, `updated_at`, `last_login_at`) VALUES
(1, 1, 'Admin User', 'admin@example.com', '2025-08-24 08:10:43', '$2y$12$klCqfRnEyqKjrMd7XW97eeBlGIvr.IMJEYRVaeUFGdL9KBBTEUbf.', '123 Admin Street', '1234567890', NULL, 'System administrator', 'male', 1, 1, 'q19tyD9BMf', '2025-08-24 08:10:43', '2025-08-25 05:00:33', '2025-08-25 05:00:33'),
(2, 2, 'Editor User', 'editor@example.com', '2025-08-24 08:10:43', '$2y$12$QU22oppbmUbT5s8F93HXkem48N/dga4kr4DN9wXk4OA6nRPsCmpNi', '456 Editor Avenue', '0987654321', NULL, 'Content editor', 'female', 2, 1, 'tLmx1slyY9', '2025-08-24 08:10:43', '2025-08-24 08:10:43', '2025-08-24 08:10:43'),
(3, 3, 'Regular User', 'user@example.com', '2025-08-24 08:10:43', '$2y$12$LV00qc2KHd3sNJbYkzobousRAsA7K674t7JThfpEuiUWGFWU.sY3W', '789 User Road', '1122334455', NULL, 'Regular user', 'male', 3, 1, 'iyE9lJvH3x', '2025-08-24 08:10:44', '2025-08-24 08:10:44', '2025-08-24 08:10:44');

-- --------------------------------------------------------

--
-- Table structure for table `admin_password_reset_tokens`
--

CREATE TABLE `admin_password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `amenities`
--

CREATE TABLE `amenities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `font_icon` varchar(255) DEFAULT NULL,
  `order_level` int(11) NOT NULL DEFAULT 0,
  `display_on` varchar(255) NOT NULL DEFAULT 'listing_details',
  `meta_keywords` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `amenities`
--

INSERT INTO `amenities` (`id`, `name`, `slug`, `excerpt`, `image`, `font_icon`, `order_level`, `display_on`, `meta_keywords`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Wi-Fi', 'wi-fi', 'Fast and reliable internet throughout the property.', 'images/Sgg8P3FKOfRPDgZ6Ct4Goh0BrsFXgZUUq9xK1cj5.png', 'bi bi-wifi', 1, 'listing_details', 'wifi, internet, wireless', 'High-speed Wi-Fi available across all rooms.', 1, '2025-08-24 08:10:45', '2025-08-24 08:52:48'),
(2, 'Air Conditioning', 'air-conditioning', 'Stay cool with AC in every room.', 'images/7zAJ0p5qH1QzdNk9SigcTHuaM8sojaXZLYEb2xxn.png', 'bi bi-snowflake', 2, 'listing_details', 'ac, cooling, air conditioning', 'Enjoy air conditioning for a comfortable temperature indoors.', 1, '2025-08-24 08:10:45', '2025-08-24 08:53:14'),
(3, 'Heating', 'heating', 'Heating system for cozy stays in colder weather.', 'images/AVxKub6gDyLIcFhTGRPJ9rSRX93NmO0iGINRNcdc.png', 'bi bi-thermometer-half', 3, 'listing_details', 'heating, warm, temperature control', 'Stay warm with a reliable heating system.', 1, '2025-08-24 08:10:45', '2025-08-24 08:53:42'),
(4, 'TV with Streaming', 'tv-with-streaming', 'Smart TV with Netflix, YouTube & more.', 'images/bW6hPqCVGI8pjAxZFuTzo04mxhyj4CqQtkIogSOw.png', 'bi bi-tv', 4, 'listing_details', 'tv, smart tv, netflix, streaming', 'Watch your favorite shows with access to streaming platforms.', 1, '2025-08-24 08:10:45', '2025-08-24 08:54:22'),
(5, 'Washer', 'washer', 'In-unit washer for laundry needs.', 'images/GQF75wFg2Qqpx0STptNuzPaGXXyEjF4cJemueZLg.png', 'bi bi-water', 5, 'listing_details', 'washer, laundry, washing machine', 'Convenient washing machine for personal laundry.', 1, '2025-08-24 08:10:45', '2025-08-24 08:54:57'),
(6, 'Dryer', 'dryer', 'In-unit dryer to dry clothes quickly.', 'images/kmTEkZR9almDQl63LLJqKYUBmY6L7j8MqYNDeoax.png', 'bi bi-fan', 6, 'listing_details', 'dryer, laundry, dry clothes', 'Dry your clothes with the in-unit dryer.', 1, '2025-08-24 08:10:45', '2025-08-24 08:55:30'),
(7, 'Free Parking', 'free-parking', 'On-site or street parking at no cost.', 'images/RWypO1SmpyY9AaD4zkJa3yIXVPfcFBSnM5v4DZC7.png', 'bi bi-p-square', 7, 'listing_details', 'parking, free parking, on-site, car', 'Park your car easily and safely for free.', 1, '2025-08-24 08:10:45', '2025-08-24 08:56:16'),
(8, 'Kitchen', 'kitchen', 'Fully equipped kitchen to cook meals.', 'images/xH6XMMuYm2Z6UeGZnMsrd0Yu52GLm79tMzj4yPrg.png', 'bi bi-egg-fried', 8, 'listing_details', 'kitchen, cook, utensils, stove', 'Everything you need to prepare your own meals.', 1, '2025-08-24 08:10:45', '2025-08-24 08:56:39'),
(9, 'Dedicated Workspace', 'dedicated-workspace', 'A quiet desk area for work.', 'images/gtE039EJ14m5HZmhS7oSsvGkpHyWrySr8ginIXmX.png', 'bi bi-laptop', 9, 'listing_details', 'workspace, desk, work, remote job', 'Comfortable workspace ideal for working remotely.', 1, '2025-08-24 08:10:45', '2025-08-24 08:57:19'),
(10, 'Smoke Alarm', 'smoke-alarm', 'Smoke detectors installed for safety.', 'images/zX1Ap5k1VfyASEN5A00BzyQ6QvpTbISNz4pGFRAD.png', 'bi bi-bell', 10, 'listing_details', 'smoke alarm, detector, fire safety', 'Smoke alarms installed in key areas of the property.', 1, '2025-08-24 08:10:45', '2025-08-24 08:57:51'),
(11, 'Pet Friendly', 'pet-friendly', 'Bring your furry friends along.', 'images/QWxxGsdb60ZUmjv2EscL0CKmYJYUMqOlX3seCipf.png', 'bi bi-paw', 11, 'listing_details', 'pet friendly, dogs, cats, pets allowed', 'Pets are welcome with some restrictions.', 1, '2025-08-24 08:10:45', '2025-08-24 08:58:24'),
(12, 'Pool', 'pool', 'Enjoy a shared or private pool.', 'images/qI0biD4GvAAPq5sYe4hTQ62K1x7hrXgqaVAqgInb.png', 'bi bi-water', 12, 'listing_details', 'pool, swimming, private, shared', 'Access to a clean and well-maintained pool.', 1, '2025-08-24 08:10:45', '2025-08-24 08:58:47'),
(13, 'Private Entrance', 'private-entrance', 'Enter the property without shared spaces.', 'images/YAon6DwWGWvoOqPI1wcE1DBWgUYbSSoVH63xZNg0.png', 'bi bi-door-open', 13, 'listing_details', 'private entrance, independent, secure entry', 'Private entry for convenience and privacy.', 1, '2025-08-24 08:10:45', '2025-08-24 08:59:17');

-- --------------------------------------------------------

--
-- Table structure for table `amenity_listing`
--

CREATE TABLE `amenity_listing` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `amenity_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `amenity_listing`
--

INSERT INTO `amenity_listing` (`id`, `listing_id`, `amenity_id`, `created_at`, `updated_at`) VALUES
(1, 8, 1, NULL, NULL),
(2, 8, 2, NULL, NULL),
(3, 8, 4, NULL, NULL),
(4, 8, 7, NULL, NULL),
(5, 11, 1, NULL, NULL),
(6, 11, 2, NULL, NULL),
(7, 11, 3, NULL, NULL),
(8, 11, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `analytics_data`
--

CREATE TABLE `analytics_data` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_url` varchar(255) NOT NULL,
  `browser` varchar(255) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `availabilities`
--

CREATE TABLE `availabilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `status` enum('available','booked','blocked') NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `availabilities`
--

INSERT INTO `availabilities` (`id`, `listing_id`, `date`, `status`, `created_at`, `updated_at`) VALUES
(1, 8, '2025-08-24', 'available', '2025-08-24 09:12:23', '2025-08-24 09:12:23'),
(2, 8, '2025-08-25', 'available', '2025-08-24 09:12:24', '2025-08-24 09:12:24'),
(3, 8, '2025-08-26', 'booked', '2025-08-24 09:12:24', '2025-08-24 09:12:24'),
(4, 8, '2025-08-27', 'available', '2025-08-24 09:12:24', '2025-08-24 09:12:24'),
(5, 8, '2025-08-28', 'booked', '2025-08-24 09:12:24', '2025-08-24 09:12:24'),
(6, 8, '2025-08-29', 'available', '2025-08-24 09:12:24', '2025-08-24 09:12:24'),
(7, 8, '2025-08-30', 'booked', '2025-08-24 09:12:24', '2025-08-24 09:12:24');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `banner_title` varchar(255) NOT NULL,
  `banner_sub_title` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `banner_link` varchar(255) DEFAULT NULL,
  `banner_text` varchar(255) DEFAULT NULL,
  `order_level` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `special_requests` text DEFAULT NULL,
  `terms_accepted` tinyint(1) NOT NULL DEFAULT 0,
  `adults` int(11) NOT NULL DEFAULT 1,
  `children` int(11) NOT NULL DEFAULT 0,
  `infants` int(11) NOT NULL DEFAULT 0,
  `pets` int(11) NOT NULL DEFAULT 0,
  `total_price` decimal(10,2) DEFAULT NULL,
  `phone_number` varchar(255) NOT NULL,
  `payment_screenshot` varchar(255) NOT NULL,
  `pay_status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `transaction_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `listing_id`, `check_in`, `check_out`, `special_requests`, `terms_accepted`, `adults`, `children`, `infants`, `pets`, `total_price`, `phone_number`, `payment_screenshot`, `pay_status`, `status`, `transaction_id`, `created_at`, `updated_at`) VALUES
(1, 4, 8, '2025-08-25', '2025-08-27', 'rwa', 1, 5, 0, 0, 0, 140.00, '9800000000', 'images/sIZLKeVwEqNPh7ctv4mnDs3z5Ort17cB6Tsng8Gy.jpg', 'Paid', 'Confirmed', '9a5b19af-05ab-4b3e-bae1-b8faa32831bb', '2025-08-25 05:34:59', '2025-08-25 05:36:44');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `font_icon` varchar(255) DEFAULT NULL,
  `order_level` int(11) NOT NULL DEFAULT 0,
  `display_on` enum('home','menu','search_filter','all') NOT NULL DEFAULT 'home',
  `category_type` enum('listing','blog','service','other') NOT NULL DEFAULT 'listing',
  `meta_keywords` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `excerpt`, `image`, `font_icon`, `order_level`, `display_on`, `category_type`, `meta_keywords`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Homes', 'homes', 'Book places to stay—houses, apartments, unique homes, and more.', NULL, 'fa-solid fa-house', 1, 'menu', 'listing', 'homes, accommodations, rentals, stay', 'Find the perfect place to stay—homes, apartments, cabins, and unique spaces.', 1, '2025-08-24 08:10:45', '2025-08-24 08:10:45'),
(2, NULL, 'Experiences', 'experiences', 'Unique activities led by hosts—things to do around the world.', NULL, 'fa-solid fa-person-hiking', 2, 'menu', 'listing', 'experiences, activities, tours, local experiences', 'Discover unforgettable experiences hosted by locals—tours, workshops, and more.', 1, '2025-08-24 08:10:45', '2025-08-24 08:10:45'),
(3, NULL, 'Services', 'services', 'Additional services to make your trip smoother and more enjoyable.', NULL, 'fa-solid fa-concierge-bell', 3, 'menu', 'other', 'services, concierge, extras', 'Enhance your stay with helpful services—cleaning, concierge, and more.', 1, '2025-08-24 08:10:46', '2025-08-24 08:10:46'),
(4, 1, 'House', 'house', NULL, 'images/ASPYfAxVwhplnySb9Sexqd14HwHQlXxQRxj9qLYA.png', NULL, 1, 'search_filter', 'listing', NULL, 'House', 1, '2025-08-24 08:10:46', '2025-08-24 08:18:00'),
(5, 1, 'Apartment', 'apartment', NULL, 'images/FDbJLV4rBDqGMw0d9B4anIKb7eL6PJMYkxl9ONEO.png', NULL, 2, 'search_filter', 'listing', NULL, 'Apartment', 1, '2025-08-24 08:10:46', '2025-08-24 08:18:18'),
(6, 1, 'Cabin', 'cabin', NULL, 'images/3XzmR9Oy9FLSC8QOCMhFOKIcl01WCkVLD4OfTLwR.png', NULL, 3, 'search_filter', 'listing', NULL, 'Cabin', 1, '2025-08-24 08:10:46', '2025-08-24 08:18:28'),
(7, 1, 'Villa', 'villa', NULL, 'images/I7WAZW8CKEPkPNo7hqvkWdI47xumufxKgot6Zc12.png', NULL, 4, 'search_filter', 'listing', NULL, 'Villa', 1, '2025-08-24 08:10:46', '2025-08-24 08:18:43'),
(8, 1, 'Guesthous', 'guesthous', NULL, 'images/n3ieeHrigsJFAejY55lBz45AxKKFd7T1H5meEZEt.png', NULL, 5, 'search_filter', 'listing', NULL, 'Guesthous', 1, '2025-08-24 08:10:46', '2025-08-24 08:18:57'),
(9, 1, 'Cottage', 'cottage', NULL, 'images/M5jU42ypdenxSGTpe4JmgXWLeAIcxN4elyNSr6uu.png', NULL, 6, 'search_filter', 'listing', NULL, 'Cottage', 1, '2025-08-24 08:10:46', '2025-08-24 08:19:36');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `display_on` varchar(255) NOT NULL DEFAULT 'default',
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `order_level` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `display_on`, `question`, `answer`, `order_level`, `status`, `created_at`, `updated_at`) VALUES
(1, 'homepage,booking', 'What types of accommodations does Nepali BNB offer?', 'Nepali BNB offers a variety of vacation rentals, including homestays, guest houses, apartments, and unique stays like eco-lodges and mountain cabins in Kathmandu, Pokhara, Chitwan, and other popular Nepal destinations.', 1, 1, '2025-08-24 08:10:48', '2025-08-24 08:10:48'),
(2, 'booking', 'How can I book a vacation rental on Nepali BNB?', 'Browse our listings on the Nepali BNB website or app, select your preferred accommodation, check availability, and complete the booking securely with our payment system. You’ll need to log in or create an account to finalize your reservation.', 2, 1, '2025-08-24 08:10:48', '2025-08-24 08:10:48'),
(3, 'login,register', 'How do I create an account or log in to Nepali BNB?', 'Click \"Sign Up\" or \"Log In\" on our website or app. You can register using your email, phone number, or social media accounts. Follow the prompts to verify your identity and set up your profile.', 3, 1, '2025-08-24 08:10:48', '2025-08-24 08:10:48'),
(4, 'homepage,host', 'What’s the difference between a guest and a host on Nepali BNB?', 'Guests book accommodations for travel or stays, while hosts list and manage properties for guests to rent. Guests enjoy unique stays, and hosts earn income by sharing their spaces.', 4, 1, '2025-08-24 08:10:48', '2025-08-24 08:10:48'),
(5, 'host', 'How can I become a host on Nepali BNB?', 'To become a host, sign up or log in, go to the \"Become a Host\" section, and follow the steps to list your property. You’ll need to provide details about your space, upload photos, set pricing, and complete our host verification process.', 5, 1, '2025-08-24 08:10:48', '2025-08-24 08:10:48'),
(6, 'host,profile', 'Can I switch from being a guest to a host on Nepali BNB?', 'Yes! If you’re a guest, you can easily become a host by visiting the \"Become a Host\" section in your account. Complete the property listing process and verification to start hosting.', 6, 1, '2025-08-24 08:10:48', '2025-08-24 08:10:48'),
(7, 'booking,host', 'Are Nepali BNB hosts verified?', 'Yes, all hosts undergo a verification process, including identity checks and property validation, to ensure a safe and trustworthy experience for guests.', 7, 1, '2025-08-24 08:10:48', '2025-08-24 08:10:48'),
(8, 'booking', 'What is the cancellation policy for bookings?', 'Cancellation policies vary by property and are set by the host. You can view the specific policy on each listing’s page before booking. Contact our support team for further assistance.', 8, 1, '2025-08-24 08:10:48', '2025-08-24 08:10:48'),
(9, 'homepage,booking', 'Can I get local travel recommendations for my stay in Nepal?', 'Absolutely! Our hosts and customer support team can provide personalized recommendations for local attractions, dining, and activities in Nepal to enhance your experience.', 9, 1, '2025-08-24 08:10:48', '2025-08-24 08:10:48'),
(10, 'homepage,booking', 'How does Nepali BNB ensure guest safety?', 'We prioritize safety with verified hosts, secure payment systems, and 24/7 customer support. Guests can also read reviews and communicate with hosts before booking.', 10, 1, '2025-08-24 08:10:48', '2025-08-24 08:10:48');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_on` varchar(255) NOT NULL DEFAULT 'default',
  `image` varchar(255) NOT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `order_level` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `host_referrals`
--

CREATE TABLE `host_referrals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `referrer_id` bigint(20) UNSIGNED NOT NULL,
  `referred_email` varchar(255) NOT NULL,
  `referral_code` varchar(255) NOT NULL,
  `status` enum('pending','completed','rewarded') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `listings`
--

CREATE TABLE `listings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `province` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `house_rules` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`house_rules`)),
  `accommodate` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`accommodate`)),
  `latitude` decimal(9,6) DEFAULT NULL,
  `longitude` decimal(9,6) DEFAULT NULL,
  `new_price` decimal(8,2) NOT NULL,
  `cleaning_fee` decimal(8,2) DEFAULT NULL,
  `service_fee` decimal(8,2) DEFAULT NULL,
  `listing_type` enum('Entire Home','Private Room','Shared Room') NOT NULL DEFAULT 'Entire Home',
  `minimum_nights` int(11) NOT NULL DEFAULT 1,
  `cancellation_policy` enum('flexible','moderate','strict') NOT NULL DEFAULT 'flexible',
  `instant_bookable` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `views` int(11) NOT NULL DEFAULT 0,
  `meta_keywords` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `listings`
--

INSERT INTO `listings` (`id`, `user_id`, `category_id`, `title`, `slug`, `description`, `address`, `city`, `province`, `image`, `gallery`, `house_rules`, `accommodate`, `latitude`, `longitude`, `new_price`, `cleaning_fee`, `service_fee`, `listing_type`, `minimum_nights`, `cancellation_policy`, `instant_bookable`, `status`, `views`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 1, 9, 'Himalayan Serenity Cabin', 'himalayan-serenity-cabin', 'A tranquil wooden cabin in Nagarkot with panoramic Himalayan views, perfect for nature lovers and stargazers.', '45 Hilltop Lane', 'achham', 'Koshi Province', NULL, '[]', '\"[\\\"No smoking indoors\\\",\\\"No pets\\\",\\\"Quiet hours after 10 PM\\\",\\\"No open fires\\\"]\"', '[{\"label\":\"Guests\",\"value\":\"4\"},{\"label\":\"Bedrooms\",\"value\":\"2\"},{\"label\":\"Beds\",\"value\":\"3\"},{\"label\":\"Bathrooms\",\"value\":\"1\"}]', 27.715000, 85.520000, 95.00, 15.00, 12.00, 'Entire Home', 1, 'moderate', 1, 1, 0, 'Nagarkot cabin, Himalayan retreat, nature getaway, Nepal vacation, sunrise views', 'Unwind in this serene cabin in Nagarkot with stunning Himalayan sunrise views. Perfect for couples, it features a cozy fireplace, Wi-Fi, and hiking trails. Book your escape!', '2025-08-24 08:10:46', '2025-08-24 08:46:46'),
(2, 1, 1, 'Pokhara Lakeside Studio', 'pokhara-lakeside-studio', 'A modern studio apartment steps from Phewa Lake, ideal for couples exploring Pokhara’s vibrant scene.', '12 Lakeside Avenue', 'Pokhara', 'Gandaki', NULL, '[]', '[\"No smoking\",\"No pets\",\"No parties\",\"Respect neighbors\"]', '[{\"label\":\"Guests\",\"value\":2},{\"label\":\"Bedrooms\",\"value\":1},{\"label\":\"Beds\",\"value\":1},{\"label\":\"Bathrooms\",\"value\":1}]', 28.209000, 83.959000, 70.00, 10.00, 8.00, 'Entire Home', 1, 'flexible', 0, 1, 1, 'Pokhara studio, lakeside apartment, Nepal vacation, modern rental, Phewa Lake', 'Enjoy this stylish studio near Phewa Lake in Pokhara, perfect for couples. With Wi-Fi, a private balcony, and lake views, it’s your ideal base for adventure. Book now!', '2025-08-24 08:10:46', '2025-08-26 11:08:39'),
(3, 1, 1, 'Trishuli Riverside Eco-Hut', 'trishuli-riverside-eco-hut', 'An eco-friendly bamboo hut along the Trishuli River, perfect for rafting and nature enthusiasts.', '88 Riverfront Path', 'Dhading', 'Bagmati', NULL, '[]', '[\"No smoking\",\"No loud music\",\"Respect wildlife\",\"Eco-friendly waste disposal\"]', '[{\"label\":\"Guests\",\"value\":3},{\"label\":\"Bedrooms\",\"value\":1},{\"label\":\"Beds\",\"value\":2},{\"label\":\"Bathrooms\",\"value\":1}]', 27.583000, 84.465000, 55.00, 8.00, 7.00, 'Entire Home', 1, 'flexible', 1, 1, 0, 'Trishuli eco-hut, riverfront stay, Nepal adventure, eco-friendly, rafting getaway', 'Stay in this eco-friendly bamboo hut by the Trishuli River, ideal for rafting and nature lovers. Enjoy river views, a hammock, and guided tours. Book your adventure now!', '2025-08-24 08:10:46', '2025-08-24 08:10:46'),
(4, 1, 6, 'Lumbini Meditation Retreat', 'lumbini-meditation-retreat', 'A serene guesthouse near Lumbini’s sacred gardens, ideal for spiritual seekers and meditators.', '77 Peace Road', 'ilam', 'Koshi Province', NULL, '[]', '\"[\\\"No smoking\\\",\\\"No alcohol\\\",\\\"Quiet hours after 9 PM\\\",\\\"Respect sacred sites\\\"]\"', '[{\"label\":\"Guests\",\"value\":\"2\"},{\"label\":\"Bedrooms\",\"value\":\"1\"},{\"label\":\"Beds\",\"value\":\"1\"},{\"label\":\"Bathrooms\",\"value\":\"1\"}]', 27.471000, 83.276000, 65.00, 10.00, 8.00, 'Private Room', 1, 'moderate', 0, 1, 0, 'Lumbini retreat, meditation stay, Nepal spiritual, sacred gardens, peaceful getaway', 'Find tranquility at this guesthouse near Lumbini’s sacred gardens. Perfect for meditation, it offers a quiet garden, Wi-Fi, and spiritual tours. Book your serene stay!', '2025-08-24 08:10:46', '2025-08-24 08:46:32'),
(5, 1, 1, 'Everest View Trekker’s Lodge', 'everest-view-trekkers-lodge', 'A warm lodge in Namche Bazaar, offering stunning Everest views for trekkers.', '33 Trekker’s Lane', 'Namche Bazaar', 'Koshi', NULL, '[]', '[\"No smoking\",\"No pets\",\"Quiet hours after 10 PM\",\"Respect trekking routes\"]', '[{\"label\":\"Guests\",\"value\":6},{\"label\":\"Bedrooms\",\"value\":3},{\"label\":\"Beds\",\"value\":4},{\"label\":\"Bathrooms\",\"value\":2}]', 27.805000, 86.710000, 125.00, 20.00, 15.00, 'Entire Home', 3, 'strict', 1, 1, 0, 'Everest lodge, Namche Bazaar, trekking stay, Himalayan adventure, Nepal trek', 'Base yourself at this cozy lodge in Namche Bazaar with Everest views. Perfect for trekkers, it offers Wi-Fi, warm meals, and guided hikes. Book your adventure now!', '2025-08-24 08:10:46', '2025-08-24 08:10:46'),
(6, 1, 1, 'Phewa Lake Luxury Villa', 'phewa-lake-luxury-villa', 'A luxurious villa with breathtaking views of Phewa Lake, perfect for families or groups.', '99 Lakeview Heights', 'Pokhara', 'Gandaki', NULL, '[]', '[\"No smoking\",\"No parties\",\"Pets with prior approval\",\"Respect neighbors\"]', '[{\"label\":\"Guests\",\"value\":8},{\"label\":\"Bedrooms\",\"value\":4},{\"label\":\"Beds\",\"value\":5},{\"label\":\"Bathrooms\",\"value\":3}]', 28.210000, 83.960000, 170.00, 25.00, 20.00, 'Entire Home', 1, 'moderate', 1, 1, 0, 'Pokhara villa, Phewa Lake, luxury rental, Nepal vacation, family-friendly', 'Experience luxury at this stunning villa by Phewa Lake in Pokhara. Ideal for families, it offers a private balcony, gourmet kitchen, and Wi-Fi. Book your dream stay!', '2025-08-24 08:10:46', '2025-08-24 08:10:46'),
(7, 1, 1, 'Chitwan Safari Glamping Tent', 'chitwan-safari-glamping-tent', 'A luxurious glamping tent in Chitwan National Park, perfect for wildlife adventures.', '22 Jungle Trail', 'Chitwan', 'Bagmati', NULL, '[]', '[\"No smoking\",\"Respect wildlife\",\"No loud music\",\"Eco-friendly practices\"]', '[{\"label\":\"Guests\",\"value\":2},{\"label\":\"Bedrooms\",\"value\":1},{\"label\":\"Beds\",\"value\":1},{\"label\":\"Bathrooms\",\"value\":1}]', 27.584000, 84.468000, 70.00, 10.00, 8.00, 'Private Room', 1, 'flexible', 1, 1, 1, 'Chitwan glamping, safari tent, wildlife stay, Nepal eco retreat, jungle adventure', 'Experience glamping in this luxurious tent in Chitwan National Park. Perfect for wildlife lovers, it offers guided safaris, outdoor dining, and eco-friendly amenities. Book now!', '2025-08-24 08:10:46', '2025-08-26 11:13:06'),
(8, 2, 5, 'Kathmandu Cultural Homestay', 'kathmandu-cultural-homestay', 'A traditional Newari homestay in Kathmandu’s historic district, offering an authentic cultural experience.', '55 Thamel Street', 'kathmandu', 'Koshi Province', 'images/BZqjUX8BZ7BjKoNy2I0JuPxoVH9a58z8qMB9tlo7.jpg', '[\"images\\/ijr9yYYVnyE111UU6QzBOy2VXBcSmp1d7OfIS06Y.jpg\",\"images\\/RTtZpE6gcQYpvqYf3yuCfpsMxhSzdsoiIWN2tIOM.jpg\",\"images\\/TvqypjW6WCgHxEgtXAwFCN4MuUoUVJRK77mNWvRr.jpg\",\"images\\/Wbr5X6kXtz1IgiU4xndQmTFNj2nm5Iv88jiNVnER.jpg\"]', '\"[\\\"No smoking\\\",\\\"No shoes indoors\\\",\\\"Respect cultural practices\\\",\\\"No loud music\\\"]\"', '[{\"label\":\"Guests\",\"value\":\"3\"},{\"label\":\"Bedrooms\",\"value\":\"1\"},{\"label\":\"Beds\",\"value\":\"2\"},{\"label\":\"Bathrooms\",\"value\":\"1\"}]', 27.715500, 85.310000, 70.00, 12.00, 10.00, 'Entire Home', 1, 'flexible', 0, 1, 94, 'Kathmandu homestay, Newari culture, heritage stay, Nepal vacation, cultural immersion', 'Immerse yourself in Newari culture at this traditional homestay in Kathmandu. Enjoy authentic meals, Wi-Fi, and tours of historic sites. Perfect for cultural explorers!', '2025-08-24 08:10:46', '2025-08-27 09:18:07'),
(9, 1, 4, 'Annapurna Trekker’s Guesthouse', 'annapurna-trekkers-guesthouse', 'A cozy guesthouse near Annapurna trails, perfect for trekkers seeking comfort and views.', '44 Trek Path', 'pokhara', 'Koshi Province', NULL, '[]', '\"[\\\"No smoking\\\",\\\"No pets\\\",\\\"Quiet hours after 10 PM\\\",\\\"Respect trekking gear\\\"]\"', '[{\"label\":\"Guests\",\"value\":\"4\"},{\"label\":\"Bedrooms\",\"value\":\"2\"},{\"label\":\"Beds\",\"value\":\"3\"},{\"label\":\"Bathrooms\",\"value\":\"1\"}]', 28.530500, 83.875000, 85.00, 12.00, 10.00, 'Entire Home', 1, 'moderate', 1, 1, 1, 'Annapurna guesthouse, trekking stay, Nepal adventure, mountain retreat, cozy lodge', 'Rest at this cozy guesthouse near Annapurna trails in Pokhara. Ideal for trekkers, it offers Wi-Fi, hot meals, and mountain views. Book your trekking base today!', '2025-08-24 08:10:46', '2025-08-25 04:21:32'),
(10, 1, 4, 'Bhaktapur Heritage Loft', 'bhaktapur-heritage-loft', 'A stylish loft in Bhaktapur’s historic center, surrounded by artisan workshops and temples.', '66 Pottery Square', 'bhaktapur', 'Koshi Province', NULL, '[]', '\"[\\\"No smoking\\\",\\\"No pets\\\",\\\"Respect local heritage\\\",\\\"No loud music\\\"]\"', '[{\"label\":\"Guests\",\"value\":\"2\"},{\"label\":\"Bedrooms\",\"value\":\"1\"},{\"label\":\"Beds\",\"value\":\"1\"},{\"label\":\"Bathrooms\",\"value\":\"1\"}]', 27.672500, 85.428000, 80.00, 12.00, 10.00, 'Entire Home', 1, 'flexible', 0, 1, 4, 'Bhaktapur loft, heritage stay, Nepal cultural, artisan retreat, historic city', 'Stay in this stylish loft in Bhaktapur’s historic heart, steps from temples and artisan markets. With Wi-Fi and a rooftop terrace, it’s perfect for culture lovers. Book now!', '2025-08-24 08:10:46', '2025-08-26 10:31:05'),
(11, 4, 6, 'Room in Kathmandu, Nepal', 'ttets', 'A cozy, art-filled home with a large patio, just a one-minute walk from the sacred Boudhanath Stupa. Tucked into a peaceful neighborhood of locals, Tibetan families, and monks, the space offers Western comforts, calm energy, and a sweet resident dog. You’ll be sharing the apartment with me—a longtime expat who loves helping guests feel at home in Nepal. Whether you seek quiet, connection, or guidance, you’ll be warmly supported throughout your stay.', 'Kathmandu nepal', 'kathmandu', 'Bagmati Province', 'images/FYBaMIk1EebwZ8O7bnCoEHTHbpykVx6tH5jwW77m.jpg', '[\"images\\/ZzHQEAEN469uguK70bz3Ekf4zNXvcdk5z569CG15.jpg\",\"images\\/MKwsfzqZJ8DqVMKYhPEbJCRRF8XxsQWnlQbq2UzW.jpg\",\"images\\/CTUQho3jc9uqQosyhK1qk0nparC9S23YuVAp53Vx.jpg\"]', '\"[\\\"No smoking\\\",\\\"No loud music after 10PM\\\"]\"', '[{\"label\":\"Guests\",\"value\":\"3\"},{\"label\":\"Bedrooms\",\"value\":\"1\"},{\"label\":\"Beds\",\"value\":\"1\"}]', NULL, NULL, 600.00, NULL, NULL, 'Private Room', 1, 'flexible', 0, 1, 3, NULL, 'tesyy', '2025-08-24 10:51:05', '2025-08-27 09:17:51');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `receiver_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `is_read`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 4, 2, 'hi', 1, '2025-08-26 03:25:08', '2025-08-26 03:25:06', '2025-08-26 03:25:08'),
(2, 2, 4, 'hi', 1, '2025-08-26 03:25:24', '2025-08-26 03:25:23', '2025-08-26 03:25:24'),
(3, 4, 2, 'hello', 1, '2025-08-26 03:25:54', '2025-08-26 03:25:53', '2025-08-26 03:25:54'),
(4, 4, 2, 'hi', 1, '2025-08-26 03:25:57', '2025-08-26 03:25:57', '2025-08-26 03:25:57'),
(5, 2, 4, 'hi', 1, '2025-08-26 03:26:09', '2025-08-26 03:26:08', '2025-08-26 03:26:09'),
(6, 2, 4, 'helo k xa bai kata tita ho', 0, NULL, '2025-08-26 04:04:55', '2025-08-26 04:04:55'),
(7, 4, 2, 'thikai xa ma yatai xu', 0, NULL, '2025-08-26 04:05:38', '2025-08-26 04:05:38'),
(8, 4, 2, 'hi', 0, NULL, '2025-08-26 04:19:50', '2025-08-26 04:19:50'),
(9, 4, 2, 'hi', 0, NULL, '2025-08-26 04:21:33', '2025-08-26 04:21:33'),
(10, 4, 2, 'hello sir', 0, NULL, '2025-08-26 10:08:04', '2025-08-26 10:08:04');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_01_220855_create_admins_table', 1),
(5, '2025_08_05_173009_create_user_activities_table', 1),
(6, '2025_08_05_182524_create_settings_table', 1),
(7, '2025_08_05_204021_create_analytics_data_table', 1),
(8, '2025_08_05_220450_create_banners_table', 1),
(9, '2025_08_06_151427_create_faqs_table', 1),
(10, '2025_08_06_151442_create_reviews_table', 1),
(11, '2025_08_06_151451_create_galleries_table', 1),
(12, '2025_08_06_195909_create_pages_table', 1),
(13, '2025_08_07_173657_create_categories_table', 1),
(14, '2025_08_17_150516_create_amenities_table', 1),
(15, '2025_08_17_154023_create_listings_table', 1),
(16, '2025_08_17_175113_create_host_referrals_table', 1),
(17, '2025_08_23_130659_create_favorites_table', 1),
(19, '2025_08_23_182652_create_newsletter_subscriptions_table', 1),
(20, '2025_08_23_130705_create_bookings_table', 2),
(22, '2025_08_25_131900_create_messages_table', 3),
(23, '2025_08_26_095200_add_last_seen_to_users_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscriptions`
--

CREATE TABLE `newsletter_subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `display_on` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `order_level` int(11) NOT NULL DEFAULT 0,
  `template` varchar(255) DEFAULT NULL,
  `feature_list` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`feature_list`)),
  `faqs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`faqs`)),
  `meta_keywords` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `display_on`, `name`, `slug`, `excerpt`, `description`, `image`, `order_level`, `template`, `feature_list`, `faqs`, `meta_keywords`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'footer_right', 'Help Center', 'help-center', 'Get answers to common questions and support topics.', '<p>Welcome to our Help Center. Here you can find answers to frequently asked questions, booking guidelines, account help, and troubleshooting support.</p>', NULL, 0, 'default', '[\"FAQs on bookings and listings\",\"Guides for guests and hosts\",\"Account and payment help\"]', '[{\"question\":\"How do I book a place?\",\"answer\":\"Choose your listing, pick your dates, and proceed to payment.\"},{\"question\":\"What if I need to cancel?\",\"answer\":\"You can cancel from your dashboard according to the host\\u2019s cancellation policy.\"}]', NULL, NULL, 1, '2025-08-24 08:10:47', '2025-08-24 08:10:47'),
(2, 'footer_right', 'NepaliCover', 'nepalicover', 'Our unique identity and community-first travel coverage in Nepal.', '<p>NepaliCover highlights local stories, community experiences, and sustainable travel practices throughout Nepal. We’re proud to share the richness of our culture and hospitality.</p>', NULL, 0, 'default', '[\"Local travel insights\",\"Nepali culture and community spotlight\",\"Eco-conscious and responsible travel\"]', '[{\"question\":\"What is NepaliCover?\",\"answer\":\"It\\u2019s our platform to showcase local content and promote responsible tourism in Nepal.\"},{\"question\":\"Can I contribute?\",\"answer\":\"Yes! Contact us to become a storyteller or contributor.\"}]', NULL, NULL, 1, '2025-08-24 08:10:47', '2025-08-24 08:10:47'),
(3, 'footer_right', 'Hosting Resources', 'hosting-resources', 'Everything you need to become a successful host.', '<p>Explore hosting tips, setup guides, pricing strategies, guest communication best practices, and more. Hosting is easier when you’re informed and supported.</p>', NULL, 0, 'default', '[\"Hosting how-tos\",\"Managing your listings\",\"Dealing with guest issues\"]', '[{\"question\":\"How do I list my property?\",\"answer\":\"Go to your dashboard, click \\\"Add Listing\\\", and follow the steps.\"},{\"question\":\"How do I get paid?\",\"answer\":\"Payments are processed securely and deposited to your account based on your payout schedule.\"}]', NULL, NULL, 1, '2025-08-24 08:10:47', '2025-08-24 08:10:47'),
(4, 'footer_right', 'Community Forum', 'community-forum', 'Connect with other hosts and guests.', '<p>Join the conversation with other users in our community. Share experiences, ask for help, and make new friends.</p>', NULL, 0, 'default', '[\"Discussion boards for hosts and guests\",\"Local travel stories\",\"Problem solving together\"]', '[{\"question\":\"Who can join the forum?\",\"answer\":\"All registered users can participate.\"},{\"question\":\"Are discussions monitored?\",\"answer\":\"Yes, to ensure a respectful and inclusive space for all.\"}]', NULL, NULL, 1, '2025-08-24 08:10:47', '2025-08-24 08:10:47'),
(5, 'footer_right', 'Responsible Hosting', 'responsible-hosting', 'Our commitment to safe, sustainable, and fair hosting.', '<p>Responsible Hosting is about putting people first—both guests and hosts. We encourage safety, inclusiveness, and care in every booking experience.</p>', NULL, 0, 'default', '[\"Inclusivity and anti-discrimination policy\",\"Eco-friendly hosting tips\",\"Safety and emergency planning\"]', '[{\"question\":\"What does responsible hosting mean?\",\"answer\":\"It means creating safe, respectful, and environmentally friendly stays for all.\"},{\"question\":\"Is there a code of conduct?\",\"answer\":\"Yes. All hosts and guests agree to our platform\\u2019s community standards.\"}]', NULL, NULL, 1, '2025-08-24 08:10:47', '2025-08-24 08:10:47'),
(6, 'footer_left', 'Privacy Policy', 'privacy-policy', 'How we protect and manage your personal information.', '<p>Our Privacy Policy outlines how we collect, use, and protect your personal data. We are committed to safeguarding your privacy and ensuring transparency in our practices.</p>', NULL, 0, 'default', '[\"Data collection and usage\",\"User rights and controls\",\"Security measures for data protection\"]', '[{\"question\":\"What data do you collect?\",\"answer\":\"We collect information such as your name, contact details, and booking preferences to provide our services.\"},{\"question\":\"How can I manage my data?\",\"answer\":\"You can access, update, or delete your data through your account settings or by contacting support.\"}]', NULL, NULL, 1, '2025-08-24 08:10:47', '2025-08-24 08:10:47'),
(7, 'footer_left', 'Terms & Conditions', 'terms-conditions', 'The rules and guidelines for using our platform.', '<p>Our Terms & Conditions govern the use of our services, outlining the responsibilities of hosts, guests, and the platform to ensure a fair and safe experience for all.</p>', NULL, 0, 'default', '[\"User responsibilities and conduct\",\"Booking and cancellation policies\",\"Platform usage guidelines\"]', '[{\"question\":\"What are the platform\\u2019s rules?\",\"answer\":\"Users must adhere to our community standards, respect booking policies, and follow local laws.\"},{\"question\":\"What happens if I violate the terms?\",\"answer\":\"Violations may result in account suspension or other actions as outlined in our policies.\"}]', NULL, NULL, 1, '2025-08-24 08:10:47', '2025-08-24 08:10:47');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`permission`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `role_id`, `permission`, `created_at`, `updated_at`) VALUES
(1, 1, '{\"user\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"role\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"permission\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"setting\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"host\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"banner\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"faqs\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"gallery\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"review\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"page\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"category\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"amenities\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"listing\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"},\"booking\":{\"read\":\"1\",\"create\":\"1\",\"update\":\"1\",\"delete\":\"1\"}}', '2025-08-24 08:10:45', '2025-08-25 05:02:51');

-- --------------------------------------------------------

--
-- Table structure for table `pricing_rules`
--

CREATE TABLE `pricing_rules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `price_per_night` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pricing_rules`
--

INSERT INTO `pricing_rules` (`id`, `listing_id`, `start_date`, `end_date`, `price_per_night`, `created_at`, `updated_at`) VALUES
(1, 8, '2025-08-24', '2025-08-27', 60.00, '2025-08-24 09:29:07', '2025-08-24 09:29:07'),
(2, 8, '2025-08-28', '2025-08-31', 50.00, '2025-08-24 09:29:07', '2025-08-24 09:29:07');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `review` text NOT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `display_on` varchar(255) NOT NULL,
  `order_level` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 1, '2025-08-24 08:10:43', '2025-08-24 08:10:43'),
(2, 'Editor', 1, '2025-08-24 08:10:43', '2025-08-24 08:10:43'),
(3, 'User', 1, '2025-08-24 08:10:43', '2025-08-24 08:10:43');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`, `created_at`, `updated_at`) VALUES
('BBOmygoRtMmLRlockvZp0IIHhmgMWuYmZc2DyRcW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMlVJMmhFR1NGMXJlaTlPYjg2YlRUdlJORXM0Y3RuS1BoYXlUM085WiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1756286421, NULL, NULL),
('DmCsiWoDqgR6CsrnbJiyvsBGaGBs8kt3kjglXqxV', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibDVYZ2E1cU00NXp1N3JoMFUzQlhJUjYzdDlxMko1YjdRWVF1MTRWSyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jaGF0L21lc3NhZ2VzLzQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1756203553, NULL, NULL),
('ha2OKwjUnRBeTND2f31IKvrt6giypU8dwf9vMBCL', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR0ZiVGlZamgzWm85UkNvdDdnc0lMVnQwNFdUVW4za3V4MGhHSkZxcSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jaGF0L21lc3NhZ2VzLzQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1756201810, NULL, NULL),
('mwhrwGT9EHc05buUlEczttkD8fnJibi00h3brYAE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMGxEUjlZRVZyRXRGNHFZNWVzankyQ3U1V3prVnJrMXZQRXllcUk2VCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoibG9jYWxlIjtzOjI6Im5wIjt9', 1756211999, NULL, NULL),
('PalAmufYUONdngBKNKgbn3ROH6PLfUYGiH52YzOt', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiN3hEcG95M28zYmF1ZHZ2WVNpYm41Y3JlS3ZveUNSNjZTNGFqZU9QYiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jaGF0L21lc3NhZ2VzLzQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1756205177, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `system_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `extra_email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `extra_phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `opening_hr` varchar(50) DEFAULT NULL,
  `work_hours` varchar(50) DEFAULT NULL,
  `footer_copyright` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) DEFAULT NULL,
  `linkedin` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `youtube` varchar(100) DEFAULT NULL,
  `tiktok` varchar(100) DEFAULT NULL,
  `yelp` varchar(100) DEFAULT NULL,
  `favicon` varchar(100) DEFAULT NULL,
  `logo` varchar(100) DEFAULT NULL,
  `loader` varchar(100) DEFAULT NULL,
  `footer_gateway_img` varchar(100) DEFAULT NULL,
  `bg_image` varchar(100) DEFAULT NULL,
  `breadcrumb` varchar(100) DEFAULT NULL,
  `image1` varchar(100) DEFAULT NULL,
  `image2` varchar(100) DEFAULT NULL,
  `image3` varchar(100) DEFAULT NULL,
  `meta_author` varchar(100) DEFAULT NULL,
  `meta_title` varchar(100) DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `info1` text DEFAULT NULL,
  `info2` text DEFAULT NULL,
  `info3` text DEFAULT NULL,
  `info4` text DEFAULT NULL,
  `title1` varchar(100) DEFAULT NULL,
  `title2` varchar(100) DEFAULT NULL,
  `title3` varchar(100) DEFAULT NULL,
  `title4` varchar(100) DEFAULT NULL,
  `title5` varchar(100) DEFAULT NULL,
  `title6` varchar(100) DEFAULT NULL,
  `title7` varchar(100) DEFAULT NULL,
  `title8` varchar(100) DEFAULT NULL,
  `sub_title1` varchar(100) DEFAULT NULL,
  `sub_title2` varchar(100) DEFAULT NULL,
  `sub_title3` varchar(100) DEFAULT NULL,
  `sub_title4` varchar(100) DEFAULT NULL,
  `sub_title5` varchar(100) DEFAULT NULL,
  `sub_title6` varchar(100) DEFAULT NULL,
  `sub_title7` varchar(100) DEFAULT NULL,
  `sub_title8` varchar(100) DEFAULT NULL,
  `is_section1` tinyint(1) NOT NULL DEFAULT 0,
  `is_section2` tinyint(1) NOT NULL DEFAULT 0,
  `is_section3` tinyint(1) NOT NULL DEFAULT 0,
  `is_section4` tinyint(1) NOT NULL DEFAULT 0,
  `is_section5` tinyint(1) NOT NULL DEFAULT 0,
  `is_section6` tinyint(1) NOT NULL DEFAULT 0,
  `is_section7` tinyint(1) NOT NULL DEFAULT 0,
  `is_section8` tinyint(1) NOT NULL DEFAULT 0,
  `mail_transport` varchar(50) DEFAULT NULL,
  `mail_host` varchar(100) DEFAULT NULL,
  `mail_port` varchar(10) DEFAULT NULL,
  `mail_username` varchar(100) DEFAULT NULL,
  `mail_password` varchar(100) DEFAULT NULL,
  `mail_encryption` varchar(10) DEFAULT NULL,
  `mail_from` varchar(100) DEFAULT NULL,
  `mail_from_name` varchar(100) DEFAULT NULL,
  `smtp_check` tinyint(1) NOT NULL DEFAULT 0,
  `recaptcha_site_key` varchar(100) DEFAULT NULL,
  `recaptcha_secret_key` varchar(100) DEFAULT NULL,
  `is_recaptcha` tinyint(1) NOT NULL DEFAULT 0,
  `google_analytic_id` varchar(50) DEFAULT NULL,
  `facebook_analytic_id` varchar(50) DEFAULT NULL,
  `facebook_client_id` varchar(100) DEFAULT NULL,
  `facebook_client_secret` varchar(100) DEFAULT NULL,
  `facebook_redirect` varchar(100) DEFAULT NULL,
  `is_facebook` tinyint(1) NOT NULL DEFAULT 0,
  `google_client_id` varchar(100) DEFAULT NULL,
  `google_client_secret` varchar(100) DEFAULT NULL,
  `google_redirect` varchar(100) DEFAULT NULL,
  `is_google` tinyint(1) NOT NULL DEFAULT 0,
  `custom_css` text DEFAULT NULL,
  `custom_js_header` text DEFAULT NULL,
  `custom_js_body` text DEFAULT NULL,
  `custom_js_footer` text DEFAULT NULL,
  `custom_html_header` text DEFAULT NULL,
  `custom_html_body` text DEFAULT NULL,
  `custom_html_footer` text DEFAULT NULL,
  `process_title` varchar(100) DEFAULT NULL,
  `process_sub_title` varchar(100) DEFAULT NULL,
  `process_item` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`process_item`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `system_name`, `email`, `extra_email`, `phone`, `extra_phone`, `address`, `opening_hr`, `work_hours`, `footer_copyright`, `facebook`, `twitter`, `linkedin`, `instagram`, `youtube`, `tiktok`, `yelp`, `favicon`, `logo`, `loader`, `footer_gateway_img`, `bg_image`, `breadcrumb`, `image1`, `image2`, `image3`, `meta_author`, `meta_title`, `meta_keywords`, `meta_description`, `info1`, `info2`, `info3`, `info4`, `title1`, `title2`, `title3`, `title4`, `title5`, `title6`, `title7`, `title8`, `sub_title1`, `sub_title2`, `sub_title3`, `sub_title4`, `sub_title5`, `sub_title6`, `sub_title7`, `sub_title8`, `is_section1`, `is_section2`, `is_section3`, `is_section4`, `is_section5`, `is_section6`, `is_section7`, `is_section8`, `mail_transport`, `mail_host`, `mail_port`, `mail_username`, `mail_password`, `mail_encryption`, `mail_from`, `mail_from_name`, `smtp_check`, `recaptcha_site_key`, `recaptcha_secret_key`, `is_recaptcha`, `google_analytic_id`, `facebook_analytic_id`, `facebook_client_id`, `facebook_client_secret`, `facebook_redirect`, `is_facebook`, `google_client_id`, `google_client_secret`, `google_redirect`, `is_google`, `custom_css`, `custom_js_header`, `custom_js_body`, `custom_js_footer`, `custom_html_header`, `custom_html_body`, `custom_html_footer`, `process_title`, `process_sub_title`, `process_item`, `created_at`, `updated_at`) VALUES
(1, 'Nepali BNB', 'contact@nepalibnb.com', 'support@nepalibnb.com', '+977-1-1234567', '+977-1-7654321', 'Kathmandu, Nepal', 'Mon-Sun 8:00 AM - 8:00 PM', '12 hours/day', '© 2025 Nepali BNB. All rights reserved. | Develop By - Suresh Bohara', 'https://facebook.com/nepalibnb', 'https://twitter.com/nepalibnb', 'https://linkedin.com/company/nepalibnb', 'https://instagram.com/nepalibnb', 'https://youtube.com/@nepalibnb', 'https://tiktok.com/@nepalibnb', 'https://yelp.com/biz/nepalibnb', 'images/2ag50V0OJZml4XBsPYM6FTv4fDsJ3gGzPj0TxRzd.png', 'images/nvVaGkbvjfAWVEGAPB7CtiqvcPWVCcxMobDBsKUM.png', '', '', 'http://localhost/default/background.jpg', '', 'images/VcALEh61eKFvKLLfmBMyd18uKMzaBOjEndqJaEvL.jpg', '', '', 'Nepali BNB Team', 'Nepali BNB | Vacation Rentals & Homestays in Nepal', 'vacation rentals Nepal, homestays Kathmandu, guest houses Pokhara, Nepali BNB, affordable lodging Nepal, travel Nepal, book vacation home', 'Discover the best vacation rentals, homestays, and guest houses in Nepal with Nepali BNB. Book your perfect stay in Kathmandu, Pokhara, and beyond!', 'Explore unique homestays across Nepal for an authentic travel experience.', 'Book affordable and cozy guest houses in top destinations like Pokhara and Kathmandu.', 'Enjoy seamless booking with verified hosts and secure payments.', 'At Nepali BNB, we believe travel is more than just visiting a place — it’s about experiencing it. That’s why we offer carefully curated homestays that immerse you in the authentic rhythms of Nepali life. Every stay is a gateway to Nepal’s rich culture and warm hospitality.', 'Discover Homestays', 'Affordable Guest Houses', 'Secure Booking', 'Local Experiences', 'Travel Tips', 'Top Destinations', 'Host with Us', 'Customer Support', 'Authentic Stays in Nepal', 'Comfort at Budget Prices', 'Book with Confidence', 'Immerse in Local Culture', 'Plan Your Perfect Trip', 'Kathmandu, Pokhara & More', 'Earn by Hosting', '24/7 Assistance', 1, 1, 1, 1, 1, 1, 1, 1, 'smtp', 'smtp.nepalibnb.com', '587', 'no-reply@nepalibnb.com', 'password', 'tls', 'no-reply@nepalibnb.com', 'Nepali BNB', 1, 'your-recaptcha-site-key', 'your-recaptcha-secret-key', 0, 'UA-XXXXX-Y', 'FB-XXXXX-Y', 'facebook-client-id', 'facebook-client-secret', 'https://nepalibnb.com/auth/facebook/callback', 1, 'google-client-id', 'google-client-secret', 'https://nepalibnb.com/auth/google/callback', 0, 'body { background-color: #f8f9fa; }', 'console.log(\"Header JS loaded\");', 'console.log(\"Body JS loaded\");', 'console.log(\"Footer JS loaded\");', '<meta name=\"custom\" content=\"header\">', '<div>Custom Body HTML</div>', '<div>Custom Footer HTML</div>', 'How It Works', 'Book Your Stay in 3 Easy Steps', '[{\"icon\":\"\\ud83d\\udd0d\",\"title\":\"Search for Stays\",\"content\":\"Browse a wide range of vacation rentals, homestays, and guest houses in Nepal.\"},{\"icon\":\"\\ud83c\\udfe1\",\"title\":\"Choose Your Homestay\",\"content\":\"Select the perfect stay in Kathmandu, Pokhara, or other top destinations.\"},{\"icon\":\"\\ud83d\\udcc5\",\"title\":\"Book And Confirm\",\"content\":\"Securely book your stay with verified hosts and instant confirmation.\"}]', '2025-08-24 08:10:45', '2025-08-25 06:03:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'guest',
  `image` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_seen` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `image`, `phone_number`, `address`, `city`, `state`, `country`, `bio`, `status`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`, `last_login_at`, `last_seen`) VALUES
(1, 'Guest User', 'guest@example.com', '$2y$12$yAHsMyf.auTPOdU2Ffbf8esAm1tCraeVdzUCUBrBM6UdGvMsBjQn.', 'guest', 'users/guest.jpg', '9812345678', NULL, NULL, NULL, NULL, 'Just a regular guest user exploring listings.', 1, '2025-08-24 08:10:44', 'LhR50RHAjFzWYRNaSahfmuT5SLbDZoKbn2E43TXoAVDDonXtKAvCKUfS3OwB', '2025-08-24 08:10:44', '2025-08-24 08:10:44', NULL, NULL),
(2, 'Host User', 'host@example.com', '$2y$12$qezWB26cMb5MD6zs7ee.jO9/KRpkkzaoHKIOuhQWyCVm0q8CxFTHG', 'host', 'images/yQqzo80itjapUNFt5B6q8A0l0LBjAuNRHLRacpRM.jpg', '9800000000', NULL, NULL, NULL, NULL, 'Host with multiple cozy apartments and cabins.', 1, '2025-08-24 08:10:44', 'nXcgAJJBdMw51uNFc4G7AGXr6zUA6uLlvJyzt5ZYScnOiYm3VUViAOLNuhrf', '2025-08-24 08:10:44', '2025-08-26 04:04:35', NULL, NULL),
(3, 'Inactive Guest', 'inactive@example.com', '$2y$12$00.2crT460N6kMa8kY0mkOHmAM1N.9NWKYtiCFrdgxTU.epu0fHfa', 'guest', NULL, NULL, NULL, NULL, NULL, NULL, 'This account is inactive for testing.', 0, NULL, 'AbHtQsgsg7', '2025-08-24 08:10:45', '2025-08-24 08:10:45', NULL, NULL),
(4, 'suresh bohara', 'boharas371@gmail.com', '$2y$12$fqrnOvMd9f4kBUIKVs7Nx.Zlz/X4DsW3bKTGCAtUQLyvK44ZTPvo.', 'guest', 'images/Ygco4nXqRCYi4cQzAyTjJiERvmr8IKjlCaZcs00F.jpg', '9849866998', 'Kathmandu Kalanki', 'Kathmandu', 'Bagmati', 'Nepal', NULL, 1, NULL, NULL, '2025-08-24 10:34:40', '2025-08-24 11:00:53', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_activities`
--

CREATE TABLE `user_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(255) NOT NULL,
  `device_type` varchar(255) NOT NULL,
  `browser` varchar(255) NOT NULL,
  `os` varchar(255) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `activity` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_activities`
--

INSERT INTO `user_activities` (`id`, `admin_id`, `ip_address`, `device_type`, `browser`, `os`, `user_agent`, `activity`, `created_at`, `updated_at`) VALUES
(1, 1, '127.0.0.1', 'desktop', 'Chrome', 'Windows', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'User logged in', '2025-08-24 08:12:37', '2025-08-24 08:12:37'),
(2, 1, '127.0.0.1', 'desktop', 'Chrome', 'Windows', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'User logged in', '2025-08-24 11:19:09', '2025-08-24 11:19:09'),
(3, 1, '127.0.0.1', 'desktop', 'Chrome', 'Windows', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'User logged in', '2025-08-25 05:00:33', '2025-08-25 05:00:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`),
  ADD KEY `admins_role_id_foreign` (`role_id`);

--
-- Indexes for table `admin_password_reset_tokens`
--
ALTER TABLE `admin_password_reset_tokens`
  ADD KEY `admin_password_reset_tokens_email_token_index` (`email`,`token`),
  ADD KEY `admin_password_reset_tokens_email_index` (`email`);

--
-- Indexes for table `amenities`
--
ALTER TABLE `amenities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `amenities_name_unique` (`name`);

--
-- Indexes for table `amenity_listing`
--
ALTER TABLE `amenity_listing`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `amenity_listing_listing_id_amenity_id_unique` (`listing_id`,`amenity_id`),
  ADD KEY `amenity_listing_amenity_id_foreign` (`amenity_id`);

--
-- Indexes for table `analytics_data`
--
ALTER TABLE `analytics_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `availabilities`
--
ALTER TABLE `availabilities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `availabilities_listing_id_foreign` (`listing_id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `banners_status_index` (`status`),
  ADD KEY `banners_order_level_index` (`order_level`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_listing_id_foreign` (`listing_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD KEY `1` (`parent_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faqs_display_on_index` (`display_on`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `favorites_user_id_listing_id_unique` (`user_id`,`listing_id`),
  ADD KEY `favorites_listing_id_foreign` (`listing_id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `galleries_display_on_index` (`display_on`);

--
-- Indexes for table `host_referrals`
--
ALTER TABLE `host_referrals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `host_referrals_referral_code_unique` (`referral_code`),
  ADD KEY `host_referrals_referrer_id_index` (`referrer_id`),
  ADD KEY `host_referrals_referred_email_index` (`referred_email`);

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
-- Indexes for table `listings`
--
ALTER TABLE `listings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `listings_slug_unique` (`slug`),
  ADD KEY `listings_user_id_index` (`user_id`),
  ADD KEY `listings_category_id_index` (`category_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_sender_id_foreign` (`sender_id`),
  ADD KEY `messages_receiver_id_foreign` (`receiver_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscriptions`
--
ALTER TABLE `newsletter_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletter_subscriptions_email_unique` (`email`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `pricing_rules`
--
ALTER TABLE `pricing_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pricing_rules_listing_id_foreign` (`listing_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_display_on_index` (`display_on`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_activities`
--
ALTER TABLE `user_activities`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `amenities`
--
ALTER TABLE `amenities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `amenity_listing`
--
ALTER TABLE `amenity_listing`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `analytics_data`
--
ALTER TABLE `analytics_data`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `availabilities`
--
ALTER TABLE `availabilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `host_referrals`
--
ALTER TABLE `host_referrals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `listings`
--
ALTER TABLE `listings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `newsletter_subscriptions`
--
ALTER TABLE `newsletter_subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pricing_rules`
--
ALTER TABLE `pricing_rules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_activities`
--
ALTER TABLE `user_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `amenity_listing`
--
ALTER TABLE `amenity_listing`
  ADD CONSTRAINT `amenity_listing_amenity_id_foreign` FOREIGN KEY (`amenity_id`) REFERENCES `amenities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `amenity_listing_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `availabilities`
--
ALTER TABLE `availabilities`
  ADD CONSTRAINT `availabilities_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `host_referrals`
--
ALTER TABLE `host_referrals`
  ADD CONSTRAINT `host_referrals_referrer_id_foreign` FOREIGN KEY (`referrer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `listings`
--
ALTER TABLE `listings`
  ADD CONSTRAINT `listings_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `listings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_receiver_id_foreign` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `permissions`
--
ALTER TABLE `permissions`
  ADD CONSTRAINT `permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pricing_rules`
--
ALTER TABLE `pricing_rules`
  ADD CONSTRAINT `pricing_rules_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
