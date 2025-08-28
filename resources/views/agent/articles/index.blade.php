<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Articles Management</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="flex justify-between items-center mb-6">
				<a href="{{ route('articles.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white font-medium shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400/60 transition">
					New Article
				</a>
				@php
					$pendingCount = \App\Models\Article::where('status', 'pending')->count();
				@endphp
				@if($pendingCount > 0)
					<div class="text-sm text-gray-600">
						<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
							{{ $pendingCount }} pending admin approval
						</span>
					</div>
				@endif
			</div>
			
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-6 text-gray-900">
					<div class="overflow-x-auto">
						<table class="w-full">
							<thead>
								<tr class="border-b border-gray-200">
									<th class="text-left py-3 px-4 font-medium text-gray-700">Name</th>
									<th class="text-left py-3 px-4 font-medium text-gray-700">Qty</th>
									<th class="text-left py-3 px-4 font-medium text-gray-700">Price</th>
									<th class="text-left py-3 px-4 font-medium text-gray-700">Status</th>
									<th class="text-left py-3 px-4 font-medium text-gray-700">Actions</th>
								</tr>
							</thead>
							<tbody>
							@foreach($articles as $article)
								<tr class="border-b border-gray-100 hover:bg-gray-50/50 transition">
									<td class="py-3 px-4 font-medium">{{ $article->name }}</td>
									<td class="py-3 px-4">{{ $article->quantity }}</td>
									<td class="py-3 px-4">${{ number_format($article->price, 2) }}</td>
									<td class="py-3 px-4">
										<span class="px-3 py-1 text-xs rounded-full font-medium
											@if($article->status === 'pending') bg-yellow-100 text-yellow-800
											@elseif($article->status === 'approved') bg-green-100 text-green-800
											@else bg-red-100 text-red-800 @endif">
											{{ $article->status ?? 'pending' }}
										</span>
									</td>
									<td class="py-3 px-4">
										@if($article->status === 'pending')
											<span class="text-sm text-gray-500">Awaiting approval</span>
										@else
											<div class="flex items-center space-x-3">
												<a href="{{ route('articles.edit', $article) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
												<form method="POST" action="{{ route('articles.destroy', $article) }}" class="inline">
													@csrf
													@method('DELETE')
													<button class="text-red-600 hover:text-red-800 text-sm font-medium" onclick="return confirm('Are you sure you want to delete this article?')">Delete</button>
												</form>
											</div>
										@endif
									</td>
								</tr>
							@endforeach
							</tbody>
						</table>
					</div>
					
					@if($articles->hasPages())
						<div class="mt-6 pt-4 border-t border-gray-200">
							{{ $articles->links() }}
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					<table class="w-full">
						<thead>
							<tr>
								<th class="text-left">Name</th>
								<th class="text-left">Qty</th>
								<th class="text-left">Price</th>
								<th class="text-left">Status</th>
								<th class="text-left"></th>
							</tr>
						</thead>
						<tbody>
						@foreach($articles as $article)
							<tr class="border-t border-gray-200 dark:border-gray-700">
								<td class="py-2">{{ $article->name }}</td>
								<td>{{ $article->quantity }}</td>
								<td>${{ number_format($article->price, 2) }}</td>
								<td>
									<span class="px-2 py-1 text-xs rounded-full 
										@if($article->status === 'pending') bg-yellow-100 text-yellow-800
										@elseif($article->status === 'approved') bg-green-100 text-green-800
										@else bg-red-100 text-red-800 @endif">
										{{ $article->status ?? 'pending' }}
									</span>
								</td>
								<td class="text-right">
									@if($article->status === 'pending')
										<span class="text-sm text-gray-500">Awaiting approval</span>
									@else
										<a href="{{ route('articles.edit', $article) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
										<form method="POST" action="{{ route('articles.destroy', $article) }}" class="inline ml-2">
											@csrf
											@method('DELETE')
											<button class="text-red-600 hover:text-red-800" onclick="return confirm('Delete this article?')">Delete</button>
										</form>
									@endif
								</td>
							</tr>
						@endforeach
						</tbody>
					</table>
					<div class="mt-4">{{ $articles->links() }}</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					<table class="w-full">
						<thead>
							<tr>
								<th class="text-left">Name</th>
								<th class="text-left">Qty</th>
								<th class="text-left">Price</th>
								<th class="text-left">Status</th>
								<th class="text-left"></th>
							</tr>
						</thead>
						<tbody>
						@foreach($articles as $article)
							<tr class="border-t border-gray-200 dark:border-gray-700">
								<td class="py-2">{{ $article->name }}</td>
								<td>{{ $article->quantity }}</td>
								<td>${{ number_format($article->price, 2) }}</td>
								<td>
									<span class="px-2 py-1 text-xs rounded-full 
										@if($article->status === 'pending') bg-yellow-100 text-yellow-800
										@elseif($article->status === 'approved') bg-green-100 text-green-800
										@else bg-red-100 text-red-800 @endif">
										{{ $article->status ?? 'pending' }}
									</span>
								</td>
								<td class="text-right">
									@if($article->status === 'pending')
										<span class="text-sm text-gray-500">Awaiting approval</span>
									@else
										<a href="{{ route('articles.edit', $article) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
										<form method="POST" action="{{ route('articles.destroy', $article) }}" class="inline ml-2">
											@csrf
											@method('DELETE')
											<button class="text-red-600 hover:text-red-800" onclick="return confirm('Delete this article?')">Delete</button>
										</form>
									@endif
								</td>
							</tr>
						@endforeach
						</tbody>
					</table>
					<div class="mt-4">{{ $articles->links() }}</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 