<?php
/**
 * Main Application Entry Point
 * index.php - Router for all requests
 */

// Start session
session_start();

// Load configuration
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/config/constants.php';
require_once __DIR__ . '/app/config/database.php';

// Load helpers
require_once __DIR__ . '/app/helpers/validation.php';
require_once __DIR__ . '/app/helpers/encryption.php';
require_once __DIR__ . '/app/helpers/utility.php';

// Load middleware
require_once __DIR__ . '/app/middleware/Auth.php';

// Load models
require_once __DIR__ . '/app/models/User.php';
require_once __DIR__ . '/app/models/Student.php';

// Load controllers
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/StudentController.php';

// Get request URL
$request = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'login';
$request = filter_var($request, FILTER_SANITIZE_URL);

// Parse request
$parts = explode('/', $request);
$route = array_shift($parts);
$subRoute = array_shift($parts) ?? null;
$id = array_shift($parts) ?? null;

// Set default page title
$pageTitle = 'ATU Student Portal';

// Router
switch ($route) {
    case '':
    case 'dashboard':
        if (Auth::isLoggedIn()) {
            $user = Auth::user();
            if ($user['role'] === ROLE_STUDENT) {
                $controller = new StudentController();
                $controller->dashboard();
            } elseif ($user['role'] === ROLE_ADMIN) {
                // Redirect to admin dashboard
                header('Location: ' . APP_URL . '/admin/dashboard');
            } elseif ($user['role'] === ROLE_LECTURER) {
                // Redirect to lecturer dashboard
                header('Location: ' . APP_URL . '/lecturer/dashboard');
            }
        } else {
            header('Location: ' . APP_URL . '/login');
        }
        break;

    case 'login':
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->handleLogin();
        } else {
            $controller->login();
        }
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'student':
        if (!Auth::isLoggedIn() || !Auth::hasRole(ROLE_STUDENT)) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
        
        $controller = new StudentController();
        
        switch ($subRoute) {
            case 'courses':
                // Show courses page
                $pageTitle = 'My Courses';
                include VIEWS_PATH . 'student/courses.php';
                break;
            case 'results':
                $pageTitle = 'Results';
                include VIEWS_PATH . 'student/results.php';
                break;
            case 'assignments':
                $pageTitle = 'Assignments';
                include VIEWS_PATH . 'student/assignments.php';
                break;
            case 'timetable':
                $pageTitle = 'Timetable';
                include VIEWS_PATH . 'student/timetable.php';
                break;
            case 'lecturers':
                $pageTitle = 'Lecturers';
                include VIEWS_PATH . 'student/lecturers.php';
                break;
            case 'fees':
                $pageTitle = 'Fees';
                include VIEWS_PATH . 'student/fees.php';
                break;
            case 'notifications':
                $pageTitle = 'Notifications';
                include VIEWS_PATH . 'student/notifications.php';
                break;
            default:
                http_response_code(404);
                echo '404 - Page Not Found';
        }
        break;

    case 'api':
        // API requests
        header('Content-Type: application/json');
        
        switch ($subRoute) {
            case 'auth':
                $controller = new AuthController();
                switch ($id) {
                    case 'login':
                        echo $controller->handleLogin();
                        break;
                    default:
                        http_response_code(404);
                        echo json_encode(['error' => 'Not found']);
                }
                break;

            case 'student':
                if (!Auth::isLoggedIn() || !Auth::hasRole(ROLE_STUDENT)) {
                    http_response_code(403);
                    echo json_encode(['error' => 'Unauthorized']);
                    break;
                }
                
                $controller = new StudentController();
                switch ($id) {
                    case 'courses':
                        echo $controller->getCourses();
                        break;
                    case 'register-course':
                        echo $controller->registerCourse();
                        break;
                    case 'drop-course':
                        echo $controller->dropCourse();
                        break;
                    default:
                        http_response_code(404);
                        echo json_encode(['error' => 'Not found']);
                }
                break;

            default:
                http_response_code(404);
                echo json_encode(['error' => 'API endpoint not found']);
        }
        break;

    case 'profile':
        if (!Auth::isLoggedIn()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
        $pageTitle = 'My Profile';
        include VIEWS_PATH . 'profile.php';
        break;

    case 'settings':
        if (!Auth::isLoggedIn()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
        $pageTitle = 'Settings';
        include VIEWS_PATH . 'settings.php';
        break;

    default:
        http_response_code(404);
        include VIEWS_PATH . '404.php';
        break;
}
