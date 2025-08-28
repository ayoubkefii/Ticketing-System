<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">New User</h2>
	</x-slot>
	<div class="py-6">
		<div class="max-w-xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					<form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
						@csrf
						<div>
							<label class="block text-sm">Name</label>
							<input name="name" class="w-full rounded border-gray-300" required />
						</div>
						<div>
							<label class="block text-sm">Email</label>
							<input type="email" name="email" class="w-full rounded border-gray-300" required />
						</div>
						<div>
							<label class="block text-sm">Password</label>
							<input type="password" name="password" class="w-full rounded border-gray-300" required />
						</div>
						<div>
							<label class="block text-sm">Role</label>
							<select name="role" class="w-full rounded border-gray-300">
								@foreach(['demandeur','agent','admin'] as $r)
									<option value="{{ $r }}">{{ $r }}</option>
								@endforeach
							</select>
						</div>
						<div>
							<button class="px-4 py-2 bg-blue-600 text-white rounded">Create</button>
							<a href="{{ route('admin.users.index') }}" class="ml-2">Cancel</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout> 