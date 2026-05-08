-- =========================================
-- WOMEN SAFETY APP - COMPLETE DATABASE SCHEMA
-- =========================================

-- Create Database
CREATE DATABASE IF NOT EXISTS women_safety_db;
USE women_safety_db;

-- =========================================
-- USERS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone_number VARCHAR(15) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    
    user_role ENUM('user', 'guardian', 'police', 'admin', 'ngo') DEFAULT 'user',
    
    profile_picture VARCHAR(255) DEFAULT NULL,
    
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    pincode VARCHAR(10),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    
    date_of_birth DATE,
    gender ENUM('female', 'male', 'other') DEFAULT 'female',
    
    is_verified TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    is_blocked TINYINT(1) DEFAULT 0,
    
    email_verified_at TIMESTAMP NULL DEFAULT NULL,
    phone_verified_at TIMESTAMP NULL DEFAULT NULL,
    
    last_login TIMESTAMP NULL DEFAULT NULL,
    last_ip VARCHAR(45),
    
    remember_token VARCHAR(100),
    reset_token VARCHAR(100),
    reset_token_expires TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_phone (phone_number),
    INDEX idx_role (user_role),
    INDEX idx_status (is_active, is_verified),
    INDEX idx_city (city),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- EMERGENCY CONTACTS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS emergency_contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    contact_name VARCHAR(100) NOT NULL,
    contact_phone VARCHAR(15) NOT NULL,
    contact_email VARCHAR(100),
    contact_photo VARCHAR(255),
    
    relationship VARCHAR(50),
    is_primary TINYINT(1) DEFAULT 0,
    
    can_track_location TINYINT(1) DEFAULT 1,
    receive_sos_alerts TINYINT(1) DEFAULT 1,
    receive_sms TINYINT(1) DEFAULT 1,
    receive_email TINYINT(1) DEFAULT 0,
    receive_push TINYINT(1) DEFAULT 1,
    
    notification_language VARCHAR(10) DEFAULT 'en',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_id (user_id),
    INDEX idx_primary (user_id, is_primary),
    INDEX idx_phone (contact_phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- SOS ALERTS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS sos_alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    alert_type ENUM('PANIC', 'ACCIDENT', 'HARASSMENT', 'MEDICAL', 'FIRE', 'OTHER') DEFAULT 'PANIC',
    
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    location_address TEXT,
    accuracy INT,
    
    alert_status ENUM('ACTIVE', 'RESOLVED', 'CANCELLED', 'EXPIRED') DEFAULT 'ACTIVE',
    
    is_escalated TINYINT(1) DEFAULT 0,
    escalation_level INT DEFAULT 1,
    
    response_time INT COMMENT 'Response time in seconds',
    resolution_time INT COMMENT 'Resolution time in minutes',
    
    notified_contacts TEXT,
    notified_police TINYINT(1) DEFAULT 0,
    police_response_time INT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL DEFAULT NULL,
    cancelled_at TIMESTAMP NULL DEFAULT NULL,
    
    notes TEXT,
    audio_recording VARCHAR(255),
    video_recording VARCHAR(255),
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_id (user_id),
    INDEX idx_status (alert_status),
    INDEX idx_type (alert_type),
    INDEX idx_created (created_at),
    INDEX idx_location (latitude, longitude)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- ALERT RESPONSES TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS alert_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alert_id INT NOT NULL,
    responder_id INT NOT NULL,
    
    responder_type ENUM('CONTACT', 'POLICE', 'ADMIN', 'GUARDIAN') DEFAULT 'CONTACT',
    
    response_action VARCHAR(50),
    message TEXT,
    
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    arrived_at TIMESTAMP NULL,
    resolved_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (alert_id) REFERENCES sos_alerts(id) ON DELETE CASCADE,
    FOREIGN KEY (responder_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_alert_id (alert_id),
    INDEX idx_responder (responder_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- INCIDENT REPORTS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS incident_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    incident_type ENUM('HARASSMENT', 'ASSAULT', 'THEFT', 'STALKING', 'CYBER_CRIME', 'DOMESTIC_VIOLENCE', 'RAPE', 'ATTEMPT_TO_RAPE', 'EVE_TEASING', 'OTHER') NOT NULL,
    
    description TEXT NOT NULL,
    
    incident_date DATE,
    incident_time TIME,
    
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    location_address TEXT,
    
    severity INT DEFAULT 1 COMMENT '1-5 scale',
    
    is_anonymous TINYINT(1) DEFAULT 0,
    is_public TINYINT(1) DEFAULT 0,
    
    evidence_urls TEXT,
    witness_names TEXT,
    witness_contacts TEXT,
    
    status ENUM('REPORTED', 'INVESTIGATING', 'RESOLVED', 'REJECTED', 'CLOSED') DEFAULT 'REPORTED',
    
    police_notified TINYINT(1) DEFAULT 0,
    police_station_id INT,
    fir_number VARCHAR(50),
    investigating_officer VARCHAR(100),
    
    ngo_assigned_id INT,
    counseling_provided TINYINT(1) DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_id (user_id),
    INDEX idx_type (incident_type),
    INDEX idx_status (status),
    INDEX idx_date (incident_date),
    INDEX idx_severity (severity),
    INDEX idx_location (latitude, longitude)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- SAFE ZONES TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS safe_zones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    
    zone_type ENUM('POLICE_STATION', 'HOSPITAL', 'SHELTER', 'WOMEN_HELPLINE_CENTER', 'RAILWAY_STATION', 'BUS_STOP', 'METRO_STATION', 'WOMEN_HOSTEL', 'LEGAL_AID_CENTER', 'NGO_OFFICE') NOT NULL,
    
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    address TEXT,
    landmark VARCHAR(200),
    
    phone_number VARCHAR(15),
    alternate_phone VARCHAR(15),
    email VARCHAR(100),
    website VARCHAR(200),
    
    operating_hours TEXT,
    emergency_services_available TINYINT(1) DEFAULT 1,
    women_safety_rating DECIMAL(3,1) DEFAULT 0.0,
    
    has_cctv TINYINT(1) DEFAULT 0,
    has_women_helpdesk TINYINT(1) DEFAULT 0,
    has_counseling TINYINT(1) DEFAULT 0,
    has_medical_facility TINYINT(1) DEFAULT 0,
    
    verified TINYINT(1) DEFAULT 0,
    verified_by INT,
    verification_date DATE,
    
    upvotes INT DEFAULT 0,
    downvotes INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_type (zone_type),
    INDEX idx_rating (women_safety_rating),
    INDEX idx_verified (verified),
    INDEX idx_location (latitude, longitude)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- UNSAFE ZONES TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS unsafe_zones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    
    incident_type VARCHAR(50),
    severity INT DEFAULT 3,
    
    reported_by INT,
    is_anonymous TINYINT(1) DEFAULT 0,
    
    status ENUM('PENDING', 'VERIFIED', 'REJECTED', 'RESOLVED') DEFAULT 'PENDING',
    verified_by INT,
    verification_notes TEXT,
    
    report_count INT DEFAULT 1,
    last_reported_at TIMESTAMP NULL,
    
    upvotes INT DEFAULT 0,
    downvotes INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_status (status),
    INDEX idx_severity (severity),
    INDEX idx_location (latitude, longitude)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- LOCATION SESSIONS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS location_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    session_token VARCHAR(255) UNIQUE,
    
    is_active TINYINT(1) DEFAULT 1,
    is_shared TINYINT(1) DEFAULT 0,
    
    shared_with TEXT,
    
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ended_at TIMESTAMP NULL DEFAULT NULL,
    
    last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_id (user_id),
    INDEX idx_token (session_token),
    INDEX idx_active (is_active),
    INDEX idx_last_update (last_update)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- LOCATION HISTORY TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS location_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    accuracy INT,
    altitude DECIMAL(10,2),
    speed DECIMAL(5,2),
    heading DECIMAL(5,2),
    
    battery_level INT,
    network_type VARCHAR(20),
    
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (session_id) REFERENCES location_sessions(id) ON DELETE CASCADE,
    
    INDEX idx_session_id (session_id),
    INDEX idx_recorded (recorded_at),
    INDEX idx_location (latitude, longitude)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- NOTIFICATIONS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    title VARCHAR(200) NOT NULL,
    message TEXT,
    
    notification_type ENUM('SOS', 'ALERT', 'INFO', 'REMINDER', 'UPDATE', 'PROMOTION') DEFAULT 'INFO',
    
    is_read TINYINT(1) DEFAULT 0,
    is_archived TINYINT(1) DEFAULT 0,
    
    data TEXT COMMENT 'JSON data',
    
    action_url VARCHAR(500),
    image_url VARCHAR(500),
    
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_id (user_id),
    INDEX idx_read (is_read),
    INDEX idx_type (notification_type),
    INDEX idx_sent (sent_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- SAFETY TIPS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS safety_tips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    
    category ENUM('SELF_DEFENSE', 'TRAVEL', 'HOME', 'WORKPLACE', 'CYBER', 'LEGAL', 'HEALTH', 'FINANCIAL', 'EMERGENCY') NOT NULL,
    
    sub_category VARCHAR(100),
    
    video_url VARCHAR(500),
    image_url VARCHAR(500),
    pdf_url VARCHAR(500),
    
    views INT DEFAULT 0,
    likes INT DEFAULT 0,
    shares INT DEFAULT 0,
    
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    
    author VARCHAR(100),
    source VARCHAR(200),
    
    language VARCHAR(10) DEFAULT 'en',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_category (category),
    INDEX idx_featured (is_featured),
    INDEX idx_views (views),
    INDEX idx_language (language)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- USER FEEDBACK TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS user_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    rating TINYINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    
    category ENUM('APP', 'SOS', 'FEATURE', 'CONTENT', 'SUPPORT', 'OTHER') DEFAULT 'APP',
    
    app_version VARCHAR(20),
    device_info TEXT,
    
    is_resolved TINYINT(1) DEFAULT 0,
    resolution_notes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_id (user_id),
    INDEX idx_rating (rating),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- SYSTEM LOGS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    log_type VARCHAR(50),
    message TEXT,
    
    user_id INT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    
    request_method VARCHAR(10),
    request_url VARCHAR(500),
    response_time INT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_log_type (log_type),
    INDEX idx_user_id (user_id),
    INDEX idx_ip (ip_address),
    INDEX idx_created (created_at),
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- CHECK-IN SCHEDULES TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS checkin_schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    schedule_type ENUM('ONE_TIME', 'DAILY', 'WEEKLY', 'CUSTOM') DEFAULT 'ONE_TIME',
    
    start_time TIME,
    end_time TIME,
    
    days_of_week VARCHAR(50) COMMENT 'Comma separated: 1,2,3,4,5,6,7',
    
    checkin_interval INT COMMENT 'Minutes between check-ins',
    
    missed_checkin_action ENUM('NOTIFY', 'SOS', 'CALL_CONTACTS', 'ALL') DEFAULT 'NOTIFY',
    missed_checkin_threshold INT DEFAULT 15 COMMENT 'Minutes before triggering action',
    
    is_active TINYINT(1) DEFAULT 1,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_id (user_id),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- CHECK-IN HISTORY TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS checkin_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    schedule_id INT NOT NULL,
    user_id INT NOT NULL,
    
    scheduled_time TIMESTAMP NOT NULL,
    checkin_time TIMESTAMP NULL,
    missed TINYINT(1) DEFAULT 0,
    
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    
    status ENUM('PENDING', 'CHECKED_IN', 'MISSED', 'ESCALATED') DEFAULT 'PENDING',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (schedule_id) REFERENCES checkin_schedules(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_schedule_id (schedule_id),
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_scheduled_time (scheduled_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- PUSH NOTIFICATION TOKENS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS push_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    token VARCHAR(500) NOT NULL,
    device_type ENUM('ANDROID', 'IOS', 'WEB') NOT NULL,
    device_name VARCHAR(100),
    
    is_active TINYINT(1) DEFAULT 1,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_id (user_id),
    INDEX idx_token (token(191)),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- FEATURE FLAGS TABLE (For A/B Testing)
-- =========================================

CREATE TABLE IF NOT EXISTS feature_flags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    feature_name VARCHAR(100) UNIQUE NOT NULL,
    is_enabled TINYINT(1) DEFAULT 0,
    rollout_percentage INT DEFAULT 100,
    description TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_feature (feature_name),
    INDEX idx_enabled (is_enabled)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- INSERT DEFAULT FEATURE FLAGS
-- =========================================

INSERT INTO feature_flags (feature_name, is_enabled, rollout_percentage, description) VALUES
('sos_voice_activation', 1, 100, 'Enable voice command for SOS'),
('live_location_sharing', 1, 100, 'Real-time location sharing feature'),
('checkin_system', 1, 100, 'Periodic check-in feature for user safety'),
('ai_patrol_recommendation', 0, 50, 'AI-based safe route recommendations'),
('community_alerts', 1, 100, 'Community-based safety alerts');

-- =========================================
-- CREATE VIEWS FOR COMMON QUERIES
-- =========================================

-- Active SOS Alerts View
CREATE OR REPLACE VIEW active_sos_alerts_view AS
SELECT 
    sa.id,
    sa.user_id,
    u.full_name,
    u.phone_number,
    sa.alert_type,
    sa.latitude,
    sa.longitude,
    sa.location_address,
    sa.created_at,
    TIMESTAMPDIFF(MINUTE, sa.created_at, NOW()) as minutes_elapsed,
    COUNT(DISTINCT ar.id) as response_count,
    CASE 
        WHEN TIMESTAMPDIFF(MINUTE, sa.created_at, NOW()) > 30 THEN 'CRITICAL'
        WHEN TIMESTAMPDIFF(MINUTE, sa.created_at, NOW()) > 15 THEN 'HIGH'
        WHEN TIMESTAMPDIFF(MINUTE, sa.created_at, NOW()) > 5 THEN 'MEDIUM'
        ELSE 'LOW'
    END as priority_level
FROM sos_alerts sa
JOIN users u ON sa.user_id = u.id
LEFT JOIN alert_responses ar ON ar.alert_id = sa.id
WHERE sa.alert_status = 'ACTIVE'
GROUP BY sa.id
ORDER BY priority_level DESC, sa.created_at ASC;

-- Dashboard Statistics View
CREATE OR REPLACE VIEW dashboard_stats_view AS
SELECT
    (SELECT COUNT(*) FROM users WHERE user_role = 'user' AND is_active = 1) as total_users,
    (SELECT COUNT(*) FROM users WHERE user_role = 'user' AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)) as new_users_week,
    (SELECT COUNT(*) FROM sos_alerts WHERE alert_status = 'ACTIVE') as active_alerts,
    (SELECT COUNT(*) FROM sos_alerts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)) as alerts_24h,
    (SELECT COUNT(*) FROM sos_alerts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)) as alerts_week,
    (SELECT COUNT(*) FROM incident_reports WHERE status IN ('REPORTED', 'INVESTIGATING')) as pending_incidents,
    (SELECT COUNT(*) FROM incident_reports WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as incidents_month,
    (SELECT COUNT(*) FROM emergency_contacts) as total_contacts,
    (SELECT COUNT(*) FROM safe_zones WHERE verified = 1) as verified_safe_zones,
    (SELECT ROUND(AVG(rating), 1) FROM user_feedback WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as avg_rating,
    (SELECT COUNT(*) FROM user_feedback WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)) as feedback_week;

-- User Activity Summary View
CREATE OR REPLACE VIEW user_activity_summary AS
SELECT 
    u.id,
    u.full_name,
    u.email,
    u.phone_number,
    u.user_role,
    u.city,
    u.is_active,
    u.created_at,
    u.last_login,
    COUNT(DISTINCT sa.id) as total_sos_alerts,
    COUNT(DISTINCT CASE WHEN sa.alert_status = 'ACTIVE' THEN sa.id END) as active_sos,
    COUNT(DISTINCT ir.id) as total_incidents,
    COUNT(DISTINCT ec.id) as emergency_contacts,
    MAX(sa.created_at) as last_sos_alert,
    MAX(ir.created_at) as last_incident,
    TIMESTAMPDIFF(DAY, u.last_login, NOW()) as days_since_last_login
FROM users u
LEFT JOIN sos_alerts sa ON sa.user_id = u.id
LEFT JOIN incident_reports ir ON ir.user_id = u.id
LEFT JOIN emergency_contacts ec ON ec.user_id = u.id
WHERE u.is_active = 1
GROUP BY u.id;

-- Police Performance View
CREATE OR REPLACE VIEW police_performance_view AS
SELECT 
    p.id as police_id,
    p.full_name as police_name,
    p.city,
    COUNT(DISTINCT sa.id) as total_responses,
    COUNT(DISTINCT CASE WHEN sa.alert_status = 'RESOLVED' THEN sa.id END) as resolved_cases,
    ROUND(AVG(sa.response_time), 0) as avg_response_time_seconds,
    ROUND(COUNT(DISTINCT CASE WHEN sa.alert_status = 'RESOLVED' THEN sa.id END) * 100.0 / COUNT(DISTINCT sa.id), 1) as resolution_rate
FROM users p
LEFT JOIN alert_responses ar ON ar.responder_id = p.id AND ar.responder_type = 'POLICE'
LEFT JOIN sos_alerts sa ON sa.id = ar.alert_id
WHERE p.user_role = 'police' AND p.is_active = 1
GROUP BY p.id;

-- =========================================
-- STORED PROCEDURES
-- =========================================

DELIMITER //

-- Procedure to clean old location history
CREATE PROCEDURE CleanOldLocationHistory(IN days_to_keep INT)
BEGIN
    DELETE FROM location_history 
    WHERE recorded_at < DATE_SUB(NOW(), INTERVAL days_to_keep DAY);
END//

-- Procedure to get user's emergency contacts
CREATE PROCEDURE GetUserEmergencyContacts(IN user_id_param INT)
BEGIN
    SELECT * FROM emergency_contacts 
    WHERE user_id = user_id_param 
    ORDER BY is_primary DESC, created_at ASC;
END//

-- Procedure to resolve inactive SOS alerts
CREATE PROCEDURE ResolveInactiveSOSAlerts()
BEGIN
    UPDATE sos_alerts 
    SET alert_status = 'EXPIRED', 
        resolved_at = NOW(),
        notes = CONCAT(notes, ' Auto-resolved after 1 hour of inactivity')
    WHERE alert_status = 'ACTIVE' 
    AND created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR);
END//

-- Procedure to get nearby safe zones
CREATE PROCEDURE GetNearbySafeZones(IN lat DECIMAL(10,8), IN lng DECIMAL(11,8), IN radius_km INT)
BEGIN
    SELECT *, 
        (6371 * acos(cos(radians(lat)) * cos(radians(latitude)) * 
        cos(radians(longitude) - radians(lng)) + 
        sin(radians(lat)) * sin(radians(latitude)))) AS distance_km
    FROM safe_zones
    WHERE verified = 1
    HAVING distance_km < radius_km
    ORDER BY distance_km ASC;
END//

DELIMITER ;

-- =========================================
-- TRIGGERS
-- =========================================

DELIMITER //

-- Trigger to update user's last login timestamp
CREATE TRIGGER update_last_login 
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    IF NEW.last_login IS NOT NULL AND OLD.last_login IS NULL THEN
        SET NEW.last_ip = OLD.last_ip;
    END IF;
END//

-- Trigger to auto-create notification on SOS
CREATE TRIGGER sos_alert_notification 
AFTER INSERT ON sos_alerts
FOR EACH ROW
BEGIN
    INSERT INTO notifications (user_id, title, message, notification_type, data)
    VALUES (
        NEW.user_id,
        'SOS Alert Activated',
        CONCAT('Your SOS alert has been activated at ', NEW.location_address),
        'SOS',
        CONCAT('{"alert_id":', NEW.id, '}')
    );
END//

-- Trigger to log SOS resolution
CREATE TRIGGER log_sos_resolution
AFTER UPDATE ON sos_alerts
FOR EACH ROW
BEGIN
    IF NEW.alert_status = 'RESOLVED' AND OLD.alert_status != 'RESOLVED' THEN
        INSERT INTO system_logs (log_type, message, user_id)
        VALUES ('SOS_RESOLVED', CONCAT('SOS alert ', NEW.id, ' resolved'), NEW.user_id);
    END IF;
END//

DELIMITER ;

-- =========================================
-- INDEXES FOR PERFORMANCE
-- =========================================

-- Additional indexes for better query performance
CREATE INDEX idx_users_role_status ON users(user_role, is_active);
CREATE INDEX idx_users_location ON users(city, state);
CREATE INDEX idx_sos_user_type ON sos_alerts(user_id, alert_type);
CREATE INDEX idx_sos_status_created ON sos_alerts(alert_status, created_at);
CREATE INDEX idx_incident_type_status ON incident_reports(incident_type, status);
CREATE INDEX idx_notification_user_created ON notifications(user_id, created_at);
CREATE INDEX idx_location_session_user ON location_sessions(user_id, is_active);
CREATE INDEX idx_feedback_created ON user_feedback(created_at);

-- Spatial indexes for location queries
ALTER TABLE safe_zones ADD SPATIAL INDEX idx_location_spatial (latitude, longitude);
ALTER TABLE unsafe_zones ADD SPATIAL INDEX idx_location_spatial_unsafe (latitude, longitude);

-- =========================================
-- DATABASE CHARACTER SET CONFIGURATION
-- =========================================

ALTER DATABASE women_safety_db CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =========================================
-- SCHEMA COMPLETION MESSAGE
-- =========================================

SELECT 'Database Schema Created Successfully!' as Status;
SELECT 
    'Tables Created:' as Info,
    COUNT(*) as TableCount 
FROM information_schema.tables 
WHERE table_schema = 'women_safety_db';

-- =========================================
-- END OF SCHEMA
-- =========================================