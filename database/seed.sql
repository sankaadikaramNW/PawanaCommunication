-- ============================================================================
-- Pawana Communication - Initial Seed Data
-- ============================================================================

USE `pawana_communication`;
SET NAMES utf8mb4;

-- 1. Roles
INSERT INTO `roles` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Super Admin', 'super_admin', 'Full unrestricted access to all CMS modules, admin accounts, security settings, and logs.'),
(2, 'Content Manager', 'content_manager', 'Manage products, categories, hero slides, promotional banners, services, and homepage content.');

-- 2. Role Permissions
INSERT INTO `admin_role_permissions` (`role_id`, `permission_key`) VALUES
(1, 'manage_products'),
(1, 'manage_categories'),
(1, 'manage_banners'),
(1, 'manage_hero_slides'),
(1, 'manage_services'),
(1, 'manage_homepage'),
(1, 'manage_settings'),
(1, 'manage_users'),
(1, 'view_activity_logs'),
(2, 'manage_products'),
(2, 'manage_categories'),
(2, 'manage_banners'),
(2, 'manage_hero_slides'),
(2, 'manage_services'),
(2, 'manage_homepage');

-- 3. Default Administrators
-- Default Super Admin login: username = admin | password = Admin@Pawana2026!
-- Default Content Manager login: username = manager | password = Manager@Pawana2026!
INSERT INTO `admins` (`id`, `role_id`, `full_name`, `username`, `email`, `password_hash`, `status`) VALUES
(1, 1, 'Pawana Super Admin', 'admin', 'admin@pawanacommunication.lk', '$2y$10$VOdVQbK3JLnvbOkwZ30S9Oxx9V7WuwqbYweeBfNFVQ03zAqiXE.mq', 'active'),
(2, 2, 'Store Content Manager', 'manager', 'manager@pawanacommunication.lk', '$2y$10$Lyg0WU5LGRRG/6oemDksN..DbxQd.ejx0w/qI9rh2nlQG3jZUHENe', 'active');

-- 4. Categories (All 8 required categories)
INSERT INTO `categories` (`id`, `name`, `slug`, `group_name`, `icon_name`, `image_path`, `description`, `display_order`, `is_active`, `show_in_sidebar`, `show_in_home`) VALUES
(1, 'Mobile Phones', 'mobile-phones', 'Mobile Phones', 'smartphone', 'assets/images/seed/cat_mobile_phones.svg', 'Latest Android smartphones and reliable feature phones for everyday connectivity.', 1, 1, 1, 1),
(2, 'Mobile Accessories', 'mobile-accessories', 'Accessories', 'headphones', 'assets/images/seed/cat_mobile_accessories.svg', 'Wireless earbuds, Bluetooth speakers, smartwatches, and hands-free audio gear.', 2, 1, 1, 1),
(3, 'Chargers & Cables', 'chargers-cables', 'Accessories', 'cable', 'assets/images/seed/cat_chargers_cables.svg', 'Fast USB-C PD adapters, braided data cables, and car chargers.', 3, 1, 1, 1),
(4, 'Power Banks', 'power-banks', 'Accessories', 'battery-charging', 'assets/images/seed/cat_power_banks.svg', 'Slim high-capacity power banks for reliable charging on the move.', 4, 1, 1, 1),
(5, 'Phone Cases', 'phone-cases', 'Accessories', 'shield', 'assets/images/seed/cat_phone_cases.svg', 'Shockproof covers, MagSafe cases, and tempered glass screen protectors.', 5, 1, 1, 1),
(6, 'Books', 'books', 'Books & Stationery', 'book-open', 'assets/images/seed/cat_books.svg', 'CR exercise books, notebooks, revision guides, and general reading books.', 6, 1, 1, 1),
(7, 'School Stationery', 'school-stationery', 'Books & Stationery', 'pencil', 'assets/images/seed/cat_school_stationery.svg', 'Complete school stationery packs, pens, pencils, mathematical sets, and art supplies.', 7, 1, 1, 1),
(8, 'Office Supplies', 'office-supplies', 'Books & Stationery', 'briefcase-business', 'assets/images/seed/cat_office_supplies.svg', 'Executive notebooks, files, folders, printing paper, and daily office essentials.', 8, 1, 1, 1);

-- 5. Products (12 dynamic products across all categories)
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `brand`, `short_description`, `description`, `specifications`, `main_image`, `price`, `old_price`, `stock_status`, `is_active`, `is_featured`, `is_new_arrival`, `display_order`, `seo_title`, `seo_description`) VALUES
(1, 1, 'Galaxy A15 5G (128GB)', 'galaxy-a15-5g-128gb', 'Samsung',
 'Vibrant 6.5-inch Super AMOLED display, 50MP triple camera, and reliable 5000mAh battery.',
 'Vibrant 6.5-inch Super AMOLED display, 50MP triple camera, and reliable 5000mAh battery for everyday connectivity. Ideal for students, professionals, and daily mobile photography.',
 '["Display: 6.5\\" FHD+ 90Hz Super AMOLED","Storage: 128GB / 6GB RAM","Battery: 5,000mAh with 25W charging support","Camera: 50MP Main + 5MP Ultrawide + 2MP Macro"]',
 'assets/images/seed/prod_smartphone.svg', 54900.00, 58500.00, 'in_stock', 1, 1, 1, 1,
 'Galaxy A15 5G (128GB) | Pawana Communication',
 'Buy Samsung Galaxy A15 5G 128GB at Pawana Communication. Super AMOLED display and 5000mAh battery.'),

(2, 2, 'SoundCore Buds Pro', 'soundcore-buds-pro', 'Anker SoundCore',
 'True wireless earbuds with crisp call clarity, ergonomic fit, and compact USB-C charging case.',
 'True wireless earbuds engineered for crisp call clarity, deep balanced audio, and all-day comfort with a pocket-sized USB-C charging case.',
 '["Bluetooth: v5.3 stable connection","Playtime: Up to 28 hours with case","Charging: USB-C fast top-up","Water Resistance: IPX5 splash resistant"]',
 'assets/images/seed/prod_earbuds.svg', 6490.00, 7200.00, 'in_stock', 1, 1, 1, 2,
 'SoundCore Buds Pro Wireless Earbuds | Pawana Communication',
 'Crisp true wireless earbuds with 28-hour playtime and USB-C fast charging at Pawana Communication.'),

(3, 2, 'Mini Bass Portable Speaker', 'mini-bass-portable-speaker', 'JBL / MiniAudio',
 'Compact wireless speaker delivering clear room-filling sound for home, study, or travel.',
 'Compact wireless speaker delivering clear room-filling sound for home, study, or travel. Built with durable acoustic mesh and long-lasting battery.',
 '["Output: 10W rich bass driver","Connectivity: Bluetooth 5.2 & AUX","Battery: Up to 10 hours playback","Charging: USB-C cable included"]',
 'assets/images/seed/prod_speaker.svg', 4850.00, NULL, 'in_stock', 1, 1, 0, 3,
 'Mini Bass Portable Bluetooth Speaker | Pawana Communication',
 'Compact 10W wireless Bluetooth speaker with rich bass and 10-hour battery life.'),

(4, 3, '25W USB-C Fast Charger', '25w-usb-c-fast-charger', 'Baseus',
 'Safe, compact 25W USB-C PD wall adapter bundled with a durable 1m Type-C cable.',
 'Safe, compact 25W USB-C Power Delivery wall adapter bundled with a durable 1m Type-C to Type-C cable for rapid smartphone charging.',
 '["Output: 25W Power Delivery (PD 3.0)","Cable: 1m USB-C to USB-C included","Safety: Over-voltage & heat protection","Compatibility: Samsung, iPhone & Android"]',
 'assets/images/seed/prod_charger.svg', 2490.00, 2900.00, 'in_stock', 1, 1, 0, 4,
 '25W USB-C Fast Charger with Cable | Pawana Communication',
 'Genuine 25W USB-C PD fast charger with 1m cable at Pawana Communication.'),

(5, 4, '10,000mAh Slim Power Bank', '10000mah-slim-power-bank', 'Xiaomi / Mi',
 'Pocket-friendly 10,000mAh backup battery with dual USB-A and Type-C ports.',
 'Pocket-friendly 10,000mAh backup battery with dual USB-A and Type-C ports. Charge up to two devices simultaneously with smart power management.',
 '["Capacity: 10,000mAh Li-Polymer","Ports: Dual USB-A + USB-C","Indicator: 4-stage LED battery level","Protection: Multi-layer short-circuit guard"]',
 'assets/images/seed/prod_powerbank.svg', 4200.00, 4650.00, 'in_stock', 1, 1, 1, 5,
 '10,000mAh Slim Power Bank | Pawana Communication',
 'Slim 10,000mAh portable power bank with dual USB-A and USB-C output.'),

(6, 5, 'MagSafe Protective Case', 'magsafe-protective-case', 'Spigen Style',
 'Shock-absorbing bumper frame with raised camera lip and smooth matte finish.',
 'Shock-absorbing bumper frame with raised camera lip, tactile side buttons, and smooth anti-fingerprint matte finish.',
 '["Material: TPU bumper + PC back","Compatibility: Popular iPhone & Android models","Protection: Raised screen & camera edges","Feature: Built-in magnetic ring alignment"]',
 'assets/images/seed/prod_phonecase.svg', 1450.00, NULL, 'in_stock', 1, 1, 0, 6,
 'MagSafe Protective Phone Case | Pawana Communication',
 'Durable shock-absorbing protective phone case with raised camera bezel.'),

(7, 6, 'CR Exercise Book Pack (5x)', 'cr-exercise-book-pack-5x', 'Atlas',
 'Bundle of 5 quality 120-page single-ruled CR exercise books for school and tuition use.',
 'Bundle of 5 quality 120-page single-ruled CR exercise books with bright smooth 70 GSM paper for clean handwriting without ink bleed.',
 '["Pages: 120 pages per book (70 GSM)","Ruling: Crisp single-ruled lines","Pack Size: 5 assorted colour covers","Binding: Durable stitched spine"]',
 'assets/images/seed/prod_exercise_books.svg', 1250.00, 1400.00, 'in_stock', 1, 1, 0, 7,
 'CR Exercise Book Pack (5 Books) | Pawana Communication',
 'Value pack of 5 single-ruled 120-page CR exercise books for students.'),

(8, 7, 'Complete School Stationery Kit', 'complete-school-stationery-kit', 'Atlas / Faber',
 'All-in-one student pack with HB pencils, blue/black pens, ruler, eraser, and sharpener.',
 'All-in-one student starter pack curated for primary and secondary school students. Includes reliable writing and geometry essentials.',
 '["Contents: 4 Pens, 4 HB Pencils, 15cm Ruler","Extras: Dust-free eraser & metal sharpener","Ideal for: Primary & secondary students","Packaging: Reusable clear zip pouch"]',
 'assets/images/seed/prod_stationery_set.svg', 1890.00, NULL, 'in_stock', 1, 1, 1, 8,
 'Complete School Stationery Kit | Pawana Communication',
 'All-in-one student school stationery pack available at Pawana Communication.'),

(9, 8, 'A5 Executive Hardcover Notebook', 'a5-executive-hardcover-notebook', 'Promate',
 'Professional stitched A5 hardcover notebook with ribbon bookmark and smooth 80 GSM pages.',
 'Professional stitched A5 hardcover notebook featuring textured leatherette cover, ribbon bookmark, elastic closure, and 192 smooth 80 GSM pages.',
 '["Format: A5 Hardcover (192 pages)","Paper: Smooth 80 GSM cream ruled","Details: Elastic closure & pen loop","Use: Meetings, planning & journaling"]',
 'assets/images/seed/prod_office_notebook.svg', 1150.00, NULL, 'in_stock', 1, 1, 0, 9,
 'A5 Executive Hardcover Notebook | Pawana Communication',
 'Executive A5 hardcover notebook with 80 GSM paper and ribbon bookmark.'),

(10, 7, 'Smooth Gel Pen Pack (6 Pcs)', 'smooth-gel-pen-pack-6-pcs', 'Rathna / Pilot',
 'Quick-dry 0.5mm gel ink pens for neat, smudge-free writing at school or the office.',
 'Quick-dry 0.5mm gel ink pens designed for effortless, smudge-free writing during exams, lectures, and office documentation.',
 '["Tip Size: 0.5mm fine needle point","Ink Colours: 4 Blue, 2 Black","Grip: Soft cushioned rubber barrel","Dry Time: Fast-dry anti-smudge formula"]',
 'assets/images/seed/prod_pen_set.svg', 680.00, 780.00, 'in_stock', 1, 1, 0, 10,
 'Smooth Gel Pen Pack (6 Pcs) | Pawana Communication',
 'Pack of 6 quick-dry 0.5mm gel ink pens for school and office writing.'),

(11, 1, 'Redmi 13C (128GB / 6GB)', 'redmi-13c-128gb', 'Xiaomi',
 '6.74-inch 90Hz smooth display, 50MP AI dual camera, and long-lasting 5000mAh battery.',
 'Stylish everyday smartphone featuring a large 6.74-inch 90Hz display, responsive octa-core processor, 50MP AI camera, and 18W fast charging support.',
 '["Display: 6.74\\" 90Hz HD+ Eye-care","Memory: 128GB Storage / 6GB RAM","Camera: 50MP AI Dual Camera","Battery: 5,000mAh USB-C"]',
 'assets/images/seed/prod_smartphone_alt.svg', 41900.00, 44500.00, 'in_stock', 1, 0, 1, 11,
 'Redmi 13C 128GB Smartphone | Pawana Communication',
 'Affordable Xiaomi Redmi 13C 128GB smartphone available at Pawana Communication.'),

(12, 8, 'A4 Double A Printing Paper Ream (500 Sheets)', 'a4-double-a-printing-paper-500', 'Double A',
 'Premium 80 GSM bright white A4 photocopy and laser printing paper (500 sheets).',
 'High-whiteness 80 GSM A4 paper engineered for jam-free high-speed laser printing, inkjet printing, and double-sided photocopying.',
 '["Size: A4 (210 x 297 mm)","Weight: 80 GSM premium thickness","Quantity: 500 sheets per ream","Finish: Ultra-smooth bright white"]',
 'assets/images/seed/prod_paper_ream.svg', 2350.00, NULL, 'limited', 1, 0, 0, 12,
 'A4 80 GSM Printing Paper Ream | Pawana Communication',
 'Premium 80 GSM A4 printing and photocopy paper ream (500 sheets).');

-- 6. Product Gallery Images
INSERT INTO `product_images` (`product_id`, `image_path`, `alt_text`, `display_order`) VALUES
(1, 'assets/images/seed/prod_smartphone.svg', 'Galaxy A15 5G front view', 1),
(1, 'assets/images/seed/prod_smartphone_alt.svg', 'Galaxy A15 5G side & camera view', 2),
(2, 'assets/images/seed/prod_earbuds.svg', 'SoundCore Buds Pro with charging case', 1),
(4, 'assets/images/seed/prod_charger.svg', '25W USB-C Fast Charger & Type-C cable', 1),
(5, 'assets/images/seed/prod_powerbank.svg', '10,000mAh Slim Power Bank ports', 1),
(7, 'assets/images/seed/prod_exercise_books.svg', 'CR Exercise Book Pack 5 assorted colours', 1);

-- 7. Hero Slides (4 slides dynamically managed via CMS)
INSERT INTO `hero_slides` (`id`, `eyebrow`, `heading`, `highlighted_text`, `subtitle`, `description`, `image_path`, `image_alt`, `primary_btn_label`, `primary_btn_url`, `secondary_btn_label`, `secondary_btn_url`, `display_order`, `is_active`) VALUES
(1, 'PAWANA COMMUNICATION | YOUR EVERYDAY RETAIL & COMMUNICATION PARTNER', 'Everything You Need.\nAll in One Place.', 'All in One Place.', 'Trusted Retail & Communication Hub', 'Discover mobile phones, quality accessories, books, stationery and reliable communication services – all conveniently available at Pawana Communication.', 'assets/images/hero-showcase.png', 'Smartphones, wireless earbuds, smartwatch, accessories, and stationery at Pawana Communication', 'Explore Products', 'products.php', 'Contact Us', '#contact-location', 1, 1),
(2, 'MOBILE PHONES & ACCESSORIES', 'Upgrade Your Digital Lifestyle', 'Digital Lifestyle', 'Latest Smartphones & Gear', 'Explore mobile phones, wireless earbuds, fast chargers, and everyday accessories at Pawana Communication.', 'assets/images/seed/hero_slide_2.svg', 'Smartphones, wireless earbuds, chargers and power banks', 'Browse Mobile Products', 'products.php?category=mobile-phones', 'WhatsApp Us', 'contact.php', 2, 1),
(3, 'BOOKS & STATIONERY', 'Everything for School & Office', 'School & Office', 'Quality Stationery & Study Supplies', 'Discover essential books, school supplies, and office stationery curated for students and professionals.', 'assets/images/seed/hero_slide_3.svg', 'Exercise books, notebooks, pens and pencils', 'Explore Stationery', 'products.php?category=school-stationery', 'View Categories', 'categories.php', 3, 1),
(4, 'COMMUNICATION SERVICES', 'Reliable Services for Your Everyday Needs', 'Everyday Needs', 'Fast Printing, Scanning & More', 'Discover convenient printing, photocopying, scanning, lamination, and typing services under one roof.', 'assets/images/seed/hero_slide_4.svg', 'Modern printer, documents and paper supplies', 'Explore Services', '#services', 'Contact Us', '#contact-location', 4, 1);

-- 8. Promotional Banners (2 banners matching original HTML design)
INSERT INTO `banners` (`id`, `badge_text`, `title`, `subtitle`, `description`, `cta_text`, `cta_url`, `desktop_image`, `mobile_image`, `theme_variant`, `display_order`, `is_active`, `start_date`, `end_date`) VALUES
(1, 'Everyday Tech', 'Mobile Accessories', 'Smart Tech Essentials', 'Upgrade your everyday essentials with fast chargers, earbuds, power banks, and protective cases.', 'Explore Accessories', 'products.php?group=Accessories', 'assets/images/seed/banner_accessories.svg', 'assets/images/seed/banner_accessories.svg', 'primary_light', 1, 1, NULL, NULL),
(2, 'Learning & Work', 'School & Office Essentials', 'Ready for Every Term', 'Discover everything you need for learning and working — CR books, pens, files, and printing paper.', 'Explore Stationery', 'products.php?group=Books+%26+Stationery', 'assets/images/seed/banner_stationery.svg', 'assets/images/seed/banner_stationery.svg', 'warm_neutral', 2, 1, NULL, NULL);

-- 9. Communication Services (8 services matching original HTML)
INSERT INTO `services` (`id`, `title`, `slug`, `description`, `icon_name`, `image_path`, `badge_theme`, `whatsapp_message`, `display_order`, `is_active`, `show_in_sidebar`) VALUES
(1, 'Printing', 'printing', 'Crisp colour and black & white laser printing for documents, assignments, and forms.', 'printer', NULL, 'info', 'Hello Pawana Communication, I would like to inquire about Printing services.', 1, 1, 1),
(2, 'Photocopying', 'photocopying', 'Fast, clear A4 and A3 photocopying for IDs, certificates, notes, and booklets.', 'copy', NULL, 'purple', 'Hello Pawana Communication, I would like to inquire about Photocopying services.', 2, 1, 1),
(3, 'Document Scanning', 'document-scanning', 'High-resolution PDF and image scanning sent directly to your email or WhatsApp.', 'scan-line', NULL, 'success', 'Hello Pawana Communication, I would like to inquire about Document Scanning.', 3, 1, 1),
(4, 'Lamination', 'lamination', 'Protective gloss and matte pouch lamination for IDs, certificates, and notices.', 'layers', NULL, 'promo', 'Hello Pawana Communication, I would like to inquire about Lamination.', 4, 1, 0),
(5, 'Document Typing', 'document-typing', 'Clean formatting and typing for Sinhala & English letters, CVs, and official forms.', 'file-text', NULL, 'info', 'Hello Pawana Communication, I would like to inquire about Document Typing.', 5, 1, 0),
(6, 'Mobile Reloads', 'mobile-reloads', 'Instant mobile top-ups, data packages, and bill payments for all local networks.', 'smartphone', NULL, 'success', 'Hello Pawana Communication, I would like to inquire about Mobile Reloads.', 6, 1, 0),
(7, 'Online Application Assistance', 'online-application-assistance', 'Guided support for government portals, exam registrations, and online submissions.', 'globe', NULL, 'purple', 'Hello Pawana Communication, I would like to inquire about Online Application Assistance.', 7, 1, 0),
(8, 'Other Communication Services', 'other-communication-services', 'Spiral binding, email assistance, and everyday counter services tailored to your needs.', 'grid-2x2', NULL, 'promo', 'Hello Pawana Communication, I would like to inquire about your communication services.', 8, 1, 1);

-- 10. Business Benefits (3 compact highlights in hero strip)
INSERT INTO `business_benefits` (`id`, `title`, `subtitle`, `icon_name`, `display_order`, `is_active`) VALUES
(1, 'Quality Products', 'Genuine phones, accessories & stationery', 'award', 1, 1),
(2, 'Everyday Essentials', 'Books, tech & communication services', 'layers', 2, 1),
(3, 'Friendly Customer Service', 'Helpful local guidance in-store & online', 'headphones', 3, 1),
(4, 'Competitive Prices', 'Great value for everyday needs', 'tag', 4, 0);

-- 11. About Content
INSERT INTO `about_content` (`id`, `eyebrow`, `heading`, `description`, `mission_text`, `image_path`, `highlights_json`, `cta_text`, `cta_url`, `is_active`) VALUES
(1, 'About Pawana Communication', 'Your Trusted Everyday Partner',
 'Pawana Communication brings mobile technology, accessories, books, stationery and communication services together in one convenient location. Our goal is to provide quality products and friendly service for your everyday needs.',
 'Our mission is to serve students, families, and local professionals in Sri Lanka with dependable technology products, essential stationery, and fast everyday communication services under one welcoming roof.',
 'assets/images/seed/about_store.svg',
 '["Convenient shopping","Wide product selection","Everyday communication services","Friendly customer assistance"]',
 'Get to Know Us', 'contact.php', 1);

-- 12. Social Links
INSERT INTO `social_links` (`id`, `platform`, `label`, `url`, `icon_name`, `display_order`, `is_active`) VALUES
(1, 'Facebook', 'Facebook', 'https://facebook.com/', 'facebook', 1, 1),
(2, 'Instagram', 'Instagram', 'https://instagram.com/', 'instagram', 2, 1),
(3, 'WhatsApp', 'WhatsApp', 'https://wa.me/94771234567', 'message-circle', 3, 1);

-- 13. Website Settings
INSERT INTO `website_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('business_name', 'PAWANA', 'branding'),
('business_subname', 'COMMUNICATION', 'branding'),
('business_full_name', 'Pawana Communication', 'branding'),
('business_tagline', 'Retail & Communication Hub', 'branding'),
('welcome_text', 'Welcome to Pawana Communication', 'branding'),
('header_note', 'Visit us in-store or inquire via WhatsApp', 'branding'),
('logo_path', '', 'branding'),
('favicon_path', '', 'branding'),
('telephone', '+94 11 234 5678', 'contact'),
('whatsapp_number', '94771234567', 'contact'),
('whatsapp_display', '+94 77 123 4567', 'contact'),
('whatsapp_default_message', 'Hello Pawana Communication, I have an inquiry.', 'contact'),
('email', 'hello@pawanacommunication.lk', 'contact'),
('address', 'No. 124, Main Street, Town Center, Sri Lanka', 'contact'),
('address_note', 'Easy roadside parking and public transport access.', 'contact'),
('opening_hours', 'Mon – Sat: 8:30 AM – 8:00 PM | Sun: 9:00 AM – 2:00 PM', 'contact'),
('opening_hours_short', 'Mon – Sat: 8:30 AM – 8:00 PM', 'contact'),
('google_maps_link', 'https://maps.google.com/?q=Colombo+Sri+Lanka', 'contact'),
('google_maps_embed_url', 'https://www.google.com/maps?q=Colombo,Sri+Lanka&output=embed', 'contact'),
('footer_description', 'Your local Sri Lankan destination for mobile phones, accessories, books, school & office stationery, and reliable communication services.', 'footer'),
('copyright_text', '© 2026 Pawana Communication. All Rights Reserved.', 'footer'),
('footer_subtext', 'Sri Lanka Retail & Communication Services', 'footer'),
('intro_animation_enabled', '1', 'ux'),
('seo_default_title', 'Pawana Communication — Mobile Phones, Accessories, Books, Stationery & Services', 'seo'),
('seo_default_description', 'Pawana Communication is your trusted Sri Lankan retail and communication hub for mobile phones, accessories, books, school & office stationery, and everyday printing services.', 'seo');

-- 14. Initial Activity Log Entry
INSERT INTO `activity_logs` (`admin_id`, `admin_name`, `action_type`, `entity_type`, `entity_id`, `description`, `ip_address`) VALUES
(1, 'Pawana Super Admin', 'system_seed', 'system', NULL, 'Initial Pawana Communication CMS database seeded with categories, products, hero slides, banners, services, and settings.', '127.0.0.1');
