-- Sample data import file
-- This file combines all seeder files for easy database initialization

-- Source individual seeder files
SOURCE database/seeders/admin.sql;
SOURCE database/seeders/departments.sql;
SOURCE database/seeders/programmes.sql;
SOURCE database/seeders/courses.sql;
SOURCE database/seeders/lecturers.sql;
SOURCE database/seeders/students.sql;
SOURCE database/seeders/grade_scale.sql;

-- Insert sample timetable data
INSERT INTO timetable (course_id, lecturer_id, day_of_week, start_time, end_time, venue, semester, capacity) VALUES
(1, 2, 'Monday', '08:00:00', '10:00:00', 'Block A - Lecture Hall 1', 1, 50),
(1, 2, 'Wednesday', '08:00:00', '10:00:00', 'Block A - Lecture Hall 1', 1, 50),
(2, 3, 'Tuesday', '10:00:00', '12:00:00', 'Block A - Lab 1', 1, 30),
(2, 3, 'Thursday', '10:00:00', '12:00:00', 'Block A - Lab 1', 1, 30),
(3, 4, 'Monday', '13:00:00', '15:00:00', 'Block B - Classroom 2', 1, 45),
(3, 4, 'Friday', '13:00:00', '15:00:00', 'Block B - Classroom 2', 1, 45);

-- Insert sample student course registrations
INSERT INTO student_courses (student_id, course_id, semester, year, status) VALUES
(1, 1, 1, 2026, 'registered'),
(1, 2, 1, 2026, 'registered'),
(1, 3, 1, 2026, 'registered'),
(1, 4, 1, 2026, 'registered'),
(1, 5, 1, 2026, 'registered'),
(2, 1, 1, 2026, 'registered'),
(2, 2, 1, 2026, 'registered'),
(2, 3, 1, 2026, 'registered'),
(2, 4, 1, 2026, 'registered'),
(2, 5, 1, 2026, 'registered'),
(3, 1, 1, 2026, 'registered'),
(3, 2, 1, 2026, 'registered'),
(3, 3, 1, 2026, 'registered'),
(3, 4, 1, 2026, 'registered'),
(3, 5, 1, 2026, 'registered');

-- Insert sample fees
INSERT INTO fees (student_id, semester, academic_year, amount_due, due_date, status) VALUES
(1, 1, '2026/2027', 5000.00, '2026-09-15', 'pending'),
(2, 1, '2026/2027', 5000.00, '2026-09-15', 'partial'),
(3, 1, '2026/2027', 5000.00, '2026-09-15', 'paid'),
(4, 1, '2026/2027', 5000.00, '2026-09-15', 'pending'),
(5, 1, '2026/2027', 5000.00, '2026-09-15', 'pending');

-- Insert sample fee payments
INSERT INTO fee_payments (fee_id, amount, payment_method, payment_reference, receipt_number, status) VALUES
(2, 2500.00, 'bank_transfer', 'TRF20260720001', 'RCP000001', 'confirmed'),
(3, 5000.00, 'online', 'ONL20260718001', 'RCP000002', 'confirmed');

-- Insert sample assignments
INSERT INTO assignments (course_id, lecturer_id, title, description, instructions, due_date, submission_type, max_points, status) VALUES
(1, 2, 'Assignment 1: Computer Basics', 'Research and write about computer organization', 'Write a 2000-word essay on von Neumann architecture', '2026-08-15 23:59:59', 'file', 10, 'published'),
(2, 3, 'Programming Task 1', 'Write a C program to solve mathematical problems', 'Create C programs for 5 problems provided', '2026-08-20 23:59:59', 'file', 20, 'published'),
(3, 4, 'Calculus Problem Set', 'Solve calculus problems', 'Complete 15 problems from chapter 3', '2026-08-18 23:59:59', 'file', 10, 'published');

-- Insert sample results
INSERT INTO results (student_id, course_id, assessment_type, score, total_score, grade_letter, grade_point, lecturer_id) VALUES
(1, 1, 'quiz', 18.5, 20, 'A', 4.0, 2),
(1, 2, 'mid_semester', 35, 40, 'B+', 3.5, 3),
(2, 1, 'quiz', 16.0, 20, 'B', 3.0, 2),
(2, 2, 'mid_semester', 32, 40, 'B', 3.0, 3),
(3, 1, 'quiz', 14.0, 20, 'B', 3.0, 2);

-- Insert sample announcements
INSERT INTO announcements (title, content, author_id, category, priority, target_role, is_active) VALUES
('Welcome to the Academic Year 2026/2027', 'Welcome to ATU. Classes begin on September 10, 2026.', 1, 'academic', 'high', 'all', TRUE),
('Fee Payment Deadline Extended', 'The fee payment deadline has been extended to September 30, 2026.', 1, 'financial', 'medium', 'students', TRUE),
('System Maintenance Scheduled', 'System maintenance will be performed on August 25, 2026 from 22:00 to 02:00.', 1, 'maintenance', 'medium', 'all', TRUE);

-- Insert sample user preferences
INSERT INTO user_preferences (user_id, theme, language, notifications_enabled, email_notifications) VALUES
(1, 'light', 'en', TRUE, TRUE),
(2, 'light', 'en', TRUE, TRUE),
(3, 'light', 'en', TRUE, TRUE),
(4, 'light', 'en', TRUE, TRUE),
(5, 'light', 'en', TRUE, TRUE),
(6, 'light', 'en', TRUE, TRUE),
(7, 'light', 'en', TRUE, TRUE),
(8, 'light', 'en', TRUE, TRUE),
(9, 'light', 'en', TRUE, TRUE),
(10, 'light', 'en', TRUE, TRUE),
(11, 'light', 'en', TRUE, TRUE),
(12, 'light', 'en', TRUE, TRUE),
(13, 'light', 'en', TRUE, TRUE),
(14, 'light', 'en', TRUE, TRUE),
(15, 'light', 'en', TRUE, TRUE),
(16, 'light', 'en', TRUE, TRUE);
