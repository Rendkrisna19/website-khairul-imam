<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function berita()
    {
        // Ambil artikel terbaru, 6 per halaman
        $posts = Article::latest('published_at')->paginate(6);
        return view('berita.index', compact('posts'));
    }
}