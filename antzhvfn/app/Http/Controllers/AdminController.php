<?php

namespace App\Http\Controllers;

use App\Models\Writing;
use App\Models\Gallery;

class AdminController extends Controller
{
    // Login
    public function loginForm()
    {
        if (Session::has('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }
    
    public function login()
    {
        $username = request()->input('username');
        $password = request()->input('password');
        
        // Simple authentication (ganti dengan hash di production)
        if ($username === 'admin' && $password === 'antzhvfn2024') {
            Session::put('admin_logged_in', true);
            return redirect()->route('admin.dashboard');
        }
        
        $_SESSION['error'] = 'Username atau password salah';
        return redirect()->back();
    }
    
    public function logout()
    {
        Session::forget('admin_logged_in');
        return redirect()->route('admin.login');
    }
    
    // Dashboard
    public function dashboard()
    {
        $totalWritings = Writing::count();
        
        // Count published
        $stmt = db()->query("SELECT COUNT(*) as total FROM writings WHERE is_draft = 0 AND is_private = 0");
        $publishedWritings = $stmt->fetch()->total;
        
        $totalPhotos = Gallery::count();
        
        return view('admin.dashboard', compact('totalWritings', 'publishedWritings', 'totalPhotos'));
    }
    
    // Writings Management
    public function writings()
    {
        $writings = Writing::all();
        return view('admin.writings', compact('writings'));
    }
    
    public function createWriting()
    {
        return view('admin.writing-form');
    }
    
    public function storeWriting()
    {
        $title = request()->input('title');
        $summary = request()->input('summary');
        $content = request()->input('content');
        $is_draft = request()->has('is_draft');
        $is_private = request()->has('is_private');
        
        $featured_image = null;
        if (request()->hasFile('featured_image')) {
            $file = request()->file('featured_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(BASE_PATH . '/public/uploads/writings', $filename);
            $featured_image = $filename;
        }
        
        Writing::create([
            'title' => $title,
            'summary' => $summary,
            'content' => $content,
            'featured_image' => $featured_image,
            'is_draft' => $is_draft,
            'is_private' => $is_private,
        ]);
        
        $_SESSION['success'] = 'Tulisan berhasil dibuat';
        return redirect()->route('admin.writings');
    }
    
    public function editWriting($id)
    {
        $writing = Writing::findOrFail($id);
        return view('admin.writing-form', compact('writing'));
    }
    
    public function updateWriting($id)
    {
        $writing = Writing::findOrFail($id);
        
        $title = request()->input('title');
        $summary = request()->input('summary');
        $content = request()->input('content');
        $is_draft = request()->has('is_draft');
        $is_private = request()->has('is_private');
        
        $featured_image = $writing->featured_image;
        if (request()->hasFile('featured_image')) {
            // Hapus gambar lama jika ada
            if ($writing->featured_image) {
                $oldPath = BASE_PATH . '/public/uploads/writings/' . $writing->featured_image;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            $file = request()->file('featured_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(BASE_PATH . '/public/uploads/writings', $filename);
            $featured_image = $filename;
        }
        
        Writing::update($id, [
            'title' => $title,
            'summary' => $summary,
            'content' => $content,
            'featured_image' => $featured_image,
            'is_draft' => $is_draft,
            'is_private' => $is_private,
        ]);
        
        $_SESSION['success'] = 'Tulisan berhasil diperbarui';
        return redirect()->route('admin.writings');
    }
    
    public function deleteWriting($id)
    {
        Writing::delete($id);
        
        $_SESSION['success'] = 'Tulisan berhasil dihapus';
        return redirect()->route('admin.writings');
    }
    
    // Gallery Management
    public function gallery()
    {
        $photos = Gallery::all();
        return view('admin.gallery', compact('photos'));
    }
    
    public function uploadGallery()
    {
        if (request()->hasFile('photo')) {
            $file = request()->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(BASE_PATH . '/public/uploads/gallery', $filename);
            
            Gallery::create([
                'filename' => $filename,
                'album_name' => request()->input('album_name'),
                'title' => request()->input('title'),
                'description' => request()->input('description'),
            ]);
            
            $_SESSION['success'] = 'Foto berhasil diupload';
            return redirect()->route('admin.gallery');
        }
        
        $_SESSION['error'] = 'Gagal upload foto';
        return redirect()->back();
    }
    
    public function deleteGallery($id)
    {
        $photo = Gallery::findOrFail($id);
        
        // Hapus file fisik
        $filepath = BASE_PATH . '/public/uploads/gallery/' . $photo->filename;
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        
        Gallery::delete($id);
        
        $_SESSION['success'] = 'Foto berhasil dihapus';
        return redirect()->route('admin.gallery');
    }
}
