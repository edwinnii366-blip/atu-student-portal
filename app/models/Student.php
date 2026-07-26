<?php
/**
 * Student Model
 * Handles student-specific operations
 */

class Student {
    private $db;
    private $id;
    private $userId;
    private $matriculationNumber;
    private $programmeId;
    private $departmentId;
    private $yearOfStudy;
    private $semester;
    private $cgpa;
    private $gpa;
    private $totalCredits;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get student by user ID
     */
    public function getByUserId($userId) {
        $this->db->prepare('SELECT s.*, u.email, u.first_name, u.last_name, u.phone, u.profile_photo,
                                   p.name as programme_name, d.name as department_name
                            FROM students s
                            JOIN users u ON s.user_id = u.id
                            JOIN programmes p ON s.programme_id = p.id
                            JOIN departments d ON s.department_id = d.id
                            WHERE s.user_id = :userId');
        $this->db->bind(':userId', $userId, PDO::PARAM_INT);
        $student = $this->db->single();

        if ($student) {
            $this->id = $student['id'];
            $this->userId = $student['user_id'];
            $this->matriculationNumber = $student['matriculation_number'];
            $this->programmeId = $student['programme_id'];
            $this->departmentId = $student['department_id'];
            $this->yearOfStudy = $student['year_of_study'];
            $this->semester = $student['semester'];
            $this->cgpa = $student['cgpa'];
            $this->gpa = $student['gpa'];
            $this->totalCredits = $student['total_credits'];
        }

        return $student;
    }

    /**
     * Get student dashboard data
     */
    public function getDashboardData($userId) {
        $student = $this->getByUserId($userId);
        if (!$student) return null;

        // Get enrolled courses
        $this->db->prepare('SELECT c.id, c.code, c.title, c.credits, c.lecturer_id,
                                   u.first_name as lecturer_first, u.last_name as lecturer_last,
                                   sc.grade_letter, sc.grade_point
                            FROM student_courses sc
                            JOIN courses c ON sc.course_id = c.id
                            LEFT JOIN users u ON c.lecturer_id = u.id
                            WHERE sc.student_id = :studentId AND sc.semester = :semester
                            AND sc.status = :status');
        $this->db->bind(':studentId', $this->id, PDO::PARAM_INT);
        $this->db->bind(':semester', $this->semester, PDO::PARAM_INT);
        $this->db->bind(':status', REG_REGISTERED);
        $courses = $this->db->getAll();

        // Get fee information
        $this->db->prepare('SELECT * FROM fees WHERE student_id = :studentId AND status != :paid');
        $this->db->bind(':studentId', $this->id, PDO::PARAM_INT);
        $this->db->bind(':paid', FEE_PAID);
        $fees = $this->db->getAll();

        // Get pending notifications
        $this->db->prepare('SELECT * FROM notifications WHERE user_id = :userId AND is_read = 0 LIMIT 5');
        $this->db->bind(':userId', $userId, PDO::PARAM_INT);
        $notifications = $this->db->getAll();

        return [
            'student' => $student,
            'courses' => $courses,
            'fees' => $fees,
            'notifications' => $notifications
        ];
    }

    /**
     * Get enrolled courses
     */
    public function getEnrolledCourses($userId, $semester = null) {
        $student = $this->getByUserId($userId);
        if (!$student) return [];

        if ($semester === null) {
            $semester = $this->semester;
        }

        $this->db->prepare('SELECT c.*, sc.grade_letter, sc.grade_point, sc.status,
                                   u.first_name as lecturer_first, u.last_name as lecturer_last
                            FROM student_courses sc
                            JOIN courses c ON sc.course_id = c.id
                            LEFT JOIN users u ON c.lecturer_id = u.id
                            WHERE sc.student_id = :studentId AND sc.semester = :semester
                            ORDER BY c.code');
        $this->db->bind(':studentId', $this->id, PDO::PARAM_INT);
        $this->db->bind(':semester', $semester, PDO::PARAM_INT);

        return $this->db->getAll();
    }

    /**
     * Register for course
     */
    public function registerCourse($userId, $courseId) {
        $student = $this->getByUserId($userId);
        if (!$student) return ['success' => false, 'error' => 'Student not found'];

        // Check if already registered
        $this->db->prepare('SELECT id FROM student_courses WHERE student_id = :studentId AND course_id = :courseId AND semester = :semester');
        $this->db->bind(':studentId', $this->id, PDO::PARAM_INT);
        $this->db->bind(':courseId', $courseId, PDO::PARAM_INT);
        $this->db->bind(':semester', $this->semester, PDO::PARAM_INT);
        if ($this->db->single()) {
            return ['success' => false, 'error' => 'Already registered for this course'];
        }

        // Check credit limit
        $this->db->prepare('SELECT SUM(c.credits) as total_credits FROM student_courses sc
                            JOIN courses c ON sc.course_id = c.id
                            WHERE sc.student_id = :studentId AND sc.semester = :semester AND sc.status = :status');
        $this->db->bind(':studentId', $this->id, PDO::PARAM_INT);
        $this->db->bind(':semester', $this->semester, PDO::PARAM_INT);
        $this->db->bind(':status', REG_REGISTERED);
        $result = $this->db->single();
        $totalCredits = $result['total_credits'] ?? 0;

        // Get course credits
        $this->db->prepare('SELECT credits FROM courses WHERE id = :courseId');
        $this->db->bind(':courseId', $courseId, PDO::PARAM_INT);
        $course = $this->db->single();

        if ($totalCredits + $course['credits'] > MAX_CREDITS_PER_SEMESTER) {
            return ['success' => false, 'error' => 'Credit limit exceeded'];
        }

        // Register course
        $this->db->prepare('INSERT INTO student_courses (student_id, course_id, semester, year, status)
                            VALUES (:studentId, :courseId, :semester, :year, :status)');
        $this->db->bind(':studentId', $this->id, PDO::PARAM_INT);
        $this->db->bind(':courseId', $courseId, PDO::PARAM_INT);
        $this->db->bind(':semester', $this->semester, PDO::PARAM_INT);
        $this->db->bind(':year', date('Y'), PDO::PARAM_INT);
        $this->db->bind(':status', REG_REGISTERED);

        if ($this->db->execute()) {
            return ['success' => true, 'message' => 'Course registered successfully'];
        }

        return ['success' => false, 'error' => 'Registration failed'];
    }

    /**
     * Drop course
     */
    public function dropCourse($userId, $courseId) {
        $student = $this->getByUserId($userId);
        if (!$student) return ['success' => false, 'error' => 'Student not found'];

        $this->db->prepare('UPDATE student_courses SET status = :status 
                            WHERE student_id = :studentId AND course_id = :courseId AND semester = :semester');
        $this->db->bind(':status', REG_DROPPED);
        $this->db->bind(':studentId', $this->id, PDO::PARAM_INT);
        $this->db->bind(':courseId', $courseId, PDO::PARAM_INT);
        $this->db->bind(':semester', $this->semester, PDO::PARAM_INT);

        if ($this->db->execute()) {
            return ['success' => true, 'message' => 'Course dropped successfully'];
        }

        return ['success' => false, 'error' => 'Drop failed'];
    }

    /**
     * Calculate GPA and CGPA
     */
    public function calculateGPA($userId) {
        $student = $this->getByUserId($userId);
        if (!$student) return null;

        // Get all completed courses with grades
        $this->db->prepare('SELECT c.credits, sc.grade_point FROM student_courses sc
                            JOIN courses c ON sc.course_id = c.id
                            WHERE sc.student_id = :studentId AND sc.grade_point IS NOT NULL
                            AND sc.status = :status');
        $this->db->bind(':studentId', $this->id, PDO::PARAM_INT);
        $this->db->bind(':status', REG_COMPLETED);
        $courses = $this->db->getAll();

        if (empty($courses)) {
            return ['gpa' => 0, 'cgpa' => 0];
        }

        $totalPoints = 0;
        $totalCredits = 0;

        foreach ($courses as $course) {
            $totalPoints += $course['grade_point'] * $course['credits'];
            $totalCredits += $course['credits'];
        }

        $cgpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;

        // Update student record
        $this->db->prepare('UPDATE students SET cgpa = :cgpa WHERE id = :studentId');
        $this->db->bind(':cgpa', $cgpa);
        $this->db->bind(':studentId', $this->id, PDO::PARAM_INT);
        $this->db->execute();

        return ['gpa' => $cgpa, 'cgpa' => $cgpa];
    }

    // Getters
    public function getId() { return $this->id; }
    public function getUserId() { return $this->userId; }
    public function getMatriculationNumber() { return $this->matriculationNumber; }
    public function getProgrammeId() { return $this->programmeId; }
    public function getDepartmentId() { return $this->departmentId; }
    public function getYearOfStudy() { return $this->yearOfStudy; }
    public function getSemester() { return $this->semester; }
    public function getCGPA() { return $this->cgpa; }
    public function getGPA() { return $this->gpa; }
    public function getTotalCredits() { return $this->totalCredits; }
}
