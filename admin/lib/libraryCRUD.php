<?php
class CRUDLibrary {
    private $conn;

    // Constructor: Establish PDO connection
    public function __construct($servername = "localhost", $username = "root", $password = "", $database = "e-commerce_php") {
        try {
            $this->conn = new PDO("mysql:host=$servername;dbname=$database;charset=utf8", $username, $password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    // Create a new record
    public function create($table, $data) {
        $columns = implode(", ", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    // Read records from a table with optional WHERE conditions
    public function read($table, $where = [], $params = []) {
        $sql = "SELECT * FROM $table";

        if (!empty($where) && is_array($where)) {
            $conditions = [];
            foreach ($where as $column => $value) {
                $conditions[] = "$column = :$column";
                $params[":$column"] = $value;
            }
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Read a single record
    public function readOne($table, $where, $params) {
        $sql = "SELECT * FROM $table WHERE $where LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update a record
    public function update($table, $data, $where) {
        $setClause = implode(" = ?, ", array_keys($data)) . " = ?";
        $values = array_values($data);

        $whereClause = [];
        $whereParams = [];
        foreach ($where as $column => $value) {
            $whereClause[] = "$column = ?";
            $whereParams[] = $value;
        }

        $sql = "UPDATE $table SET $setClause WHERE " . implode(" AND ", $whereClause);
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(array_merge($values, $whereParams));
    }

    // Delete a record
    public function delete($table, $where) {
        $whereClause = [];
        $whereParams = [];
        foreach ($where as $column => $value) {
            $whereClause[] = "$column = ?";
            $whereParams[] = $value;
        }

        $sql = "DELETE FROM $table WHERE " . implode(" AND ", $whereClause);
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($whereParams);
    }
}
?>
