-- =========================================
-- SAMPLE DATA FOR WOMEN SAFETY APP
-- =========================================

USE women_safety_db;

-- =========================================
-- CLEAR EXISTING DATA (Optional)
-- =========================================
-- Uncomment if you want to clear existing data
-- SET FOREIGN_KEY_CHECKS = 0;
-- TRUNCATE TABLE alert_responses;
-- TRUNCATE TABLE emergency_contacts;
-- TRUNCATE TABLE incident_reports;
-- TRUNCATE TABLE location_history;
-- TRUNCATE TABLE location_sessions;
-- TRUNCATE TABLE notifications;
-- TRUNCATE TABLE sos_alerts;
-- TRUNCATE TABLE unsafe_zones;
-- TRUNCATE TABLE user_feedback;
-- TRUNCATE TABLE users;
-- SET FOREIGN_KEY_CHECKS = 1;

-- =========================================
-- SAMPLE USERS
-- Password for all users is: password123
-- =========================================

INSERT INTO users (full_name, email, phone_number, password_hash, user_role, address, city, state, pincode, is_verified, is_active, last_login, created_at) VALUES
-- Admin Users
('Admin User', 'admin@womensafety.com', '9999999999', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Admin Office, Connaught Place', 'New Delhi', 'Delhi', '110001', 1, 1, NOW(), '2024-01-01 10:00:00'),

-- Police Users
('Inspector Rajesh Kumar', 'police.delhi@womensafety.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'police', 'Police Headquarters, ITO', 'New Delhi', 'Delhi', '110002', 1, 1, NOW(), '2024-01-01 10:00:00'),
('SI Priya Sharma', 'police.mumbai@womensafety.com', '9876543211', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'police', 'Mumbai Police Commissionerate', 'Mumbai', 'Maharashtra', '400001', 1, 1, NOW(), '2024-01-02 11:00:00'),

-- Regular Users (Women)
('Priya Singh', 'priya@example.com', '9988776655', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '123, Green Park Extension', 'New Delhi', 'Delhi', '110016', 1, 1, NOW(), '2024-01-10 09:30:00'),
('Neha Sharma', 'neha@example.com', '9988776644', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '45, South City', 'Gurgaon', 'Haryana', '122001', 1, 1, NOW(), '2024-01-12 10:15:00'),
('Ritu Verma', 'ritu@example.com', '9988776633', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '78, Civil Lines', 'Lucknow', 'Uttar Pradesh', '226001', 1, 1, NOW(), '2024-01-15 14:20:00'),
('Kavita Reddy', 'kavita@example.com', '9988776622', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '56, Jubilee Hills', 'Hyderabad', 'Telangana', '500033', 1, 1, NOW(), '2024-01-18 11:45:00'),
('Anjali Patel', 'anjali@example.com', '9988776611', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '34, Satellite Road', 'Ahmedabad', 'Gujarat', '380015', 1, 1, NOW(), '2024-01-20 16:30:00'),
('Deepa Menon', 'deepa@example.com', '9988776600', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '12, Koramangala', 'Bangalore', 'Karnataka', '560034', 1, 1, NOW(), '2024-01-22 13:00:00'),

-- Guardian Users
('Rajesh Singh', 'rajesh@example.com', '9876543220', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guardian', '123, Green Park Extension', 'New Delhi', 'Delhi', '110016', 1, 1, NOW(), '2024-01-10 09:35:00'),
('Suresh Sharma', 'suresh@example.com', '9876543221', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guardian', '45, South City', 'Gurgaon', 'Haryana', '122001', 1, 1, NOW(), '2024-01-12 10:20:00');

-- =========================================
-- SAMPLE EMERGENCY CONTACTS
-- =========================================

INSERT INTO emergency_contacts (user_id, contact_name, contact_phone, contact_email, relationship, is_primary, can_track_location, created_at) VALUES
-- For Priya Singh (user_id = 4)
(4, 'Rajesh Singh', '9876543220', 'rajesh@example.com', 'Father', 1, 1, NOW()),
(4, 'Mother', '9876543222', 'mother@example.com', 'Mother', 0, 1, NOW()),
(4, 'Best Friend', '9876543223', 'friend@example.com', 'Friend', 0, 1, NOW()),

-- For Neha Sharma (user_id = 5)
(5, 'Suresh Sharma', '9876543221', 'suresh@example.com', 'Brother', 1, 1, NOW()),
(5, 'Rahul', '9876543224', 'rahul@example.com', 'Friend', 0, 1, NOW()),

-- For Ritu Verma (user_id = 6)
(6, 'Vikram Verma', '9876543225', 'vikram@example.com', 'Husband', 1, 1, NOW()),
(6, 'Sister', '9876543226', 'sister@example.com', 'Sister', 0, 1, NOW());

-- =========================================
-- SAMPLE SOS ALERTS
-- =========================================

INSERT INTO sos_alerts (user_id, alert_type, latitude, longitude, location_address, accuracy, alert_status, is_escalated, response_time, created_at, resolved_at, notes) VALUES
-- Active SOS Alerts
(4, 'PANIC', 28.61390000, 77.20900000, 'Connaught Place, New Delhi', 15, 'ACTIVE', 1, NULL, DATE_SUB(NOW(), INTERVAL 30 MINUTE), NULL, 'User reported suspicious person following'),
(5, 'HARASSMENT', 28.45950000, 77.02660000, 'MG Road, Gurgaon', 20, 'ACTIVE', 1, NULL, DATE_SUB(NOW(), INTERVAL 1 HOUR), NULL, 'Verbal harassment reported'),
(6, 'ACCIDENT', 26.84670000, 80.94620000, 'Hazratganj, Lucknow', 25, 'ACTIVE', 0, NULL, DATE_SUB(NOW(), INTERVAL 2 HOUR), NULL, 'Minor road accident'),

-- Resolved SOS Alerts
(4, 'PANIC', 28.53550000, 77.39100000, 'Noida Sector 18', 18, 'RESOLVED', 1, 45, DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY) + INTERVAL 45 MINUTE, 'Police arrived and helped user'),
(5, 'MEDICAL', 28.45950000, 77.02660000, 'Sikanderpur Metro Station', 12, 'RESOLVED', 1, 30, DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY) + INTERVAL 30 MINUTE, 'Medical emergency resolved'),
(6, 'HARASSMENT', 28.53550000, 77.39100000, 'Sector 62, Noida', 20, 'RESOLVED', 1, 60, DATE_SUB(NOW(), INTERVAL 7 DAY), DATE_SUB(NOW(), INTERVAL 7 DAY) + INTERVAL 1 HOUR, 'Harasser apprehended'),
(7, 'PANIC', 17.38500000, 78.48670000, 'Hi-tech City, Hyderabad', 15, 'RESOLVED', 0, 50, DATE_SUB(NOW(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 10 DAY) + INTERVAL 50 MINUTE, 'False alarm - user safe'),
(8, 'ACCIDENT', 23.02250000, 72.57140000, 'SG Highway, Ahmedabad', 22, 'RESOLVED', 1, 40, DATE_SUB(NOW(), INTERVAL 15 DAY), DATE_SUB(NOW(), INTERVAL 15 DAY) + INTERVAL 40 MINUTE, 'Minor accident, user taken to hospital'),

-- Cancelled SOS Alerts
(4, 'PANIC', 28.61390000, 77.20900000, 'Rajiv Chowk Metro', 10, 'CANCELLED', 0, NULL, DATE_SUB(NOW(), INTERVAL 20 DAY), NULL, 'User cancelled - false alarm');

-- =========================================
-- SAMPLE ALERT RESPONSES
-- =========================================

INSERT INTO alert_responses (alert_id, responder_id, responder_type, response_action, message, latitude, longitude, created_at) VALUES
-- Responses for active alerts
(1, 2, 'POLICE', 'DISPATCHED', 'Patrol unit dispatched to location', 28.61400000, 77.20900000, DATE_SUB(NOW(), INTERVAL 25 MINUTE)),
(1, 4, 'CONTACT', 'ACKNOWLEDGED', 'On my way to help', 28.62000000, 77.20000000, DATE_SUB(NOW(), INTERVAL 28 MINUTE)),
(2, 3, 'POLICE', 'EN_ROUTE', 'Police team en route', 28.46000000, 77.02700000, DATE_SUB(NOW(), INTERVAL 55 MINUTE)),

-- Responses for resolved alerts
(4, 2, 'POLICE', 'RESOLVED', 'User is safe. Situation handled.', 28.53600000, 77.39200000, DATE_SUB(NOW(), INTERVAL 2 DAY) + INTERVAL 50 MINUTE),
(5, 3, 'POLICE', 'RESOLVED', 'Medical assistance provided. User safe.', 28.46000000, 77.02700000, DATE_SUB(NOW(), INTERVAL 5 DAY) + INTERVAL 35 MINUTE);

-- =========================================
-- SAMPLE INCIDENT REPORTS
-- =========================================

INSERT INTO incident_reports (user_id, incident_type, description, incident_date, incident_time, latitude, longitude, location_address, severity, is_anonymous, status, police_notified, created_at) VALUES
(4, 'HARASSMENT', 'Was followed by a stranger for 15 minutes while walking home. He kept making inappropriate comments.', '2024-12-15', '20:30:00', 28.61390000, 77.20900000, 'Connaught Place Outer Circle', 3, 0, 'INVESTIGATING', 1, DATE_SUB(NOW(), INTERVAL 10 DAY)),
(5, 'STALKING', 'Unknown person has been repeatedly calling and messaging on social media. Blocked but new accounts appear.', '2024-12-18', '14:00:00', 28.45950000, 77.02660000, 'DLF Cyber City', 4, 0, 'INVESTIGATING', 1, DATE_SUB(NOW(), INTERVAL 8 DAY)),
(6, 'ASSAULT', 'Pushed and verbally abused by a group of men at a public place. Managed to escape and reach home.', '2024-12-20', '21:15:00', 26.84670000, 80.94620000, 'Hazratganj Market', 5, 0, 'INVESTIGATING', 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(7, 'CYBER_CRIME', 'Received threatening emails from unknown sender. Screenshots attached.', '2024-12-22', '10:30:00', 17.38500000, 78.48670000, 'Hi-tech City, Hyderabad', 3, 0, 'REPORTED', 0, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(4, 'THEFT', 'Mobile phone snatched while using it near bus stop. Police complaint filed.', '2024-12-25', '18:45:00', 28.60000000, 77.22000000, 'Lajpat Nagar Metro Station', 2, 0, 'RESOLVED', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(8, 'HARASSMENT', 'Catcalled by a group of bikers while walking on the street. Two other women also experienced same.', '2024-12-26', '19:00:00', 23.02250000, 72.57140000, 'Vastrapur Lake, Ahmedabad', 3, 1, 'REPORTED', 0, DATE_SUB(NOW(), INTERVAL 1 DAY));

-- =========================================
-- SAMPLE SAFE ZONES
-- =========================================

INSERT INTO safe_zones (name, zone_type, latitude, longitude, address, phone_number, operating_hours, rating, verified, created_at) VALUES
-- Police Stations
('Connaught Place Police Station', 'POLICE_STATION', 28.63260000, 77.21650000, 'Connaught Place, New Delhi - 110001', '011-23326649', '24/7', 4.5, 1, NOW()),
('Sector 29 Police Station', 'POLICE_STATION', 28.45950000, 77.07000000, 'Sector 29, Gurgaon - 122001', '0124-2321234', '24/7', 4.2, 1, NOW()),
('Hazratganj Police Station', 'POLICE_STATION', 26.86100000, 80.94600000, 'Hazratganj, Lucknow - 226001', '0522-2624321', '24/7', 4.3, 1, NOW()),

-- Hospitals
('AIIMS Hospital', 'HOSPITAL', 28.56750000, 77.20860000, 'Ansari Nagar, New Delhi - 110029', '011-26588500', '24/7', 4.8, 1, NOW()),
('Fortis Hospital', 'HOSPITAL', 28.45950000, 77.08000000, 'Sector 44, Gurgaon - 122001', '0124-4362222', '24/7', 4.6, 1, NOW()),
('Apollo Hospital', 'HOSPITAL', 17.43000000, 78.40000000, 'Jubilee Hills, Hyderabad - 500033', '040-23607777', '24/7', 4.7, 1, NOW()),

-- Women Shelters
('Sakshi Women Shelter', 'SHELTER', 28.55000000, 77.23000000, 'South Extension, New Delhi - 110049', '011-24622555', '24/7', 4.4, 1, NOW()),
('Nirbhaya Shelter Home', 'SHELTER', 28.62000000, 77.36000000, 'Noida Sector 15 - 201301', '0120-2512345', '24/7', 4.3, 1, NOW()),

-- Women Helpline Centers
('NCW Helpline Center', 'WOMEN_HELPLINE_CENTER', 28.61820000, 77.23350000, 'ITO, New Delhi - 110002', '1091', '24/7', 4.5, 1, NOW()),

-- Railway Stations
('New Delhi Railway Station', 'RAILWAY_STATION', 28.64220000, 77.22110000, 'Connaught Place, New Delhi', '139', '24/7', 4.0, 1, NOW()),

-- Bus Stops
('Kashmere Gate ISBT', 'BUS_STOP', 28.67100000, 77.22850000, 'Kashmere Gate, New Delhi - 110006', '011-23868321', '24/7', 4.2, 1, NOW());

-- =========================================
-- SAMPLE LOCATION SESSIONS
-- =========================================

INSERT INTO location_sessions (user_id, session_token, is_active, started_at, ended_at) VALUES
(4, 'token_priya_20241220', 0, DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
(5, 'token_neha_20241222', 1, DATE_SUB(NOW(), INTERVAL 1 DAY), NULL),
(6, 'token_ritu_20241224', 1, DATE_SUB(NOW(), INTERVAL 12 HOUR), NULL);

-- =========================================
-- SAMPLE LOCATION HISTORY
-- =========================================

INSERT INTO location_history (session_id, latitude, longitude, accuracy, speed, recorded_at) VALUES
(1, 28.61390000, 77.20900000, 15, 5.2, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 28.61450000, 77.21000000, 12, 6.1, DATE_SUB(NOW(), INTERVAL 2 DAY) + INTERVAL 10 MINUTE),
(1, 28.61500000, 77.21100000, 10, 4.8, DATE_SUB(NOW(), INTERVAL 2 DAY) + INTERVAL 20 MINUTE),
(2, 28.45950000, 77.02660000, 20, 3.5, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 28.46000000, 77.02700000, 18, 4.2, DATE_SUB(NOW(), INTERVAL 1 DAY) + INTERVAL 15 MINUTE),
(3, 26.84670000, 80.94620000, 25, 2.8, DATE_SUB(NOW(), INTERVAL 12 HOUR));

-- =========================================
-- SAMPLE NOTIFICATIONS
-- =========================================

INSERT INTO notifications (user_id, title, message, notification_type, is_read, data, created_at) VALUES
(4, 'Welcome to Women Safety App', 'Thank you for joining! Your safety is our priority. Please complete your profile and add emergency contacts.', 'INFO', 1, NULL, DATE_SUB(NOW(), INTERVAL 30 DAY)),
(4, 'Safety Tip of the Day', 'Always share your location with trusted contacts when traveling alone at night.', 'INFO', 1, NULL, DATE_SUB(NOW(), INTERVAL 25 DAY)),
(4, 'SOS Alert Confirmation', 'Your SOS alert was successfully sent. Police have been notified.', 'SOS', 1, '{"alert_id": 1}', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(4, 'Alert Resolved', 'Case #1 has been marked as resolved. Thank you for using Women Safety App.', 'INFO', 0, NULL, DATE_SUB(NOW(), INTERVAL 2 DAY) + INTERVAL 1 HOUR),

(5, 'Welcome to Women Safety App', 'Thank you for joining! Your safety is our priority.', 'INFO', 1, NULL, DATE_SUB(NOW(), INTERVAL 28 DAY)),
(5, 'Emergency Contact Added', 'You have successfully added emergency contacts to your profile.', 'INFO', 1, NULL, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(5, 'SOS Alert Active', 'Your SOS alert has been received. Authorities are en route.', 'SOS', 1, '{"alert_id": 2}', DATE_SUB(NOW(), INTERVAL 1 HOUR)),

(6, 'Welcome to Women Safety App', 'Thank you for joining! Your safety is our priority.', 'INFO', 1, NULL, DATE_SUB(NOW(), INTERVAL 25 DAY)),
(6, 'Safety Reminder', 'Check-in with your emergency contacts regularly.', 'REMINDER', 1, NULL, DATE_SUB(NOW(), INTERVAL 15 DAY));

-- =========================================
-- SAMPLE SAFETY TIPS
-- =========================================

INSERT INTO safety_tips (title, content, category, video_url, image_url, views, is_featured, created_at) VALUES
('Self Defense Basics', 'Learn essential self-defense moves to protect yourself in dangerous situations:

1. Palm Strike: Use the heel of your palm to strike upward under the nose
2. Knee Kick: Aim for the groin area with a powerful knee strike
3. Elbow Strike: Use your elbow to strike behind you if grabbed from behind
4. Finger Grab: If someone grabs your wrist, twist your arm toward their thumb
5. Voice: Shout loud to attract attention - "FIRE" or "HELP" works best

Remember: Practice these moves regularly to build muscle memory. Your body will react automatically in an emergency.', 'SELF_DEFENSE', 'https://youtube.com/watch?v=demo1', '/assets/images/self-defense.jpg', 15420, 1, NOW()),

('Travel Safety at Night', 'Essential safety tips for traveling during nighttime:

Before You Go:
• Share your route with family/friends
• Keep your phone charged and carry a power bank
• Wear comfortable shoes that allow quick movement
• Avoid wearing expensive jewelry or displaying valuables

During Travel:
• Stay in well-lit areas
• Trust your instincts - if something feels wrong, it probably is
• Walk confidently and with purpose
• Keep one hand free at all times
• Avoid using headphones that block surrounding noise

If You Feel Unsafe:
• Cross the street or change direction
• Enter a nearby shop or public place
• Call a trusted contact and speak loudly
• Use the SOS button on this app immediately

Remember: Your safety is more important than being polite or not causing a scene.', 'TRAVEL', 'https://youtube.com/watch?v=demo2', '/assets/images/travel-safety.jpg', 12450, 1, NOW()),

('Cyber Safety for Women', 'Protect yourself from cyber crimes and online harassment:

Password Security:
• Use unique, strong passwords for each account
• Enable two-factor authentication wherever possible
• Never share passwords with anyone

Social Media Safety:
• Review privacy settings regularly
• Don''t share your live location on public posts
• Be careful about sharing photos that reveal your home or workplace
• Block and report suspicious accounts immediately

Online Harassment:
• Take screenshots of all harassing messages
• Do not engage with the harasser
• Report to platform administrators
• File a cyber crime complaint at cybercrime.gov.in

Safe Online Dating:
• Meet in public places for first dates
• Share your date location with friends
• Use the app''s check-in feature during dates
• Trust your instincts - leave if uncomfortable

Emergency Contacts:
• Save cyber helpline numbers: 1930 (National Cyber Crime Helpline)
• Report cyber stalking immediately', 'CYBER', 'https://youtube.com/watch?v=demo3', '/assets/images/cyber-safety.jpg', 9870, 1, NOW()),

('Home Safety Measures', 'Make your home a safe sanctuary:

Physical Security:
• Install sturdy locks on all doors and windows
• Use a peephole or video doorbell
• Keep doors locked even when at home
• Never open the door for strangers

Emergency Preparedness:
• Keep emergency numbers on speed dial
• Have a flashlight and first aid kit accessible
• Know multiple exit routes from your home
• Install smoke detectors and check batteries monthly

When Alone at Home:
• Draw curtains after dark
• Leave a TV or radio on for sound
• Have a trusted neighbor''s contact
• Keep a phone in every room

If Someone Intrudes:
• Stay calm and find a safe room
• Lock yourself in and call police
• Use the SOS button on your phone
• Make noise to scare intruder

Remember: Your home should be your safest place. Take these measures seriously.', 'HOME', 'https://youtube.com/watch?v=demo4', '/assets/images/home-safety.jpg', 7650, 1, NOW()),

('Workplace Safety', 'Know your rights and stay safe at work:

Know Your Rights:
• Understand your company''s POSH (Prevention of Sexual Harassment) policy
• Know who the Internal Complaints Committee members are
• Familiarize yourself with reporting procedures

Stay Safe:
• Avoid working alone late at night
• Inform someone about your work timings
• Save colleague and security numbers
• Use well-lit parking areas

If Harassed at Work:
• Document everything - dates, times, witnesses
• Send a written complaint to HR
• File a complaint with ICC
• Know that you have the legal right to a safe workplace

After Office Hours:
• Share taxi/ride details with family
• Use company transport if available
• Keep pepper spray accessible
• Walk in groups to parking areas

Legal Support:
• Contact Women Helpline: 1091
• File complaint with National Commission for Women', 'WORKPLACE', 'https://youtube.com/watch?v=demo5', '/assets/images/workplace-safety.jpg', 5430, 1, NOW()),

('Legal Rights Every Woman Should Know', 'Empower yourself with knowledge of your legal rights:

Constitutional Rights:
• Right to equality (Article 14)
• Right against discrimination (Article 15)
• Right to life and personal liberty (Article 21)

Criminal Laws:
• Section 354 IPC - Assault or criminal force to woman with intent to outrage modesty
• Section 354A - Sexual harassment (including physical contact, demand for sexual favors)
• Section 354D - Stalking (following, contacting, monitoring)
• Section 509 - Word, gesture or act intended to insult modesty

Protection Laws:
• The Sexual Harassment of Women at Workplace Act, 2013
• The Protection of Women from Domestic Violence Act, 2005
• The Dowry Prohibition Act, 1961
• The Indecent Representation of Women (Prohibition) Act, 1986

What to Do:
• File FIR at nearest police station (free service)
• Register complaint on NCW portal
• Contact Women Helpline: 1091
• Document evidence - photos, messages, witness statements

Emergency Legal Help:
• National Legal Services Authority (NALSA): 15100
• Local District Legal Services Authority
• Free legal aid available for women', 'LEGAL', 'https://youtube.com/watch?v=demo6', '/assets/images/legal-rights.jpg', 4320, 1, NOW());

-- =========================================
-- SAMPLE USER FEEDBACK
-- =========================================

INSERT INTO user_feedback (user_id, rating, comment, created_at) VALUES
(4, 5, 'Excellent app! The SOS feature is very responsive. Police arrived within 5 minutes. Highly recommend!', DATE_SUB(NOW(), INTERVAL 15 DAY)),
(5, 4, 'Very useful app. The location sharing feature gives me peace of mind. Would love more safety tips.', DATE_SUB(NOW(), INTERVAL 10 DAY)),
(6, 5, 'Life-saving app! The SOS button is very easy to use even in panic situations. God bless the developers!', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(4, 4, 'Good app but sometimes location accuracy could be better. Otherwise very helpful.', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(7, 5, 'This app gave me confidence to go out. Knowing help is just a tap away makes a huge difference.', DATE_SUB(NOW(), INTERVAL 3 DAY));

-- =========================================
-- SAMPLE UNSAFE ZONES
-- =========================================

INSERT INTO unsafe_zones (name, description, latitude, longitude, reported_by, is_anonymous, status, created_at) VALUES
('Dark Alley Near Metro Station', 'Poor lighting, multiple harassment reports. Avoid after 8 PM.', 28.60000000, 77.21000000, 4, 0, 'VERIFIED', DATE_SUB(NOW(), INTERVAL 20 DAY)),
('Secluded Park Area', 'Isolated area with no CCTV coverage. Multiple incidents reported.', 28.62000000, 77.23000000, 5, 0, 'VERIFIED', DATE_SUB(NOW(), INTERVAL 15 DAY)),
('Underpass on Main Road', 'Dark underpass with blind spots. Known spot for chain snatching.', 28.45000000, 77.03000000, 6, 1, 'PENDING', DATE_SUB(NOW(), INTERVAL 10 DAY)),
('Deserted Street Market', 'Market gets deserted after 9 PM. Perfect hideout for miscreants.', 28.63000000, 77.24000000, 4, 0, 'VERIFIED', DATE_SUB(NOW(), INTERVAL 8 DAY));

-- =========================================
-- SAMPLE SYSTEM LOGS
-- =========================================

INSERT INTO system_logs (log_type, message, ip_address, user_agent, created_at) VALUES
('LOGIN', 'User priya@example.com logged in successfully', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', DATE_SUB(NOW(), INTERVAL 1 DAY)),
('SOS', 'SOS alert triggered by user ID 4', '192.168.1.101', 'Mobile App', DATE_SUB(NOW(), INTERVAL 2 DAY)),
('REGISTER', 'New user registration: ritu@example.com', '192.168.1.102', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X)', DATE_SUB(NOW(), INTERVAL 3 DAY)),
('UPDATE', 'User profile updated for user ID 5', '192.168.1.103', 'Android App', DATE_SUB(NOW(), INTERVAL 4 DAY)),
('ALERT', 'Emergency contact added for user ID 6', '192.168.1.104', 'Chrome Browser', DATE_SUB(NOW(), INTERVAL 5 DAY));

-- =========================================
-- CREATE INDEXES FOR BETTER PERFORMANCE
-- =========================================

CREATE INDEX idx_users_role ON users(user_role);
CREATE INDEX idx_users_city ON users(city);
CREATE INDEX idx_users_status ON users(is_active, is_verified);
CREATE INDEX idx_sos_user_status ON sos_alerts(user_id, alert_status);
CREATE INDEX idx_sos_created ON sos_alerts(created_at);
CREATE INDEX idx_location_user_active ON location_sessions(user_id, is_active);
CREATE INDEX idx_location_recorded ON location_history(recorded_at);
CREATE INDEX idx_incident_date ON incident_reports(incident_date);
CREATE INDEX idx_incident_status ON incident_reports(status);
CREATE INDEX idx_notification_user_read ON notifications(user_id, is_read);
CREATE INDEX idx_notification_created ON notifications(created_at);
CREATE INDEX idx_feedback_rating ON user_feedback(rating);
CREATE INDEX idx_logs_created ON system_logs(created_at);
CREATE INDEX idx_unsafe_zones_status ON unsafe_zones(status);

-- =========================================
-- CREATE VIEW FOR ACTIVE SOS ALERTS
-- =========================================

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
    COUNT(ar.id) as response_count
FROM sos_alerts sa
JOIN users u ON sa.user_id = u.id
LEFT JOIN alert_responses ar ON ar.alert_id = sa.id
WHERE sa.alert_status = 'ACTIVE'
GROUP BY sa.id
ORDER BY sa.created_at DESC;

-- =========================================
-- CREATE VIEW FOR DASHBOARD STATISTICS
-- =========================================

CREATE OR REPLACE VIEW dashboard_stats_view AS
SELECT
    (SELECT COUNT(*) FROM users WHERE user_role = 'user' AND is_active = 1) as total_users,
    (SELECT COUNT(*) FROM users WHERE user_role = 'user' AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)) as new_users_week,
    (SELECT COUNT(*) FROM sos_alerts WHERE alert_status = 'ACTIVE') as active_alerts,
    (SELECT COUNT(*) FROM sos_alerts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)) as weekly_alerts,
    (SELECT COUNT(*) FROM incident_reports WHERE status = 'REPORTED') as pending_incidents,
    (SELECT COUNT(*) FROM incident_reports WHERE status IN ('INVESTIGATING', 'REPORTED')) as active_incidents,
    (SELECT COUNT(*) FROM emergency_contacts) as total_contacts,
    (SELECT COUNT(*) FROM safe_zones WHERE verified = 1) as verified_safe_zones,
    (SELECT AVG(rating) FROM user_feedback WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as avg_rating;

-- =========================================
-- CREATE VIEW FOR USER ACTIVITY SUMMARY
-- =========================================

CREATE OR REPLACE VIEW user_activity_summary AS
SELECT 
    u.id,
    u.full_name,
    u.email,
    u.phone_number,
    u.user_role,
    COUNT(DISTINCT sa.id) as total_sos_alerts,
    COUNT(DISTINCT ir.id) as total_incidents,
    COUNT(DISTINCT ec.id) as emergency_contacts,
    MAX(sa.created_at) as last_sos_alert,
    MAX(ir.created_at) as last_incident,
    u.last_login
FROM users u
LEFT JOIN sos_alerts sa ON sa.user_id = u.id
LEFT JOIN incident_reports ir ON ir.user_id = u.id
LEFT JOIN emergency_contacts ec ON ec.user_id = u.id
WHERE u.is_active = 1
GROUP BY u.id;

-- =========================================
-- DISPLAY SUMMARY
-- =========================================

SELECT 'Sample Data Inserted Successfully!' as Status;
SELECT 
    (SELECT COUNT(*) FROM users) as Total_Users,
    (SELECT COUNT(*) FROM sos_alerts) as Total_SOS_Alerts,
    (SELECT COUNT(*) FROM incident_reports) as Total_Incidents,
    (SELECT COUNT(*) FROM emergency_contacts) as Total_Emergency_Contacts,
    (SELECT COUNT(*) FROM safety_tips) as Total_Safety_Tips;

-- =========================================
-- END OF SAMPLE DATA
-- =========================================