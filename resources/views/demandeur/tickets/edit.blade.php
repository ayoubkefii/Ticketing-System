<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Edit Ticket</h2>
	</x-slot>
	<div class="py-6">
		<div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					<form method="POST" action="{{ route('tickets.update', $ticket) }}" class="space-y-4">
						@csrf
						@method('PUT')
						<div>
							<label class="block text-sm">Title</label>
							<input name="title" class="w-full rounded border-gray-300" required value="{{ old('title', $ticket->title) }}" />
						</div>
						<div>
							<label class="block text-sm">Description</label>
							<textarea name="description" class="w-full rounded border-gray-300" rows="4" required>{{ old('description', $ticket->description) }}</textarea>
						</div>
						<div>
							<label class="block text-sm">Article (optional)</label>
							<select name="article_id" class="w-full rounded border-gray-300">
								<option value="">-- None --</option>
								@foreach($articles as $article)
									<option value="{{ $article->id }}" @selected(old('article_id', $ticket->article_id) == $article->id)>{{ $article->name }}</option>
								@endforeach
							</select>
						</div>
						<div>
							<button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
							<a href="{{ route('tickets.index') }}" class="ml-2">Cancel</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 