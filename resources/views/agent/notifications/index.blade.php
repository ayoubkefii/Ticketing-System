<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Notifications</h2>
	</x-slot>
	<div class="py-6">
		<div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					<ul class="space-y-3">
						@foreach($notifications as $n)
							<li class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 pb-2">
								<div>
									<span class="{{ $n->read_at ? '' : 'font-semibold' }}">{{ $n->message }}</span>
									<div class="text-xs text-gray-500">{{ $n->created_at->diffForHumans() }}</div>
								</div>
								<div>
									@if(!$n->read_at)
										<form method="POST" action="{{ route('notifications.read', $n) }}">
											@csrf
											@method('PATCH')
											<button class="text-blue-600">Mark as read</button>
										</form>
									@endif
								</div>
							</li>
						@endforeach
					</ul>
					<div class="mt-4">{{ $notifications->links() }}</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 