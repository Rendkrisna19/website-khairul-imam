<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article; // Pastikan Model Article di-import

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 artikel terbaru untuk ditampilkan di komponen news-latest
        $posts = Article::latest('published_at')->take(3)->get();

        // Kirim variabel $posts ke view 'welcome'
        return view('welcome', compact('posts'));
    }
}