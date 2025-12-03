<?php
/**
 * Sample Data Insertion Script
 * This script adds sample data to the database for testing
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/db_connect.php';

echo "Adding sample data...\n\n";

// Sample Job Experiences
$job_experiences = [
    [
        'company' => 'Tech Solutions Inc.',
        'position' => 'Junior Web Developer',
        'duration' => '2023 - Present',
        'description' => 'Developed and maintained responsive web applications using PHP, JavaScript, and MySQL. Collaborated with design and backend teams to implement user-centered solutions.'
    ],
    [
        'company' => 'Creative Agency Co.',
        'position' => 'Freelance Web Developer',
        'duration' => '2022 - 2023',
        'description' => 'Built custom websites and web applications for various clients. Managed projects from concept to deployment, ensuring high-quality deliverables and client satisfaction.'
    ],
    [
        'company' => 'Digital Marketing Firm',
        'position' => 'Web Development Intern',
        'duration' => '2021 - 2022',
        'description' => 'Assisted in developing website features and fixing bugs. Learned best practices in web development and gained experience with modern frameworks.'
    ]
];

// Insert job experiences
try {
    $stmt = $conn->prepare("INSERT INTO job_experiences (company, position, duration, description) VALUES (:company, :position, :duration, :description)");
    
    foreach ($job_experiences as $exp) {
        $stmt->bindParam(':company', $exp['company']);
        $stmt->bindParam(':position', $exp['position']);
        $stmt->bindParam(':duration', $exp['duration']);
        $stmt->bindParam(':description', $exp['description']);
        $stmt->execute();
        echo "✓ Added job experience: {$exp['position']} at {$exp['company']}\n";
    }
} catch (PDOException $e) {
    echo "✗ Error adding job experiences: " . $e->getMessage() . "\n";
}

echo "\n";

// Sample Portfolio Items
$portfolio_items = [
    [
        'title' => 'E-Commerce Platform',
        'description' => 'A full-featured e-commerce platform with product catalog, shopping cart, and payment integration. Built with PHP and MySQL.',
        'url' => 'https://example.com/ecommerce'
    ],
    [
        'title' => 'Portfolio Website',
        'description' => 'Responsive portfolio website showcasing projects and services. Features modern design with smooth animations and professional layout.',
        'url' => 'https://example.com/portfolio'
    ],
    [
        'title' => 'Content Management System',
        'description' => 'Custom CMS for managing blog posts, pages, and media. Includes user authentication, role-based access, and rich text editing.',
        'url' => 'https://example.com/cms'
    ]
];

// Insert portfolio items
try {
    $stmt = $conn->prepare("INSERT INTO portfolio (title, description, image, url) VALUES (:title, :description, :image, :url)");
    
    foreach ($portfolio_items as $item) {
        $image = null;
        $stmt->bindParam(':title', $item['title']);
        $stmt->bindParam(':description', $item['description']);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':url', $item['url']);
        $stmt->execute();
        echo "✓ Added portfolio item: {$item['title']}\n";
    }
} catch (PDOException $e) {
    echo "✗ Error adding portfolio items: " . $e->getMessage() . "\n";
}

echo "\n✓ Sample data insertion completed!\n";
?>
