-- Admin user seed data
INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status) VALUES
('admin@atu.edu.gh', '$2y$10$N9qo8uLOickgx2ZMRZoMyeiKZiQmB/1234567890123456789012', 'System', 'Administrator', '0200000000', 'admin', 'active');

-- Note: The password hash above is for testing only. In production, use:
-- password_hash = password_hash('Admin@123', PASSWORD_BCRYPT)
-- Command in PHP: echo password_hash('Admin@123', PASSWORD_BCRYPT);
-- This generates a new bcrypt hash for the password 'Admin@123'
