-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 20 أبريل 2026 الساعة 18:14
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portfolio_platform`
--

-- --------------------------------------------------------

--
-- بنية الجدول `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(180) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password_hash`, `created_at`) VALUES
(1, 'Main Admin', 'admin@example.com', '$2y$12$uf9tDKTu/hRdXANqiTYWGeeCgaMynqapEYiV2leURtLSztMHrUlSe', '2026-04-15 10:10:01');

-- --------------------------------------------------------

--
-- بنية الجدول `leads`
--

CREATE TABLE `leads` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(180) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `company` varchar(150) DEFAULT NULL,
  `project_type` varchar(120) DEFAULT NULL,
  `budget_range` varchar(120) DEFAULT NULL,
  `message` text NOT NULL,
  `page_url` varchar(255) DEFAULT NULL,
  `ip_address` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `referrer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `leads`
--

INSERT INTO `leads` (`id`, `project_id`, `name`, `email`, `phone`, `company`, `project_type`, `budget_range`, `message`, `page_url`, `ip_address`, `user_agent`, `referrer`, `created_at`) VALUES
(1, 3, 'Ahmed H.', 'ahmed@example.com', '+20 100 111 2222', 'Nexa Studio', 'منصة عرض أعمال', '10,000 - 25,000', 'أحتاج نسخة مشابهة مع إضافة قسم شهادات العملاء وربط واتساب.', '/project/software-portfolio-platform', '127.0.0.1', 'Mozilla/5.0', 'https://google.com', '2026-04-15 10:10:01'),
(2, 1, 'Sara M.', 'sara@example.com', '+20 100 333 4444', 'Medical Hub', 'لوحة تحكم', '25,000 - 50,000', 'أريد نظام لإدارة العيادات مع صلاحيات أطباء واستقبال.', '/project/clinic-management-platform', '127.0.0.1', 'Mozilla/5.0', 'https://facebook.com', '2026-04-15 10:10:01'),
(3, NULL, 'Ali Mahmoud', 'alimahmoud1531994@gmail.com', '01127999178', 'مهارة', 'لوحة تحكم', 'أقل من 10,000', 'س', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'http://localhost/portfolio-platform/', '2026-04-15 11:23:51');

-- --------------------------------------------------------

--
-- بنية الجدول `pricing_packages`
--

CREATE TABLE `pricing_packages` (
  `id` int(10) UNSIGNED NOT NULL,
  `badge` varchar(120) NOT NULL,
  `badge_en` varchar(120) DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `title_en` varchar(180) DEFAULT NULL,
  `price_text` varchar(180) NOT NULL,
  `price_text_en` varchar(180) DEFAULT NULL,
  `features` longtext DEFAULT NULL,
  `features_en` longtext DEFAULT NULL,
  `is_highlight` tinyint(1) NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `pricing_packages`
--

INSERT INTO `pricing_packages` (`id`, `badge`, `badge_en`, `title`, `title_en`, `price_text`, `price_text_en`, `features`, `features_en`, `is_highlight`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Starter', NULL, 'Landing / Portfolio', NULL, 'من 12,000 ج.م', NULL, 'صفحة رئيسية مبهرة\nعرض خدمات ومشاريع\nنموذج تواصل وحفظ العملاء\nSEO فني أساسي', NULL, 0, 1, 1, '2026-04-15 12:04:09', '2026-04-15 12:04:09'),
(2, 'Business', NULL, 'Business Platform', NULL, 'من 25,000 ج.م', NULL, 'لوحة تحكم أدمن كاملة\nإدارة مشاريع وميزانيات\nتجميع بيانات العملاء والزوار\nحماية وتحسينات أداء', NULL, 1, 1, 2, '2026-04-15 12:04:09', '2026-04-15 12:04:09'),
(3, 'Custom', NULL, 'Custom SaaS / Portal', NULL, 'حسب النطاق', NULL, 'تطوير خاص حسب متطلباتك\nصلاحيات متعددة\nربط API وخدمات خارجية\nتقارير متقدمة', NULL, 0, 1, 3, '2026-04-15 12:04:09', '2026-04-15 12:04:09');

-- --------------------------------------------------------

--
-- بنية الجدول `projects`
--

CREATE TABLE `projects` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `title_en` varchar(180) DEFAULT NULL,
  `seo_title` varchar(180) DEFAULT NULL,
  `seo_title_en` varchar(180) DEFAULT NULL,
  `slug` varchar(190) NOT NULL,
  `category` varchar(120) NOT NULL,
  `category_en` varchar(120) DEFAULT NULL,
  `short_description` text NOT NULL,
  `short_description_en` text DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `seo_description_en` text DEFAULT NULL,
  `seo_keywords` text DEFAULT NULL,
  `seo_keywords_en` text DEFAULT NULL,
  `full_description` longtext NOT NULL,
  `full_description_en` longtext DEFAULT NULL,
  `image_url` text DEFAULT NULL,
  `tech_stack` text DEFAULT NULL,
  `tech_stack_en` text DEFAULT NULL,
  `features` longtext DEFAULT NULL,
  `features_en` longtext DEFAULT NULL,
  `gallery_urls` longtext DEFAULT NULL,
  `live_demo_url` text DEFAULT NULL,
  `live_demo_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `starting_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 1,
  `google_index_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `projects`
--

INSERT INTO `projects` (`id`, `title`, `title_en`, `seo_title`, `seo_title_en`, `slug`, `category`, `category_en`, `short_description`, `short_description_en`, `seo_description`, `seo_description_en`, `seo_keywords`, `seo_keywords_en`, `full_description`, `full_description_en`, `image_url`, `tech_stack`, `tech_stack_en`, `features`, `features_en`, `gallery_urls`, `live_demo_url`, `live_demo_enabled`, `starting_price`, `is_visible`, `is_featured`, `google_index_enabled`, `created_at`, `updated_at`) VALUES
(1, 'منصة إدارة عيادات', NULL, '', NULL, 'clinic-management-platform', 'Dashboard / SaaS', NULL, 'منصة لإدارة المواعيد والمرضى والفواتير ولوحة تشغيل للإدارة مع واجهات سريعة وتقارير يومية.', NULL, '', NULL, '', NULL, 'هذا المشروع يعرض كيف يمكن تقديم نظام متكامل لإدارة العيادات بشكل احترافي. تم التركيز على تجربة استخدام سريعة، عرض واضح للمؤشرات، وإمكانية ربط النماذج وطلبات العملاء بسهولة.\r\n\r\nيصلح كنموذج قوي لعرض الأنظمة الداخلية ولوحات التحكم ومشاريع الـ SaaS.', NULL, 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1200&q=80', 'PHP, MySQL, JavaScript, HTML, CSS', NULL, 'إدارة مواعيد المرضى\r\nملفات مرضى وفواتير\r\nلوحة مؤشرات يومية\r\nصلاحيات أدمن وموظفين\r\nسجل نشاط داخلي', NULL, 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1200&q=80\r\nhttps://images.unsplash.com/photo-1584516150909-c43483ee7935?auto=format&fit=crop&w=1200&q=80\r\nhttps://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1200&q=80', 'http://localhost/pos/dashboard.php?tab=overview', 1, 28000.00, 1, 1, 1, '2026-04-15 10:10:01', '2026-04-19 11:08:05'),
(2, 'متجر إلكتروني احترافي', NULL, NULL, NULL, 'premium-ecommerce-store', 'Ecommerce', NULL, 'متجر إلكتروني سريع مع صفحة منتجات احترافية وسلة مشتريات وتجربة شراء مبسطة.', NULL, NULL, NULL, NULL, NULL, 'يوضح هذا المشروع كيف يتم تقديم متجر إلكتروني بشكل يجمع بين الجمال والبيع. تم الاهتمام بالواجهة البصرية، بطاقات المنتجات، وأقسام الثقة ورفع معدل التحويل.\n\nيمكن تخصيص هذا النموذج ليكون متجر براند أو منصة منتجات رقمية.', NULL, 'https://images.unsplash.com/photo-1556740749-887f6717d7e4?auto=format&fit=crop&w=1200&q=80', 'PHP, MySQL, JavaScript, HTML, CSS', NULL, 'عرض منتجات متقدم\nصفحات تفصيلية\nسلة مشتريات\nإدارة طلبات\nربط دفع لاحقًا', NULL, 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1200&q=80\nhttps://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1200&q=80\nhttps://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=1200&q=80', NULL, 0, 22000.00, 1, 1, 1, '2026-04-15 10:10:01', '2026-04-15 10:25:01'),
(3, 'منصة عرض أعمال برمجية', NULL, NULL, NULL, 'software-portfolio-platform', 'Portfolio / Agency', NULL, 'منصة قوية لعرض المشاريع والخدمات والأسعار وطلبات العملاء مع لوحة تحكم وإدارة كاملة للمحتوى.', NULL, NULL, NULL, NULL, NULL, 'هذا المشروع هو الأقرب لطلبك الحالي: واجهة أمامية راقية، قسم للمشاريع السابقة، صفحة داخلية لكل مشروع، وأسعار بداية مع ميزانيات تفصيلية داخل صفحة المشروع.\n\nكما يتضمن لوحة تحكم أدمن لإدارة المشاريع والعملاء والزيارات وإعدادات الموقع.', NULL, 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80', 'PHP, MySQL, JavaScript, HTML, CSS', NULL, 'لوحة أدمن كاملة\nإضافة / تعديل / حذف / إخفاء / إظهار\nسحب بيانات العملاء\nتسجيل زيارات المشاريع\nتهيئة SEO وحماية أساسية', NULL, 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80\nhttps://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=1200&q=80\nhttps://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=1200&q=80', NULL, 0, 18000.00, 1, 1, 1, '2026-04-15 10:10:01', '2026-04-15 10:25:01');

-- --------------------------------------------------------

--
-- بنية الجدول `project_budgets`
--

CREATE TABLE `project_budgets` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `item_name` varchar(180) NOT NULL,
  `item_name_en` varchar(190) DEFAULT NULL,
  `item_description` text DEFAULT NULL,
  `item_description_en` text DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sort_order` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `project_budgets`
--

INSERT INTO `project_budgets` (`id`, `project_id`, `item_name`, `item_name_en`, `item_description`, `item_description_en`, `amount`, `sort_order`) VALUES
(5, 2, 'تحليل المتجر', NULL, 'هيكلة الأقسام والمنتجات وتدفق الشراء', NULL, 2500.00, 1),
(6, 2, 'واجهة المستخدم', NULL, 'تصميم صفحات العرض والمنتجات', NULL, 5000.00, 2),
(7, 2, 'التطوير', NULL, 'برمجة المتجر ولوحة الإدارة', NULL, 10000.00, 3),
(8, 2, 'التجهيز للإطلاق', NULL, 'اختبارات الأداء وSEO أساسي', NULL, 4500.00, 4),
(9, 3, 'تحليل المتطلبات', NULL, 'تحديد الأقسام والمحتوى وهيكل قاعدة البيانات', NULL, 2000.00, 1),
(10, 3, 'تصميم UI', NULL, 'تصميم الواجهة الاحترافية والتأثيرات البصرية', NULL, 4000.00, 2),
(11, 3, 'برمجة الموقع ولوحة التحكم', NULL, 'واجهة + أدمن + CRUD + إدارة العملاء', NULL, 9000.00, 3),
(12, 3, 'SEO وحماية', NULL, 'تهيئة فنية أساسية وحماية للنماذج والجلسات', NULL, 3000.00, 4),
(13, 1, 'تحليل المتطلبات', NULL, 'جلسات فهم الدورة التشغيلية للعيادة وهيكلة النظام', NULL, 3500.00, 1),
(14, 1, 'تصميم الواجهة', NULL, 'تصميم واجهات النظام والرحلات الأساسية', NULL, 4500.00, 2),
(15, 1, 'التطوير الخلفي', NULL, 'برمجة لوحة التحكم وقاعدة البيانات والصلاحيات', NULL, 12000.00, 3),
(16, 1, 'التقارير والاختبار', NULL, 'مؤشرات الأداء والاختبارات النهائية', NULL, 5000.00, 4);

-- --------------------------------------------------------

--
-- بنية الجدول `result_items`
--

CREATE TABLE `result_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `title_en` varchar(180) DEFAULT NULL,
  `description` text NOT NULL,
  `description_en` text DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `result_items`
--

INSERT INTO `result_items` (`id`, `title`, `title_en`, `description`, `description_en`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Project Storytelling', NULL, 'تحويل المشروع من مجرد صور إلى عرض احترافي يشرح الهدف، الحل، التقنيات، والميزانية.', NULL, 1, 1, '2026-04-15 12:04:09', '2026-04-15 12:04:09'),
(2, 'Sales-Oriented Design', NULL, 'أزرار CTA واضحة، هيكل محتوى مقنع، وتجربة استخدام حديثة ترفع احتمالية التواصل.', NULL, 1, 2, '2026-04-15 12:04:09', '2026-04-15 12:04:09'),
(3, 'Admin Efficiency', NULL, 'إدارة سريعة للمحتوى من دون لمس الكود في كل مرة تريد فيها نشر أو إخفاء مشروع.', NULL, 1, 3, '2026-04-15 12:04:09', '2026-04-15 12:04:09');

-- --------------------------------------------------------

--
-- بنية الجدول `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(120) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'site_name', 'دولاب البرمجة'),
(2, 'site_tagline', 'نحن علي ثقة لبناء افضل جودة و احسن سعر'),
(3, 'site_description', 'عالمي dh ugd'),
(4, 'contact_email', 'hello@example.com'),
(5, 'contact_phone', '+20 100 000 0000'),
(6, 'location', 'القاهرة'),
(7, 'whatsapp_link', 'https://wa.me/201000000000'),
(8, 'github_link', 'https://github.com/'),
(9, 'linkedin_link', 'https://linkedin.com/'),
(10, 'seo_keywords', 'برمجة مواقع, لوحات تحكم, php mysql, portfolio, software house'),
(11, 'currency_symbol', 'ج.م'),
(25, 'site_logo', 'uploads/settings/site-logo-20260419144515-1cd860ef.png'),
(38, 'hero_badge', 'منصة أعمال برمجية بتصميم فاخر وتجربة حديثة'),
(39, 'hero_title_line_1', 'اعرض مشاريعك البرمجية'),
(40, 'hero_title_line_2', 'بشكل احترافي'),
(41, 'hero_title_line_3', 'واجذب عملاء أعلى جودة.'),
(42, 'hero_description', 'منصة جاهزة لعرض خدماتك ومشاريعك السابقة وصفحات التفاصيل وطلبات العملاء من خلال واجهة راقية ولوحة تحكم سهلة وسريعة.'),
(43, 'pricing_section_eyebrow', 'هيكلة أسعار مقترحة'),
(44, 'pricing_section_title', 'اعرض الباقات بسرعة أو خصّص سعر كل مشروع من لوحة التحكم'),
(45, 'pricing_section_description', 'يمكنك تعديل هذه الباقات كنصوص تسويقية، بينما الأسعار الفعلية للمشاريع تظهر داخل كل مشروع مع تفاصيل الميزانية.'),
(46, 'results_section_eyebrow', 'أعمالنا السابقة'),
(47, 'results_section_title', 'طريقة عرض تجعل كل مشروع يبدو كأنه Case Study حقيقي'),
(48, 'results_section_description', 'كل صفحة مشروع مصممة لإبراز القيمة، النتيجة، الميزانية، ودعوة العميل لاتخاذ قرار سريع.'),
(120, 'google_indexing_enabled', '1'),
(121, 'google_verification_code', ''),
(122, 'home_seo_title', ''),
(123, 'home_seo_description', ''),
(124, 'projects_seo_title', ''),
(125, 'projects_seo_description', ''),
(131, 'waiting_mode_enabled', '0'),
(132, 'waiting_page_badge', 'موقع برمجي قيد الإطلاق'),
(133, 'waiting_page_title', 'نطوّر موقعًا برمجيًا احترافيًا يلفت الانتباه من أول زيارة'),
(134, 'waiting_page_description', 'قريبًا ستشاهد منصة تركّز على تطوير المواقع ولوحات التحكم والأنظمة المخصصة، مع عرض أعمال وخدمات وتجهيز قوي للظهور على جوجل.'),
(135, 'waiting_page_features', 'تطوير مواقع أعمال وشركات\r\nلوحات تحكم وأنظمة إدارية\r\nمتاجر إلكترونية وتجارب بيع\r\nSEO تقني وتجهيز للظهور على جوجل'),
(146, 'site_name_en', 'Apex Code Studio'),
(148, 'site_tagline_en', 'Professional software solutions that present your work and attract better clients'),
(150, 'site_description_en', 'A professional software portfolio platform to present projects, services, pricing, and client inquiries with an admin dashboard and core SEO setup.'),
(154, 'home_seo_title_en', ''),
(156, 'home_seo_description_en', ''),
(158, 'projects_seo_title_en', ''),
(160, 'projects_seo_description_en', ''),
(162, 'hero_badge_en', 'A premium software showcase with a modern experience'),
(164, 'hero_title_line_1_en', 'Showcase your software projects'),
(166, 'hero_title_line_2_en', 'with a polished presence'),
(168, 'hero_title_line_3_en', 'and attract higher-quality clients.'),
(170, 'hero_description_en', 'A ready-made platform to present your services, previous projects, detail pages, and client inquiries through a refined frontend and a fast admin dashboard.'),
(173, 'waiting_page_badge_en', 'Software website coming soon'),
(175, 'waiting_page_title_en', 'We are building a professional software website that stands out from the first visit'),
(177, 'waiting_page_description_en', 'Soon you will see a platform focused on websites, dashboards, and tailored systems, with strong presentation and Google-ready technical setup.'),
(179, 'waiting_page_features_en', 'Company websites and service pages\r\nDashboards and internal systems\r\nEcommerce builds and sales-focused journeys\r\nTechnical SEO and Google-ready structure'),
(183, 'location_en', 'Cairo - Egypt');

-- --------------------------------------------------------

--
-- بنية الجدول `site_visits`
--

CREATE TABLE `site_visits` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED DEFAULT NULL,
  `page_url` varchar(255) NOT NULL,
  `referrer` varchar(255) DEFAULT NULL,
  `ip_address` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `visited_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `site_visits`
--

INSERT INTO `site_visits` (`id`, `project_id`, `page_url`, `referrer`, `ip_address`, `user_agent`, `visited_at`) VALUES
(1, NULL, '/', 'https://google.com', '127.0.0.1', 'Mozilla/5.0', '2026-04-15 10:10:01'),
(2, 3, '/project/software-portfolio-platform', 'https://google.com', '127.0.0.1', 'Mozilla/5.0', '2026-04-15 10:10:01'),
(3, 1, '/project/clinic-management-platform', 'https://linkedin.com', '127.0.0.1', 'Mozilla/5.0', '2026-04-15 10:10:01'),
(4, 1, '/portfolio-platform/project/clinic-management-platform', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 10:13:55'),
(5, 1, '/portfolio-platform/project/clinic-management-platform', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:16:27'),
(6, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/project/clinic-management-platform', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:16:27'),
(7, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/project/clinic-management-platform', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:17:19'),
(8, 2, '/portfolio-platform/project/premium-ecommerce-store', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:17:53'),
(9, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:24:33'),
(10, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:24:33'),
(11, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/admin/settings.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:40:55'),
(12, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:40:56'),
(13, 2, '/portfolio-platform/project/premium-ecommerce-store', 'http://localhost/portfolio-platform/projects', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:42:56'),
(14, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:56:37'),
(15, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 11:56:37'),
(16, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 12:15:32'),
(17, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 12:15:32'),
(18, NULL, '/portfolio-platform/', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 12:15:40'),
(19, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 12:15:40'),
(20, 2, '/portfolio-platform/project/premium-ecommerce-store', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 12:20:31'),
(21, 2, '/portfolio-platform/project/premium-ecommerce-store', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 12:22:21'),
(22, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 12:42:56'),
(23, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 12:42:56'),
(24, NULL, '/portfolio-platform/', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.115.0 Chrome/142.0.7444.265 Electron/39.8.5 Safari/537.36', '2026-04-15 12:51:19'),
(25, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.115.0 Chrome/142.0.7444.265 Electron/39.8.5 Safari/537.36', '2026-04-15 12:51:19'),
(26, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 13:11:54'),
(27, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 13:11:54'),
(28, 2, '/portfolio-platform/project/premium-ecommerce-store', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 13:36:48'),
(29, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/project/premium-ecommerce-store', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 13:36:48'),
(30, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/project/premium-ecommerce-store', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 13:36:51'),
(31, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 14:36:41'),
(32, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 14:36:41'),
(33, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 15:00:45'),
(34, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 15:00:45'),
(35, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 15:16:16'),
(36, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 15:16:16'),
(37, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 15:31:28'),
(38, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 15:31:28'),
(39, 1, '/portfolio-platform/project/clinic-management-platform', 'http://localhost/portfolio-platform/projects', '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-15 15:44:43'),
(40, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/project/clinic-management-platform', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 15:46:31'),
(41, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-15 15:46:32'),
(42, NULL, '/portfolio-platform/', '', '::1', 'curl/8.13.0', '2026-04-15 15:59:07'),
(43, 3, '/portfolio-platform/project/software-portfolio-platform', '', '::1', 'curl/8.13.0', '2026-04-15 15:59:07'),
(44, NULL, '/portfolio-platform/', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 09:54:04'),
(45, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 09:54:04'),
(46, NULL, '/portfolio-platform/', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 09:59:43'),
(47, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 09:59:43'),
(48, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/admin/index.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 10:11:44'),
(49, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 10:11:44'),
(50, 1, '/portfolio-platform/project/clinic-management-platform', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 10:11:54'),
(51, 1, '/portfolio-platform/project/clinic-management-platform', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 11:01:22'),
(52, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/project/clinic-management-platform', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 11:01:22'),
(53, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/project/clinic-management-platform', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 11:05:40'),
(54, NULL, '/portfolio-platform/', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 11:05:59'),
(55, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 11:05:59'),
(56, 1, '/portfolio-platform/project/clinic-management-platform', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 11:06:04'),
(57, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36 Edg/147.0.0.0', '2026-04-19 11:19:48'),
(58, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/project/clinic-management-platform', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 11:24:23'),
(59, 3, '/portfolio-platform/project/software-portfolio-platform', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 11:25:18'),
(60, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 11:26:01'),
(61, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 11:26:01'),
(62, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 11:36:12'),
(63, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 11:42:45'),
(64, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 11:42:54'),
(65, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-19 11:42:54'),
(66, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 11:55:49'),
(67, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 11:59:03'),
(68, 3, '/portfolio-platform/project/software-portfolio-platform', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 12:04:15'),
(69, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/project/software-portfolio-platform', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 12:24:32'),
(70, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 12:24:32'),
(71, NULL, '/portfolio-platform/', '', '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456', '2026-04-19 12:27:10'),
(72, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 12:40:02'),
(73, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-19 12:40:02'),
(74, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-20 07:53:19'),
(75, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-20 07:53:19'),
(76, NULL, '/portfolio-platform/', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-20 13:55:33'),
(77, NULL, '/portfolio-platform/projects', 'http://localhost/portfolio-platform/', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-20 13:55:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_leads_project` (`project_id`);

--
-- Indexes for table `pricing_packages`
--
ALTER TABLE `pricing_packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `project_budgets`
--
ALTER TABLE `project_budgets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_budgets_project` (`project_id`);

--
-- Indexes for table `result_items`
--
ALTER TABLE `result_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `site_visits`
--
ALTER TABLE `site_visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_visits_project` (`project_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pricing_packages`
--
ALTER TABLE `pricing_packages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `project_budgets`
--
ALTER TABLE `project_budgets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `result_items`
--
ALTER TABLE `result_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=280;

--
-- AUTO_INCREMENT for table `site_visits`
--
ALTER TABLE `site_visits`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `fk_leads_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `project_budgets`
--
ALTER TABLE `project_budgets`
  ADD CONSTRAINT `fk_project_budgets_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `site_visits`
--
ALTER TABLE `site_visits`
  ADD CONSTRAINT `fk_visits_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
