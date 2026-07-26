-- Grade scale seed data
INSERT INTO grade_scale (grade_letter, min_percentage, max_percentage, grade_point, description) VALUES
('A', 80, 100, 4.0, 'Excellent'),
('B+', 75, 79, 3.5, 'Very Good'),
('B', 70, 74, 3.0, 'Good'),
('C+', 65, 69, 2.5, 'Satisfactory'),
('C', 60, 64, 2.0, 'Pass'),
('D+', 55, 59, 1.5, 'Marginal'),
('D', 50, 54, 1.0, 'Minimal'),
('F', 0, 49, 0.0, 'Fail');
