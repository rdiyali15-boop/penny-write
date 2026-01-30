<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
require_once __DIR__ . '/db.php';

// SQL to create tables
$sql = <<<SQL
-- Create users table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `phone` VARCHAR(20),
    `facebook_name` VARCHAR(100),
    `password_hash` VARCHAR(255) NOT NULL,
    `status` ENUM('pending', 'approved', 'blocked') DEFAULT 'pending',
    `last_spin_at` DATETIME DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create spin_results table
CREATE TABLE IF NOT EXISTS `spin_results` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `prize_type` VARCHAR(50) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create transactions table
CREATE TABLE IF NOT EXISTS `transactions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `amount` DECIMAL(10, 2) NOT NULL,
    `type` ENUM('deposit', 'withdrawal', 'win', 'loss') NOT NULL,
    `status` ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    `description` TEXT,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_created_at` (`created_at`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create admin user (password: admin123 - change this after first login)
INSERT IGNORE INTO `users` 
(`name`, `email`, `password_hash`, `status`, `created_at`) 
VALUES 
('Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'approved', NOW());
SQL;

try {
    // Execute the SQL
    $pdo->exec($sql);
    
    echo "<h2>✅ Database setup completed successfully!</h2>";
    echo "<p>The following tables have been created:</p>";
    echo "<ul>";
    echo "<li>users - For storing user accounts</li>";
    echo "<li>spin_results - For tracking spin game results</li>";
    echo "<li>transactions - For tracking financial transactions</li>";
    echo "</ul>";
    
    echo "<h3>Admin Account Created:</h3>";
    echo "<p><strong>Email:</strong> admin@example.com</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "<p style='color: red;'>IMPORTANT: Change this password after first login!</p>";
    
} catch (PDOException $e) {
    echo "<h2>❌ Error setting up database:</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    
    if (strpos($e->getMessage(), 'already exists') !== false) {
        echo "<p>It seems some tables already exist. If you want to reset the database, you'll need to drop the existing tables first.</p>";
    }
}
?>