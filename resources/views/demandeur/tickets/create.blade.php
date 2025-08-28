<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Create a New Ticket</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-8 text-gray-900">
					@if ($errors->any())
						<div class="mb-6 rounded-lg bg-red-50 text-red-700 px-4 py-3">
							<ul class="list-disc list-inside text-sm">
								@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif

					<form method="POST" action="{{ route('tickets.store') }}" class="space-y-6">
						@csrf

						<div>
							<label for="title" class="block text-sm font-medium text-gray-700">Title</label>
							<input id="title" name="title" value="{{ old('title') }}" placeholder="Brief, clear title" class="mt-2 w-full rounded-xl border border-gray-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 px-4 py-2.5 transition" required />
						</div>

						<div>
							<label for="description" class="block text-sm font-medium text-gray-700">Description</label>
							<textarea id="description" name="description" placeholder="Describe your issue or request in detail" class="mt-2 w-full rounded-xl border border-gray-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 px-4 py-3 transition" rows="5" required>{{ old('description') }}</textarea>
							<p class="mt-2 text-xs text-gray-500">Provide enough detail to help agents respond quickly.</p>
						</div>

						<div>
							<label for="article_id" class="block text-sm font-medium text-gray-700">Article (optional)</label>
							<select id="article_id" name="article_id" class="mt-2 w-full rounded-xl border border-gray-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 px-4 py-2.5 transition">
								<option value="">-- None --</option>
								@foreach($articles as $article)
									<option value="{{ $article->id }}" {{ (old('article_id', $selectedArticleId) == $article->id) ? 'selected' : '' }}>
										{{ $article->name }}
									</option>
								@endforeach
							</select>
							<div class="mt-2">
								<a href="{{ route('articles.browse') }}" class="text-sm text-blue-600 hover:text-blue-800">Browse all available articles →</a>
							</div>
						</div>

						<div class="flex items-center gap-3 pt-2">
							<button class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white font-medium shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400/60 transition">
								Submit Ticket
							</button>
							<a href="{{ route('tickets.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 