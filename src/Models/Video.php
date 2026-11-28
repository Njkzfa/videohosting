<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Video {
    private $conn;
    private $table_name = "videos";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($title, $description, $filePath, $userId, $categoryId) {
        $query = "INSERT INTO " . $this->table_name . " (title, description, file_path, user_id, category_id) VALUES (:title, :description, :file_path, :user_id, :category_id)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':file_path', $filePath);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':category_id', $categoryId);

        return $stmt->execute();
    }

    public function getAll() {
        $query = "SELECT v.*, u.username, c.name as category_name 
                  FROM " . $this->table_name . " v 
                  JOIN users u ON v.user_id = u.id 
                  LEFT JOIN categories c ON v.category_id = c.id
                  ORDER BY v.uploaded_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>