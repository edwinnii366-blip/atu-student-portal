<?php
/**
 * Student Controller
 * Handles student dashboard and operations
 */

class StudentController {
    private $student;
    private $db;

    public function __construct() {
        $this->student = new Student();
        $this->db = Database::getInstance();
    }

    /**
     * Show student dashboard
     */
    public function dashboard() {
        if (!Auth::isLoggedIn()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }

        if (!Auth::hasRole(ROLE_STUDENT)) {
            header('Location: ' . APP_URL . '/dashboard');
            exit;
        }

        $user = Auth::user();
        include VIEWS_PATH . 'student/dashboard.php';
    }

    /**
     * Get student courses API
     */
    public function getCourses() {
        if (!Auth::isLoggedIn() || !Auth::hasRole(ROLE_STUDENT)) {
            http_response_code(403);
            return json_encode(['error' => 'Unauthorized']);
        }

        $user = Auth::user();
        $courses = $this->student->getEnrolledCourses($user['id']);

        header('Content-Type: application/json');
        return json_encode(['success' => true, 'courses' => $courses]);
    }

    /**
     * Register for course
     */
    public function registerCourse() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return json_encode(['error' => 'Method not allowed']);
        }

        if (!Auth::isLoggedIn() || !Auth::hasRole(ROLE_STUDENT)) {
            http_response_code(403);
            return json_encode(['error' => 'Unauthorized']);
        }

        $courseId = isset($_POST['course_id']) ? (int)$_POST['course_id'] : 0;

        if (!$courseId) {
            http_response_code(400);
            return json_encode(['error' => 'Course ID required']);
        }

        $user = Auth::user();
        $result = $this->student->registerCourse($user['id'], $courseId);

        http_response_code($result['success'] ? 200 : 400);
        return json_encode($result);
    }

    /**
     * Drop course
     */
    public function dropCourse() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return json_encode(['error' => 'Method not allowed']);
        }

        if (!Auth::isLoggedIn() || !Auth::hasRole(ROLE_STUDENT)) {
            http_response_code(403);
            return json_encode(['error' => 'Unauthorized']);
        }

        $courseId = isset($_POST['course_id']) ? (int)$_POST['course_id'] : 0;

        if (!$courseId) {
            http_response_code(400);
            return json_encode(['error' => 'Course ID required']);
        }

        $user = Auth::user();
        $result = $this->student->dropCourse($user['id'], $courseId);

        http_response_code($result['success'] ? 200 : 400);
        return json_encode($result);
    }
}
