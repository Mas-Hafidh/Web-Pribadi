<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }
    
    public function playground()
    {
        return view('pages.playground');
    }
    
    public function contact()
    {
        return view('pages.contact');
    }
}
