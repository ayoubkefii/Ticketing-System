<x-guest-layout>
	<div class="mb-4 text-center">
		<h1 class="text-2xl font-bold">Welcome back</h1>
		<p class="text-sm text-gray-600">Sign in to your TixFlow workspace</p>
	</div>

	<!-- Session Status -->
	<x-auth-session-status class="mb-4" :status="session('status')" />

	<form method="POST" action="{{ route('login') }}" class="space-y-4">
		@csrf

		<!-- Email Address -->
		<div>
			<x-input-label for="email" :value="__('Email')" />
			<x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
			<x-input-error :messages="$errors->get('email')" class="mt-2" />
		</div>

		<!-- Password -->
		<div>
			<x-input-label for="password" :value="__('Password')" />
			<x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
			<x-input-error :messages="$errors->get('password')" class="mt-2" />
		</div>

		<!-- Remember Me -->
		<div class="flex items-center justify-between">
			<label for="remember_me" class="inline-flex items-center">
				<input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
				<span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
			</label>
			@if (Route::has('password.request'))
				<a class="text-sm text-blue-700 hover:text-blue-800" href="{{ route('password.request') }}">
					{{ __('Forgot your password?') }}
				</a>
			@endif
		</div>

		<div class="pt-2 flex items-center justify-between">
			<a href="{{ route('register') }}" class="text-sm text-gray-600 hover:text-gray-800">Create account</a>
			<x-primary-button class="ms-3 !bg-blue-600 hover:!bg-blue-700">
				{{ __('Log in') }}
			</x-primary-button>
		</div>
	</form>
</x-guest-layout>
