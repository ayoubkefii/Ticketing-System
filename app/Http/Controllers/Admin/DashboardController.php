<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Item;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
	public function __invoke()
	{
		$stats = [
			// Basic counts
			'tickets' => Ticket::count(),
			'articles' => Article::count(),
			'pending_articles' => Article::where('status', 'pending')->count(),
			'agents' => User::where('role', 'agent')->count(),
			
			// Enhanced user statistics
			'total_users' => User::count(),
			'demandeurs' => User::where('role', 'demandeur')->count(),
			'admins' => User::where('role', 'admin')->count(),
			
			// Ticket status breakdown
			'active_tickets' => Ticket::whereIn('status', ['pending', 'in_progress'])->count(),
			'resolved_tickets' => Ticket::where('status', 'resolved')->count(),
			'pending_tickets' => Ticket::where('status', 'pending')->count(),
			'in_progress_tickets' => Ticket::where('status', 'in_progress')->count(),
			
			// Article status breakdown
			'approved_articles' => Article::where('status', 'approved')->count(),
			'rejected_articles' => Article::where('status', 'rejected')->count(),
			
			// Item management statistics
			'total_items' => Item::count(),
			'active_items' => Item::where('status', 'active')->count(),
			'low_stock_items' => Item::where('quantity', '<=', 'reorder_level')->count(),
			'total_inventory_value' => Item::sum(DB::raw('quantity * unit_price')),
			
			// Invoice management statistics
			'total_invoices' => Invoice::count(),
			'pending_payments' => Invoice::whereIn('status', ['draft', 'sent'])->count(),
			'monthly_revenue' => Invoice::where('status', 'paid')
				->whereMonth('updated_at', now()->month)
				->sum('total_amount'),
			'overdue_invoices' => Invoice::where('due_date', '<', now())
				->whereIn('status', ['sent', 'draft'])
				->count(),
			
			// System health indicators
			'avg_ticket_resolution_time' => $this->getAverageTicketResolutionTime(),
			'articles_approval_rate' => $this->getArticlesApprovalRate(),
		];
		
		return view('admin.dashboard', compact('stats'));
	}
	
	private function getAverageTicketResolutionTime()
	{
		$resolvedTickets = Ticket::where('status', 'resolved')
			->whereNotNull('updated_at')
			->get();
			
		if ($resolvedTickets->isEmpty()) {
			return 0;
		}
		
		$totalTime = $resolvedTickets->sum(function ($ticket) {
			return $ticket->updated_at->diffInHours($ticket->created_at);
		});
		
		return round($totalTime / $resolvedTickets->count(), 1);
	}
	
	private function getArticlesApprovalRate()
	{
		$totalArticles = Article::count();
		$approvedArticles = Article::where('status', 'approved')->count();
		
		if ($totalArticles === 0) {
			return 0;
		}
		
		return round(($approvedArticles / $totalArticles) * 100, 1);
	}
}
