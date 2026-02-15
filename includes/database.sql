-- Database: electric_billing

CREATE DATABASE IF NOT EXISTS electric_billing;
USE electric_billing;

-- A. Customers Table
CREATE TABLE IF NOT EXISTS customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    meter_number VARCHAR(50) NOT NULL UNIQUE, -- Digital clock number
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL UNIQUE,
    district VARCHAR(100) NOT NULL,
    area VARCHAR(100) NOT NULL,
    house_number VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    password VARCHAR(255) NOT NULL, -- Plain text as requested
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    account_status ENUM('active', 'suspended') DEFAULT 'active'
);

-- B. Meter Readings Table
CREATE TABLE IF NOT EXISTS meter_readings (
    reading_id INT AUTO_INCREMENT PRIMARY KEY,
    meter_number VARCHAR(50) NOT NULL,
    reading_date DATE NOT NULL,
    first_reading DECIMAL(10, 2) NOT NULL, -- Previous reading
    last_reading DECIMAL(10, 2) NOT NULL, -- Current reading
    difference DECIMAL(10, 2) NOT NULL, -- Calculated: last_reading - first_reading
    rate_multiplier DECIMAL(10, 2) DEFAULT 1.00,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL, -- Calculated
    reader_id INT, -- Staff who took reading
    reading_type ENUM('manual', 'estimated') DEFAULT 'manual',
    FOREIGN KEY (meter_number) REFERENCES customers(meter_number)
);

-- C. Bills Table
CREATE TABLE IF NOT EXISTS bills (
    bill_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    month_year VARCHAR(50) NOT NULL, -- e.g., 'January 2024'
    reading_id INT,
    total_consumption DECIMAL(10, 2) NOT NULL,
    rate_applied DECIMAL(10, 2) NOT NULL,
    unit_price_applied DECIMAL(10, 2) NOT NULL,
    amount_due DECIMAL(10, 2) NOT NULL,
    due_date DATE NOT NULL,
    payment_status ENUM('pending', 'paid', 'overdue') DEFAULT 'pending',
    paid_date DATE,
    late_fee DECIMAL(10, 2) DEFAULT 0.00,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
    FOREIGN KEY (reading_id) REFERENCES meter_readings(reading_id)
);

-- D. Complaints Table
CREATE TABLE IF NOT EXISTS complaints (
    complaint_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    complaint_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    complaint_type ENUM('meter_fault', 'billing_error', 'other') NOT NULL,
    description TEXT NOT NULL,
    status ENUM('pending', 'in_progress', 'resolved') DEFAULT 'pending',
    admin_response TEXT,
    resolved_date DATETIME,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);

-- E. Admins/Managers Table
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Plain text
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'manager', 'reader') DEFAULT 'admin',
    phone VARCHAR(20),
    email VARCHAR(100)
);

-- F. Settings Table
CREATE TABLE IF NOT EXISTS settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    setting_name VARCHAR(100) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL,
    effective_date DATE
);

-- INSERT TEST DATA

-- 1 Admin
INSERT INTO admins (username, password, full_name, role, phone, email) VALUES 
('admin', 'admin123', 'Super Admin', 'admin', '0700000000', 'admin@system.com');

-- 5 Customers
INSERT INTO customers (meter_number, customer_name, customer_phone, district, area, house_number, email, password, account_status) VALUES
('METER001', 'John Doe', '0711111111', 'Central', 'Downtown', '123', 'john@email.com', '123456', 'active'),
('METER002', 'Jane Smith', '0722222222', 'North', 'Uptown', '45A', 'jane@email.com', '123456', 'active'),
('METER003', 'Alice Johnson', '0733333333', 'East', 'Suburbs', '789', 'alice@email.com', '123456', 'active'),
('METER004', 'Bob Brown', '0744444444', 'West', 'Industrial', '101', 'bob@email.com', '123456', 'suspended'),
('METER005', 'Charlie Davis', '0755555555', 'South', 'Countryside', '202', 'charlie@email.com', '123456', 'active');

-- Initial Settings
INSERT INTO settings (setting_name, setting_value, effective_date) VALUES 
('unit_price', '0.50', CURDATE()),
('late_fee_percentage', '5.0', CURDATE());
