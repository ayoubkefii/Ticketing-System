<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Browse Articles</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-8 text-gray-900">
					<div class="mb-6">
						<h3 class="text-lg font-semibold mb-1">Available Articles</h3>
						<p class="text-gray-600">Browse approved articles and create tickets for any issues you encounter.</p>
					</div>
					
					<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
						@forelse($articles as $article)
							<div class="rounded-2xl border border-gray-200 bg-white/90 p-6 shadow-sm hover:shadow-md transition">
								<div class="flex justify-between items-start mb-3">
									<h4 class="text-lg font-semibold text-blue-700">{{ $article->name }}</h4>
									<span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Available</span>
								</div>
								
								<div class="space-y-2 mb-5">
									<div class="flex justify-between text-sm">
										<span class="text-gray-600">Quantity</span>
										<span class="font-medium">{{ $article->quantity }}</span>
									</div>
									<div class="flex justify-between text-sm">
										<span class="text-gray-600">Price</span>
										<span class="font-medium">${{ number_format($article->price, 2) }}</span>
									</div>
								</div>
								
								<div class="flex gap-2">
									<a href="{{ route('tickets.create', ['article_id' => $article->id]) }}" 
									   class="flex-1 inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-4 rounded-xl transition">
										Create Ticket
									</a>
									<a href="{{ route('tickets.create') }}" 
									   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm transition">
										General
									</a>
								</div>
							</div>
						@empty
							<div class="col-span-full text-center py-12">
								<div class="text-gray-500">
									<svg class="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
									</svg>
									<p class="text-lg font-medium">No articles available</p>
									<p class="text-sm">All articles are currently under review or unavailable.</p>
								</div>
							</div>
						@endforelse
					</div>
					
					@if($articles->hasPages())
						<div class="mt-8">
							{{ $articles->links() }}
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
