<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">All Tickets</h2>
	</x-slot>
	<div class="py-6">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					<table class="w-full text-left">
						<thead>
							<tr>
								<th>Title</th>
								<th>Client</th>
								<th>Status</th>
								<th>Article</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
						@foreach($tickets as $ticket)
							<tr class="border-t border-gray-200 dark:border-gray-700">
								<td class="py-2">{{ $ticket->title }}</td>
								<td>{{ $ticket->user->name }}</td>
								<td>{{ $ticket->status }}</td>
								<td>{{ $ticket->article?->name ?? '-' }}</td>
								<td>
									<form method="POST" action="{{ route('tickets.updateStatus', $ticket) }}" class="inline">
										@csrf
										@method('PUT')
										<select name="status" class="border-gray-300 rounded">
											@foreach(['pending','in_progress','resolved'] as $s)
												<option value="{{ $s }}" @selected($ticket->status===$s)>{{ $s }}</option>
											@endforeach
										</select>
										<button class="ml-2 px-3 py-1 bg-blue-600 text-white rounded">Update</button>
									</form>
								</td>
							</tr>
						@endforeach
						</tbody>
					</table>
					<div class="mt-4">{{ $tickets->links() }}</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 