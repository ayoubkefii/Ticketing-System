<?php

namespace App\Http\Controllers;

use App\Events\TicketCreated;
use App\Models\Article;
use App\Models\Notification;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
	public function browse()
	{
		$tickets = Ticket::with(['user','article'])->latest()->paginate(12);
		return view('demandeur.tickets.browse', compact('tickets'));
	}

	public function join(Ticket $ticket)
	{
		$ticket->participants()->syncWithoutDetaching([Auth::id()]);
		return back()->with('status', 'You joined the ticket');
	}

	/**
	 * Display demandeur tickets.
	 */
	public function index()
	{
		$tickets = Ticket::with('article')
			->where('user_id', Auth::id())
			->latest()->paginate(10);
		return view('demandeur.tickets.index', compact('tickets'));
	}

	/**
	 * Show the form for creating a new resource.
	 */
	public function create()
	{
		$articles = Article::where('status', 'approved')->orderBy('name')->get();
		$selectedArticleId = request('article_id');
		return view('demandeur.tickets.create', compact('articles', 'selectedArticleId'));
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request)
	{
		$validated = $request->validate([
			'title' => 'required|string|max:255',
			'description' => 'required|string',
			'article_id' => 'nullable|exists:articles,id',
		]);

		$ticket = Ticket::create([
			'title' => $validated['title'],
			'description' => $validated['description'],
			'user_id' => Auth::id(),
			'status' => 'pending',
			'article_id' => $validated['article_id'] ?? null,
		]);

		// Notify agents with better message
		$user = Auth::user();
		$articleName = $ticket->article ? $ticket->article->name : 'No specific article';
		$message = "{$user->name} created a ticket '{$ticket->title}' for article: {$articleName}";
		
		User::where('role', 'agent')->pluck('id')->each(function ($agentId) use ($message) {
			Notification::create([
				'user_id' => $agentId,
				'message' => $message,
			]);
		});

		return redirect()->route('tickets.index')->with('status', 'Ticket submitted');
	}

	public function show(Ticket $ticket)
	{
		$this->authorizeTicket($ticket);
		return view('demandeur.tickets.show', compact('ticket'));
	}

	public function edit(Ticket $ticket)
	{
		$this->authorizeTicket($ticket);
		if ($ticket->status !== 'pending') {
			abort(403);
		}
		$articles = Article::orderBy('name')->get();
		return view('demandeur.tickets.edit', compact('ticket', 'articles'));
	}

	public function update(Request $request, Ticket $ticket)
	{
		$this->authorizeTicket($ticket);
		if ($ticket->status !== 'pending') {
			abort(403);
		}
		$validated = $request->validate([
			'title' => 'required|string|max:255',
			'description' => 'required|string',
			'article_id' => 'nullable|exists:articles,id',
		]);
		$ticket->update($validated);
		return redirect()->route('tickets.index')->with('status', 'Ticket updated');
	}

	public function destroy(Ticket $ticket)
	{
		$this->authorizeTicket($ticket);
		if ($ticket->status !== 'pending') {
			abort(403);
		}
		$ticket->delete();
		return redirect()->route('tickets.index')->with('status', 'Ticket deleted');
	}

	// Agent dashboard listing all tickets
	public function agentIndex()
	{
		$tickets = Ticket::with(['article', 'user'])->latest()->paginate(15);
		return view('agent.tickets.index', compact('tickets'));
	}

	// Agent updates ticket status
	public function updateStatus(Request $request, Ticket $ticket)
	{
		$validated = $request->validate([
			'status' => 'required|in:pending,in_progress,resolved',
		]);
		$ticket->update(['status' => $validated['status']]);
		return back()->with('status', 'Status updated');
	}

	// Browse articles to create tickets
	public function browseArticles()
	{
		$articles = Article::where('status', 'approved')->orderBy('name')->paginate(12);
		return view('demandeur.articles.browse', compact('articles'));
	}

	protected function authorizeTicket(Ticket $ticket): void
	{
		if ($ticket->user_id !== Auth::id()) {
			abort(403);
		}
	}
}
