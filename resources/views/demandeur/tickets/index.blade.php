<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">My Tickets</h2>
	</x-slot>

	<div class="py-6">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
			<!-- Quick actions -->
			<div class="rounded-2xl bg-white dark:bg-gray-800 ring-1 ring-gray-100 dark:ring-gray-700 shadow-sm p-5 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
				<div class="text-sm text-gray-600 dark:text-gray-300">Create a new ticket or browse approved articles.</div>
				<div class="flex flex-wrap gap-3">
					<a href="{{ route('tickets.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white shadow hover:-translate-y-0.5 hover:shadow-blue-500/30 transition">
						<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
						New Ticket
					</a>
					<a href="{{ route('articles.browse') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white text-blue-700 ring-1 ring-blue-200 hover:bg-blue-50 transition">
						<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
						Browse Articles
					</a>
				</div>
			</div>

			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl ring-1 ring-gray-100 dark:ring-gray-700">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					@if($tickets->count() === 0)
						<div class="py-16 text-center">
							<div class="mx-auto w-14 h-14 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
								<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m-4-4h8"/></svg>
							</div>
							<h3 class="mt-4 text-lg font-semibold">No tickets yet</h3>
							<p class="mt-1 text-sm text-gray-500">Create your first ticket or browse articles to attach one.</p>
							<div class="mt-6 flex items-center justify-center gap-3">
								<a href="{{ route('tickets.create') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white shadow hover:bg-blue-700 transition">New Ticket</a>
								<a href="{{ route('articles.browse') }}" class="px-4 py-2 rounded-lg bg-white text-blue-700 ring-1 ring-blue-200 hover:bg-blue-50 transition">Browse Articles</a>
							</div>
						</div>
					@else
						<div class="overflow-x-auto">
							<table class="min-w-full text-left">
								<thead class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
									<tr>
										<th class="py-2">Title</th>
										<th>Description</th>
										<th>Status</th>
										<th>Article</th>
										<th class="text-right">Actions</th>
									</tr>
								</thead>
								<tbody class="divide-y divide-gray-100 dark:divide-gray-700">
								@foreach($tickets as $ticket)
									<tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
										<td class="py-3 pr-4 font-medium">{{ $ticket->title }}</td>
										<td class="truncate max-w-md text-gray-600 dark:text-gray-300">{{ $ticket->description }}</td>
										<td>
											@php
												$badge = match($ticket->status){
													'pending' => 'bg-yellow-100 text-yellow-800',
													'in_progress' => 'bg-blue-100 text-blue-800',
													'resolved' => 'bg-green-100 text-green-800',
												};
											@endphp
											<span class="px-2 py-1 text-xs rounded {{ $badge }}">{{ str_replace('_',' ', $ticket->status) }}</span>
										</td>
										<td class="text-gray-600 dark:text-gray-300">{{ $ticket->article?->name ?? '-' }}</td>
										<td class="text-right whitespace-nowrap">
											<a href="{{ route('tickets.edit', $ticket) }}" class="text-blue-700 hover:text-blue-900">Edit</a>
											<form method="POST" action="{{ route('tickets.destroy', $ticket) }}" class="inline">
												@csrf
												@method('DELETE')
												<button class="text-red-600 ml-3 hover:text-red-800" onclick="return confirm('Delete ticket?')">Delete</button>
											</form>
										</td>
									</tr>
								@endforeach
								</tbody>
							</table>
						</div>
						<div class="mt-4">{{ $tickets->links() }}</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 