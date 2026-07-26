-- Student seed data
INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status) VALUES
('student001@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'John', 'Doe', '0501111111', 'student', 'active'),
('student002@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Jane', 'Smith', '0501111112', 'student', 'active'),
('student003@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Michael', 'Johnson', '0501111113', 'student', 'active'),
('student004@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Alice', 'Williams', '0501111114', 'student', 'active'),
('student005@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Robert', 'Brown', '0501111115', 'student', 'active'),
('student006@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Sarah', 'Davis', '0501111116', 'student', 'active'),
('student007@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'David', 'Miller', '0501111117', 'student', 'active'),
('student008@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Emma', 'Wilson', '0501111118', 'student', 'active'),
('student009@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'James', 'Taylor', '0501111119', 'student', 'active'),
('student010@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'Olivia', 'Anderson', '0501111120', 'student', 'active');

-- Insert student records
INSERT INTO students (user_id, matriculation_number, programme_id, department_id, year_of_study, semester, date_of_admission, status) VALUES
(7, 'SCIT/001/21', 1, 1, 1, 1, '2021-09-01', 'active'),
(8, 'SCIT/002/21', 1, 1, 1, 1, '2021-09-01', 'active'),
(9, 'SCIT/003/21', 1, 1, 1, 1, '2021-09-01', 'active'),
(10, 'SCIT/004/21', 1, 1, 1, 1, '2021-09-01', 'active'),
(11, 'SCIT/005/21', 1, 1, 1, 1, '2021-09-01', 'active'),
(12, 'SCIT/006/21', 1, 1, 1, 1, '2021-09-01', 'active'),
(13, 'SCIT/007/21', 1, 1, 1, 1, '2021-09-01', 'active'),
(14, 'SCIT/008/21', 1, 1, 1, 1, '2021-09-01', 'active'),
(15, 'SCIT/009/21', 1, 1, 1, 1, '2021-09-01', 'active'),
(16, 'SCIT/010/21', 1, 1, 1, 1, '2021-09-01', 'active');
