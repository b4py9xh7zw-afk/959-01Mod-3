-- SQLite Database initialization script

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
CREATE INDEX IF NOT EXISTS idx_users_username ON users(username);
CREATE INDEX IF NOT EXISTS idx_users_role ON users(role);

CREATE TABLE IF NOT EXISTS licenses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    license_key VARCHAR(100) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    status VARCHAR(20) DEFAULT 'active',
    license_type VARCHAR(20) DEFAULT 'annual',
    start_date DATE NULL,
    end_date DATE NULL,
    customer_name VARCHAR(255) NULL,
    customer_email VARCHAR(255) NULL,
    customer_company VARCHAR(255) NULL,
    expires_at DATETIME NULL,
    channel_partner_id INT NULL,
    original_amount DECIMAL(10,2) DEFAULT 0.00,
    discount_rate DECIMAL(5,2) DEFAULT 0.00,
    final_amount DECIMAL(10,2) DEFAULT 0.00,
    renewal_amount DECIMAL(10,2) DEFAULT 0.00,
    refund_amount DECIMAL(10,2) DEFAULT 0.00,
    is_renewal TINYINT(1) DEFAULT 0,
    customer_owner_id INT NULL,
    parent_license_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_licenses_license_key ON licenses(license_key);
CREATE INDEX IF NOT EXISTS idx_licenses_user_id ON licenses(user_id);
CREATE INDEX IF NOT EXISTS idx_licenses_status ON licenses(status);
CREATE INDEX IF NOT EXISTS idx_licenses_channel_partner_id ON licenses(channel_partner_id);
CREATE INDEX IF NOT EXISTS idx_licenses_customer_owner_id ON licenses(customer_owner_id);

CREATE TABLE IF NOT EXISTS channel_partners (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INT NOT NULL UNIQUE,
    company_name VARCHAR(255) NOT NULL,
    contact_name VARCHAR(100) NULL,
    contact_phone VARCHAR(50) NULL,
    commission_rate DECIMAL(5,2) DEFAULT 10.00,
    bank_account VARCHAR(100) NULL,
    bank_name VARCHAR(255) NULL,
    tax_id VARCHAR(50) NULL,
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_channel_partners_user_id ON channel_partners(user_id);
CREATE INDEX IF NOT EXISTS idx_channel_partners_status ON channel_partners(status);

CREATE TABLE IF NOT EXISTS settlements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    settlement_no VARCHAR(50) NOT NULL UNIQUE,
    channel_partner_id INT NOT NULL,
    period_year INT NOT NULL,
    period_month INT NOT NULL,
    total_commission DECIMAL(10,2) DEFAULT 0.00,
    total_adjustment DECIMAL(10,2) DEFAULT 0.00,
    final_amount DECIMAL(10,2) DEFAULT 0.00,
    status VARCHAR(20) DEFAULT 'pending',
    confirmed_at DATETIME NULL,
    paid_at DATETIME NULL,
    confirmed_by INT NULL,
    remark TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_settlements_settlement_no ON settlements(settlement_no);
CREATE INDEX IF NOT EXISTS idx_settlements_channel_partner_id ON settlements(channel_partner_id);
CREATE INDEX IF NOT EXISTS idx_settlements_period ON settlements(period_year, period_month);
CREATE INDEX IF NOT EXISTS idx_settlements_status ON settlements(status);

CREATE TABLE IF NOT EXISTS commissions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    license_id INT NOT NULL,
    channel_partner_id INT NOT NULL,
    order_type VARCHAR(20) NOT NULL,
    original_amount DECIMAL(10,2) DEFAULT 0.00,
    commission_rate DECIMAL(5,2) DEFAULT 0.00,
    commission_amount DECIMAL(10,2) DEFAULT 0.00,
    settlement_id INT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    period_year INT NOT NULL,
    period_month INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_commissions_license_id ON commissions(license_id);
CREATE INDEX IF NOT EXISTS idx_commissions_channel_partner_id ON commissions(channel_partner_id);
CREATE INDEX IF NOT EXISTS idx_commissions_settlement_id ON commissions(settlement_id);
CREATE INDEX IF NOT EXISTS idx_commissions_status ON commissions(status);
CREATE INDEX IF NOT EXISTS idx_commissions_period ON commissions(period_year, period_month);

CREATE TABLE IF NOT EXISTS settlement_adjustments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    settlement_id INT NOT NULL,
    commission_id INT NULL,
    adjusted_by INT NOT NULL,
    adjustment_type VARCHAR(20) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    reason TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_settlement_adjustments_settlement_id ON settlement_adjustments(settlement_id);
CREATE INDEX IF NOT EXISTS idx_settlement_adjustments_commission_id ON settlement_adjustments(commission_id);
CREATE INDEX IF NOT EXISTS idx_settlement_adjustments_adjusted_by ON settlement_adjustments(adjusted_by);
