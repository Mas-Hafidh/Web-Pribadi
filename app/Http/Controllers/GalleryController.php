<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $albums = Gallery::getAllAlbums();
        $selectedAlbum = request()->input('album');
        
        if ($selectedAlbum !== null) {
            $photos = Gallery::getByAlbum($selectedAlbum);
        } else {
            $photos = Gallery::orderBy('created_at', 'desc');
        }
        
        return view('pages.gallery', compact('photos', 'albums', 'selectedAlbum'));
    }
    
    public function show($id)
    {
        $photo = Gallery::findOrFail($id);
        return view('pages.gallery-detail', compact('photo'));
    }
}
