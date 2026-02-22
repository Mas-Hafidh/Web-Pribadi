<?php

namespace App\Models;

class Writing
{
    protected $table = 'writings';
    
    public static function all()
    {
        $stmt = db()->query("SELECT * FROM writings ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    public static function published()
    {
        return new static;
    }
    
    public function get()
    {
        $stmt = db()->query("SELECT * FROM writings WHERE is_draft = 0 AND is_private = 0 ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    public function orderBy($column, $direction = 'ASC')
    {
        return $this;
    }
    
    public static function find($id)
    {
        $stmt = db()->prepare("SELECT * FROM writings WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public static function findOrFail($id)
    {
        $writing = self::find($id);
        if (!$writing) {
            http_response_code(404);
            die("Writing not found");
        }
        return $writing;
    }
    
    public static function create($data)
    {
        $stmt = db()->prepare("INSERT INTO writings (title, summary, content, featured_image, is_draft, is_private, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            $data['title'],
            $data['summary'] ?? null,
            $data['content'],
            $data['featured_image'] ?? null,
            $data['is_draft'] ? 1 : 0,
            $data['is_private'] ? 1 : 0
        ]);
        return db()->lastInsertId();
    }
    
    public static function update($id, $data)
    {
        $stmt = db()->prepare("UPDATE writings SET title = ?, summary = ?, content = ?, featured_image = ?, is_draft = ?, is_private = ?, updated_at = NOW() WHERE id = ?");
        return $stmt->execute([
            $data['title'],
            $data['summary'] ?? null,
            $data['content'],
            $data['featured_image'] ?? null,
            $data['is_draft'] ? 1 : 0,
            $data['is_private'] ? 1 : 0,
            $id
        ]);
    }
    
    public static function delete($id)
    {
        $stmt = db()->prepare("DELETE FROM writings WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public static function count()
    {
        $stmt = db()->query("SELECT COUNT(*) as total FROM writings");
        return $stmt->fetch()->total;
    }
}
