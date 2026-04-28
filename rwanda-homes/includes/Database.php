<?php
/**
 * Rwanda Homes - Database Connection Class
 * Handles all database operations using MySQLi
 */

class Database {
    private static $instance = null;
    private $connection;
    private $host = DB_HOST;
    private $user = DB_USER;
    private $password = DB_PASSWORD;
    private $database = DB_NAME;

    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct() {
        $this->connection = new mysqli($this->host, $this->user, $this->password, $this->database);
        
        // Check connection
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }

        // Set charset
        $this->connection->set_charset("utf8mb4");
    }

    /**
     * Get singleton instance of database connection
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get mysqli connection
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Execute query with parameters (prepared statement)
     */
    public function query($sql, $params = [], $types = "") {
        $stmt = $this->connection->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Query preparation failed: " . $this->connection->error);
        }

        if (!empty($params) && !empty($types)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        
        return $stmt;
    }

    /**
     * Get single row
     */
    public function getRow($sql, $params = [], $types = "") {
        $stmt = $this->query($sql, $params, $types);
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Get multiple rows
     */
    public function getRows($sql, $params = [], $types = "") {
        $stmt = $this->query($sql, $params, $types);
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Insert record
     */
    public function insert($table, $data) {
        $columns = array_keys($data);
        $values = array_values($data);
        $placeholders = array_fill(0, count($data), '?');
        
        $sql = "INSERT INTO $table (" . implode(',', $columns) . ") VALUES (" . implode(',', $placeholders) . ")";
        
        $types = $this->getTypes($values);
        $stmt = $this->query($sql, $values, $types);
        
        return $this->connection->insert_id;
    }

    /**
     * Update record
     */
    public function update($table, $data, $where, $whereParams = [], $whereTypes = "") {
        $set = [];
        $values = [];
        
        foreach ($data as $column => $value) {
            $set[] = "$column = ?";
            $values[] = $value;
        }
        
        $values = array_merge($values, $whereParams);
        $types = $this->getTypes($values);
        
        $sql = "UPDATE $table SET " . implode(', ', $set) . " WHERE $where";
        $stmt = $this->query($sql, $values, $types);
        
        return $stmt->affected_rows;
    }

    /**
     * Delete record
     */
    public function delete($table, $where, $params = [], $types = "") {
        $sql = "DELETE FROM $table WHERE $where";
        $stmt = $this->query($sql, $params, $types);
        return $stmt->affected_rows;
    }

    /**
     * Count records
     */
    public function count($table, $where = "", $params = [], $types = "") {
        $sql = "SELECT COUNT(*) as count FROM $table";
        if ($where) {
            $sql .= " WHERE $where";
        }
        
        $result = $this->getRow($sql, $params, $types);
        return $result['count'];
    }

    /**
     * Determine types for bind_param
     */
    private function getTypes($values) {
        $types = "";
        foreach ($values as $value) {
            if (is_int($value)) {
                $types .= "i";
            } elseif (is_float($value)) {
                $types .= "d";
            } else {
                $types .= "s";
            }
        }
        return $types;
    }

    /**
     * Close connection
     */
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }

    /**
     * Prevent cloning
     */
    private function __clone() {}

    /**
     * Prevent unserializing
     */
    public function __wakeup() {}
}

// Create singleton instance
$db = Database::getInstance();
?>
