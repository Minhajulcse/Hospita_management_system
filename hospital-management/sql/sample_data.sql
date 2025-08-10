USE hospital_db;

-- === Insert doctor specializations ===
INSERT INTO doctor_specializations (name) VALUES
('Cardiology'),
('Dermatology'),
('Neurology'),
('Orthopedics'),
('General Medicine');

-- === Insert users ===
-- Admin user
INSERT INTO users (username, password_hash, role, email)
VALUES ('admin1', '{PASSWORD_HASH}', 'admin', 'admin1@example.com');

-- Doctor users
INSERT INTO users (username, password_hash, role, email) VALUES
('drsmith', '{PASSWORD_HASH}', 'doctor', 'drsmith@example.com'),
('drjones', '{PASSWORD_HASH}', 'doctor', 'drjones@example.com');

-- Patient users
INSERT INTO users (username, password_hash, role, email) VALUES
('john_doe', '{PASSWORD_HASH}', 'patient', 'john@example.com'),
('jane_doe', '{PASSWORD_HASH}', 'patient', 'jane@example.com');

-- Replace {PASSWORD_HASH} with a PHP-generated bcrypt hash of '12345'
-- Example in PHP: echo password_hash('12345', PASSWORD_DEFAULT);
-- For direct import, use a precomputed hash:
-- $2y$10$5rPvDxi1B4L1lv.bu2y7I.QUjMieKa3RZ0cPYP2a9W8Hpo/NsIuzO

-- Example with hash applied:
UPDATE users SET password_hash='$2y$10$5rPvDxi1B4L1lv.bu2y7I.QUjMieKa3RZ0cPYP2a9W8Hpo/NsIuzO';

-- === Link admin to admin table ===
INSERT INTO admin (user_id, full_name) VALUES
((SELECT user_id FROM users WHERE username='admin1'), 'System Administrator');

-- === Link doctors to doctor table ===
INSERT INTO doctor (user_id, spec_id, qualification, contact_number, address) VALUES
((SELECT user_id FROM users WHERE username='drsmith'), 1, 'MBBS, MD', '0123456789', '123 Doctor St'),
((SELECT user_id FROM users WHERE username='drjones'), 2, 'MBBS, Dermatology', '0987654321', '456 Clinic Ave');

-- === Link patients to patient table ===
INSERT INTO patient (user_id, dob, gender, address, contact_number) VALUES
((SELECT user_id FROM users WHERE username='john_doe'), '1990-05-10', 'male', '789 Patient Rd', '01111222333'),
((SELECT user_id FROM users WHERE username='jane_doe'), '1995-09-15', 'female', '321 Wellness Blvd', '02222333444');

-- === Sample appointments ===
INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES
(1, 1, CURDATE(), '10:00:00', 'scheduled'),
(2, 2, CURDATE(), '11:00:00', 'scheduled');

-- === Sample medical history ===
INSERT INTO medical_history (patient_id, doctor_id, diagnosis, treatment, record_date) VALUES
(1, 1, 'Hypertension', 'Lifestyle change, medication', DATE_SUB(CURDATE(), INTERVAL 100 DAY)),
(2, 2, 'Skin rash', 'Topical cream', DATE_SUB(CURDATE(), INTERVAL 50 DAY));

-- === Contact messages ===
INSERT INTO contact_us (patient_id, message) VALUES
(1, 'Need to reschedule appointment'),
(2, 'Requesting prescription refill');
