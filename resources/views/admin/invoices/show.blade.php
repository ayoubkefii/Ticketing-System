<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Invoice Details: {{ $invoice->invoice_number }}</h2>
    </x-slot>
    
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Basic Information -->
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Invoice Number</label>
                                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $invoice->invoice_number }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Client</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $invoice->user->name ?? 'Unknown' }}</p>
                                        <p class="mt-1 text-xs text-gray-500">{{ $invoice->user->email ?? '' }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Status</label>
                                        <span class="mt-1 inline-flex px-2 py-1 text-xs rounded-full font-medium
                                            @if($invoice->status === 'paid') bg-green-100 text-green-800
                                            @elseif($invoice->status === 'overdue') bg-red-100 text-red-800
                                            @elseif($invoice->status === 'sent') bg-blue-100 text-blue-800
                                            @elseif($invoice->status === 'draft') bg-gray-100 text-gray-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ ucfirst($invoice->status) }}
                                        </span>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Due Date</label>
                                        <p class="mt-1 text-sm text-gray-900 @if($invoice->isOverdue()) text-red-600 font-medium @endif">
                                            {{ $invoice->due_date->format('M d, Y') }}
                                            @if($invoice->isOverdue())
                                                <span class="ml-2 text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">
                                                    {{ $invoice->days_overdue }} days overdue
                                                </span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Financial Details</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Total Amount</label>
                                        <p class="mt-1 text-2xl font-bold text-blue-600">${{ number_format($invoice->total_amount, 2) }}</p>
                                    </div>
                                    
                                    @if($invoice->notes)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Notes</label>
                                        <p class="mt-1 text-sm text-gray-900 bg-gray-50 p-3 rounded-lg">{{ $invoice->notes }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Invoice Items and Metadata -->
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Invoice Items</h3>
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-sm">
                                            <thead>
                                                <tr class="border-b border-gray-200">
                                                    <th class="text-left py-2 px-2 font-medium text-gray-700">Item</th>
                                                    <th class="text-left py-2 px-2 font-medium text-gray-700">Qty</th>
                                                    <th class="text-left py-2 px-2 font-medium text-gray-700">Price</th>
                                                    <th class="text-left py-2 px-2 font-medium text-gray-700">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($invoice->items as $item)
                                                    <tr class="border-b border-gray-100">
                                                        <td class="py-2 px-2">{{ $item->name }}</td>
                                                        <td class="py-2 px-2">{{ $item->pivot->quantity }}</td>
                                                        <td class="py-2 px-2">${{ number_format($item->pivot->unit_price, 2) }}</td>
                                                        <td class="py-2 px-2 font-medium">${{ number_format($item->pivot->total, 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Metadata</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Created By</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $invoice->creator->name ?? 'Unknown' }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Created At</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $invoice->created_at->format('M d, Y \a\t g:i A') }}</p>
                                    </div>
                                    
                                    @if($invoice->updated_by)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Last Updated By</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $invoice->updater->name ?? 'Unknown' }}</p>
                                    </div>
                                    @endif
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Last Updated</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $invoice->updated_at->format('M d, Y \a\t g:i A') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end space-x-4 pt-8 border-t border-gray-200">
                        <a href="{{ route('admin.invoices.index') }}" 
                            class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                            Back to Invoices
                        </a>
                        <a href="{{ route('admin.invoices.download', $invoice) }}" 
                            class="px-6 py-3 bg-purple-600 text-white font-medium rounded-xl hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition">
                            Download
                        </a>
                        <a href="{{ route('admin.invoices.edit', $invoice) }}" 
                            class="px-6 py-3 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                            Edit Invoice
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
