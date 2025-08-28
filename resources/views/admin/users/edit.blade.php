<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit User</h2>
	</x-slot>
	<div class="py-8">
		<div class="max-w-xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white/80 backdrop-blur ring-1 ring-white/60 overflow-hidden shadow-xl sm:rounded-2xl">
				<div class="p-8 text-gray-900">
					<form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
						@csrf
						@method('PUT')
						
						<div>
							<label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
							<input id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="Enter full name" class="w-full rounded-xl border border-gray-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 px-4 py-2.5 transition" required />
						</div>
						
						<div>
							<label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
							<input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Enter email address" class="w-full rounded-xl border border-gray-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 px-4 py-2.5 transition" required />
						</div>
						
						<div>
							<label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
							<input id="password" type="password" name="password" placeholder="Leave blank to keep current password" class="w-full rounded-xl border border-gray-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 px-4 py-2.5 transition" />
							<p class="mt-1 text-xs text-gray-500">Leave blank to keep the current password</p>
						</div>
						
						<div>
							<label for="role" class="block text-sm font-medium text-gray-700 mb-2">User Role</label>
							<select id="role" name="role" class="w-full rounded-xl border border-gray-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 px-4 py-2.5 transition">
								@foreach(['demandeur','agent','admin'] as $r)
									<option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ ucfirst($r) }}</option>
								@endforeach
							</select>
						</div>
						
						<div class="pt-2">
							<button class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white font-medium shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400/60 transition">
								Save Changes
							</button>
							<a href="{{ route('admin.users.index') }}" class="ml-3 text-gray-600 hover:text-gray-900">Cancel</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 