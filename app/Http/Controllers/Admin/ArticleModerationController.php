<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class ArticleModerationController extends Controller
{
	public function index()
	{
		$pending = Article::with('creator')->where('status','pending')->latest()->paginate(20);
		$approved = Article::with('creator','approver')->where('status','approved')->latest()->limit(10)->get();
		$rejected = Article::with('creator','approver')->where('status','rejected')->latest()->limit(10)->get();
		return view('admin.moderation.articles', compact('pending','approved','rejected'));
	}

	public function approve(Article $article)
	{
		$article->update(['status' => 'approved', 'approved_by' => Auth::id()]);
		return back()->with('status', 'Article approved');
	}

	public function reject(Article $article)
	{
		$article->update(['status' => 'rejected', 'approved_by' => Auth::id()]);
		return back()->with('status', 'Article rejected');
	}
}
