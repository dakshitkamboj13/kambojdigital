<?php
require_once 'config/database.php';

// This script will insert sample data into the database
// Run this once to populate the database with sample products

$pdo = getConnection();

try {
    // Insert sample products
    $sampleProducts = [
        [
            'title' => 'Premium Website Template Bundle',
            'slug' => 'premium-website-template-bundle',
            'description' => 'A comprehensive collection of 10 premium website templates designed for modern businesses. Each template is fully responsive, SEO-optimized, and includes HTML, CSS, and JavaScript files. Perfect for agencies, portfolios, and corporate websites.',
            'short_description' => 'Collection of 10 premium responsive website templates',
            'price' => 2999.00,
            'sale_price' => 1999.00,
            'category_id' => 1, // Templates
            'images' => '["template1.jpg", "template2.jpg", "template3.jpg"]',
            'file_path' => 'products/website-templates.zip',
            'file_size' => '45 MB',
            'demo_url' => 'https://demo.kambojdigital.com/templates',
            'tags' => 'website, template, responsive, html, css, business',
            'is_featured' => true,
            'is_active' => true
        ],
        [
            'title' => 'Social Media Graphics Pack',
            'slug' => 'social-media-graphics-pack',
            'description' => 'Over 500 professionally designed social media graphics for Instagram, Facebook, Twitter, and LinkedIn. Includes posts, stories, covers, and ad templates. All files are provided in PSD, AI, and PNG formats.',
            'short_description' => '500+ social media graphics and templates',
            'price' => 1499.00,
            'sale_price' => 999.00,
            'category_id' => 2, // Graphics
            'images' => '["social1.jpg", "social2.jpg"]',
            'file_path' => 'products/social-media-pack.zip',
            'file_size' => '1.2 GB',
            'tags' => 'social media, graphics, instagram, facebook, templates',
            'is_featured' => true,
            'is_active' => true
        ],
        [
            'title' => 'Complete WordPress Development Course',
            'slug' => 'wordpress-development-course',
            'description' => 'Master WordPress development from scratch with this comprehensive course. Learn theme development, plugin creation, custom post types, and advanced WordPress techniques. Includes 50+ hours of video content and source code.',
            'short_description' => 'Complete WordPress development course with 50+ hours of content',
            'price' => 4999.00,
            'sale_price' => null,
            'category_id' => 4, // Courses
            'images' => '["course1.jpg", "course2.jpg"]',
            'file_path' => 'products/wordpress-course.zip',
            'file_size' => '8.5 GB',
            'demo_url' => 'https://demo.kambojdigital.com/wordpress-course',
            'tags' => 'wordpress, development, course, php, mysql, tutorial',
            'is_featured' => true,
            'is_active' => true
        ],
        [
            'title' => 'Mobile App UI Kit',
            'slug' => 'mobile-app-ui-kit',
            'description' => 'Modern mobile app UI kit with 100+ screens for iOS and Android. Includes login, dashboard, profile, shopping, and utility screens. Available in Sketch, Figma, and Adobe XD formats.',
            'short_description' => '100+ mobile app UI screens for iOS and Android',
            'price' => 1999.00,
            'sale_price' => 1499.00,
            'category_id' => 2, // Graphics
            'images' => '["mobile1.jpg", "mobile2.jpg", "mobile3.jpg"]',
            'file_path' => 'products/mobile-ui-kit.zip',
            'file_size' => '250 MB',
            'demo_url' => 'https://demo.kambojdigital.com/mobile-ui',
            'tags' => 'mobile, ui, app, ios, android, sketch, figma',
            'is_featured' => false,
            'is_active' => true
        ],
        [
            'title' => 'SEO Optimization Tools Bundle',
            'slug' => 'seo-optimization-tools',
            'description' => 'Complete SEO toolkit including keyword research tools, backlink analyzers, and website audit scripts. Perfect for digital marketers and SEO professionals.',
            'short_description' => 'Complete SEO toolkit for digital marketers',
            'price' => 3499.00,
            'sale_price' => null,
            'category_id' => 3, // Tools
            'images' => '["seo1.jpg", "seo2.jpg"]',
            'file_path' => 'products/seo-tools.zip',
            'file_size' => '125 MB',
            'tags' => 'seo, tools, marketing, keywords, backlinks',
            'is_featured' => false,
            'is_active' => true
        ],
        [
            'title' => 'E-commerce Dashboard Theme',
            'slug' => 'ecommerce-dashboard-theme',
            'description' => 'Professional e-commerce admin dashboard theme built with Bootstrap 5. Includes order management, product catalog, customer management, and analytics pages.',
            'short_description' => 'Professional e-commerce admin dashboard theme',
            'price' => 2499.00,
            'sale_price' => 1799.00,
            'category_id' => 5, // Themes
            'images' => '["dashboard1.jpg", "dashboard2.jpg"]',
            'file_path' => 'products/ecommerce-dashboard.zip',
            'file_size' => '85 MB',
            'demo_url' => 'https://demo.kambojdigital.com/dashboard',
            'tags' => 'ecommerce, dashboard, admin, bootstrap, theme',
            'is_featured' => true,
            'is_active' => true
        ],
        [
            'title' => 'Logo Design Mega Pack',
            'slug' => 'logo-design-mega-pack',
            'description' => '1000+ premium logo designs across various industries. Each logo comes in multiple formats including AI, EPS, PNG, and SVG. Perfect for designers and businesses.',
            'short_description' => '1000+ premium logo designs in multiple formats',
            'price' => 1999.00,
            'sale_price' => 1299.00,
            'category_id' => 2, // Graphics
            'images' => '["logo1.jpg", "logo2.jpg", "logo3.jpg"]',
            'file_path' => 'products/logo-pack.zip',
            'file_size' => '2.1 GB',
            'tags' => 'logo, design, branding, vector, ai, eps',
            'is_featured' => false,
            'is_active' => true
        ],
        [
            'title' => 'React.js Complete Masterclass',
            'slug' => 'reactjs-masterclass',
            'description' => 'Learn React.js from beginner to advanced level. Covers hooks, context API, Redux, testing, and deployment. Includes 40+ hours of video content and 20 projects.',
            'short_description' => 'Complete React.js masterclass with 40+ hours of content',
            'price' => 3999.00,
            'sale_price' => null,
            'category_id' => 4, // Courses
            'images' => '["react1.jpg", "react2.jpg"]',
            'file_path' => 'products/react-course.zip',
            'file_size' => '6.8 GB',
            'demo_url' => 'https://demo.kambojdigital.com/react-course',
            'tags' => 'react, javascript, frontend, course, hooks, redux',
            'is_featured' => true,
            'is_active' => true
        ]
    ];
    
    $stmt = $pdo->prepare("
        INSERT INTO products (title, slug, description, short_description, price, sale_price, category_id, images, file_path, file_size, demo_url, tags, is_featured, is_active) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($sampleProducts as $product) {
        $stmt->execute([
            $product['title'],
            $product['slug'],
            $product['description'],
            $product['short_description'],
            $product['price'],
            $product['sale_price'],
            $product['category_id'],
            $product['images'],
            $product['file_path'],
            $product['file_size'],
            $product['demo_url'] ?? null,
            $product['tags'],
            $product['is_featured'],
            $product['is_active']
        ]);
    }
    
    // Insert sample coupons
    $sampleCoupons = [
        [
            'code' => 'WELCOME10',
            'type' => 'percentage',
            'value' => 10.00,
            'minimum_amount' => 500.00,
            'usage_limit' => 100,
            'expires_at' => date('Y-m-d H:i:s', strtotime('+30 days')),
            'is_active' => true
        ],
        [
            'code' => 'SAVE500',
            'type' => 'fixed',
            'value' => 500.00,
            'minimum_amount' => 2000.00,
            'usage_limit' => 50,
            'expires_at' => date('Y-m-d H:i:s', strtotime('+60 days')),
            'is_active' => true
        ],
        [
            'code' => 'NEWUSER',
            'type' => 'percentage',
            'value' => 15.00,
            'minimum_amount' => 1000.00,
            'usage_limit' => 200,
            'expires_at' => date('Y-m-d H:i:s', strtotime('+90 days')),
            'is_active' => true
        ]
    ];
    
    $stmt = $pdo->prepare("
        INSERT INTO coupons (code, type, value, minimum_amount, usage_limit, expires_at, is_active) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($sampleCoupons as $coupon) {
        $stmt->execute([
            $coupon['code'],
            $coupon['type'],
            $coupon['value'],
            $coupon['minimum_amount'],
            $coupon['usage_limit'],
            $coupon['expires_at'],
            $coupon['is_active']
        ]);
    }
    
    // Create a sample user for testing
    $testUserEmail = 'user@example.com';
    $checkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $checkUser->execute([$testUserEmail]);
    
    if (!$checkUser->fetch()) {
        $testPassword = password_hash('user123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, email_verified) VALUES (?, ?, ?, TRUE)");
        $stmt->execute(['Test User', $testUserEmail, $testPassword]);
    }
    
    echo "Sample data inserted successfully!\n";
    echo "Admin login: admin@kambojdigital.com / admin123\n";
    echo "User login: user@example.com / user123\n";
    echo "Sample coupons: WELCOME10, SAVE500, NEWUSER\n";
    
} catch (Exception $e) {
    echo "Error inserting sample data: " . $e->getMessage() . "\n";
}
?>
