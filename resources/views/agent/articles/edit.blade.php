<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Article</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-8 text-gray-900">
					<form method="POST" action="{{ route('articles.update', $article) }}" class="space-y-6">
						@csrf
						@method('PUT')
						
						<div>
							<label for="name" class="block text-sm font-medium text-gray-700 mb-2">Article Name</label>
							<input id="name" name="name" value="{{ old('name', $article->name) }}" placeholder="Enter article name" class="w-full rounded-xl border border-gray-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 px-4 py-2.5 transition" required />
						</div>
						
						<div>
							<label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
							<input id="quantity" type="number" name="quantity" min="0" value="{{ old('quantity', $article->quantity) }}" placeholder="0" class="w-full rounded-xl border border-gray-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 px-4 py-2.5 transition" required />
						</div>
						
						<div>
							<label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price</label>
							<input id="price" type="number" step="0.01" name="price" min="0" value="{{ old('price', $article->price) }}" placeholder="0.00" class="w-full rounded-xl border border-gray-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 px-4 py-2.5 transition" required />
						</div>
						
						<div class="pt-2">
							<button class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white font-medium shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400/60 transition">
								Save Changes
							</button>
							<a href="{{ route('articles.index') }}" class="ml-3 text-gray-600 hover:text-gray-900">Cancel</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 