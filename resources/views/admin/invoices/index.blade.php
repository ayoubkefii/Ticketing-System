<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Invoice Management</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="flex justify-between items-center mb-6">
				<a href="{{ route('admin.invoices.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white font-medium shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400/60 transition">
					New Invoice
				</a>
			</div>
			
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-6 text-gray-900">
					<div class="overflow-x-auto">
						<table class="w-full text-left">
							<thead>
								<tr class="border-b border-gray-200">
									<th class="py-3 px-4 font-medium text-gray-700">Invoice #</th>
									<th class="py-3 px-4 font-medium text-gray-700">Client</th>
									<th class="py-3 px-4 font-medium text-gray-700">Due Date</th>
									<th class="py-3 px-4 font-medium text-gray-700">Amount</th>
									<th class="py-3 px-4 font-medium text-gray-700">Status</th>
									<th class="py-3 px-4 font-medium text-gray-700">Actions</th>
								</tr>
							</thead>
							<tbody>
							@forelse($invoices as $invoice)
								<tr class="border-b border-gray-100 hover:bg-gray-50/50 transition">
									<td class="py-3 px-4 font-medium">{{ $invoice->invoice_number }}</td>
									<td class="py-3 px-4">{{ $invoice->user->name ?? 'Unknown' }}</td>
									<td class="py-3 px-4">
										<span class="@if($invoice->isOverdue()) text-red-600 font-medium @endif">
											{{ $invoice->due_date->format('M d, Y') }}
										</span>
									</td>
									<td class="py-3 px-4 font-medium">${{ number_format($invoice->total_amount, 2) }}</td>
									<td class="py-3 px-4">
										<span class="px-2 py-1 text-xs rounded-full font-medium
											@if($invoice->status === 'paid') bg-green-100 text-green-800
											@elseif($invoice->status === 'overdue') bg-red-100 text-red-800
											@elseif($invoice->status === 'sent') bg-blue-100 text-blue-800
											@elseif($invoice->status === 'draft') bg-gray-100 text-gray-800
											@else bg-yellow-100 text-yellow-800 @endif">
											{{ ucfirst($invoice->status) }}
										</span>
									</td>
									<td class="py-3 px-4">
										<div class="flex items-center space-x-3">
											<a href="{{ route('admin.invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View</a>
											<a href="{{ route('admin.invoices.edit', $invoice) }}" class="text-green-600 hover:text-green-800 text-sm font-medium">Edit</a>
											<a href="{{ route('admin.invoices.download', $invoice) }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium">Download</a>
											<form method="POST" action="{{ route('admin.invoices.destroy', $invoice) }}" class="inline">
												@csrf
												@method('DELETE')
												<button class="text-red-600 hover:text-red-800 text-sm font-medium" onclick="return confirm('Are you sure you want to delete this invoice?')">Delete</button>
											</form>
										</div>
									</td>
								</tr>
							@empty
								<tr>
									<td class="py-8 text-center text-gray-500" colspan="6">No invoices found. Create your first invoice to get started.</td>
								</tr>
							@endforelse
							</tbody>
						</table>
					</div>
					
					@if($invoices->hasPages())
						<div class="mt-6 pt-4 border-t border-gray-200">
							{{ $invoices->links() }}
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
