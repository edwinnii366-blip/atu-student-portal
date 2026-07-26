-- Course seed data for Computer Science programme
INSERT INTO courses (code, title, description, credits, semester, programme_id, department_id, status) VALUES
-- Semester 1
('CS101', 'Introduction to Computer Science', 'Fundamentals of computing and computer organization', 3, 1, 1, 1, 'active'),
('CS102', 'Programming Fundamentals (C)', 'Basic programming concepts using C language', 4, 1, 1, 1, 'active'),
('MA101', 'Calculus I', 'Differential and integral calculus', 3, 1, 1, 1, 'active'),
('EN101', 'Communication Skills', 'Academic and professional communication', 2, 1, 1, 1, 'active'),
('GS101', 'African Perspectives', 'African history, culture, and development', 2, 1, 1, 1, 'active'),

-- Semester 2
('CS103', 'Data Structures', 'Arrays, linked lists, stacks, and queues', 4, 2, 1, 1, 'active'),
('CS104', 'Digital Logic', 'Boolean algebra, logic gates, and combinatorial circuits', 3, 2, 1, 1, 'active'),
('MA102', 'Calculus II', 'Advanced calculus and multivariable functions', 3, 2, 1, 1, 'active'),
('CS105', 'Web Development Basics', 'HTML, CSS, and JavaScript fundamentals', 3, 2, 1, 1, 'active'),
('PH101', 'Physics I', 'Classical mechanics and thermodynamics', 3, 2, 1, 1, 'active'),

-- Semester 3
('CS201', 'Algorithms', 'Algorithm design, analysis, and complexity', 4, 1, 1, 1, 'active'),
('CS202', 'Database Systems', 'Database design, SQL, and administration', 4, 1, 1, 1, 'active'),
('CS203', 'Object-Oriented Programming', 'OOP concepts using Java', 4, 1, 1, 1, 'active'),
('MA201', 'Discrete Mathematics', 'Sets, relations, graphs, and combinatorics', 3, 1, 1, 1, 'active'),
('CS204', 'Computer Networks', 'Network fundamentals, protocols, and security basics', 3, 1, 1, 1, 'active'),

-- Semester 4
('CS205', 'Operating Systems', 'Process management, memory management, and file systems', 4, 2, 1, 1, 'active'),
('CS206', 'Software Engineering', 'Software development life cycle and methodologies', 4, 2, 1, 1, 'active'),
('CS207', 'Web Development Advanced', 'PHP, MySQL, and full-stack development', 4, 2, 1, 1, 'active'),
('CS208', 'Mobile Application Development', 'Android or iOS app development', 3, 2, 1, 1, 'active'),
('CS209', 'Artificial Intelligence', 'AI concepts, machine learning basics', 3, 2, 1, 1, 'active');
