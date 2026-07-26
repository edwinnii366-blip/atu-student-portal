<?php
/**
 * Auth Controller
 * Handles login, logout, and authentication
 */

class AuthController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    /**
     * Show login page
     */
    public function login() {
        if (Auth::isLoggedIn()) {
            header('Location: ' . APP_URL . '/dashboard');
            exit;
        }
        include VIEWS_PATH . 'auth/login.php';
    }

    /**
     * Handle login POST request
     */
    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return json_encode(['error' => 'Method not allowed']);
        }

        $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        // Validate input
        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Email and password are required';
            header('Location: ' . APP_URL . '/login');
            exit;
        }

        // Authenticate user
        $result = $this->user->authenticate($email, $password);

        if ($result['success']) {
            Auth::login($result['user']);
            
            // Redirect based on role
            switch ($result['user']['role']) {
                case ROLE_ADMIN:
                    header('Location: ' . APP_URL . '/admin/dashboard');
                    break;
                case ROLE_LECTURER:
                    header('Location: ' . APP_URL . '/lecturer/dashboard');
                    break;
                case ROLE_STUDENT:
                default:
                    header('Location: ' . APP_URL . '/dashboard');
                    break;
            }
        } else {
            $_SESSION['error'] = $result['error'];
            header('Location: ' . APP_URL . '/login');
        }
        exit;
    }

    /**
     * Handle logout
     */
    public function logout() {
        Auth::logout();
        header('Location: ' . APP_URL . '/login');
        exit;
    }
}
