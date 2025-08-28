<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">User Management</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="flex justify-between items-center mb-6">
				<a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white font-medium shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400/60 transition">
					New User
				</a>
			</div>
			
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-6 text-gray-900">
					<div class="overflow-x-auto">
						<table class="w-full text-left">
							<thead>
								<tr class="border-b border-gray-200">
									<th class="py-3 px-4 font-medium text-gray-700">Name</th>
									<th class="py-3 px-4 font-medium text-gray-700">Email</th>
									<th class="py-3 px-4 font-medium text-gray-700">Role</th>
									<th class="py-3 px-4 font-medium text-gray-700">Actions</th>
								</tr>
							</thead>
							<tbody>
							@foreach($users as $user)
								<tr class="border-b border-gray-100 hover:bg-gray-50/50 transition">
									<td class="py-3 px-4 font-medium">{{ $user->name }}</td>
									<td class="py-3 px-4">{{ $user->email }}</td>
									<td class="py-3 px-4">
										<span class="px-3 py-1 text-xs rounded-full font-medium
											@if($user->role === 'admin') bg-red-100 text-red-800
											@elseif($user->role === 'agent') bg-blue-100 text-blue-800
											@else bg-green-100 text-green-800 @endif">
											{{ ucfirst($user->role) }}
										</span>
									</td>
									<td class="py-3 px-4">
										<div class="flex items-center space-x-3">
											<a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
											<form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
												@csrf
												@method('DELETE')
												<button class="text-red-600 hover:text-red-800 text-sm font-medium" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
											</form>
										</div>
									</td>
								</tr>
							@endforeach
							</tbody>
						</table>
					</div>
					
					@if($users->hasPages())
						<div class="mt-6 pt-4 border-t border-gray-200">
							{{ $users->links() }}
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 