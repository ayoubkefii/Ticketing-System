<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Article Details</h2>
	</x-slot>
	<div class="py-6">
		<div class="max-w-xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100 space-y-2">
					<div><span class="font-semibold">Name:</span> {{ $article->name }}</div>
					<div><span class="font-semibold">Quantity:</span> {{ $article->quantity }}</div>
					<div><span class="font-semibold">Price:</span> ${{ number_format($article->price, 2) }}</div>
					<div class="pt-4">
						<a href="{{ route('articles.edit', $article) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Edit</a>
						<a href="{{ route('articles.index') }}" class="ml-2">Back</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 