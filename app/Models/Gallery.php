<?php

namespace App\Models;

class Gallery
{
    protected $table = 'gallery';
    
    public static function all()
    {
        $stmt = db()->query("SELECT * FROM gallery ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    public static function orderBy($column, $direction = 'ASC')
    {
        $stmt = db()->query("SELECT * FROM gallery ORDER BY $column $direction");
        return $stmt->fetchAll();
    }
    
    public function get()
    {
        return self::all();
    }
    
    public static function find($id)
    {
        $stmt = db()->prepare("SELECT * FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public static function findOrFail($id)
    {
        $gallery = self::find($id);
        if (!$gallery) {
            http_response_code(404);
            die("Gallery item not found");
        }
        return $gallery;
    }
    
    public static function create($data)
    {
        $stmt = db()->prepare("INSERT INTO gallery (filename, album_name, title, description, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([
            $data['filename'],
            $data['album_name'] ?? null,
            $data['title'] ?? null,
            $data['description'] ?? null
        ]);
        return db()->lastInsertId();
    }
    
    public static function delete($id)
    {
        $stmt = db()->prepare("DELETE FROM gallery WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public static function count()
    {
        $stmt = db()->query("SELECT COUNT(*) as total FROM gallery");
        return $stmt->fetch()->total;
    }
    
    public static function getAllAlbums()
    {
        $stmt = db()->query("SELECT DISTINCT album_name FROM gallery WHERE album_name IS NOT NULL ORDER BY album_name ASC");
        return $stmt->fetchAll();
    }
    
    public static function getByAlbum($albumName)
    {
        if ($albumName === null || $albumName === '') {
            $stmt = db()->query("SELECT * FROM gallery WHERE album_name IS NULL ORDER BY created_at DESC");
        } else {
            $stmt = db()->prepare("SELECT * FROM gallery WHERE album_name = ? ORDER BY created_at DESC");
            $stmt->execute([$albumName]);
        }
        return $stmt->fetchAll();
    }
}
