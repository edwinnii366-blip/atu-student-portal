# Database Schema Documentation

## Overview

The ATU Student Portal uses MySQL 5.7+ with the following main tables organized by functional area.

## Users & Authentication

### users
Core user account table for all system users.

```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    profile_photo VARCHAR(255),
    role ENUM('admin', 'lecturer', 'student') DEFAULT 'student',
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    last_login DATETIME,
    failed_login_attempts INT DEFAULT 0,
    locked_until DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
);
```

## Academic Structure

### departments
Academic departments within the university.

```sql
CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    head_id INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (head_id) REFERENCES users(id) ON DELETE SET NULL
);
```

### programmes
Study programmes offered by departments.

```sql
CREATE TABLE programmes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    department_id INT NOT NULL,
    duration_years INT DEFAULT 4,
    total_credits INT DEFAULT 120,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    INDEX idx_department (department_id)
);
```

### courses
Course catalogue with credit and prerequisite information.

```sql
CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) UNIQUE NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    credits INT DEFAULT 3,
    semester INT DEFAULT 1,
    programme_id INT NOT NULL,
    department_id INT NOT NULL,
    lecturer_id INT,
    prerequisite_id INT,
    max_students INT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (programme_id) REFERENCES programmes(id) ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    FOREIGN KEY (lecturer_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (prerequisite_id) REFERENCES courses(id) ON DELETE SET NULL,
    UNIQUE KEY unique_code (code),
    INDEX idx_programme (programme_id),
    INDEX idx_lecturer (lecturer_id)
);
```

## Student Management

### students
Student profile and academic information.

```sql
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    matriculation_number VARCHAR(30) UNIQUE NOT NULL,
    programme_id INT NOT NULL,
    department_id INT NOT NULL,
    year_of_study INT DEFAULT 1,
    semester INT DEFAULT 1,
    cgpa DECIMAL(3, 2) DEFAULT 0.00,
    gpa DECIMAL(3, 2) DEFAULT 0.00,
    total_credits INT DEFAULT 0,
    total_credit_hours_completed INT DEFAULT 0,
    date_of_admission DATE,
    expected_graduation DATE,
    status ENUM('active', 'inactive', 'graduated', 'suspended') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (programme_id) REFERENCES programmes(id),
    FOREIGN KEY (department_id) REFERENCES departments(id),
    UNIQUE KEY unique_matric (matriculation_number),
    INDEX idx_programme (programme_id),
    INDEX idx_status (status)
);
```

### student_courses
Student course registration with enrollment tracking.

```sql
CREATE TABLE student_courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    semester INT NOT NULL,
    year INT NOT NULL,
    grade_letter VARCHAR(2),
    grade_point DECIMAL(3, 2),
    status ENUM('registered', 'dropped', 'completed') DEFAULT 'registered',
    registered_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_registration (student_id, course_id, semester, year),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_course (course_id),
    INDEX idx_semester (semester, year)
);
```

## Lecturer Management

### lecturers
Lecturer profile and department assignment.

```sql
CREATE TABLE lecturers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    employee_id VARCHAR(30) UNIQUE NOT NULL,
    department_id INT NOT NULL,
    office_location VARCHAR(100),
    office_phone VARCHAR(20),
    office_hours TEXT,
    qualification VARCHAR(200),
    specialization VARCHAR(150),
    bio TEXT,
    status ENUM('active', 'inactive', 'on_leave') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(id),
    UNIQUE KEY unique_employee (employee_id),
    INDEX idx_department (department_id)
);
```

## Grading & Results

### results
Student assessment results (quizzes, exams, etc.).

```sql
CREATE TABLE results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    assessment_type ENUM('quiz', 'mid_semester', 'final_exam', 'assignment', 'project') NOT NULL,
    score DECIMAL(5, 2) NOT NULL,
    total_score INT DEFAULT 100,
    percentage DECIMAL(5, 2) GENERATED ALWAYS AS (score * 100 / total_score) STORED,
    grade_letter VARCHAR(2),
    grade_point DECIMAL(3, 2),
    lecturer_id INT,
    date_recorded DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (lecturer_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_student (student_id),
    INDEX idx_course (course_id),
    INDEX idx_type (assessment_type),
    UNIQUE KEY unique_assessment (student_id, course_id, assessment_type)
);
```

### grade_scale
Grading scale configuration.

```sql
CREATE TABLE grade_scale (
    id INT PRIMARY KEY AUTO_INCREMENT,
    grade_letter VARCHAR(2) NOT NULL,
    min_percentage INT NOT NULL,
    max_percentage INT NOT NULL,
    grade_point DECIMAL(3, 2) NOT NULL,
    description VARCHAR(100),
    UNIQUE KEY unique_grade (grade_letter),
    INDEX idx_percentage (min_percentage, max_percentage)
);
```

## Assignments

### assignments
Assignment management and submission tracking.

```sql
CREATE TABLE assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    lecturer_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    instructions TEXT,
    due_date DATETIME NOT NULL,
    submission_type ENUM('file', 'text', 'link') DEFAULT 'file',
    max_points INT DEFAULT 10,
    release_date DATETIME,
    allow_late_submission BOOLEAN DEFAULT FALSE,
    late_submission_penalty INT DEFAULT 0,
    status ENUM('draft', 'published', 'closed') DEFAULT 'draft',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (lecturer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_course (course_id),
    INDEX idx_due_date (due_date)
);

CREATE TABLE assignment_submissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    assignment_id INT NOT NULL,
    student_id INT NOT NULL,
    submission_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    file_path VARCHAR(255),
    content TEXT,
    submission_link VARCHAR(500),
    status ENUM('submitted', 'graded', 'late') DEFAULT 'submitted',
    score INT,
    feedback TEXT,
    graded_at DATETIME,
    UNIQUE KEY unique_submission (assignment_id, student_id),
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX idx_assignment (assignment_id),
    INDEX idx_status (status)
);
```

## Timetable

### timetable
Course schedule and venue information.

```sql
CREATE TABLE timetable (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    lecturer_id INT,
    day_of_week ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday') NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    venue VARCHAR(100),
    semester INT DEFAULT 1,
    academic_year VARCHAR(20),
    capacity INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (lecturer_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_course (course_id),
    INDEX idx_day (day_of_week),
    INDEX idx_semester (semester)
);
```

## Fee Management

### fees
Student fee records and balances.

```sql
CREATE TABLE fees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    semester INT NOT NULL,
    academic_year VARCHAR(20),
    amount_due DECIMAL(10, 2) NOT NULL,
    amount_paid DECIMAL(10, 2) DEFAULT 0.00,
    amount_outstanding DECIMAL(10, 2) GENERATED ALWAYS AS (amount_due - amount_paid) STORED,
    due_date DATE,
    status ENUM('pending', 'partial', 'paid', 'overdue') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_status (status),
    INDEX idx_semester (semester, academic_year)
);

CREATE TABLE fee_payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fee_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('bank_transfer', 'cash', 'check', 'online') DEFAULT 'bank_transfer',
    payment_reference VARCHAR(100),
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    receipt_number VARCHAR(50),
    processed_by INT,
    status ENUM('pending', 'confirmed', 'failed') DEFAULT 'pending',
    FOREIGN KEY (fee_id) REFERENCES fees(id) ON DELETE CASCADE,
    FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_fee (fee_id),
    INDEX idx_date (payment_date)
);
```

## Notifications

### notifications
System notifications and announcements.

```sql
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    type ENUM('announcement', 'alert', 'reminder', 'deadline', 'grade', 'assignment', 'payment') NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    content_link VARCHAR(255),
    is_read BOOLEAN DEFAULT FALSE,
    read_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_read (is_read),
    INDEX idx_type (type)
);

CREATE TABLE announcements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    author_id INT NOT NULL,
    category ENUM('academic', 'administrative', 'event', 'maintenance', 'financial') DEFAULT 'administrative',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    target_role ENUM('all', 'students', 'lecturers', 'admin') DEFAULT 'all',
    start_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    end_date DATETIME,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_active (is_active),
    INDEX idx_category (category),
    INDEX idx_dates (start_date, end_date)
);
```

## Audit & Logging

### audit_log
System activity tracking for compliance and debugging.

```sql
CREATE TABLE audit_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent VARCHAR(500),
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_timestamp (timestamp)
);
```

## Offline Sync

### offline_sync_queue
Queue for syncing offline changes when connectivity restored.

```sql
CREATE TABLE offline_sync_queue (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    operation_type ENUM('create', 'update', 'delete') NOT NULL,
    entity_type VARCHAR(50) NOT NULL,
    entity_data JSON NOT NULL,
    sync_status ENUM('pending', 'synced', 'failed') DEFAULT 'pending',
    error_message TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    synced_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (sync_status)
);
```

## Sessions & Preferences

### sessions
User session tracking.

```sql
CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent VARCHAR(500),
    last_activity DATETIME DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_expires (expires_at)
);

CREATE TABLE user_preferences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    theme ENUM('light', 'dark') DEFAULT 'light',
    language VARCHAR(10) DEFAULT 'en',
    notifications_enabled BOOLEAN DEFAULT TRUE,
    email_notifications BOOLEAN DEFAULT TRUE,
    two_factor_enabled BOOLEAN DEFAULT FALSE,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## Relationships Summary

```
users (1) ──→ (many) students
users (1) ──→ (many) lecturers
users (1) ──→ (many) sessions

departments (1) ──→ (many) programmes
departments (1) ──→ (many) courses
departments (1) ──→ (many) lecturers

programmes (1) ──→ (many) courses
programmes (1) ──→ (many) students

courses (1) ──→ (many) student_courses
courses (1) ──→ (many) results
courses (1) ──→ (many) assignments
courses (1) ──→ (many) timetable

students (1) ──→ (many) student_courses
students (1) ──→ (many) results
students (1) ──→ (many) assignment_submissions
students (1) ──→ (many) fees

assignments (1) ──→ (many) assignment_submissions

fees (1) ──→ (many) fee_payments
```

## Indexing Strategy

All tables use strategic indexing for performance:
- **Primary Keys:** All tables have INT auto-increment primary keys
- **Foreign Keys:** Indexed for JOIN operations
- **Status Columns:** Indexed for filtering queries
- **Date Columns:** Indexed for range queries
- **Email/Unique Fields:** Unique indexes for constraints

## Query Examples

### Get Student Dashboard Data
```sql
SELECT 
    u.first_name, u.last_name, u.email,
    s.matriculation_number, s.cgpa, s.gpa, s.total_credits,
    p.name AS programme, d.name AS department,
    f.amount_outstanding
FROM students s
JOIN users u ON s.user_id = u.id
JOIN programmes p ON s.programme_id = p.id
JOIN departments d ON s.department_id = d.id
LEFT JOIN fees f ON s.id = f.student_id AND f.status != 'paid'
WHERE s.user_id = ?;
```

### Get Student Courses with Grades
```sql
SELECT 
    c.code, c.title, c.credits,
    sc.grade_letter, sc.grade_point,
    l.first_name, l.last_name
FROM student_courses sc
JOIN courses c ON sc.course_id = c.id
JOIN users l ON c.lecturer_id = l.id
WHERE sc.student_id = ? AND sc.semester = ? AND sc.year = ?;
```

### Get Timetable for Student
```sql
SELECT 
    c.code, c.title,
    l.first_name, l.last_name,
    t.day_of_week, t.start_time, t.end_time, t.venue
FROM timetable t
JOIN courses c ON t.course_id = c.id
JOIN users l ON t.lecturer_id = l.id
JOIN student_courses sc ON c.id = sc.course_id
WHERE sc.student_id = ? AND t.semester = ?
ORDER BY FIELD(t.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'),
          t.start_time;
```

## Maintenance

### Backup
```bash
mysqldump -u root -p atu_student_portal > atu_backup.sql
```

### Regular Maintenance
```sql
-- Optimize tables
OPTIMIZE TABLE users, students, courses, results;

-- Check for orphaned records
SELECT * FROM students WHERE user_id NOT IN (SELECT id FROM users);

-- Archive old records
DELETE FROM audit_log WHERE timestamp < DATE_SUB(NOW(), INTERVAL 1 YEAR);
```

---

**Last Updated:** July 2026
