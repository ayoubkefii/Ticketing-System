<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>TixFlow • Helpdesk reinvented</title>
		@vite(['resources/css/app.css','resources/js/app.js'])
		<style>
			@keyframes aurora { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
			@keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
			@keyframes shimmer { 0%{background-position:-200% 0} 100%{background-position:200% 0} }
			@keyframes rise { 0%{opacity:0; transform:translateY(20px)} 100%{opacity:1; transform:translateY(0)} }
		</style>
	</head>
	<body class="bg-white text-gray-900 antialiased">
		<!-- AURORA BACKDROP -->
		<div class="fixed inset-0 -z-10 overflow-hidden">
			<div class="absolute inset-0 bg-[linear-gradient(120deg,#0ea5e9,40%,#2563eb,60%,#60a5fa)] bg-[length:200%_200%] animate-[aurora_16s_ease-in-out_infinite] opacity-20"></div>
			<div class="absolute -top-40 -left-40 h-[38rem] w-[38rem] rounded-full bg-blue-400/25 blur-3xl animate-[float_9s_ease-in-out_infinite]"></div>
			<div class="absolute -bottom-40 -right-32 h-[42rem] w-[42rem] rounded-full bg-sky-300/25 blur-3xl animate-[float_11s_ease-in-out_infinite]" style="animation-delay:.8s"></div>
		</div>

		<!-- NAV -->
		<nav class="max-w-7xl mx-auto px-6 pt-6 flex items-center justify-between">
			<a href="/" class="flex items-center gap-3 group">
				<span class="relative inline-flex w-12 h-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-sky-400 text-white shadow-xl shadow-blue-600/30 group-hover:scale-105 transition">
					<!-- custom emblem -->
					<svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16v2H4zM6 10h12v9a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-9zm2 2v7h8v-7H8z"/></svg>
				</span>
				<span class="text-xl font-semibold tracking-tight bg-clip-text text-transparent bg-[linear-gradient(90deg,#1d4ed8,#60a5fa,#1d4ed8)] bg-[length:200%_200%] animate-[aurora_10s_linear_infinite]">TixFlow</span>
			</a>
			<div class="flex items-center gap-3">
				@auth
					<a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition">Dashboard</a>
				@else
					<a href="{{ route('login') }}" class="px-4 py-2 rounded-lg border border-blue-600 text-blue-700 font-medium hover:bg-blue-50 transition">Log in</a>
					<a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition">Register</a>
				@endauth
			</div>
		</nav>

		<!-- HERO -->
		<header class="max-w-7xl mx-auto px-6 pt-10 pb-16 lg:pt-16 lg:pb-24 grid lg:grid-cols-2 gap-10 items-center">
			<div class="space-y-6 animate-[rise_.8s_ease-out_forwards]">
				<p class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold ring-1 ring-blue-200">New • Cinematic helpdesk UI</p>
				<h1 class="text-5xl md:text-7xl font-black leading-[1.05]">
					<span class="bg-clip-text text-transparent bg-[linear-gradient(90deg,#0ea5e9,#2563eb,#60a5fa)] bg-[length:180%_180%] animate-[aurora_12s_linear_infinite]">Support that feels futuristic</span>
				</h1>
				<p class="text-lg md:text-xl text-gray-600 max-w-2xl">Lightning‑fast ticketing, real‑time agent alerts, and curated stock control — all crafted in a blue/white aesthetic with fluid motion.</p>
				<div class="flex flex-wrap gap-4">
					@auth
						<a href="{{ route('dashboard') }}" class="relative px-6 py-3 rounded-xl bg-blue-600 text-white font-semibold shadow-lg hover:shadow-blue-500/30 transition hover:-translate-y-0.5">
							<span class="absolute inset-0 rounded-xl bg-white/10 opacity-0 hover:opacity-100 transition"></span>
							Open Dashboard
						</a>
					@else
						<a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-blue-600 text-white font-semibold shadow-lg hover:shadow-blue-500/30 transition hover:-translate-y-0.5">Get Started</a>
						<a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-white text-blue-700 font-semibold ring-1 ring-blue-200 hover:bg-blue-50 transition">Sign in</a>
					@endauth
				</div>
				<!-- badges -->
				<div class="grid grid-cols-3 gap-4 pt-4">
					<div class="rounded-2xl bg-white ring-1 ring-gray-100 p-4 text-center shadow-sm hover:shadow-md transition animate-[float_8s_ease-in-out_infinite]">
						<div class="text-2xl font-extrabold text-blue-700">24/7</div>
						<div class="text-xs text-gray-500">Availability</div>
					</div>
					<div class="rounded-2xl bg-white ring-1 ring-gray-100 p-4 text-center shadow-sm hover:shadow-md transition animate-[float_9s_ease-in-out_infinite]" style="animation-delay:.6s">
						<div class="text-2xl font-extrabold text-blue-700">Realtime</div>
						<div class="text-xs text-gray-500">Notifications</div>
					</div>
					<div class="rounded-2xl bg-white ring-1 ring-gray-100 p-4 text-center shadow-sm hover:shadow-md transition animate-[float_10s_ease-in-out_infinite]" style="animation-delay:1.2s">
						<div class="text-2xl font-extrabold text-blue-700">Stock</div>
						<div class="text-xs text-gray-500">Integrated</div>
					</div>
				</div>
		</div>

			<!-- 3D CARD STACK -->
			<div class="relative">
				<div class="relative rounded-[1.75rem] p-6 sm:p-8 lg:p-10 ring-1 ring-blue-200/60 bg-gradient-to-br from-blue-600 to-blue-700 shadow-2xl">
					<div class="grid gap-4">
						@php $cards = ['Tickets' => 'Submit • Track • Resolve','Stock' => 'Articles • Quantities • Prices','Realtime' => 'Instant agent alerts','Secure' => 'Roles & approvals']; @endphp
						@foreach($cards as $title => $desc)
							<div class="group rounded-2xl bg-white/10 backdrop-blur ring-1 ring-white/20 p-4 hover:bg-white/15 transition">
								<div class="flex items-center justify-between">
									<div>
										<div class="text-blue-100 text-sm">{{ $title }}</div>
										<div class="text-white font-semibold">{{ $desc }}</div>
									</div>
									<svg class="w-5 h-5 text-white/70 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
								</div>
							</div>
						@endforeach
					</div>
				</div>
			</div>
		</header>

		<!-- FEATURES GRID -->
		<section id="features" class="max-w-7xl mx-auto px-6 pb-20">
			<h2 class="text-3xl font-bold text-center">Why teams choose TixFlow</h2>
			<p class="mt-2 text-center text-gray-600">Clean workflows, modern security, and fast response times.</p>
			<div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
				@php
					$items = [
						['Dashboards','Demandeur, Agent, Admin • tailored views'],
						['Lifecycle','Pending → In progress → Resolved'],
						['Moderation','Admin approves agent articles'],
						['Notifications','Agents notified on new tickets'],
						['Performance','Snappy Blade + Tailwind UI'],
						['Responsive','Beautiful on every device'],
					];
				@endphp
				@foreach($items as [$t,$d])
					<div class="rounded-2xl p-6 ring-1 ring-gray-100 bg-white shadow-sm hover:-translate-y-1 hover:shadow-xl transition">
						<div class="flex items-center gap-3">
							<span class="inline-flex w-10 h-10 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
								<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
							</span>
							<h3 class="font-semibold">{{ $t }}</h3>
						</div>
						<p class="mt-3 text-sm text-gray-600">{{ $d }}</p>
					</div>
				@endforeach
			</div>
		</section>

		<!-- CALL TO ACTION STRIP -->
		<section id="cta" class="pb-24">
			<div class="max-w-7xl mx-auto px-6">
				<div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-600 to-sky-500 text-white ring-1 ring-blue-200 shadow-2xl">
					<div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(255,255,255,.12)_25%,transparent_25%,transparent_50%,rgba(255,255,255,.12)_50%,rgba(255,255,255,.12)_75%,transparent_75%,transparent)] bg-[length:200%_100%] animate-[shimmer_6s_linear_infinite]"></div>
					<div class="relative p-8 md:p-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
						<div>
							<h3 class="text-2xl md:text-3xl font-bold">Let’s ship answers faster.</h3>
							<p class="mt-1 text-blue-100">Spin up your role‑based workspace in seconds.</p>
						</div>
						<div class="flex gap-3">
							@auth
								<a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-xl bg-white text-blue-700 font-semibold shadow hover:-translate-y-0.5 transition">Open Dashboard</a>
							@else
								<a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-white text-blue-700 font-semibold shadow hover:-translate-y-0.5 transition">Create account</a>
								<a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-white/10 text-white font-semibold ring-1 ring-white/30 hover:bg-white/20 transition">Sign in</a>
							@endauth
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- FOOTER -->
		<footer class="border-t border-gray-100 bg-white/80 backdrop-blur">
			<div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-4">
				<div class="flex items-center gap-3">
					<span class="inline-flex w-9 h-9 items-center justify-center rounded-lg bg-blue-600 text-white">
						<svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16v2H4zM6 10h12v9a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-9z"/></svg>
					</span>
					<p class="text-sm text-gray-600">© {{ now()->year }} TixFlow — built with Laravel 11, Blade & Tailwind.</p>
				</div>
				<ul class="flex items-center gap-6 text-sm">
					<li><a href="#features" class="hover:text-blue-700 transition">Features</a></li>
					@auth
						<li><a href="{{ route('dashboard') }}" class="hover:text-blue-700 transition">Dashboard</a></li>
					@else
						<li><a href="{{ route('login') }}" class="hover:text-blue-700 transition">Login</a></li>
						<li><a href="{{ route('register') }}" class="hover:text-blue-700 transition">Register</a></li>
					@endauth
				</ul>
			</div>
		</footer>
	</body>
</html> 