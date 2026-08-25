<?php
require_once __DIR__ . '/../../config/database.php';

abstract class BaseModel {
    protected PDO $db;

    public function __construct() {
        $conn = new Database();
        $this->db = $conn->conectar();
    }
}
