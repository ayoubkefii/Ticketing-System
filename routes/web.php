<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleModerationController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Agent\DashboardController as AgentDashboardController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
	return view('home');
});

Route::middleware(['auth'])->group(function () {
	Route::get('/dashboard', function () {
		$user = Auth::user();
		return match ($user->role) {
			'agent' => redirect()->route('agent.dashboard'),
			'admin' => redirect()->route('admin.dashboard'),
			default => redirect()->route('demandeur.dashboard'),
		};
	})->name('dashboard');

	// Breeze profile routes
	Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
	Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
	Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

	// Demandeur
	Route::middleware('role:demandeur')->group(function () {
		Route::get('/demandeur', [TicketController::class, 'index'])->name('demandeur.dashboard');
		Route::get('/tickets/browse', [TicketController::class, 'browse'])->name('tickets.browse');
		Route::get('/articles/browse', [TicketController::class, 'browseArticles'])->name('articles.browse');
		Route::post('/tickets/{ticket}/join', [TicketController::class, 'join'])->name('tickets.join');
		Route::resource('tickets', TicketController::class);
	});

	// Agent
	Route::middleware('role:agent')->group(function () {
		Route::get('/agent', AgentDashboardController::class)->name('agent.dashboard');
		Route::get('/agent/tickets', [TicketController::class, 'agentIndex'])->name('agent.tickets');
		Route::put('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.updateStatus');
		Route::resource('articles', ArticleController::class);
		Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
		Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
	});

	// Admin
	Route::middleware('role:admin')->prefix('admin')->as('admin.')->group(function () {
		Route::get('/', DashboardController::class)->name('dashboard');
		Route::resource('users', AdminUserController::class);
		
		// Article Moderation
		Route::get('moderation/articles', [ArticleModerationController::class, 'index'])->name('moderation.articles');
		Route::patch('moderation/articles/{article}/approve', [ArticleModerationController::class, 'approve'])->name('moderation.articles.approve');
		Route::patch('moderation/articles/{article}/reject', [ArticleModerationController::class, 'reject'])->name('moderation.articles.reject');
		
		// Item Management
		Route::resource('items', ItemController::class);
		
		// Invoice Management
		Route::resource('invoices', InvoiceController::class);
		Route::patch('invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.updateStatus');
		Route::get('invoices/{invoice}/download', [InvoiceController::class, 'download'])->name('invoices.download');
	});
});

require __DIR__.'/auth.php';
