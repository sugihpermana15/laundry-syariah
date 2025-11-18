/*
 Navicat Premium Dump SQL

 Source Server         : caprus
 Source Server Type    : MySQL
 Source Server Version : 80030 (8.0.30)
 Source Host           : localhost:3307
 Source Schema         : laundry-app

 Target Server Type    : MySQL
 Target Server Version : 80030 (8.0.30)
 File Encoding         : 65001

 Date: 11/11/2025 16:11:07
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for bookings
-- ----------------------------
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `booking_datetime` datetime NOT NULL,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `delivery_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight` double NOT NULL,
  `actual_weight` double NULL DEFAULT NULL,
  `price` decimal(12, 2) NULL DEFAULT NULL,
  `payment_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `payment_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu Ditimbang',
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `bookings_booking_code_unique`(`booking_code` ASC) USING BTREE,
  INDEX `bookings_user_id_foreign`(`user_id` ASC) USING BTREE,
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 38 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of bookings
-- ----------------------------
INSERT INTO `bookings` VALUES (1, 'RE0001', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:34:20', '2025-10-15 03:34:20');
INSERT INTO `bookings` VALUES (2, 'RE0002', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:37:43', '2025-10-15 03:37:43');
INSERT INTO `bookings` VALUES (3, 'RE0003', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:38:11', '2025-10-15 03:38:11');
INSERT INTO `bookings` VALUES (4, 'RE0004', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:42:51', '2025-10-15 03:42:51');
INSERT INTO `bookings` VALUES (5, 'RE0005', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:43:51', '2025-10-15 03:43:51');
INSERT INTO `bookings` VALUES (6, 'RE0006', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:46:09', '2025-10-15 03:46:09');
INSERT INTO `bookings` VALUES (7, 'RE0007', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:46:12', '2025-10-15 03:46:12');
INSERT INTO `bookings` VALUES (8, 'RE0008', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:49:47', '2025-10-15 03:49:47');
INSERT INTO `bookings` VALUES (9, 'RE0009', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:49:49', '2025-10-15 03:49:49');
INSERT INTO `bookings` VALUES (10, 'RE0010', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:51:10', '2025-10-15 03:51:10');
INSERT INTO `bookings` VALUES (11, 'RE0011', 'reguler', '2025-10-15 10:34:00', 'Diambil setelah sholat magrib', 'pickup', 8, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:52:07', '2025-10-15 03:52:07');
INSERT INTO `bookings` VALUES (12, 'EX0012', 'express', '2025-10-15 10:54:00', 'Diambil setelah sholat magrib', 'delivery', 9, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:52:38', '2025-10-15 03:52:38');
INSERT INTO `bookings` VALUES (13, 'EX0013', 'express', '2025-10-15 10:58:00', 'Diambil setelah sholat magrib', 'delivery', 10, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:56:34', '2025-10-15 03:56:34');
INSERT INTO `bookings` VALUES (14, 'EX0014', 'express', '2025-10-15 10:58:00', 'Diambil setelah sholat magrib', 'delivery', 10, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:57:02', '2025-10-15 03:57:02');
INSERT INTO `bookings` VALUES (15, 'EX0015', 'express', '2025-10-15 10:58:00', 'Diambil setelah sholat magrib', 'delivery', 10, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 03:58:40', '2025-10-15 03:58:40');
INSERT INTO `bookings` VALUES (16, 'EX0016', 'express', '2025-10-15 10:58:00', 'Diambil setelah sholat magrib', 'delivery', 10, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 04:00:02', '2025-10-15 04:00:02');
INSERT INTO `bookings` VALUES (17, 'EX0017', 'express', '2025-10-15 10:58:00', 'Diambil setelah sholat magrib', 'delivery', 10, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 04:00:07', '2025-10-15 04:00:07');
INSERT INTO `bookings` VALUES (18, 'EX0018', 'express', '2025-10-15 10:58:00', 'Diambil setelah sholat magrib', 'delivery', 10, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 04:01:04', '2025-10-15 04:01:04');
INSERT INTO `bookings` VALUES (19, 'EX0019', 'express', '2025-10-15 10:58:00', 'Diambil setelah sholat magrib', 'delivery', 10, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 04:01:07', '2025-10-15 04:01:07');
INSERT INTO `bookings` VALUES (20, 'EX0020', 'express', '2025-10-15 10:58:00', 'Diambil setelah sholat magrib', 'delivery', 10, 15, 30000.00, 'success', 'KP JAGAWANA RT 03 RW 05 NO 90 DESA SUKARUKUN', 'qris', '088211991453', 'Sugih Permana Sejati', 'Laundry telah diterima', 1, '2025-10-15 04:01:39', '2025-10-21 16:18:31');
INSERT INTO `bookings` VALUES (21, 'EX0021', 'express', '2025-10-15 10:58:00', 'Diambil setelah sholat magrib', 'delivery', 10, 15, 40000.00, 'success', 'KP JAGAWANA RT 03 RW 05 NO 90 DESA SUKARUKUN', 'qris', '088211991453', 'Sugih Permana Sejati', 'Laundry telah diterima', 1, '2025-10-15 04:02:33', '2025-10-21 16:18:29');
INSERT INTO `bookings` VALUES (22, 'EX0022', 'express', '2025-10-15 10:58:00', 'Diambil setelah sholat magrib', 'delivery', 10, 12, 35000.00, 'success', 'KP JAGAWANA RT 03 RW 05 NO 90 DESA SUKARUKUN', 'qris', '088211991453', 'Akmal', 'Laundry telah diterima', 1, '2025-10-15 04:02:38', '2025-10-21 16:18:27');
INSERT INTO `bookings` VALUES (23, 'RE0023', 'reguler', '2025-10-15 14:05:00', NULL, 'pickup', 15, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 04:05:47', '2025-10-15 04:05:47');
INSERT INTO `bookings` VALUES (24, 'RE0024', 'reguler', '2025-10-15 14:05:00', NULL, 'pickup', 15, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 04:06:40', '2025-10-15 04:06:40');
INSERT INTO `bookings` VALUES (25, 'RE0025', 'reguler', '2025-10-15 14:05:00', NULL, 'pickup', 15, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 04:06:51', '2025-10-15 04:06:51');
INSERT INTO `bookings` VALUES (26, 'RE0026', 'reguler', '2025-10-15 14:05:00', NULL, 'pickup', 15, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 04:07:00', '2025-10-15 04:07:00');
INSERT INTO `bookings` VALUES (27, 'RE0027', 'reguler', '2025-10-15 14:05:00', NULL, 'pickup', 15, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 04:07:42', '2025-10-15 04:07:42');
INSERT INTO `bookings` VALUES (28, 'RE0028', 'reguler', '2025-10-15 14:05:00', NULL, 'pickup', 15, NULL, NULL, 'pending', NULL, NULL, '088211991453', 'Sugih Permana Sejati', 'Menunggu Ditimbang', 1, '2025-10-15 04:08:39', '2025-10-15 04:08:39');
INSERT INTO `bookings` VALUES (29, 'RE0029', 'reguler', '2025-10-15 14:05:00', NULL, 'pickup', 15, 14, 45000.00, 'success', 'JL SULAWESI III NO 38', 'qris', '088211991453', 'Sugih Permana Sejati', 'Selesai Laundry', 1, '2025-10-15 04:08:41', '2025-11-10 17:02:45');
INSERT INTO `bookings` VALUES (30, 'RE0030', 'reguler', '2025-10-15 14:05:00', NULL, 'pickup', 15, 15, 50000.00, 'success', 'KP JAGAWANA RT 03 RW 05 NO 90 DESA SUKARUKUN', 'qris', '088211991453', 'Sugih Permana Sejati', 'Selesai Laundry', 1, '2025-10-15 04:10:12', '2025-11-10 16:40:50');
INSERT INTO `bookings` VALUES (31, 'RE0031', 'reguler', '2025-10-15 14:05:00', NULL, 'pickup', 15, 12, 30000.00, 'success', 'KP JAGAWANA', 'qris', '088211991453', 'Sugih Permana Sejati', 'Selesai Laundry', 1, '2025-10-15 04:10:41', '2025-10-21 16:21:06');
INSERT INTO `bookings` VALUES (32, 'RE0032', 'reguler', '2025-10-15 14:05:00', NULL, 'pickup', 15, 13, 25000.00, 'success', 'JL SULAWESI III NO 38', 'cash', '088211991453', 'Sugih Permana Sejati', 'Selesai Laundry', 1, '2025-10-15 04:11:13', '2025-10-21 14:03:28');
INSERT INTO `bookings` VALUES (33, 'RE0033', 'reguler', '2025-10-15 14:05:00', 'diambil sore', 'pickup', 15, 10, 25000.00, 'success', 'JL SULAWESI III NO 38', 'cash', '088211991453', 'Sugih Permana Sejati', 'Selesai Laundry', 1, '2025-10-15 04:11:16', '2025-10-21 09:27:23');
INSERT INTO `bookings` VALUES (34, 'EX0034', 'express', '2025-10-15 11:20:00', 'diambil siang', 'pickup', 12, 15, 35000.00, 'success', 'KP JAGAWANA RT 03 RW 05 NO 90 DESA SUKARUKUN', 'cash', '088211991453', 'Sugih Permana Sejati', 'Selesai Laundry', 1, '2025-10-15 04:17:20', '2025-10-21 09:24:13');
INSERT INTO `bookings` VALUES (36, 'EX0035', 'express', '2025-10-20 16:00:00', NULL, 'delivery', 10, 6, 20000.00, 'success', 'KP JAGAWANA RT 03 RW 05 NO 90 DESA SUKARUKUN', 'qris', '088211991453', 'Ridwan', 'Laundry telah diterima', 1, '2025-10-20 16:46:34', '2025-10-21 14:02:05');
INSERT INTO `bookings` VALUES (37, 'EX0037', 'express', '2025-11-10 20:55:00', 'Diambil setelah sholat magrib', 'pickup', 10, 8, 25000.00, 'success', 'KP JAGAWANA RT 03 RW 05 NO 90 DESA SUKARUKUN', 'qris', '088211991453', 'Ridwan', 'Selesai Laundry', 1, '2025-11-10 20:55:43', '2025-11-10 20:58:51');

-- ----------------------------
-- Table structure for cache
-- ----------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache`  (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of cache
-- ----------------------------
INSERT INTO `cache` VALUES ('avatar_16b57b39d8026cd3d060d0fd92c96d76', 's:3026:\"data:image/png;base64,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\";', 1762928992);
INSERT INTO `cache` VALUES ('avatar_c8324267855704eb0b642fcbb5d93f6d', 's:3026:\"data:image/png;base64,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\";', 1762928992);

-- ----------------------------
-- Table structure for cache_locks
-- ----------------------------
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks`  (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of cache_locks
-- ----------------------------

-- ----------------------------
-- Table structure for deleted_bookings
-- ----------------------------
DROP TABLE IF EXISTS `deleted_bookings`;
CREATE TABLE `deleted_bookings`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `service_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `booking_datetime` datetime NULL DEFAULT NULL,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `delivery_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `weight` double NULL DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `actual_weight` double NULL DEFAULT NULL,
  `price` double NULL DEFAULT NULL,
  `payment_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `user_id` bigint UNSIGNED NULL DEFAULT NULL,
  `deleted_at` datetime NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of deleted_bookings
-- ----------------------------

-- ----------------------------
-- Table structure for failed_jobs
-- ----------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `failed_jobs_uuid_unique`(`uuid` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of failed_jobs
-- ----------------------------

-- ----------------------------
-- Table structure for job_batches
-- ----------------------------
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches`  (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cancelled_at` int NULL DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of job_batches
-- ----------------------------

-- ----------------------------
-- Table structure for jobs
-- ----------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED NULL DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `jobs_queue_index`(`queue` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of jobs
-- ----------------------------

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 11 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of migrations
-- ----------------------------
INSERT INTO `migrations` VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` VALUES (4, '2025_10_09_101026_add_image_to_users_table', 2);
INSERT INTO `migrations` VALUES (6, '2025_10_10_083354_bookings', 3);
INSERT INTO `migrations` VALUES (7, '2025_10_15_000000_create_bookings_table', 4);
INSERT INTO `migrations` VALUES (8, '2025_10_15_101010_update_bookings_add_payment_fields', 5);
INSERT INTO `migrations` VALUES (9, '2025_10_20_000001_create_deleted_bookings_table', 6);
INSERT INTO `migrations` VALUES (10, '2025_11_10_000000_create_transaction_histories_table', 7);

-- ----------------------------
-- Table structure for password_reset_tokens
-- ----------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens`  (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of password_reset_tokens
-- ----------------------------

-- ----------------------------
-- Table structure for sessions
-- ----------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions`  (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NULL DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `sessions_user_id_index`(`user_id` ASC) USING BTREE,
  INDEX `sessions_last_activity_index`(`last_activity` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of sessions
-- ----------------------------
INSERT INTO `sessions` VALUES ('h6xOMtVGGCs7PORJ9veBke6VwDaHMnr6XUQp1ym0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidXcwSFpyTUdWNDRndHhPWm1qc25raTZWbDRScW5ZcWpXNzVHaTdSYiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fX0=', 1762785736);
INSERT INTO `sessions` VALUES ('QbsVd0zHiGIsBpMKzbxVGzjPcwG3HihmDUjpm5F1', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYUlYV0lacmVxYWtVb0JRcWNMRnRRUG54Q203S3lia0pJenFGdWpFUyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjI5OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvcHJvZmlsZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1762842734);

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','karyawan','user') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `users_email_unique`(`email` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'Sugih Permana Sejati', 'sugihps15@gmail.com', NULL, NULL, '$2y$12$d80WelcUJdB3g5ACJLjgY.J1usaV75AN3JIai5x6AQ6EE27a59lPm', 'admin', '088211991453', 'KP JAGAWANA RT 03 RW 05 NO 90 DESA SUKARUKUN', 'Lxl8HtkPvFGSOIcIlJkqoZ7AuxsXQNpzLCuQIahYMxP9hMZ9oHlks1R4TvLK', '2025-10-08 11:44:24', '2025-10-14 12:28:20');
INSERT INTO `users` VALUES (2, 'Nisa', 'nisaalawiyah18@gmail.com', NULL, NULL, '$2y$12$vibVDPcmtK0Kb3EYjsZZnelGwPc2ZzUflopOrfPOIv0CtcqkEFzc6', 'user', '08980362040', NULL, NULL, '2025-10-08 11:46:55', '2025-10-08 11:46:55');
INSERT INTO `users` VALUES (3, 'Delfi', 'puspita.delfi@gmail.com', NULL, NULL, '$2y$12$kGRfdg87oUG0MG7EklI86evN.2Xzxy111nBZvpqj58lkr8jLG1mTa', 'user', '088973342676', NULL, NULL, '2025-11-10 21:00:46', '2025-11-10 21:00:46');

SET FOREIGN_KEY_CHECKS = 1;
