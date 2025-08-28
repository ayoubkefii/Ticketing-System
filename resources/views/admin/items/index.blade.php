<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Item Management</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="flex justify-between items-center mb-6">
				<a href="{{ route('admin.items.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white font-medium shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400/60 transition">
					New Item
				</a>
			</div>
			
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-6 text-gray-900">
					<div class="overflow-x-auto">
						<table class="w-full text-left">
							<thead>
								<tr class="border-b border-gray-200">
									<th class="py-3 px-4 font-medium text-gray-700">Name</th>
									<th class="py-3 px-4 font-medium text-gray-700">SKU</th>
									<th class="py-3 px-4 font-medium text-gray-700">Quantity</th>
									<th class="py-3 px-4 font-medium text-gray-700">Unit Price</th>
									<th class="py-3 px-4 font-medium text-gray-700">Status</th>
									<th class="py-3 px-4 font-medium text-gray-700">Actions</th>
								</tr>
							</thead>
							<tbody>
							@forelse($items as $item)
								<tr class="border-b border-gray-100 hover:bg-gray-50/50 transition">
									<td class="py-3 px-4 font-medium">{{ $item->name }}</td>
									<td class="py-3 px-4">{{ $item->sku }}</td>
									<td class="py-3 px-4">
										<span class="px-2 py-1 text-xs rounded-full font-medium
											@if($item->quantity <= $item->reorder_level) bg-red-100 text-red-800
											@elseif($item->quantity <= $item->reorder_level * 2) bg-yellow-100 text-yellow-800
											@else bg-green-100 text-green-800 @endif">
											{{ $item->quantity }}
										</span>
									</td>
									<td class="py-3 px-4">${{ number_format($item->unit_price, 2) }}</td>
									<td class="py-3 px-4">
										<span class="px-2 py-1 text-xs rounded-full font-medium
											@if($item->status === 'active') bg-green-100 text-green-800
											@elseif($item->status === 'inactive') bg-gray-100 text-gray-800
											@else bg-red-100 text-red-800 @endif">
											{{ ucfirst($item->status) }}
										</span>
									</td>
									<td class="py-3 px-4">
										<div class="flex items-center space-x-3">
											<a href="{{ route('admin.items.show', $item) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View</a>
											<a href="{{ route('admin.items.edit', $item) }}" class="text-green-600 hover:text-green-800 text-sm font-medium">Edit</a>
											<form method="POST" action="{{ route('admin.items.destroy', $item) }}" class="inline">
												@csrf
												@method('DELETE')
												<button class="text-red-600 hover:text-red-800 text-sm font-medium" onclick="return confirm('Are you sure you want to delete this item?')">Delete</button>
											</form>
										</div>
									</td>
								</tr>
							@empty
								<tr>
									<td class="py-8 text-center text-gray-500" colspan="6">No items found. Create your first item to get started.</td>
								</tr>
							@endforelse
							</tbody>
						</table>
					</div>
					
					@if($items->hasPages())
						<div class="mt-6 pt-4 border-t border-gray-200">
							{{ $items->links() }}
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
