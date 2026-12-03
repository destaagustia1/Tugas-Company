<?php
namespace App\Http\Controllers;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index() { $articles = Article::all(); return view('articles.index', compact('articles')); }

    public function show(Article $article) { return view('articles.show', compact('article')); }

    public function create() { return view('articles.create'); }

    public function store(Request $request) { 
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . Str::slug($request->title) . '.jpg';
            $request->file('image')->move(public_path('images'), $filename);
            $validated['image'] = pathinfo($filename, PATHINFO_FILENAME);
        } else {
            $validated['image'] = '-';
        }

        Article::create($validated); 
        return redirect()->route('articles.index')->with('success','Artikel ditambah!'); 
    }

    public function edit(Article $article) { return view('articles.edit', compact('article')); }

    public function update(Request $request, Article $article) { 
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($article->image && $article->image !== '-' && file_exists(public_path('images/'.$article->image.'.jpg'))) {
                unlink(public_path('images/'.$article->image.'.jpg'));
            }
            $filename = time() . '_' . Str::slug($request->title) . '.jpg';
            $request->file('image')->move(public_path('images'), $filename);
            $validated['image'] = pathinfo($filename, PATHINFO_FILENAME);
        } else {
            unset($validated['image']);
        }

        $article->update($validated); 
        return redirect()->route('articles.index')->with('success','Artikel diupdate!'); 
    }

    public function destroy(Article $article) { 
        if ($article->image && $article->image !== '-' && file_exists(public_path('images/'.$article->image.'.jpg'))) {
            unlink(public_path('images/'.$article->image.'.jpg'));
        }
        $article->delete(); 
        return redirect()->route('articles.index')->with('success','Artikel dihapus!'); 
    }
}