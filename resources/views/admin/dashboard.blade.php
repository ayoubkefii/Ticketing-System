<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<!-- Statistics Overview -->
			<div class="grid md:grid-cols-5 gap-6 mb-8">
				@foreach([
					['label'=>'Total Tickets','value'=>$stats['tickets'],'icon'=>'M15 17h5l-5 5v-5zM4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'],
					['label'=>'Total Articles','value'=>$stats['articles'],'icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
					['label'=>'Total Items','value'=>$stats['total_items'] ?? 0,'icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
					['label'=>'Pending Articles','value'=>$stats['pending_articles'],'icon'=>'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z'],
					['label'=>'Active Agents','value'=>$stats['agents'],'icon'=>'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z'],
				] as $card)
					<div class="p-6 rounded-2xl bg-white/80 backdrop-blur ring-1 ring-white/60 shadow-xl">
						<div class="flex items-center justify-between">
							<div>
								<div class="text-3xl font-bold text-gray-900">{{ $card['value'] }}</div>
								<div class="text-sm text-gray-600 mt-1">{{ $card['label'] }}</div>
							</div>
							<div class="p-3 bg-blue-100 rounded-xl">
								<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}" />
								</svg>
							</div>
						</div>
					</div>
				@endforeach
			</div>

			<!-- Quick Actions -->
			<div class="grid md:grid-cols-3 gap-6 mb-8">
				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl rounded-2xl">
					<div class="p-6">
						<div class="flex items-center mb-4">
							<div class="p-3 bg-blue-100 rounded-xl">
								<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
								</svg>
							</div>
							<div class="ml-4">
								<h3 class="text-lg font-medium text-gray-900">Article Moderation</h3>
								<p class="text-sm text-gray-500">Review pending articles</p>
							</div>
						</div>
						<a href="{{ route('admin.moderation.articles') }}" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition">
							Review Articles
						</a>
					</div>
				</div>

				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl rounded-2xl">
					<div class="p-6">
						<div class="flex items-center mb-4">
							<div class="p-3 bg-green-100 rounded-xl">
								<svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
								</svg>
							</div>
							<div class="ml-4">
								<h3 class="text-lg font-medium text-gray-900">User Management</h3>
								<p class="text-sm text-gray-500">Manage system users</p>
							</div>
						</div>
						<a href="{{ route('admin.users.index') }}" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-gray-300 text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition">
							Manage Users
						</a>
					</div>
				</div>

				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl rounded-2xl">
					<div class="p-6">
						<div class="flex items-center mb-4">
							<div class="p-3 bg-purple-100 rounded-xl">
								<svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
								</svg>
							</div>
							<div class="ml-4">
								<h3 class="text-lg font-medium text-gray-900">Item Management</h3>
								<p class="text-sm text-gray-500">Manage inventory items</p>
							</div>
						</div>
						<a href="{{ route('admin.items.index') }}" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-gray-300 text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition">
							Manage Items
						</a>
					</div>
				</div>

				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl rounded-2xl">
					<div class="p-6">
						<div class="flex items-center mb-4">
							<div class="p-3 bg-indigo-100 rounded-xl">
								<svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
								</svg>
							</div>
							<div class="ml-4">
								<h3 class="text-lg font-medium text-gray-900">Invoice Management</h3>
								<p class="text-sm text-gray-500">Manage invoices</p>
							</div>
						</div>
						<a href="{{ route('admin.invoices.index') }}" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-gray-300 text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition">
							Manage Invoices
						</a>
					</div>
				</div>
			</div>

			<!-- Advanced Statistics -->
			<div class="grid md:grid-cols-3 gap-6 mb-8">
				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl rounded-2xl">
					<div class="p-6">
						<h3 class="text-lg font-medium text-gray-900 mb-4">System Overview</h3>
						<div class="space-y-3">
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Total Users</span>
								<span class="text-sm font-medium text-gray-900">{{ $stats['total_users'] ?? 0 }}</span>
							</div>
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Active Tickets</span>
								<span class="text-sm font-medium text-gray-900">{{ $stats['active_tickets'] ?? 0 }}</span>
							</div>
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Resolved Tickets</span>
								<span class="text-sm font-medium text-gray-900">{{ $stats['resolved_tickets'] ?? 0 }}</span>
							</div>
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Approved Articles</span>
								<span class="text-sm font-medium text-gray-900">{{ $stats['approved_articles'] ?? 0 }}</span>
							</div>
						</div>
					</div>
				</div>

				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl rounded-2xl">
					<div class="p-6">
						<h3 class="text-lg font-medium text-gray-900 mb-4">Item Management</h3>
						<div class="space-y-3">
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Active Items</span>
								<span class="text-sm font-medium text-gray-900">{{ $stats['active_items'] ?? 0 }}</span>
							</div>
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Low Stock Items</span>
								<span class="text-sm font-medium text-gray-900">{{ $stats['low_stock_items'] ?? 0 }}</span>
							</div>
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Total Inventory Value</span>
								<span class="text-sm font-medium text-gray-900">${{ number_format($stats['total_inventory_value'] ?? 0, 2) }}</span>
							</div>
						</div>
						<div class="mt-4">
							<a href="{{ route('admin.items.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-xl text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-400/50 transition">
								Manage Items
							</a>
						</div>
					</div>
				</div>

				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl rounded-2xl">
					<div class="p-6">
						<h3 class="text-lg font-medium text-gray-900 mb-4">Invoice Management</h3>
						<div class="space-y-3">
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Total Invoices</span>
								<span class="text-sm font-medium text-gray-900">{{ $stats['total_invoices'] ?? 0 }}</span>
							</div>
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Pending Payments</span>
								<span class="text-sm font-medium text-gray-900">{{ $stats['pending_payments'] ?? 0 }}</span>
							</div>
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Monthly Revenue</span>
								<span class="text-sm font-medium text-gray-900">${{ number_format($stats['monthly_revenue'] ?? 0, 2) }}</span>
							</div>
							<div class="flex justify-between items-center">
								<span class="text-sm text-gray-600">Overdue Invoices</span>
								<span class="text-sm font-medium text-gray-900">{{ $stats['overdue_invoices'] ?? 0 }}</span>
							</div>
						</div>
						<div class="mt-4">
							<a href="{{ route('admin.invoices.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-xl text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400/50 transition">
								View All Invoices
							</a>
						</div>
					</div>
				</div>
			</div>

			<!-- Recent Activity -->
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl rounded-2xl">
				<div class="p-6">
					<h3 class="text-lg font-medium text-gray-900 mb-4">Recent System Activity</h3>
					<div class="space-y-3">
						@php
							$recentActivities = \App\Models\Ticket::with(['user', 'article'])
								->latest()
								->take(5)
								->get();
						@endphp
						@forelse($recentActivities as $activity)
							<div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
								<div class="flex-1">
									<div class="text-sm font-medium text-gray-900">{{ $activity->title }}</div>
									<div class="text-xs text-gray-500">
										by {{ $activity->user->name }} • {{ $activity->created_at->diffForHumans() }}
									</div>
								</div>
								<span class="px-2 py-1 text-xs rounded-full font-medium
									@if($activity->status === 'pending') bg-yellow-100 text-yellow-800
									@elseif($activity->status === 'in_progress') bg-blue-100 text-blue-800
									@else bg-green-100 text-green-800 @endif">
									{{ $activity->status }}
								</span>
							</div>
						@empty
							<p class="text-center text-gray-500 py-4">No recent activity</p>
						@endforelse
					</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 