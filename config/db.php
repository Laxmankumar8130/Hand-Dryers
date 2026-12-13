<?php
/**
 * Database Configuration & Auto-Migration
 * Database Name: single_page
 */

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'single_page';

try {
    // 1. Connect to MySQL server instance
    $pdoRoot = new PDO("mysql:host={$dbHost};charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // 2. Create 'single_page' database if not exists
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // 3. Connect to single_page database
    $pdo = new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // 4. Create admin_users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `admin_users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(60) NOT NULL UNIQUE,
        `password_hash` VARCHAR(255) NOT NULL,
        `email` VARCHAR(120) NOT NULL,
        `full_name` VARCHAR(100) DEFAULT 'Administrator',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Seed default admin if table is empty
    $chkAdmin = $pdo->query("SELECT COUNT(*) FROM `admin_users`")->fetchColumn();
    if ($chkAdmin == 0) {
        $defaultUser = 'admin';
        $defaultPass = 'Admin@12345';
        $hash = password_hash($defaultPass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO `admin_users` (`username`, `password_hash`, `email`, `full_name`) VALUES (?, ?, ?, ?)");
        $stmt->execute([$defaultUser, $hash, 'admin@naturehygieneindia.com', 'System Administrator']);
    }

    // 5. Create hero_section table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `hero_section` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tag_badge` VARCHAR(150) NOT NULL,
        `headline_prefix` VARCHAR(255) NOT NULL,
        `highlight_text` VARCHAR(255) NOT NULL,
        `subtext` TEXT NOT NULL,
        `badge_1` VARCHAR(150) NOT NULL,
        `badge_2` VARCHAR(150) NOT NULL,
        `badge_3` VARCHAR(150) NOT NULL,
        `btn1_text` VARCHAR(80) NOT NULL,
        `btn1_link` VARCHAR(255) NOT NULL,
        `btn2_text` VARCHAR(80) NOT NULL,
        `btn2_link` VARCHAR(255) NOT NULL,
        `image_path` VARCHAR(255) NOT NULL,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Seed default hero section content if empty
    $chkHero = $pdo->query("SELECT COUNT(*) FROM `hero_section`")->fetchColumn();
    if ($chkHero == 0) {
        $stmtHero = $pdo->prepare("INSERT INTO `hero_section` 
            (`tag_badge`, `headline_prefix`, `highlight_text`, `subtext`, `badge_1`, `badge_2`, `badge_3`, `btn1_text`, `btn1_link`, `btn2_text`, `btn2_link`, `image_path`) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmtHero->execute([
            'Next-Gen Commercial Hygiene Solutions',
            'Smart Automatic Hand Dryers for',
            'Modern Hygiene.',
            'Nature Hygiene offering a range of premium world class Hand Dryers with high quality, ecofriendly and innovative technology.',
            'Touch-Free IR Sensor',
            '7-10s Ultra-Fast Drying',
            '90% Cost & Waste Cut',
            'Explore Products',
            '#products',
            'Request for a Quote',
            '#contact',
            'images/hero-hand-dryer.jpg'
        ]);
    }

    // 6. Create about_section table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `about_section` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tag_badge` VARCHAR(150) NOT NULL,
        `title` VARCHAR(255) NOT NULL,
        `description` TEXT NOT NULL,
        `btn_text` VARCHAR(100) NOT NULL,
        `btn_link` VARCHAR(255) NOT NULL,
        `image_path` VARCHAR(255) NOT NULL,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Seed default about_section content if empty
    $chkAbout = $pdo->query("SELECT COUNT(*) FROM `about_section`")->fetchColumn();
    if ($chkAbout == 0) {
        $stmtAbout = $pdo->prepare("INSERT INTO `about_section` 
            (`tag_badge`, `title`, `description`, `btn_text`, `btn_link`, `image_path`) 
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmtAbout->execute([
            'About Our Solutions',
            'Revolutionizing Commercial Restroom Hygiene & Efficiency',
            'At Smart Automatic Hand Dryers, we deliver advanced touch-free hand-drying solutions designed for modern commercial spaces. From busy airports and corporate offices to hospitals and healthcare facilities, our high-speed dryers ensure superior hygiene, rapid drying, energy efficiency, and reliable performance—helping businesses reduce operational costs while creating cleaner, smarter, and more sustainable washroom environments.',
            'View Hand Dryer Models',
            '#products',
            'images/about-hand-dryer.jpg'
        ]);
    }

    // 7. Create about_features table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `about_features` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `icon_class` VARCHAR(100) NOT NULL DEFAULT 'bi bi-check-circle',
        `title` VARCHAR(150) NOT NULL,
        `description` TEXT NOT NULL,
        `sort_order` INT NOT NULL DEFAULT 0,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Seed default about_features if empty
    $chkAboutFeatures = $pdo->query("SELECT COUNT(*) FROM `about_features`")->fetchColumn();
    if ($chkAboutFeatures == 0) {
        $defaultFeatures = [
            ['images/icons/user-friendly.svg', 'User Friendly', 'Intuitive touchless operation designed for effortless everyday use.', 1],
            ['images/icons/green-building.svg', 'Green Building', 'Supports LEED and green building sustainability standards.', 2],
            ['images/icons/infrared-sensor.svg', 'Infrared Sensor', 'Instant 0.2s automatic IR activation with auto safety shutoff.', 3],
            ['images/icons/handicap-friendly.svg', 'Handicap Friendly', 'Accessible, ergonomic design suitable for all washroom users.', 4],
            ['images/icons/energy-saving.svg', 'Energy Saving', 'Uses up to 85% less energy than conventional warm air dryers.', 5],
            ['images/icons/reduce-carbon-footprint.svg', 'Reduce Carbon Footprint', 'Cuts CO2 emissions by eliminating continuous paper towel manufacturing.', 6],
            ['images/icons/bacteria-free.svg', 'Bacteria Free', 'Contactless drying minimizes cross-contamination and airborne germs.', 7],
            ['images/icons/save-environment.svg', 'Save Environment', 'Eliminates paper towel waste and prevents washroom landfill clutter.', 8],
            ['images/icons/hepa-filter.svg', 'Hepa Filter', 'Captures 99.97% of airborne particles before air reaches your hands.', 9],
            ['images/icons/save-time.svg', 'Save Time', 'Rapid 7-10s high-speed drying keeps high-traffic restrooms moving.', 10],
        ];
        $stmtFeat = $pdo->prepare("INSERT INTO `about_features` (`icon_class`, `title`, `description`, `sort_order`) VALUES (?, ?, ?, ?)");
        foreach ($defaultFeatures as $feat) {
            $stmtFeat->execute($feat);
        }
    }

    // 8. Create products_section table (Section Headings)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `products_section` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `explore_tag` VARCHAR(100) NOT NULL DEFAULT 'EXPLORE',
        `title` VARCHAR(200) NOT NULL DEFAULT 'OUR HAND DRYER RANGE',
        `subtitle` VARCHAR(255) NOT NULL DEFAULT 'Choose The Right Series For Your Facility',
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $chkProdSec = $pdo->query("SELECT COUNT(*) FROM `products_section`")->fetchColumn();
    if ($chkProdSec == 0) {
        $pdo->prepare("INSERT INTO `products_section` (`explore_tag`, `title`, `subtitle`) VALUES (?, ?, ?)")
            ->execute(['EXPLORE', 'OUR HAND DRYER RANGE', 'Choose The Right Series For Your Facility']);
    }

    // 9. Create products table (Our Hand Dryer Range Catalog)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `products` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `slug` VARCHAR(80) NOT NULL UNIQUE,
        `display_title` VARCHAR(150) NOT NULL,
        `usage_label` VARCHAR(100) NOT NULL,
        `usage_tier` VARCHAR(50) NOT NULL DEFAULT 'low',
        `name` VARCHAR(200) NOT NULL,
        `model_no` VARCHAR(100) NOT NULL,
        `price` VARCHAR(40) NOT NULL DEFAULT '₹2,850',
        `orig_price` VARCHAR(40) NOT NULL DEFAULT '₹3,999',
        `image_path` VARCHAR(255) NOT NULL,
        `gallery_images_json` TEXT DEFAULT NULL,
        `drying_time` VARCHAR(80) DEFAULT '8 - 10 Seconds',
        `air_speed` VARCHAR(80) DEFAULT '95 m/s',
        `power_supply` VARCHAR(120) DEFAULT '1400W High-Speed',
        `noise_level` VARCHAR(80) DEFAULT '68 dB',
        `material` VARCHAR(200) DEFAULT 'AISI 304 Stainless Steel',
        `motor` VARCHAR(180) DEFAULT 'High-RPM Brushless Motor',
        `filtration` VARCHAR(180) DEFAULT 'High-Efficiency HEPA Filter',
        `dimensions` VARCHAR(120) DEFAULT '280 x 240 x 170 mm',
        `drain_tank` VARCHAR(180) DEFAULT 'Focused Downward Air Stream',
        `sensor_type` VARCHAR(180) DEFAULT 'Touch-Free Infrared Sensor',
        `rated_voltage` VARCHAR(80) DEFAULT 'AC220-240V',
        `rated_frequency` VARCHAR(80) DEFAULT '50/60HZ',
        `rated_current` VARCHAR(80) DEFAULT '9A',
        `protection_class` VARCHAR(80) DEFAULT 'Class 1',
        `waterproof_class` VARCHAR(80) DEFAULT 'IPx4',
        `auto_cut_off` VARCHAR(80) DEFAULT NULL,
        `installation_type` VARCHAR(180) DEFAULT 'Wall-Mounted with Concealed Heavy-Duty Backplate',
        `warranty` VARCHAR(120) DEFAULT '1 Year Comprehensive Warranty',
        `short_desc` TEXT NOT NULL,
        `full_desc` TEXT DEFAULT NULL,
        `features_json` TEXT DEFAULT NULL,
        `sort_order` INT NOT NULL DEFAULT 0,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $colChkInst = $pdo->query("SHOW COLUMNS FROM `products` LIKE 'installation_type'")->fetch();
    if (!$colChkInst) {
        $pdo->exec("ALTER TABLE `products` ADD COLUMN `installation_type` VARCHAR(180) DEFAULT 'Wall-Mounted with Concealed Heavy-Duty Backplate' AFTER `sensor_type`");
    }

    $colChkBrochure = $pdo->query("SHOW COLUMNS FROM `products` LIKE 'brochure_path'")->fetch();
    if (!$colChkBrochure) {
        $pdo->exec("ALTER TABLE `products` ADD COLUMN `brochure_path` VARCHAR(255) DEFAULT NULL AFTER `installation_type`");
    }

    $colChkVideo = $pdo->query("SHOW COLUMNS FROM `products` LIKE 'video_url'")->fetch();
    if (!$colChkVideo) {
        $pdo->exec("ALTER TABLE `products` ADD COLUMN `video_url` VARCHAR(500) DEFAULT NULL AFTER `brochure_path`");
    }

    $extraSpecCols = [
        'rated_voltage' => "VARCHAR(80) DEFAULT NULL AFTER `sensor_type`",
        'rated_frequency' => "VARCHAR(80) DEFAULT NULL AFTER `rated_voltage`",
        'rated_current' => "VARCHAR(80) DEFAULT NULL AFTER `rated_frequency`",
        'protection_class' => "VARCHAR(80) DEFAULT NULL AFTER `rated_current`",
        'waterproof_class' => "VARCHAR(80) DEFAULT NULL AFTER `protection_class`",
        'auto_cut_off' => "VARCHAR(80) DEFAULT NULL AFTER `waterproof_class`",
    ];
    foreach ($extraSpecCols as $colName => $colDef) {
        $chkCol = $pdo->query("SHOW COLUMNS FROM `products` LIKE '{$colName}'")->fetch();
        if (!$chkCol) {
            $pdo->exec("ALTER TABLE `products` ADD COLUMN `{$colName}` {$colDef}");
        }
    }

    $chkProducts = $pdo->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
    if ($chkProducts == 0) {
        $defaultProducts = [
            [
                'hd-1800-ea', 'Hand Dryer HD-1800 EA', '0-100 usage per day', 'low',
                'Automatic Hand Dryer in ABS Body', 'Model: HD-1800 EA', '₹2,850', '₹3,999',
                'images/Hand%20Dryer%20HD-1800%20EA.png',
                json_encode(['images/hd-1800ea-real.jpg', 'images/hd-1800ea-washroom.jpg', 'images/hd-1800ea-clean-hands.jpg', 'images/hd-1800ea-touch-free.jpg', 'images/hd-1800ea-confident-you.jpg']),
                '10 - 12 Seconds', '85 m/s', '1800W Smart Thermal', '65 dB Whisper Quiet',
                'High-Impact Glossy Fire-Retardant ABS', 'High-Efficiency Brushless Thermal Motor',
                'Antimicrobial Dust & Hygiene Pre-Filter', '260 x 240 x 165 mm',
                'Splash-Free Curved Bottom Outlet', 'Touch-Free Infrared Sensor (0.2s Activation)',
                '1 Year Comprehensive Warranty',
                "Nature Hygiene's sleek glossy white ABS automatic hand dryer with instant touchless infrared activation.",
                'The Nature Hygiene Hand Dryer HD-1800 EA delivers dependable, hygienic touch-free drying for corporate offices, clinics, cafes, and modern washrooms with 0-100 daily uses. Features automatic overheat cutoff and low-noise operation.',
                json_encode([
                    '100% touch-free infrared sensor with instant 0.2s activation',
                    'Glossy fire-retardant ABS casing built for long-lasting shine',
                    'Automatic thermal overload & 45-second safety cutoff',
                    'Easy wall-mount installation with concealed backplate'
                ]),
                1
            ],
            [
                'hd-ss-pro', 'SS Hand Dryer HD-2800 SA', '100-500 usage per day', 'medium',
                'Stainless Steel High-Speed Hand Dryer', 'Model: HD-2800 SA', '₹7,500', '₹9,800',
                'images/SS%20Hand%20Dryer.png',
                json_encode(['images/SS%20Hand%20Dryer.png', 'images/dryer-nextgen.jpg', 'images/gallery-2.jpg', 'images/about-hand-dryer.jpg']),
                '8 - 10 Seconds', '95 m/s', '1400W High-Speed', '68 dB',
                'Mirror-Polished AISI 304 Stainless Steel', 'High-RPM Centrifugal Turbo Motor',
                'Cleanable High-Efficiency HEPA Filter', '295 x 255 x 170 mm',
                'Focused Downward High-Speed Air Stream', 'Smart Microchip Optical Infrared Sensor',
                '3 Years Comprehensive Warranty',
                'Premium AISI 304 stainless steel high-speed hand dryer engineered for hotels, hospitals, malls, and offices.',
                'The Stainless Steel High-Speed Hand Dryer (HD-2800 SA) pairs a corrosion-resistant AISI 304 stainless steel housing with high-velocity focused air jets, drying hands rapidly in 8-10 seconds while withstanding heavy commercial washroom traffic.',
                json_encode([
                    'Heavy-duty AISI 304 stainless steel resists rust and tampering',
                    'High-velocity air curtain dries hands cleanly in 8-10 seconds',
                    'Anti-vandal concealed mounting screws for public facilities',
                    'Energy-efficient operation cuts paper towel costs by 90%'
                ]),
                2
            ],
            [
                'hd-ig500', 'Industrial Grade HD-IG500', 'Above 500 usage per day', 'high',
                'Industrial Grade — AeroJet Blade', 'Model: HD-IG500', '₹8,990', '₹11,999',
                'images/Industrial%20Grade%20Hand%20Dryer.png',
                json_encode(['images/Industrial%20Grade%20Hand%20Dryer.png', 'images/dryer-industrial-jet.jpg', 'images/gallery-4.jpg']),
                '8 - 10 Seconds', '105 m/s', '1800W Heavy-Duty Thermal', '68 dB',
                'Heavy-Duty Mirror-Polished AISI 304 Stainless Steel / Chrome', 'Heavy-Duty Continuous-Duty Industrial Motor',
                'Dual Hygiene Air Filtration', '280 x 270 x 210 mm',
                'Focused High-Speed Downward Air Stream', 'Touch-Free Optical Infrared Beam',
                '5 Years Industrial Warranty',
                'Heavy-duty commercial hand dryer engineered for high-traffic facilities, factories, airports, and corporate hubs exceeding 500 daily uses.',
                'Industrial Grade (HD-IG500) is built with a heavy-duty, tamper-resistant polished stainless steel / chrome housing designed to endure rigorous 24/7 commercial traffic exceeding 500 uses per day. Features high-velocity touch-free drying and heavy-duty motor reliability.',
                json_encode([
                    'Vandal-resistant solid stainless steel / chrome housing',
                    'High-velocity focused air stream dries hands cleanly in 8-10 seconds',
                    'Touch-free optical infrared sensor for instantaneous activation',
                    'Heavy-duty continuous-duty motor rated for high-volume commercial traffic'
                ]),
                3
            ],
            [
                'hd-bp300', 'Balanced Power HD-BP300', '100-500 usage per day', 'medium',
                'Nature Hygiene Balanced Power Hand Dryer', 'Model: HD-BP300', '₹6,850', '₹8,999',
                'images/Balanced%20Power%20Hand%20Dryer.png',
                json_encode(['images/Balanced%20Power%20Hand%20Dryer.png', 'images/dryer-balanced.jpg', 'images/gallery-2.jpg']),
                '8 - 10 Seconds', '95 m/s', '1200W High-Speed', '69 dB',
                'Curved Mirror-Polished AISI 304 Stainless Steel / Chrome', 'High-RPM Centrifugal Commercial Motor',
                'High-Efficiency Cleanable Air Filter', '280 x 240 x 170 mm',
                'Focused Downward Air Nozzle with Safety Grille', 'Smart Microchip Infrared Sensor',
                '3 Years Comprehensive Warranty',
                'Curved polished stainless steel commercial hand dryer balancing rapid 8-10 second drying with energy-efficient operation.',
                'Balanced Power Drying (HD-BP300) is crafted from high-grade mirror-polished stainless steel / chrome, delivering reliable touchless performance for 100-500 daily uses in commercial offices, hotels, restaurants, and clinics.',
                json_encode([
                    'Mirror-polished stainless steel / chrome casing built for modern washrooms',
                    'High-speed focused downward air stream dries hands cleanly in 8-10 seconds',
                    'Touch-free optical infrared sensor with automatic shut-off',
                    'Energy-efficient commercial motor designed for 100-500 uses per day'
                ]),
                4
            ],
            [
                'hd-sl150', 'Ultra-Slim ADA HD-SL150', '0-100 usage per day', 'low',
                'Ultra-Slim ADA Wall-Mounted', 'Model: HD-SL150', '₹7,250', '₹9,499',
                'images/Ultra-Slim%20ADA%20Hand%20Dryer.png',
                json_encode(['images/Ultra-Slim%20ADA%20Hand%20Dryer.png', 'images/dryer-slim-ada.jpg', 'images/gallery-6.jpg']),
                '10 - 12 Seconds', '82 m/s', '850W Low-Load', '67 dB',
                'One-Piece Drawn Satin Stainless Steel', 'Flat-Form Brushless Turbine',
                'Certified HEPA H13 Filter', '290 x 270 x 98 mm (ADA Compliant)',
                'Direct Evaporation Venting', 'Wide-Angle Infrared Sensor',
                '3 Years Warranty',
                'Ultra-compact low-profile hand dryer projecting under 4 inches from the wall for full ADA accessibility.',
                'Designed for narrow corridors and accessible commercial washrooms, the Ultra-Slim ADA Series (HD-SL150) projects just 98mm from the wall without needing recessed wall cutting.',
                json_encode([
                    'ADA barrier-free compliant (< 4 inches wall projection)',
                    'Simple surface mounting with concealed backplate',
                    'Precision linear bottom air blade minimizes wall splash',
                    'Low 850W rating ideal for green LEED buildings'
                ]),
                5
            ],
            [
                'hd-ex880', 'Dual-Side Jet Dryer Big-Jet-L', '100-500 usage per day', 'medium',
                'Dual-Side High Speed Jet Hand Dryer', 'Model: Big-Jet-L', '₹16,800', '₹21,999',
                'images/Smart%20Jet%20Hand%20Dryer.png',
                json_encode(['images/Smart%20Jet%20Hand%20Dryer.png', 'images/dryer-matte-black.jpg', 'images/gallery-3.jpg']),
                '7 Seconds', '100 m/s', '1200W High-Speed Thermal', '68 dB',
                'High-Impact Commercial Antibacterial ABS with HEPA Filter', 'High-Speed Brushless Commercial Jet Motor',
                'Dual HEPA H13 Filtration + Particle Pre-Filter', '650 x 300 x 220 mm',
                '800ml Bottom Water Drain Tank with Anti-Overflow Sensor', 'Dual Infrared Optical Beam with LED Status Indicator',
                '3 Years Comprehensive Warranty',
                'High-speed vertical dual-blade hands-in jet hand dryer with 7-second rapid drying and dual HEPA filtration.',
                'The Dual-Side High Speed Jet Hand Dryer (Big-Jet-L) is built for modern commercial spaces. Featuring dual high-velocity air blades, integrated 7-second rapid timer, dual HEPA filtration, and an 800ml bottom drain reservoir to keep washroom floors clean and dry.',
                json_encode([
                    'Ultra-fast 7-second touchless dual-blade hand drying',
                    'Medical-grade HEPA filter purifies intake air before reaching hands',
                    'Integrated bottom drain reservoir prevents floor puddles and slip hazards',
                    'Smart LED indicator strip shows real-time operation and drying countdown'
                ]),
                6
            ]
        ];

        $stmtProd = $pdo->prepare("INSERT INTO `products` (
            `slug`, `display_title`, `usage_label`, `usage_tier`, `name`, `model_no`, `price`, `orig_price`,
            `image_path`, `gallery_images_json`, `drying_time`, `air_speed`, `power_supply`, `noise_level`,
            `material`, `motor`, `filtration`, `dimensions`, `drain_tank`, `sensor_type`, `warranty`,
            `short_desc`, `full_desc`, `features_json`, `sort_order`, `is_active`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");

        foreach ($defaultProducts as $p) {
            $stmtProd->execute($p);
        }
    }

    // 10. Create why_section table (The Smart Hand Dryer Advantage & ROI Calculator)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `why_section` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tag_badge` VARCHAR(150) NOT NULL DEFAULT 'The Smart Hand Dryer Advantage',
        `title` VARCHAR(255) NOT NULL DEFAULT 'Why Commercial Facilities Choose Our Hand Dryers',
        `description` TEXT NOT NULL,
        `calc_title` VARCHAR(150) NOT NULL DEFAULT 'ROI & Savings Calculator',
        `calc_badge` VARCHAR(80) NOT NULL DEFAULT 'Paper vs Dryer',
        `calc_subtitle` TEXT NOT NULL,
        `calc_users_label` VARCHAR(120) NOT NULL DEFAULT 'Daily Washroom Users',
        `calc_days_label` VARCHAR(120) NOT NULL DEFAULT 'Operating Days Per Year',
        `calc_default_users` INT NOT NULL DEFAULT 250,
        `calc_default_days` INT NOT NULL DEFAULT 300,
        `calc_result_label` VARCHAR(150) NOT NULL DEFAULT 'Estimated Annual Savings (INR)',
        `calc_btn_text` VARCHAR(120) NOT NULL DEFAULT 'Request Custom Facility ROI Audit',
        `calc_btn_link` VARCHAR(255) NOT NULL DEFAULT '#contact',
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $chkWhySec = $pdo->query("SELECT COUNT(*) FROM `why_section`")->fetchColumn();
    if ($chkWhySec == 0) {
        $pdo->prepare("INSERT INTO `why_section` (
            `tag_badge`, `title`, `description`, `calc_title`, `calc_badge`, `calc_subtitle`,
            `calc_users_label`, `calc_days_label`, `calc_default_users`, `calc_default_days`,
            `calc_result_label`, `calc_btn_text`, `calc_btn_link`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")->execute([
            'The Smart Hand Dryer Advantage',
            'Why Commercial Facilities Choose Our Hand Dryers',
            'Investing in our automatic hand dryers yields immediate operational savings, eliminates plumbing clogs caused by paper towels, and supports corporate sustainability goals.',
            'ROI & Savings Calculator',
            'Paper vs Dryer',
            'Slide to see how much your building saves annually by replacing paper towels with our Smart Automatic Hand Dryers.',
            'Daily Washroom Users',
            'Operating Days Per Year',
            250,
            300,
            'Estimated Annual Savings (INR)',
            'Request Custom Facility ROI Audit',
            '#contact'
        ]);
    }

    // 11. Create why_pillars table (Advantage Pill Cards)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `why_pillars` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `icon_class` VARCHAR(100) NOT NULL DEFAULT 'bi bi-shield-check',
        `title` VARCHAR(180) NOT NULL,
        `description` TEXT NOT NULL,
        `sort_order` INT NOT NULL DEFAULT 0,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $chkWhyPillars = $pdo->query("SELECT COUNT(*) FROM `why_pillars`")->fetchColumn();
    if ($chkWhyPillars == 0) {
        $defaultPillars = [
            ['bi bi-shield-check', 'Modern Engineering & Proven Longevity', 'High-efficiency brushless motors tested for over 500,000 continuous cycles backed by up to 5-year warranty protection.', 1],
            ['bi bi-currency-dollar', '90%+ Cost Reduction', 'Replaces constant recurring purchases of paper towels, waste bin liners, and manual trash clearing labor.', 2],
            ['bi bi-tools', 'Hassle-Free Installation & Support', 'Supplied with universal mounting plates, tamper-proof hardware, and rapid Pan-National after-sales spare support.', 3]
        ];
        $stmtPillar = $pdo->prepare("INSERT INTO `why_pillars` (`icon_class`, `title`, `description`, `sort_order`) VALUES (?, ?, ?, ?)");
        foreach ($defaultPillars as $pil) {
            $stmtPillar->execute($pil);
        }
    }

    // 12. Create gallery_section table (Real World Installations Header)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `gallery_section` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tag_badge` VARCHAR(150) NOT NULL DEFAULT 'Real World Installations',
        `title` VARCHAR(255) NOT NULL DEFAULT 'Product Gallery & Restroom Showcase',
        `subtitle` TEXT NOT NULL,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $chkGalSec = $pdo->query("SELECT COUNT(*) FROM `gallery_section`")->fetchColumn();
    if ($chkGalSec == 0) {
        $pdo->prepare("INSERT INTO `gallery_section` (`tag_badge`, `title`, `subtitle`) VALUES (?, ?, ?)")->execute([
            'Real World Installations',
            'Product Gallery & Restroom Showcase',
            'See how our automatic hand dryers integrate seamlessly into prestigious commercial washrooms around the globe. Click any image to view details.'
        ]);
    }

    // 13. Create gallery_items table (Installations Showcase Cards & Lightbox)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `gallery_items` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `image_path` VARCHAR(255) NOT NULL,
        `overlay_title` VARCHAR(150) NOT NULL,
        `overlay_location` VARCHAR(150) NOT NULL,
        `modal_title` VARCHAR(200) NOT NULL,
        `category` VARCHAR(80) NOT NULL DEFAULT 'Commercial',
        `description` TEXT NOT NULL,
        `sort_order` INT NOT NULL DEFAULT 0,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $chkGalItems = $pdo->query("SELECT COUNT(*) FROM `gallery_items`")->fetchColumn();
    if ($chkGalItems == 0) {
        $defaultGallery = [
            ['images/gallery-1.jpg', 'Automatic Hand Dryer', 'Corporate Tech Park', 'Automatic Hand Dryer in Corporate Tech Park', 'Corporate', 'Touchless automatic hand dryer installation delivering rapid, hygienic, and eco-friendly drying in a corporate washroom.', 1],
            ['images/gallery-2.jpg', 'Stainless Steel Dryer', 'Luxury Hotel Restroom', 'Stainless Steel Hand Dryer in Luxury Hotel', 'Hospitality', 'Polished stainless steel finish blending harmoniously with modern marble tiles and commercial restroom vanities.', 2],
            ['images/gallery-3.jpg', 'Executive Matte Black', 'VIP Airport Lounge', 'Executive Matte Black Series in VIP Airport Lounge', 'Airports', 'Architectural matte black edition with UV-C air sterilization installed across international terminal restrooms.', 3],
            ['images/gallery-4.jpg', 'TitanForce Industrial', 'International Rail Terminal', 'TitanForce Heavy Duty in International Transit Hub', 'Transit', 'Robust vandal-proof hand dryer setup capable of servicing over 15,000 travelers per day.', 4],
            ['images/gallery-5.jpg', 'PureTouch IR Sensor', 'Specialty Medical Center', 'PureTouch Contactless Dryer in Medical Facility', 'Healthcare', 'Zero-touch HEPA-purified hand drying adhering to hospital contagion control guidelines.', 5],
            ['images/gallery-6.jpg', 'SlimLine ADA Compliant', 'University Campus', 'SlimLine ADA Low-Profile Dryer in University Complex', 'Education', 'Ultra-compact wall mount adhering to ADA barrier-free corridor regulations.', 6],
        ];
        $stmtGal = $pdo->prepare("INSERT INTO `gallery_items` (`image_path`, `overlay_title`, `overlay_location`, `modal_title`, `category`, `description`, `sort_order`, `is_active`) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
        foreach ($defaultGallery as $g) {
            $stmtGal->execute($g);
        }
    }

    // 14. Create contact_section table (Direct B2B Procurement & Sales Sidebar)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `contact_section` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tag_badge` VARCHAR(150) NOT NULL DEFAULT 'Direct B2B Procurement',
        `title` VARCHAR(255) NOT NULL DEFAULT 'Request a Commercial Quotation',
        `subtitle` TEXT NOT NULL,
        `sidebar_title` VARCHAR(150) NOT NULL DEFAULT 'Hygiene Sales Division',
        `sidebar_desc` TEXT NOT NULL,
        `phone_label` VARCHAR(100) NOT NULL DEFAULT 'Sales & Support Desk',
        `phone_value` VARCHAR(60) NOT NULL DEFAULT '+91 9205920583',
        `whatsapp_label` VARCHAR(100) NOT NULL DEFAULT 'WhatsApp Commercial Desk',
        `whatsapp_value` VARCHAR(60) NOT NULL DEFAULT '+91 8130817304',
        `email_label` VARCHAR(100) NOT NULL DEFAULT 'Email Quotations',
        `email_value` VARCHAR(150) NOT NULL DEFAULT 'info@naturehygieneindia.com',
        `address_label` VARCHAR(120) NOT NULL DEFAULT 'Corporate Office & Works',
        `address_value` TEXT NOT NULL,
        `hours_label` VARCHAR(100) NOT NULL DEFAULT 'Business Hours',
        `hours_value` VARCHAR(150) NOT NULL DEFAULT 'Mon - Sat: 10:00 AM - 6:00 PM IST',
        `form_title` VARCHAR(200) NOT NULL DEFAULT 'Product Quotation & Inquiry Form',
        `form_subtitle` TEXT NOT NULL,
        `form_btn_text` VARCHAR(120) NOT NULL DEFAULT 'Submit Quotation Request',
        `form_privacy_note` VARCHAR(200) NOT NULL DEFAULT 'Your commercial information is protected. No spam guaranteed.',
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $chkContactSec = $pdo->query("SELECT COUNT(*) FROM `contact_section`")->fetchColumn();
    if ($chkContactSec == 0) {
        $pdo->prepare("INSERT INTO `contact_section` (
            `tag_badge`, `title`, `subtitle`, `sidebar_title`, `sidebar_desc`,
            `phone_label`, `phone_value`, `whatsapp_label`, `whatsapp_value`,
            `email_label`, `email_value`, `address_label`, `address_value`,
            `hours_label`, `hours_value`, `form_title`, `form_subtitle`,
            `form_btn_text`, `form_privacy_note`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")->execute([
            'Direct B2B Procurement',
            'Request a Commercial Quotation',
            'Submit your requirements for institutional pricing, bulk project supply, architectural submittals, or dealership opportunities. Our engineering team responds within 2 business hours.',
            'Hygiene Sales Division',
            'Connect directly with our commercial washroom product specialists for customized quotations, tenders, and technical site audits.',
            'Sales & Support Desk',
            '+91 9205920583',
            'WhatsApp Commercial Desk',
            '+91 8130817304',
            'Email Quotations',
            'info@naturehygieneindia.com',
            'Corporate Office & Works',
            '580/1, Link Road, Sahibabad Industrial Area, Site-IV, Ghaziabad, Uttar Pradesh - 201010',
            'Business Hours',
            'Mon - Sat: 10:00 AM - 6:00 PM IST',
            'Product Quotation & Inquiry Form',
            'Please fill in the project details below. Fields marked with an asterisk (*) are required.',
            'Submit Quotation Request',
            'Your commercial information is protected. No spam guaranteed.'
        ]);
    }

    // 15. Create inquiries table (B2B Quotation Requests)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `inquiries` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `full_name` VARCHAR(120) NOT NULL,
        `company` VARCHAR(180) NOT NULL,
        `mobile` VARCHAR(50) NOT NULL,
        `email` VARCHAR(150) NOT NULL,
        `product` VARCHAR(200) NOT NULL,
        `quantity` VARCHAR(120) NOT NULL,
        `industry` VARCHAR(120) DEFAULT 'Corporate Office',
        `message` TEXT DEFAULT NULL,
        `status` ENUM('New', 'Contacted', 'Quoted', 'Closed') NOT NULL DEFAULT 'New',
        `admin_notes` TEXT DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // 16. Create footer_section table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `footer_section` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `logo_path` VARCHAR(255) NOT NULL DEFAULT 'images/Logo.png',
        `description` TEXT NOT NULL,
        `badge_1_icon` VARCHAR(80) NOT NULL DEFAULT 'bi bi-shield-check',
        `badge_1_text` VARCHAR(80) NOT NULL DEFAULT 'CE Certified',
        `badge_2_icon` VARCHAR(80) NOT NULL DEFAULT 'bi bi-recycle',
        `badge_2_text` VARCHAR(80) NOT NULL DEFAULT 'RoHS Compliant',
        `badge_3_icon` VARCHAR(80) NOT NULL DEFAULT 'bi bi-droplet-half',
        `badge_3_text` VARCHAR(80) NOT NULL DEFAULT 'IPX4 Splashproof',
        `nav_heading` VARCHAR(100) NOT NULL DEFAULT 'Navigation',
        `cat_heading` VARCHAR(100) NOT NULL DEFAULT 'Dryer Categories',
        `contact_heading` VARCHAR(100) NOT NULL DEFAULT 'Direct Contact',
        `phone` VARCHAR(60) NOT NULL DEFAULT '+91 9205920583',
        `email` VARCHAR(150) NOT NULL DEFAULT 'info@naturehygieneindia.com',
        `website` VARCHAR(150) NOT NULL DEFAULT 'www.naturehygieneindia.com',
        `address` TEXT NOT NULL,
        `copyright_text` VARCHAR(255) NOT NULL,
        `copyright_link` VARCHAR(255) NOT NULL DEFAULT 'https://naturehygieneindia.co.in/',
        `privacy_label` VARCHAR(80) NOT NULL DEFAULT 'Privacy Policy',
        `privacy_text` TEXT NOT NULL,
        `terms_label` VARCHAR(80) NOT NULL DEFAULT 'Terms & Conditions',
        `terms_text` TEXT NOT NULL,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $chkFooterSec = $pdo->query("SELECT COUNT(*) FROM `footer_section`")->fetchColumn();
    if ($chkFooterSec == 0) {
        $pdo->prepare("INSERT INTO `footer_section` (
            `logo_path`, `description`,
            `badge_1_icon`, `badge_1_text`, `badge_2_icon`, `badge_2_text`, `badge_3_icon`, `badge_3_text`,
            `nav_heading`, `cat_heading`, `contact_heading`,
            `phone`, `email`, `website`, `address`,
            `copyright_text`, `copyright_link`, `privacy_label`, `privacy_text`, `terms_label`, `terms_text`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")->execute([
            'images/Logo.png',
            'Upgrade your washroom with an Automatic Hand Dryers for fast, hygienic, and touch-free hand drying. Energy-efficient, stylish, and durable, it reduces paper towel waste and ensures a cleaner, more convenient experience for every user.',
            'bi bi-shield-check', 'CE Certified',
            'bi bi-recycle', 'RoHS Compliant',
            'bi bi-droplet-half', 'IPX4 Splashproof',
            'Navigation', 'Dryer Categories', 'Direct Contact',
            '+91 9205920583', 'info@naturehygieneindia.com', 'www.naturehygieneindia.com',
            '580/1, Link Road, Sahibabad Industrial Area, Site-IV, Ghaziabad, Uttar Pradesh - 201010',
            '© 2026 Nature Hygiene & Entrance Automations, All Rights Reserved.',
            'https://naturehygieneindia.co.in/',
            'Privacy Policy', "Privacy Policy: All customer and quotation request information is strictly confidential.\n\nGrievance Officer and Contact Us -\n\nIn accordance with applicable laws and regulations, the details of our Grievance Officer are provided below:\n\nGrievance Officer: Laxman Kumar\nCompany Name: Nature Hygiene & Entrance Automations\nEmail: sales@naturehygieneindia.com\nPhone: +91-8130817304\n\nComplaint Resolution Timeline: We acknowledge all complaints within 48 hours of receipt and make every effort to resolve them within 30 days from the date of receiving the complaint.\n\nIf you have any questions, concerns, or complaints regarding this Privacy Policy or the handling of your personal information, please contact us using the details mentioned above.\n\nWe are committed to addressing your concerns promptly and ensuring a transparent and secure experience.",
            'Terms & Conditions', 'Terms: Standard commercial manufacturer warranty applies to all purchased hand dryer units.'
        ]);
    }

    // 17. Create footer_links table (Navigation & Dryer Categories columns CRUD)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `footer_links` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `column_group` ENUM('navigation', 'categories') NOT NULL DEFAULT 'navigation',
        `label` VARCHAR(120) NOT NULL,
        `url` VARCHAR(255) NOT NULL DEFAULT '#home',
        `sort_order` INT NOT NULL DEFAULT 0,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $chkFooterLinks = $pdo->query("SELECT COUNT(*) FROM `footer_links`")->fetchColumn();
    if ($chkFooterLinks == 0) {
        $defaultLinks = [
            ['navigation', 'Home', '#home', 1],
            ['navigation', 'About Us', '#about', 2],
            ['navigation', 'Our Products', '#products', 3],
            ['navigation', 'Why Us', '#why-choose', 4],
            ['navigation', 'Installations', '#gallery', 5],
            ['navigation', 'Contact Us', '#contact', 6],
            ['categories', 'Automatic Jet Hand Dryers', '#products', 1],
            ['categories', 'High-Speed Jet Dryers', '#products', 2],
            ['categories', 'Sensor-Based Touchless', '#products', 3],
            ['categories', 'Wall-Mounted ADA Dryers', '#products', 4],
            ['categories', '304 Stainless Steel Units', '#products', 5],
            ['categories', 'Heavy-Duty Industrial Dryers', '#products', 6],
        ];
        $stmtLink = $pdo->prepare("INSERT INTO `footer_links` (`column_group`, `label`, `url`, `sort_order`, `is_active`) VALUES (?, ?, ?, ?, 1)");
        foreach ($defaultLinks as $lnk) {
            $stmtLink->execute($lnk);
        }
    }

    // 18. Create catalogues table (Complete Product Catalogues Upload CRUD)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `catalogues` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(180) NOT NULL,
        `description` TEXT DEFAULT NULL,
        `file_path` VARCHAR(255) NOT NULL,
        `file_size_label` VARCHAR(40) DEFAULT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    $pdo = null;
}
