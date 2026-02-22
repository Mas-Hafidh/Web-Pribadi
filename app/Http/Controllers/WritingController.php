<?php

namespace App\Http\Controllers;

use App\Models\Writing;

class WritingController extends Controller
{
    public function index()
    {
        $writings = Writing::published()->get();
        
        return view('pages.writings', compact('writings'));
    }
    
    public function show($id)
    {
        $writing = Writing::findOrFail($id);
        
        // Check if published
        if ($writing->is_draft || $writing->is_private) {
            http_response_code(404);
            die("Writing not found");
        }
        
        return view('pages.writing-detail', compact('writing'));
    }
}
