<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Article Moderation</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid gap-8">
			<!-- Pending Articles -->
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-6 text-gray-900">
					<h3 class="text-lg font-semibold mb-4 text-gray-800">Pending Articles</h3>
					<div class="overflow-x-auto">
						<table class="w-full text-left">
							<thead>
								<tr class="border-b border-gray-200">
									<th class="py-3 px-4 font-medium text-gray-700">Name</th>
									<th class="py-3 px-4 font-medium text-gray-700">Qty</th>
									<th class="py-3 px-4 font-medium text-gray-700">Price</th>
									<th class="py-3 px-4 font-medium text-gray-700">Created By</th>
									<th class="py-3 px-4 font-medium text-gray-700">Actions</th>
								</tr>
							</thead>
							<tbody>
							@forelse($pending as $a)
								<tr class="border-b border-gray-100 hover:bg-gray-50/50 transition">
									<td class="py-3 px-4 font-medium">{{ $a->name }}</td>
									<td class="py-3 px-4">{{ $a->quantity }}</td>
									<td class="py-3 px-4">${{ number_format($a->price, 2) }}</td>
									<td class="py-3 px-4">{{ $a->creator?->name ?? '-' }}</td>
									<td class="py-3 px-4">
										<div class="flex items-center space-x-2">
											<form method="POST" action="{{ route('admin.moderation.articles.approve', $a) }}" class="inline">
												@csrf @method('PATCH')
												<button class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-xl hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-400/60 transition">
													Approve
												</button>
											</form>
											<form method="POST" action="{{ route('admin.moderation.articles.reject', $a) }}" class="inline">
												@csrf @method('PATCH')
												<button class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-400/60 transition">
													Reject
												</button>
											</form>
										</div>
									</td>
								</tr>
							@empty
								<tr>
									<td class="py-8 text-center text-gray-500" colspan="5">No pending articles to review.</td>
								</tr>
							@endforelse
							</tbody>
						</table>
					</div>
					@if($pending->hasPages())
						<div class="mt-6 pt-4 border-t border-gray-200">
							{{ $pending->links() }}
						</div>
					@endif
				</div>
			</div>

			<!-- Recently Approved -->
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-6 text-gray-900">
					<h3 class="text-lg font-semibold mb-4 text-gray-800">Recently Approved</h3>
					<div class="space-y-3">
						@forelse($approved as $a)
							<div class="flex items-center justify-between p-3 bg-green-50/50 rounded-xl border border-green-100">
								<div class="flex-1">
									<div class="font-medium text-gray-900">{{ $a->name }}</div>
									<div class="text-sm text-gray-600">
										by {{ $a->creator?->name ?? 'Unknown' }} • approved by {{ $a->approver?->name ?? 'Unknown' }}
									</div>
								</div>
								<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 font-medium">Approved</span>
							</div>
						@empty
							<p class="text-center text-gray-500 py-4">No recently approved articles.</p>
						@endforelse
					</div>
				</div>
			</div>

			<!-- Recently Rejected -->
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-6 text-gray-900">
					<h3 class="text-lg font-semibold mb-4 text-gray-800">Recently Rejected</h3>
					<div class="space-y-3">
						@forelse($rejected as $a)
							<div class="flex items-center justify-between p-3 bg-red-50/50 rounded-xl border border-red-100">
								<div class="flex-1">
									<div class="font-medium text-gray-900">{{ $a->name }}</div>
									<div class="text-sm text-gray-600">
										by {{ $a->creator?->name ?? 'Unknown' }} • declined by {{ $a->approver?->name ?? 'Unknown' }}
									</div>
								</div>
								<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 font-medium">Rejected</span>
							</div>
						@empty
							<p class="text-center text-gray-500 py-4">No recently rejected articles.</p>
						@endforelse
					</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 