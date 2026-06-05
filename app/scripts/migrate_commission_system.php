<?php
/**
 * Database migration for commission system
 * This script adds commission-related tables and fields to an existing database
 */

require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    echo "Starting migration...\n";
    
    $conn->beginTransaction();
    
    $migrations = [
        "ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin', 'channel_partner', 'finance') DEFAULT 'user'",
        "ALTER TABLE users ADD INDEX IF NOT EXISTS idx_role (role)",
        
        "ALTER TABLE licenses MODIFY COLUMN status ENUM('active', 'inactive', 'expired', 'refunded') DEFAULT 'active'",
        "ALTER TABLE licenses ADD COLUMN IF NOT EXISTS channel_partner_id INT NULL",
        "ALTER TABLE licenses ADD COLUMN IF NOT EXISTS original_amount DECIMAL(10,2) DEFAULT 0.00",
        "ALTER TABLE licenses ADD COLUMN IF NOT EXISTS discount_rate DECIMAL(5,2) DEFAULT 0.00",
        "ALTER TABLE licenses ADD COLUMN IF NOT EXISTS final_amount DECIMAL(10,2) DEFAULT 0.00",
        "ALTER TABLE licenses ADD COLUMN IF NOT EXISTS renewal_amount DECIMAL(10,2) DEFAULT 0.00",
        "ALTER TABLE licenses ADD COLUMN IF NOT EXISTS refund_amount DECIMAL(10,2) DEFAULT 0.00",
        "ALTER TABLE licenses ADD COLUMN IF NOT EXISTS is_renewal TINYINT(1) DEFAULT 0",
        "ALTER TABLE licenses ADD COLUMN IF NOT EXISTS customer_owner_id INT NULL",
        "ALTER TABLE licenses ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
        "ALTER TABLE licenses ADD INDEX IF NOT EXISTS idx_channel_partner_id (channel_partner_id)",
        "ALTER TABLE licenses ADD INDEX IF NOT EXISTS idx_customer_owner_id (customer_owner_id)",
        "ALTER TABLE licenses ADD FOREIGN KEY IF NOT EXISTS fk_licenses_channel_partner (channel_partner_id) REFERENCES users(id) ON DELETE SET NULL",
        "ALTER TABLE licenses ADD FOREIGN KEY IF NOT EXISTS fk_licenses_customer_owner (customer_owner_id) REFERENCES users(id) ON DELETE SET NULL",
        
        "CREATE TABLE IF NOT EXISTS channel_partners (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL UNIQUE,
            company_name VARCHAR(255) NOT NULL,
            contact_name VARCHAR(100) NULL,
            contact_phone VARCHAR(50) NULL,
            commission_rate DECIMAL(5,2) DEFAULT 10.00,
            bank_account VARCHAR(100) NULL,
            bank_name VARCHAR(255) NULL,
            tax_id VARCHAR(50) NULL,
            status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        "CREATE TABLE IF NOT EXISTS settlements (
            id INT AUTO_INCREMENT PRIMARY KEY,
            settlement_no VARCHAR(50) NOT NULL UNIQUE,
            channel_partner_id INT NOT NULL,
            period_year INT NOT NULL,
            period_month INT NOT NULL,
            total_commission DECIMAL(10,2) DEFAULT 0.00,
            total_adjustment DECIMAL(10,2) DEFAULT 0.00,
            final_amount DECIMAL(10,2) DEFAULT 0.00,
            status ENUM('pending', 'confirmed', 'paid', 'disputed') DEFAULT 'pending',
            confirmed_at DATETIME NULL,
            paid_at DATETIME NULL,
            confirmed_by INT NULL,
            remark TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (channel_partner_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (confirmed_by) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_settlement_no (settlement_no),
            INDEX idx_channel_partner_id (channel_partner_id),
            INDEX idx_period (period_year, period_month),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        "CREATE TABLE IF NOT EXISTS commissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            license_id INT NOT NULL,
            channel_partner_id INT NOT NULL,
            order_type ENUM('new', 'renewal', 'refund') NOT NULL,
            original_amount DECIMAL(10,2) DEFAULT 0.00,
            commission_rate DECIMAL(5,2) DEFAULT 0.00,
            commission_amount DECIMAL(10,2) DEFAULT 0.00,
            settlement_id INT NULL,
            status ENUM('pending', 'settled', 'adjusted', 'cancelled') DEFAULT 'pending',
            period_year INT NOT NULL,
            period_month INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (license_id) REFERENCES licenses(id) ON DELETE CASCADE,
            FOREIGN KEY (channel_partner_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (settlement_id) REFERENCES settlements(id) ON DELETE SET NULL,
            INDEX idx_license_id (license_id),
            INDEX idx_channel_partner_id (channel_partner_id),
            INDEX idx_settlement_id (settlement_id),
            INDEX idx_status (status),
            INDEX idx_period (period_year, period_month)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        "CREATE TABLE IF NOT EXISTS settlement_adjustments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            settlement_id INT NOT NULL,
            commission_id INT NULL,
            adjusted_by INT NOT NULL,
            adjustment_type ENUM('increase', 'decrease') NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            reason TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (settlement_id) REFERENCES settlements(id) ON DELETE CASCADE,
            FOREIGN KEY (commission_id) REFERENCES commissions(id) ON DELETE SET NULL,
            FOREIGN KEY (adjusted_by) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_settlement_id (settlement_id),
            INDEX idx_commission_id (commission_id),
            INDEX idx_adjusted_by (adjusted_by)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    ];
    
    foreach ($migrations as $index => $sql) {
        try {
            $conn->exec($sql);
            echo "Migration " . ($index + 1) . " completed successfully\n";
        } catch (Exception $e) {
            echo "Migration " . ($index + 1) . " warning: " . $e->getMessage() . "\n";
        }
    }
    
    $conn->commit();
    echo "\nMigration completed successfully!\n";
    
} catch (Exception $e) {
    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }
    echo "Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
