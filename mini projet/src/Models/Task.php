<?php
namespace App\Models;

use App\Core\Database;

class Task
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($title, $userId, $categoryId = null)
    {
        $stmt = $this->db->prepare("INSERT INTO tasks (title, user_id, category_id) VALUES (?, ?, ?)");
        return $stmt->execute([$title, $userId, $categoryId]);
    }

    public function getAllByUser($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT t.*, c.name as category_name 
             FROM tasks t 
             LEFT JOIN categories c ON t.category_id = c.id 
             WHERE t.user_id = ? 
             ORDER BY t.completed, t.id DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function toggleCompleted($id, $userId)
    {
        $stmt = $this->db->prepare("UPDATE tasks SET completed = NOT completed WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }

    public function delete($id, $userId)
    {
        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }
}
?>