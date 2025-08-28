<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
	public function index()
	{
		$notifications = Notification::where('user_id', Auth::id())
			->latest()->paginate(20);
		return view('agent.notifications.index', compact('notifications'));
	}

	public function markRead(Notification $notification)
	{
		abort_if($notification->user_id !== Auth::id(), 403);
		$notification->update(['read_at' => now()]);
		return back()->with('status', 'Notification marked as read');
	}
}
