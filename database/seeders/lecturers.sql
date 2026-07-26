-- Lecturer seed data
INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status) VALUES
('lecturer001@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Dr. Emmanuel', 'Mensah', '0501234567', 'lecturer', 'active'),
('lecturer002@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Prof. Ama', 'Boateng', '0502234567', 'lecturer', 'active'),
('lecturer003@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Dr. Kwame', 'Osei', '0503234567', 'lecturer', 'active'),
('lecturer004@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Mrs. Abena', 'Asante', '0504234567', 'lecturer', 'active'),
('lecturer005@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Mr. Kofi', 'Antwi', '0505234567', 'lecturer', 'active');

-- Insert lecturer records
INSERT INTO lecturers (user_id, employee_id, department_id, office_location, office_phone, qualification, specialization, status) VALUES
(2, 'LEC001', 1, 'Block A, Room 201', '02120001', 'PhD Computer Science', 'Databases', 'active'),
(3, 'LEC002', 1, 'Block A, Room 202', '02120002', 'MSc Software Engineering', 'Software Engineering', 'active'),
(4, 'LEC003', 1, 'Block A, Room 203', '02120003', 'PhD Computer Science', 'Algorithms', 'active'),
(5, 'LEC004', 1, 'Block A, Room 204', '02120004', 'MSc Information Technology', 'Web Development', 'active'),
(6, 'LEC005', 2, 'Block B, Room 105', '02120005', 'PhD Engineering', 'Civil Engineering', 'active');
