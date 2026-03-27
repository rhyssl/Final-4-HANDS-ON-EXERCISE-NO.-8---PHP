<?php
class Faculty {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        return $this->conn->query("
            INSERT INTO faculty 
            (fname, mname, lname, age, gender, address, position, salary)
            VALUES 
            ('{$data['fname']}', '{$data['mname']}', '{$data['lname']}', 
             '{$data['age']}', '{$data['gender']}', '{$data['address']}', 
             '{$data['position']}', '{$data['salary']}')
        ");
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM faculty");
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM faculty WHERE id=$id");
    }
}
?>