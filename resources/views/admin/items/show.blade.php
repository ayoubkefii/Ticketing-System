<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Item Details: {{ $item->name }}</h2>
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
                                        <label class="block text-sm font-medium text-gray-600">Name</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $item->name }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">SKU</label>
                                        <p class="mt-1 text-sm text-gray-900 font-mono">{{ $item->sku }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Description</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $item->description ?: 'No description provided' }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Status</label>
                                        <span class="mt-1 inline-flex px-2 py-1 text-xs rounded-full font-medium
                                            @if($item->status === 'active') bg-green-100 text-green-800
                                            @elseif($item->status === 'inactive') bg-gray-100 text-gray-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Inventory</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Current Quantity</label>
                                        <p class="mt-1 text-sm text-gray-900">
                                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                                @if($item->quantity <= $item->reorder_level) bg-red-100 text-red-800
                                                @elseif($item->quantity <= $item->reorder_level * 2) bg-yellow-100 text-yellow-800
                                                @else bg-green-100 text-green-800 @endif">
                                                {{ $item->quantity }}
                                            </span>
                                        </p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Reorder Level</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $item->reorder_level }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Unit Price</label>
                                        <p class="mt-1 text-sm text-gray-900">${{ number_format($item->unit_price, 2) }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Total Value</label>
                                        <p class="mt-1 text-lg font-semibold text-blue-600">${{ number_format($item->total_value, 2) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Relationships and Metadata -->
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Relationships</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Category</label>
                                        <p class="mt-1 text-sm text-gray-900">
                                            @if($item->category)
                                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                                    {{ $item->category->name }}
                                                </span>
                                            @else
                                                <span class="text-gray-500">No category assigned</span>
                                            @endif
                                        </p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Supplier</label>
                                        <p class="mt-1 text-sm text-gray-900">
                                            @if($item->supplier)
                                                <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">
                                                    {{ $item->supplier->name }}
                                                </span>
                                            @else
                                                <span class="text-gray-500">No supplier assigned</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Metadata</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Created By</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $item->creator->name ?? 'Unknown' }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Created At</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $item->created_at->format('M d, Y \a\t g:i A') }}</p>
                                    </div>
                                    
                                    @if($item->updated_by)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Last Updated By</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $item->updater->name ?? 'Unknown' }}</p>
                                    </div>
                                    @endif
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Last Updated</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $item->updated_at->format('M d, Y \a\t g:i A') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end space-x-4 pt-8 border-t border-gray-200">
                        <a href="{{ route('admin.items.index') }}" 
                            class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                            Back to Items
                        </a>
                        <a href="{{ route('admin.items.edit', $item) }}" 
                            class="px-6 py-3 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                            Edit Item
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
