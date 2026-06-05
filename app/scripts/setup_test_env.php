<?php
/**
 * Setup SQLite test environment
 * This script creates a SQLite database with all tables and test data
 */

putenv('DB_TYPE=sqlite');

require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    echo "Creating SQLite database...\n";
    
    $createUsersTable = "CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username VARCHAR(100) NOT NULL UNIQUE,
        email VARCHAR(255) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role VARCHAR(20) DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $conn->exec($createUsersTable);
    echo "✓ users table created\n";
    
    $conn->exec("CREATE INDEX IF NOT EXISTS idx_users_email ON users(email)");
    $conn->exec("CREATE INDEX IF NOT EXISTS idx_users_username ON users(username)");
    $conn->exec("CREATE INDEX IF NOT EXISTS idx_users_role ON users(role)");
    
    $sqlFile = __DIR__ . '/init_sqlite.sql';
    $sql = file_get_contents($sqlFile);
    
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            if (stripos($statement, 'CREATE TABLE IF NOT EXISTS users') !== false) {
                continue;
            }
            if (stripos($statement, 'CREATE INDEX IF NOT EXISTS idx_users') !== false) {
                continue;
            }
            try {
                $conn->exec($statement);
            } catch (PDOException $e) {
                if (strpos($e->getMessage(), 'already exists') === false && strpos($e->getMessage(), 'no such table') === false) {
                    echo "Warning: " . $e->getMessage() . "\n";
                }
            }
        }
    }
    
    echo "Database tables created successfully!\n";
    
    echo "\nVerifying tables...\n";
    $tables = ['users', 'licenses', 'channel_partners', 'commissions', 'settlements', 'settlement_adjustments'];
    foreach ($tables as $table) {
        $stmt = $conn->query("SELECT name FROM sqlite_master WHERE type='table' AND name='{$table}'");
        $exists = $stmt->fetch();
        echo $exists ? "✓ {$table} exists\n" : "✗ {$table} missing\n";
    }
    
    echo "\nTest environment setup complete!\n";
    echo "SQLite database: " . __DIR__ . "/../../database.sqlite\n";
    
} catch (Exception $e) {
    echo "Setup failed: " . $e->getMessage() . "\n";
    exit(1);
}
