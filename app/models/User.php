<?php
/**
 * User Model
 * Handles user authentication and profile management
 */

class User {
    private $db;
    private $id;
    private $email;
    private $firstName;
    private $lastName;
    private $role;
    private $status;
    private $profilePhoto;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Register new user
     */
    public function register($email, $password, $firstName, $lastName, $phone, $role = ROLE_STUDENT) {
        // Check if email exists
        $this->db->prepare('SELECT id FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        if ($this->db->single()) {
            return ['success' => false, 'error' => 'Email already registered'];
        }

        // Hash password
        $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => PASSWORD_HASH_COST]);

        // Insert user
        $this->db->prepare('INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status) 
                            VALUES (:email, :password, :firstName, :lastName, :phone, :role, :status)');
        $this->db->bind(':email', $email);
        $this->db->bind(':password', $passwordHash);
        $this->db->bind(':firstName', $firstName);
        $this->db->bind(':lastName', $lastName);
        $this->db->bind(':phone', $phone);
        $this->db->bind(':role', $role);
        $this->db->bind(':status', STATUS_ACTIVE);

        if ($this->db->execute()) {
            return ['success' => true, 'id' => $this->db->lastInsertId()];
        }

        return ['success' => false, 'error' => 'Registration failed'];
    }

    /**
     * Authenticate user
     */
    public function authenticate($email, $password) {
        $this->db->prepare('SELECT id, email, password_hash, first_name, last_name, role, status, failed_login_attempts, locked_until 
                            FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        $user = $this->db->single();

        if (!$user) {
            return ['success' => false, 'error' => 'Invalid credentials'];
        }

        // Check if account is locked
        if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
            $minutesLeft = ceil((strtotime($user['locked_until']) - time()) / 60);
            return ['success' => false, 'error' => "Account locked. Try again in $minutesLeft minutes"];
        }

        // Check if account is active
        if ($user['status'] !== STATUS_ACTIVE) {
            return ['success' => false, 'error' => 'Account is not active'];
        }

        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            // Increment failed attempts
            $attempts = $user['failed_login_attempts'] + 1;
            $lockedUntil = null;

            if ($attempts >= MAX_LOGIN_ATTEMPTS) {
                $lockedUntil = date('Y-m-d H:i:s', time() + LOCKOUT_DURATION);
            }

            $this->db->prepare('UPDATE users SET failed_login_attempts = :attempts, locked_until = :lockedUntil WHERE id = :id');
            $this->db->bind(':attempts', $attempts, PDO::PARAM_INT);
            $this->db->bind(':lockedUntil', $lockedUntil);
            $this->db->bind(':id', $user['id'], PDO::PARAM_INT);
            $this->db->execute();

            return ['success' => false, 'error' => 'Invalid credentials'];
        }

        // Reset failed attempts
        $this->db->prepare('UPDATE users SET failed_login_attempts = 0, locked_until = NULL, last_login = NOW() WHERE id = :id');
        $this->db->bind(':id', $user['id'], PDO::PARAM_INT);
        $this->db->execute();

        $this->id = $user['id'];
        $this->email = $user['email'];
        $this->firstName = $user['first_name'];
        $this->lastName = $user['last_name'];
        $this->role = $user['role'];
        $this->status = $user['status'];

        return ['success' => true, 'user' => $this->toArray()];
    }

    /**
     * Get user by ID
     */
    public function getById($id) {
        $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $user = $this->db->single();

        if ($user) {
            $this->id = $user['id'];
            $this->email = $user['email'];
            $this->firstName = $user['first_name'];
            $this->lastName = $user['last_name'];
            $this->role = $user['role'];
            $this->status = $user['status'];
            $this->profilePhoto = $user['profile_photo'];
            return $user;
        }

        return null;
    }

    /**
     * Update user profile
     */
    public function updateProfile($id, $firstName, $lastName, $phone) {
        $this->db->prepare('UPDATE users SET first_name = :firstName, last_name = :lastName, phone = :phone WHERE id = :id');
        $this->db->bind(':firstName', $firstName);
        $this->db->bind(':lastName', $lastName);
        $this->db->bind(':phone', $phone);
        $this->db->bind(':id', $id, PDO::PARAM_INT);

        return $this->db->execute();
    }

    /**
     * Change password
     */
    public function changePassword($id, $oldPassword, $newPassword) {
        // Verify old password
        $this->db->prepare('SELECT password_hash FROM users WHERE id = :id');
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $user = $this->db->single();

        if (!$user || !password_verify($oldPassword, $user['password_hash'])) {
            return ['success' => false, 'error' => 'Current password is incorrect'];
        }

        // Hash new password
        $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => PASSWORD_HASH_COST]);

        $this->db->prepare('UPDATE users SET password_hash = :password WHERE id = :id');
        $this->db->bind(':password', $passwordHash);
        $this->db->bind(':id', $id, PDO::PARAM_INT);

        if ($this->db->execute()) {
            return ['success' => true, 'message' => 'Password changed successfully'];
        }

        return ['success' => false, 'error' => 'Password change failed'];
    }

    /**
     * Convert to array
     */
    public function toArray() {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'role' => $this->role,
            'status' => $this->status,
            'profilePhoto' => $this->profilePhoto
        ];
    }

    // Getters
    public function getId() { return $this->id; }
    public function getEmail() { return $this->email; }
    public function getFirstName() { return $this->firstName; }
    public function getLastName() { return $this->lastName; }
    public function getRole() { return $this->role; }
    public function getStatus() { return $this->status; }
    public function getProfilePhoto() { return $this->profilePhoto; }
}
