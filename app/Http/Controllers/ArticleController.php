<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
	public function index()
	{
		$articles = Article::orderBy('name')->paginate(15);
		return view('agent.articles.index', compact('articles'));
	}

	public function create()
	{
		\Log::info('articles.create', [
			'user_id' => Auth::id(),
			'role' => Auth::user()?->role,
		]);
		return view('agent.articles.create');
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'quantity' => 'required|integer|min:0',
			'price' => 'required|numeric|min:0',
		]);
		Article::create($validated + [
			'status' => 'pending',
			'created_by' => Auth::id(),
		]);
		return redirect()->route('articles.index')->with('status', 'Article submitted for approval');
	}

	public function show(Article $article)
	{
		return view('agent.articles.show', compact('article'));
	}

	public function edit(Article $article)
	{
		// Prevent editing pending articles
		if ($article->status === 'pending') {
			return redirect()->route('articles.index')->with('error', 'Cannot edit articles pending approval');
		}
		return view('agent.articles.edit', compact('article'));
	}

	public function update(Request $request, Article $article)
	{
		// Prevent updating pending articles
		if ($article->status === 'pending') {
			return redirect()->route('articles.index')->with('error', 'Cannot update articles pending approval');
		}
		
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'quantity' => 'required|integer|min:0',
			'price' => 'required|numeric|min:0',
		]);
		$article->update($validated);
		return redirect()->route('articles.index')->with('status', 'Article updated');
	}

	public function destroy(Article $article)
	{
		// Prevent deleting pending articles
		if ($article->status === 'pending') {
			return redirect()->route('articles.index')->with('error', 'Cannot delete articles pending approval');
		}
		
		$article->delete();
		return redirect()->route('articles.index')->with('status', 'Article deleted');
	}
}
