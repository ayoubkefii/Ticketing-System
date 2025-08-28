<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Agent Dashboard</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<!-- Quick Actions -->
			<div class="grid md:grid-cols-3 gap-6 mb-8">
				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
					<div class="p-6">
						<div class="flex items-center">
							<div class="flex-shrink-0">
								<svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
								</svg>
							</div>
							<div class="ml-4">
								<h3 class="text-lg font-medium text-gray-900">Create Article</h3>
								<p class="text-sm text-gray-500">Add new articles to inventory</p>
							</div>
						</div>
						<div class="mt-4">
							<a href="{{ route('articles.create') }}" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition">
								New Article
							</a>
						</div>
					</div>
				</div>

				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
					<div class="p-6">
						<div class="flex items-center">
							<div class="flex-shrink-0">
								<svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
								</svg>
							</div>
							<div class="ml-4">
								<h3 class="text-lg font-medium text-gray-900">Manage Articles</h3>
								<p class="text-sm text-gray-500">View and edit existing articles</p>
							</div>
						</div>
						<div class="mt-4 space-y-2">
							<a href="{{ route('articles.index') }}" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-gray-300 text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition">
								View All Articles
							</a>
							@php
								$pendingCount = \App\Models\Article::where('status', 'pending')->count();
							@endphp
							@if($pendingCount > 0)
								<div class="text-center">
									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
										{{ $pendingCount }} pending approval
									</span>
								</div>
							@endif
						</div>
					</div>
				</div>

				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
					<div class="p-6">
						<div class="flex items-center">
							<div class="flex-shrink-0">
								<svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.5 19.5h15a2 2 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
								</svg>
							</div>
							<div class="ml-4">
								<h3 class="text-lg font-medium text-gray-900">View Tickets</h3>
								<p class="text-sm text-gray-500">Manage all client tickets</p>
							</div>
						</div>
						<div class="mt-4">
							<a href="{{ route('agent.dashboard') }}" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-gray-300 text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition">
								View Tickets
							</a>
						</div>
					</div>
				</div>
			</div>

			<!-- Recent Activity -->
			<div class="grid md:grid-cols-2 gap-6">
				<!-- Recent Tickets -->
				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
					<div class="p-6">
						<div class="flex items-center justify-between mb-4">
							<h3 class="text-lg font-medium text-gray-900">Recent Tickets</h3>
							<a href="{{ route('agent.dashboard') }}" class="text-sm text-blue-600 hover:text-blue-800">View all</a>
						</div>
						@php
							$recentTickets = \App\Models\Ticket::with(['user', 'article'])->latest()->take(5)->get();
						@endphp
						<div class="space-y-3">
							@forelse($recentTickets as $ticket)
								<div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
									<div class="flex-1">
										<div class="flex items-center space-x-2">
											<span class="text-sm font-medium text-gray-900">{{ $ticket->title }}</span>
											<span class="px-2 py-1 text-xs rounded-full 
												@if($ticket->status === 'pending') bg-yellow-100 text-yellow-800
												@elseif($ticket->status === 'in_progress') bg-blue-100 text-blue-800
												@else bg-green-100 text-green-800 @endif">
												{{ $ticket->status }}
											</span>
										</div>
										<div class="text-xs text-gray-500">
											by {{ $ticket->user->name }}
											@if($ticket->article)
												• {{ $ticket->article->name }}
											@endif
										</div>
									</div>
									<div class="text-xs text-gray-500">
										{{ $ticket->created_at->diffForHumans() }}
									</div>
								</div>
							@empty
								<p class="text-sm text-gray-500 text-center py-4">No tickets yet</p>
							@endforelse
						</div>
					</div>
				</div>

				<!-- Recent Articles -->
				<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
					<div class="p-6">
						<div class="flex items-center justify-between mb-4">
							<h3 class="text-lg font-medium text-gray-900">Recent Articles</h3>
							<a href="{{ route('articles.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View all</a>
						</div>
						@php
							$recentArticles = \App\Models\Article::latest()->take(5)->get();
						@endphp
						<div class="space-y-3">
							@forelse($recentArticles as $article)
								<div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
									<div class="flex-1">
										<div class="flex items-center space-x-2">
											<span class="text-sm font-medium text-gray-900">{{ $article->name }}</span>
											<span class="px-2 py-1 text-xs rounded-full 
												@if($article->status === 'pending') bg-yellow-100 text-yellow-800
												@elseif($article->status === 'approved') bg-green-100 text-green-800
												@else bg-red-100 text-red-800 @endif">
												{{ $article->status ?? 'pending' }}
											</span>
										</div>
										<div class="text-xs text-gray-500">
											Qty: {{ $article->quantity }} • ${{ number_format($article->price, 2) }}
										</div>
									</div>
									<div class="text-xs text-gray-500">
										{{ $article->created_at->diffForHumans() }}
									</div>
								</div>
							@empty
								<p class="text-sm text-gray-500 text-center py-4">No articles yet</p>
							@endforelse
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
