<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VehicleHub - Smart Vehicle Management System</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap');
body { font-family: 'Inter', system-ui, sans-serif; }
.heading-font { font-family: 'Space Grotesk', sans-serif; }
.hero-bg {
    background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.85)),
                url('https://images.unsplash.com/photo-1492144534652-916b4c2e4d5f') center/cover no-repeat;
}
</style>
</head>
<body class="bg-zinc-950 text-zinc-200 overflow-x-hidden">

<!-- Navbar -->
<nav class="fixed top-0 left-0 right-0 z-50 bg-zinc-950/80 backdrop-blur-lg border-b border-zinc-800">
<div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-11 h-11 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center text-3xl shadow-lg">🚗</div>
<div>
<span class="heading-font text-3xl font-bold tracking-tighter">VehicleHub</span>
</div>
</div>
<div class="hidden md:flex items-center gap-10 text-sm font-medium">
<a href="#features" class="hover:text-white transition">Features</a>
<a href="#fleet" class="hover:text-white transition">Fleet</a>
<a href="#benefits" class="hover:text-white transition">Benefits</a>
</div>
<div class="flex items-center gap-4">
<a href="{{ url('/admin/login') }}" class="px-6 py-2.5 text-sm font-medium hover:bg-zinc-900 rounded-3xl transition flex items-center gap-2">
<i class="fa-solid fa-shield-halved"></i> Admin Login
</a>
<a href="{{ url('/admin/login') }}" class="px-7 py-2.5 bg-white text-zinc-900 font-semibold rounded-3xl hover:bg-zinc-100 transition flex items-center gap-2">
<i class="fa-solid fa-arrow-right"></i> Go to Dashboard
</a>
</div>
</div>
</nav>

<!-- Hero Section -->
<section class="hero-bg min-h-screen flex items-center pt-20">
<div class="max-w-7xl mx-auto px-6 pt-20 pb-24">
<div class="grid lg:grid-cols-2 gap-12 items-center">
<div class="space-y-8">
<div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-5 py-2 rounded-3xl text-sm">
<span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
Powered by Filament Admin
</div>
<h1 class="heading-font text-6xl lg:text-7xl font-bold tracking-tighter leading-none">
Complete Vehicle<br>
<span class="bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">Fleet Management</span>
</h1>
<p class="text-xl text-zinc-400 max-w-lg">
Track vehicles in real-time, manage maintenance, drivers, and routes — all from a powerful Filament-powered admin panel.
</p>
<div class="flex flex-wrap gap-4">
<a href="{{ url('/admin/login') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 font-semibold rounded-3xl text-lg transition flex items-center gap-3">
Access Admin Panel
<i class="fa-solid fa-arrow-right"></i>
</a>
</div>
</div>

<!-- Hero Image -->
<div class="relative hidden lg:block">
<div class="relative bg-zinc-900/70 backdrop-blur-xl border border-zinc-700 rounded-3xl overflow-hidden shadow-2xl">
<img src="https://images.unsplash.com/photo-1583121274602-3e2820c69888" 
     alt="Modern Fleet Management"
     class="w-full rounded-2xl object-cover">
</div>
</div>
</div>
</div>
</section>

<!-- Features -->
<section id="features" class="py-24 bg-zinc-950">
<div class="max-w-7xl mx-auto px-6">
<div class="text-center mb-16">
<h2 class="heading-font text-5xl font-bold">Powerful Features for Your Fleet</h2>
</div>
<div class="grid md:grid-cols-3 gap-8">
<div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-10">
<div class="text-6xl mb-6">📍</div>
<h3 class="text-2xl font-semibold mb-3">Live GPS Tracking</h3>
<p class="text-zinc-400">Real-time location and route monitoring inside your Filament dashboard.</p>
</div>
<div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-10">
<div class="text-6xl mb-6">🔧</div>
<h3 class="text-2xl font-semibold mb-3">Smart Maintenance</h3>
<p class="text-zinc-400">Automated schedules, reminders, and full service history.</p>
</div>
<div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-10">
<div class="text-6xl mb-6">👷</div>
<h3 class="text-2xl font-semibold mb-3">Driver Management</h3>
<p class="text-zinc-400">Performance tracking, license expiry alerts & more.</p>
</div>
</div>
</div>
</section>

<!-- Vehicle Fleet Showcase -->
<!-- Vehicle Fleet Showcase -->
<section id="fleet" class="py-20 bg-zinc-900">
<div class="max-w-7xl mx-auto px-6">
<div class="text-center mb-12">
<h2 class="heading-font text-5xl font-bold mb-3">Your Fleet at a Glance</h2>
<p class="text-zinc-400 text-lg">Professional vehicle management starts with a clear view of your assets</p>
</div>
<div class="grid md:grid-cols-2 gap-8">

<!-- Left Image: Real-time GPS Dashboard (NEW RELIABLE IMAGE) -->
<div class="rounded-3xl overflow-hidden shadow-2xl border border-zinc-700">
<img src="https://images.unsplash.com/photo-1583121274602-3e2820c69888" 
     alt="Real-time GPS Tracking Dashboard"
     class="w-full h-full object-cover">
<div class="p-6 bg-zinc-900">
<p class="font-medium">Real-time GPS & Navigation Dashboard</p>
</div>
</div>

<!-- Right Image: Organized Fleet -->
<div class="rounded-3xl overflow-hidden shadow-2xl border border-zinc-700">
<img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000" 
     alt="Organized Vehicle Fleet"
     class="w-full h-full object-cover">
<div class="p-6 bg-zinc-900">
<p class="font-medium">Organized Fleet Management</p>
</div>
</div>

</div>

<div class="mt-8 text-center">
<a href="{{ url('/admin/login') }}" class="inline-flex items-center gap-3 px-8 py-4 border border-zinc-400 hover:border-white rounded-3xl transition">
See Full Fleet in Admin Panel →
</a>
</div>
</div>
</section>

<!-- Benefits Section (Newly Added) -->
<section id="benefits" class="py-24 bg-zinc-950">
<div class="max-w-7xl mx-auto px-6">
<div class="text-center mb-16">
<h2 class="heading-font text-5xl font-bold">Why Choose VehicleHub?</h2>
<p class="text-zinc-400 text-lg mt-3">Powerful benefits that transform how you manage your fleet</p>
</div>
<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
<div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-8 text-center">
<div class="text-5xl mb-6">⏱️</div>
<h3 class="text-2xl font-semibold mb-3">Save Time</h3>
<p class="text-zinc-400">Automate routine tasks and get instant insights from your dashboard.</p>
</div>
<div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-8 text-center">
<div class="text-5xl mb-6">💰</div>
<h3 class="text-2xl font-semibold mb-3">Reduce Costs</h3>
<p class="text-zinc-400">Lower fuel consumption, maintenance expenses, and downtime.</p>
</div>
<div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-8 text-center">
<div class="text-5xl mb-6">🔒</div>
<h3 class="text-2xl font-semibold mb-3">Enhanced Safety</h3>
<p class="text-zinc-400">Monitor driver behavior and ensure compliance with alerts.</p>
</div>
<div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-8 text-center">
<div class="text-5xl mb-6">📈</div>
<h3 class="text-2xl font-semibold mb-3">Better Decisions</h3>
<p class="text-zinc-400">Data-driven reports and analytics for smarter fleet management.</p>
</div>
</div>
</div>
</section>

<!-- CTA -->
<section class="py-24 bg-zinc-950">
<div class="max-w-4xl mx-auto text-center px-6">
<h2 class="heading-font text-5xl font-bold mb-6">Ready to take control of your vehicles?</h2>
<p class="text-xl text-zinc-400 mb-10">Login to your Filament Admin Panel and start managing efficiently.</p>
<a href="{{ url('/admin/login') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-3xl font-semibold text-xl hover:scale-105 transition">
<i class="fa-solid fa-right-to-bracket"></i>
Go to Admin Dashboard
</a>
</div>
</section>

<!-- Footer -->
<footer class="bg-black py-12 text-center text-zinc-500 text-sm border-t border-zinc-900">
<p>© 2026 VehicleHub • Vehicle Management System built with Laravel + Filament</p>
<p class="mt-2 text-xs">Developed by <span class="text-blue-400">Md Tamzidul Islam</span>, Full Stack Web Developer</p>
</footer>

<script>
tailwind.config = { content: [], theme: { extend: {} } };
</script>
</body>
</html>