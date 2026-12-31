<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::orderBy('created_at', 'desc')->get();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        $tags = Tag::all();
        return view('articles.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tags' => 'array',
        ]);

        $article = Article::create($request->only('title', 'description'));
        $article->tags()->sync($request->tags ?? []);

        return redirect()->route('articles.index')->with('success', 'Articolo creato');
    }

    public function show(Article $article)
    {
        $article->load('tags');
        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $tags = Tag::all();
        $article->load('tags');
        return view('articles.edit', compact('article', 'tags'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tags' => 'array',
        ]);

        $article->update($request->only('title', 'description'));
        $article->tags()->sync($request->tags ?? []);

        return redirect()->route('articles.index')->with('success', 'Articolo aggiornato');
    }
}
