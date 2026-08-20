<?php
namespace App\Models;

use App\Core\Database;

class Category
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($name, $userId)
    {
        $stmt = $this->db->prepare("INSERT INTO categories (name, user_id) VALUES (?, ?)");
        return $stmt->execute([$name, $userId]);
    }

    public function getAllByUser($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE user_id = ? ORDER BY name");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function delete($id, $userId)
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }
}
?>