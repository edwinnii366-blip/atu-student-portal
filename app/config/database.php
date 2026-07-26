<?php
/**
 * Database Connection Manager
 * Handles all database operations
 */

class Database {
    private static $instance = null;
    private $connection;
    private $stmt;
    private $error;
    private $debug = false;

    private function __construct() {
        $this->debug = APP_DEBUG;
        $this->connect();
    }

    /**
     * Get database instance (Singleton)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Connect to database
     */
    private function connect() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ':' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $options = [
                PDO::ATTR_PERSISTENT => false,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4'
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            
            if ($this->debug) {
                error_log('[Database] Connected successfully');
            }
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            if ($this->debug) {
                error_log('[Database Error] ' . $this->error);
            } else {
                error_log('[Database Error] Connection failed');
            }
            die('Database Connection Error');
        }
    }

    /**
     * Prepare SQL statement
     */
    public function prepare($query) {
        try {
            $this->stmt = $this->connection->prepare($query);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            if ($this->debug) {
                error_log('[Prepare Error] ' . $this->error);
            }
            return false;
        }
        return $this;
    }

    /**
     * Bind parameters to prepared statement
     */
    public function bind($param, $value, $type = PDO::PARAM_STR) {
        try {
            $this->stmt->bindValue($param, $value, $type);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            if ($this->debug) {
                error_log('[Bind Error] ' . $this->error);
            }
            return false;
        }
        return $this;
    }

    /**
     * Execute prepared statement
     */
    public function execute() {
        try {
            return $this->stmt->execute();
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            if ($this->debug) {
                error_log('[Execute Error] ' . $this->error);
            }
            return false;
        }
    }

    /**
     * Get single result
     */
    public function single() {
        $this->execute();
        return $this->stmt->fetch();
    }

    /**
     * Get all results
     */
    public function getAll() {
        $this->execute();
        return $this->stmt->fetchAll();
    }

    /**
     * Get row count
     */
    public function rowCount() {
        return $this->stmt->rowCount();
    }

    /**
     * Get last insert ID
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }

    /**
     * Get connection for direct use
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Get last error
     */
    public function getError() {
        return $this->error;
    }
}
