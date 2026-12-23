<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $jsonPath = public_path('articles.json');

        $articles = [];
        if (file_exists($jsonPath)) {
            $jsonContent = file_get_contents($jsonPath);
            $articles = json_decode($jsonContent, true) ?? [];
        }

        return view('home', ['articles' => $articles]);
    }

    public function gallery($id)
    {
        $jsonPath = public_path('articles.json');

        $article = null;
        if (file_exists($jsonPath)) {
            $articles = json_decode(file_get_contents($jsonPath), true) ?? [];
            $article = $articles[$id] ?? null;
        }

        if (!$article) {
            abort(404, 'Статья не найдена');
        }

        return view('gallery', ['article' => $article]);
    }
}
