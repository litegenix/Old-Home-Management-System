-- =============================================
-- OLD HOME MANAGEMENT SYSTEM - DATABASE SCHEMA
-- =============================================

CREATE DATABASE IF NOT EXISTS old_home_management;
USE old_home_management;

-- =============================================
-- USER MANAGEMENT TABLES
-- =============================================

-- Users table (for authentication)
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    user_role ENUM('admin', 'staff', 'donor', 'family_member') NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_role (user_role)
);

-- Admin details
CREATE TABLE admins (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Staff details
CREATE TABLE staff (
    staff_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    position ENUM('caregiver', 'medical_staff', 'manager', 'other') NOT NULL,
    hire_date DATE NOT NULL,
    salary DECIMAL(10, 2),
    shift_timing VARCHAR(50),
    emergency_contact VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_position (position)
);

-- Donor details
CREATE TABLE donors (
    donor_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    donor_type ENUM('individual', 'organization') NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Family members
CREATE TABLE family_members (
    family_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    emergency_contact VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- =============================================
-- ELDERLY MEMBER MANAGEMENT
-- =============================================

CREATE TABLE elderly_members (
    elderly_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    blood_group VARCHAR(5),
    address TEXT,
    phone VARCHAR(20),
    emergency_contact_name VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    admission_date DATE NOT NULL,
    room_number VARCHAR(20),
    photo VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    special_needs TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_room (room_number),
    INDEX idx_admission (admission_date)
);

-- Link elderly members to family members
CREATE TABLE elderly_family_relation (
    relation_id INT PRIMARY KEY AUTO_INCREMENT,
    elderly_id INT NOT NULL,
    family_id INT NOT NULL,
    relationship VARCHAR(50) NOT NULL,
    is_primary_contact BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (elderly_id) REFERENCES elderly_members(elderly_id) ON DELETE CASCADE,
    FOREIGN KEY (family_id) REFERENCES family_members(family_id) ON DELETE CASCADE,
    INDEX idx_elderly (elderly_id),
    INDEX idx_family (family_id)
);

-- =============================================
-- MEDICAL RECORDS MANAGEMENT
-- =============================================

CREATE TABLE medical_records (
    record_id INT PRIMARY KEY AUTO_INCREMENT,
    elderly_id INT NOT NULL,
    staff_id INT,
    record_date DATE NOT NULL,
    record_type ENUM('checkup', 'medication', 'emergency', 'routine') NOT NULL,
    diagnosis TEXT,
    treatment TEXT,
    notes TEXT,
    doctor_name VARCHAR(100),
    next_checkup_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (elderly_id) REFERENCES elderly_members(elderly_id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE SET NULL,
    INDEX idx_elderly (elderly_id),
    INDEX idx_date (record_date)
);

-- Medication tracking
CREATE TABLE medications (
    medication_id INT PRIMARY KEY AUTO_INCREMENT,
    elderly_id INT NOT NULL,
    medicine_name VARCHAR(100) NOT NULL,
    dosage VARCHAR(50) NOT NULL,
    frequency VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    prescribed_by VARCHAR(100),
    instructions TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (elderly_id) REFERENCES elderly_members(elderly_id) ON DELETE CASCADE,
    INDEX idx_elderly (elderly_id),
    INDEX idx_active (is_active)
);

-- Health vitals tracking
CREATE TABLE health_vitals (
    vital_id INT PRIMARY KEY AUTO_INCREMENT,
    elderly_id INT NOT NULL,
    staff_id INT,
    check_date DATE NOT NULL,
    check_time TIME NOT NULL,
    blood_pressure VARCHAR(20),
    heart_rate INT,
    temperature DECIMAL(4, 2),
    blood_sugar INT,
    oxygen_level INT,
    weight DECIMAL(5, 2),
    notes TEXT,
    FOREIGN KEY (elderly_id) REFERENCES elderly_members(elderly_id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE SET NULL,
    INDEX idx_elderly (elderly_id),
    INDEX idx_date (check_date)
);

-- =============================================
-- ACTIVITY SCHEDULING
-- =============================================

CREATE TABLE activity_schedules (
    schedule_id INT PRIMARY KEY AUTO_INCREMENT,
    elderly_id INT NOT NULL,
    activity_type ENUM('meal', 'medication', 'exercise', 'social', 'medical', 'other') NOT NULL,
    activity_name VARCHAR(100) NOT NULL,
    activity_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME,
    description TEXT,
    assigned_staff_id INT,
    location VARCHAR(100),
    is_completed BOOLEAN DEFAULT FALSE,
    completion_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (elderly_id) REFERENCES elderly_members(elderly_id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_staff_id) REFERENCES staff(staff_id) ON DELETE SET NULL,
    INDEX idx_elderly (elderly_id),
    INDEX idx_date (activity_date),
    INDEX idx_type (activity_type)
);

-- Meal schedules
CREATE TABLE meal_schedules (
    meal_id INT PRIMARY KEY AUTO_INCREMENT,
    elderly_id INT NOT NULL,
    meal_type ENUM('breakfast', 'lunch', 'dinner', 'snack') NOT NULL,
    meal_date DATE NOT NULL,
    meal_time TIME NOT NULL,
    menu_items TEXT,
    dietary_restrictions TEXT,
    is_served BOOLEAN DEFAULT FALSE,
    served_by_staff_id INT,
    FOREIGN KEY (elderly_id) REFERENCES elderly_members(elderly_id) ON DELETE CASCADE,
    FOREIGN KEY (served_by_staff_id) REFERENCES staff(staff_id) ON DELETE SET NULL,
    INDEX idx_elderly (elderly_id),
    INDEX idx_date (meal_date)
);

-- =============================================
-- STAFF MANAGEMENT
-- =============================================

CREATE TABLE staff_duties (
    duty_id INT PRIMARY KEY AUTO_INCREMENT,
    staff_id INT NOT NULL,
    duty_date DATE NOT NULL,
    shift_start TIME NOT NULL,
    shift_end TIME NOT NULL,
    duty_description TEXT,
    assigned_elderly_ids TEXT,
    is_completed BOOLEAN DEFAULT FALSE,
    notes TEXT,
    created_by_admin_id INT,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by_admin_id) REFERENCES admins(admin_id) ON DELETE SET NULL,
    INDEX idx_staff (staff_id),
    INDEX idx_date (duty_date)
);

CREATE TABLE staff_attendance (
    attendance_id INT PRIMARY KEY AUTO_INCREMENT,
    staff_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    check_in_time TIME,
    check_out_time TIME,
    status ENUM('present', 'absent', 'half_day', 'leave') NOT NULL,
    notes TEXT,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE CASCADE,
    INDEX idx_staff (staff_id),
    INDEX idx_date (attendance_date),
    UNIQUE KEY unique_staff_date (staff_id, attendance_date)
);

-- =============================================
-- DONATION MANAGEMENT
-- =============================================

CREATE TABLE donations (
    donation_id INT PRIMARY KEY AUTO_INCREMENT,
    donor_id INT NOT NULL,
    donation_amount DECIMAL(10, 2) NOT NULL,
    donation_date DATE NOT NULL,
    donation_type ENUM('monetary', 'material', 'service') NOT NULL,
    payment_method ENUM('cash', 'card', 'online', 'cheque', 'other') DEFAULT 'cash',
    transaction_id VARCHAR(100),
    purpose TEXT,
    material_description TEXT,
    receipt_number VARCHAR(50) UNIQUE,
    is_acknowledged BOOLEAN DEFAULT FALSE,
    acknowledgment_sent_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(donor_id) ON DELETE CASCADE,
    INDEX idx_donor (donor_id),
    INDEX idx_date (donation_date)
);

-- =============================================
-- NOTIFICATIONS & ALERTS
-- =============================================

CREATE TABLE notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    notification_type ENUM('health_alert', 'appointment', 'activity', 'general') NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_read (is_read),
    INDEX idx_created (created_at)
);

-- Emergency alerts
CREATE TABLE emergency_alerts (
    alert_id INT PRIMARY KEY AUTO_INCREMENT,
    elderly_id INT NOT NULL,
    reported_by_staff_id INT,
    alert_type ENUM('medical', 'behavioral', 'safety', 'other') NOT NULL,
    severity ENUM('low', 'medium', 'high', 'critical') NOT NULL,
    description TEXT NOT NULL,
    action_taken TEXT,
    is_resolved BOOLEAN DEFAULT FALSE,
    reported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    FOREIGN KEY (elderly_id) REFERENCES elderly_members(elderly_id) ON DELETE CASCADE,
    FOREIGN KEY (reported_by_staff_id) REFERENCES staff(staff_id) ON DELETE SET NULL,
    INDEX idx_elderly (elderly_id),
    INDEX idx_resolved (is_resolved)
);

-- =============================================
-- APPOINTMENT MANAGEMENT
-- =============================================

CREATE TABLE appointments (
    appointment_id INT PRIMARY KEY AUTO_INCREMENT,
    elderly_id INT NOT NULL,
    family_id INT,
    appointment_type ENUM('visit', 'virtual', 'medical') NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    duration_minutes INT DEFAULT 30,
    purpose TEXT,
    status ENUM('scheduled', 'completed', 'cancelled', 'rescheduled') DEFAULT 'scheduled',
    approved_by_admin_id INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (elderly_id) REFERENCES elderly_members(elderly_id) ON DELETE CASCADE,
    FOREIGN KEY (family_id) REFERENCES family_members(family_id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by_admin_id) REFERENCES admins(admin_id) ON DELETE SET NULL,
    INDEX idx_elderly (elderly_id),
    INDEX idx_date (appointment_date),
    INDEX idx_status (status)
);

-- =============================================
-- SYSTEM LOGS
-- =============================================

CREATE TABLE system_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action_type VARCHAR(50) NOT NULL,
    action_description TEXT,
    ip_address VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_created (created_at)
);

-- =============================================
-- SAMPLE DATA INSERTION
-- =============================================

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, user_role) 
VALUES ('admin', 'admin@oldhome.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO admins (user_id, full_name, phone) 
VALUES (1, 'System Administrator', '+1234567890');

-- =============================================
-- VIEWS FOR REPORTING
-- =============================================

-- View for elderly health summary
CREATE VIEW elderly_health_summary AS
SELECT 
    e.elderly_id,
    e.full_name,
    e.room_number,
    COUNT(DISTINCT mr.record_id) as total_medical_records,
    COUNT(DISTINCT m.medication_id) as active_medications,
    MAX(hv.check_date) as last_vital_check_date
FROM elderly_members e
LEFT JOIN medical_records mr ON e.elderly_id = mr.elderly_id
LEFT JOIN medications m ON e.elderly_id = m.elderly_id AND m.is_active = TRUE
LEFT JOIN health_vitals hv ON e.elderly_id = hv.elderly_id
WHERE e.is_active = TRUE
GROUP BY e.elderly_id;

-- View for staff performance
CREATE VIEW staff_performance AS
SELECT 
    s.staff_id,
    s.full_name,
    s.position,
    COUNT(DISTINCT sd.duty_id) as total_duties,
    SUM(CASE WHEN sd.is_completed = TRUE THEN 1 ELSE 0 END) as completed_duties,
    COUNT(DISTINCT sa.attendance_id) as days_worked
FROM staff s
LEFT JOIN staff_duties sd ON s.staff_id = sd.staff_id
LEFT JOIN staff_attendance sa ON s.staff_id = sa.staff_id AND sa.status = 'present'
GROUP BY s.staff_id;

-- View for donation summary
CREATE VIEW donation_summary AS
SELECT 
    d.donor_id,
    do.full_name,
    COUNT(d.donation_id) as total_donations,
    SUM(d.donation_amount) as total_amount,
    MAX(d.donation_date) as last_donation_date
FROM donations d
JOIN donors do ON d.donor_id = do.donor_id
GROUP BY d.donor_id;
