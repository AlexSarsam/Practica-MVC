<?php

require_once __DIR__ . '/../config/Database.php';

class Post {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }


    public function all() {
        $stmt = $this->db->query("SELECT * FROM posts ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function allPublished() {
        $stmt = $this->db->query("SELECT * FROM posts WHERE status = 'published' ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    public function store($title, $content, $userId, $status = 'published', $image = null) {
        $sql = "INSERT INTO posts (title, content, user_id, status, image) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$title, $content, $userId, $status, $image]);
        return $this->db->lastInsertId();
    }

    public function update($id, $title, $content, $status = 'published', $image = null) {
        if ($image) {
            
            $sql = "UPDATE posts SET title = ?, content = ?, status = ?, image = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$title, $content, $status, $image, $id]);
        } else {
            
            $sql = "UPDATE posts SET title = ?, content = ?, status = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$title, $content, $status, $id]);
        }
    }

    public function setStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE posts SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }


    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
    }
}
?>