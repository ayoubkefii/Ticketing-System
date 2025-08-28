<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Browse Tickets</h2>
	</x-slot>
	<div class="py-6">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
						@foreach($tickets as $ticket)
							<div class="p-4 border border-gray-200 dark:border-gray-700 rounded">
								<div class="font-semibold">{{ $ticket->title }}</div>
								<div class="text-sm opacity-80">By {{ $ticket->user->name }} • {{ $ticket->status }}</div>
								<div class="mt-2 text-sm line-clamp-3">{{ $ticket->description }}</div>
								<form method="POST" action="{{ route('tickets.join', $ticket) }}" class="mt-3">
									@csrf
									<button class="px-3 py-1 bg-blue-600 text-white rounded">Join</button>
								</form>
							</div>
						@endforeach
					</div>
					<div class="mt-4">{{ $tickets->links() }}</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 