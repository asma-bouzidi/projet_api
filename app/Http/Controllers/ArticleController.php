<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // GET tous les articles
    public function index()
    {
        return Article::with('user')->get();
    }

    // GET article par ID
    public function show($id)
    {
        return Article::with('user')->findOrFail($id);
    }

    // POST créer un article
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        return Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => auth()->id()
        ]);
    }

    // PUT update
    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        // optionnel : empêcher modifier article de quelqu’un d'autre
        if ($article->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $article->update($request->only(['title', 'content']));

        return $article;
    }

    // DELETE
    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        if ($article->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $article->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
