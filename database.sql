-- CivicLink Database Initialization
-- Create Database
CREATE DATABASE IF NOT EXISTS civiclink_db;
USE civiclink_db;

-- Complaints/Tickets Table
CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    category VARCHAR(100) NOT NULL,
    location_text VARCHAR(255),
    location_coords VARCHAR(100),
    description TEXT NOT NULL,
    evidence_path VARCHAR(255),
    status ENUM('Pending', 'In Progress', 'Resolved', 'Closed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Citizens table for portal access
CREATE TABLE IF NOT EXISTS citizens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Accounts (Passwords: admin and civic)
INSERT INTO admins (username, password, full_name) 
VALUES ('admin', 'admin', 'System Administrator');

INSERT INTO citizens (username, password, full_name) 
VALUES ('civic', 'civic', 'Barangay Citizen');

-- Sample Data
INSERT INTO complaints (ticket_id, full_name, contact_number, category, description, status)
VALUES 
('TKT-2026-001', 'System Demo', '09123456789', 'Social Services', 'Initial system database connection test.', 'Resolved');

-- Equipment Borrowing Requests Table
CREATE TABLE IF NOT EXISTS equipment_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id VARCHAR(20) NOT NULL UNIQUE,
    requester_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    equipment_type VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    borrow_date DATE NOT NULL,
    return_date DATE NOT NULL,
    purpose TEXT NOT NULL,
    status ENUM('Pending', 'Approved', 'Released', 'Returned', 'Rejected') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Document Requests Table
CREATE TABLE IF NOT EXISTS document_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id VARCHAR(20) NOT NULL UNIQUE,
    requester_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    document_type VARCHAR(100) NOT NULL,
    purpose TEXT NOT NULL,
    status ENUM('Pending', 'Processing', 'Ready for Pickup', 'Completed', 'Rejected') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample Data for Equipment and Documents
INSERT INTO equipment_requests (request_id, requester_name, contact_number, equipment_type, quantity, borrow_date, return_date, purpose, status)
VALUES ('EQP-2026-001', 'Juan Dela Cruz', '09123456789', 'Plastic Chairs', 20, '2026-03-01', '2026-03-02', 'Birthday Party', 'Pending');

VALUES ('DOC-2026-001', 'Maria Clara', '09987654321', 'Barangay Clearance', 'Employment Requirements', 'Processing');

-- Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id VARCHAR(20) NOT NULL UNIQUE,
    requester_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    official_name VARCHAR(100) DEFAULT 'Barangay Official',
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    purpose TEXT NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Rescheduled', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Note: In a real migration, we would use ALTER TABLE for existing databases.
-- For this setup script, we will ensure columns exist if not already present.
-- This part assumes we can just add these since tables were created IF NOT EXISTS above
-- But to be safe in this "rewrite" context, we'll assume a fresh run or compatible schema.
-- Since the user might run this on an existing DB, I'll provide the ALTERs commented out for reference or potential execution
-- ALTER TABLE equipment_requests ADD COLUMN borrow_time TIME NULL AFTER borrow_date;
-- ALTER TABLE equipment_requests ADD COLUMN return_time TIME NULL AFTER return_date;

-- Sample Data for Appointments
INSERT INTO appointments (appointment_id, requester_name, contact_number, official_name, appointment_date, appointment_time, purpose, status)
VALUES ('APT-2026-001', 'Jose Rizal', '09123456789', 'Barangay Captain', '2026-03-15', '14:00:00', 'Discuss Community Project', 'Pending');
