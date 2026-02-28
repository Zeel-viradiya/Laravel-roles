<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ArticleController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new middleware('permission:view article', only: ['index']),
            new middleware('permission:edit article', only: ['edit']),
            new middleware('permission:create article', only: ['create']),
            new middleware('permission:delete article', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::orderBy('created_at', 'DESC')->paginate(20);
        return view('articles.list', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $valid = $request->validate([
            'title' => 'required|unique:articles|min:3',
            'text' => 'required',


        ]);

        if ($valid) {
            Article::create(['title' => $request->title, 'text' => $request->text, 'author' => $request->author]);


            return redirect()->route('articles.index')->with('success', 'Article added successfully');
        } else {
            return redirect()->route('articles.create')->withInput()->withErrors($valid);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::findOrFail($id);

        return view('articles.edit', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        // $id= $request->id;
        $valid = $request->validate([
            'title' => 'required|unique:articles|min:3',
            'text' => 'required',
        ]);

        if ($valid) {
            $article = Article::findOrFail($request->id);
            $article->title = $request->title;
            $article->text = $request->text;
            $article->author = $request->author;
            $article->save();


            return redirect()->route('articles.index')->with('success', 'article updated successfully');
        } else {
            return redirect()->route('articles.create')->withInput()->withErrors($valid);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {

        $id = $request->id;

        $article = Article::find($id);

        if ($article == null) {

            session()->flash('error', 'Article Not Found');
            return response()->json([
                'status' => false,

            ]);
        }
        $article->delete();

        session()->flash('success', 'Article Deleted Successfully');
        return response()->json([
            'status' => true,

        ]);
    }
}
