@props(['title' => 'Admin Dashboard — CASTLIX'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-navy-dark text-cream-light flex" x-data="{ sidebarOpen: false }">

    <!-- Luxury Dark Admin Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-40 w-64 transform bg-navy-primary border-r border-gold-primary/15 transition-transform duration-200 lg:static lg:translate-x-0 flex flex-col"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        <div class="flex h-20 items-center justify-between px-6 border-b border-gold-primary/15">
            <a href="{{ route('admin.dashboard') }}">
                <x-brand-logo size="sm" />
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-cream-light/60 hover:text-gold-primary">&times;</button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-5 text-sm">
            @php
                $sections = [
                    'Overview' => [
                        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard'],
                    ],
                    'Talent & Productions' => [
                        ['route' => 'admin.talent.index', 'pattern' => 'admin.talent.*', 'label' => 'Talent Profiles'],
                        ['route' => 'admin.casting-calls.index', 'pattern' => 'admin.casting-calls.*', 'label' => 'Casting Calls'],
                        ['route' => 'admin.success-stories.index', 'pattern' => 'admin.success-stories.*', 'label' => 'Our Work / Stories'],
                    ],
                    'Website CMS' => [
                        ['route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'label' => 'Homepage & Settings'],
                        ['route' => 'admin.pages.index', 'pattern' => 'admin.pages.*', 'label' => 'Pages CMS'],
                        ['route' => 'admin.team.index', 'pattern' => 'admin.team.*', 'label' => 'Our Team'],
                        ['route' => 'admin.clients.index', 'pattern' => 'admin.clients.*', 'label' => 'Our Clients'],
                        ['route' => 'admin.blogs.index', 'pattern' => 'admin.blogs.*', 'label' => 'Blogs'],
                        ['route' => 'admin.testimonials.index', 'pattern' => 'admin.testimonials.*', 'label' => 'Testimonials'],
                        ['route' => 'admin.faqs.index', 'pattern' => 'admin.faqs.*', 'label' => 'FAQs Manager'],
                    ],
                    'Operations & Master' => [
                        ['route' => 'admin.enquiries.index', 'pattern' => 'admin.enquiries.*', 'label' => 'Enquiries & Bookings'],
                        ['route' => 'admin.cities.index', 'pattern' => 'admin.cities.*', 'label' => 'Cities'],
                        ['route' => 'admin.age-groups.index', 'pattern' => 'admin.age-groups.*', 'label' => 'Age Groups'],
                        ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'label' => 'Users & Roles'],
                    ],
                ];
            @endphp

            @foreach($sections as $heading => $items)
                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.2em] text-gold-primary/70">{{ $heading }}</p>
                    <div class="space-y-1">
                        @foreach($items as $item)
                            <a href="{{ route($item['route']) }}"
                               class="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-medium transition {{ request()->routeIs($item['pattern']) ? 'bg-gold-primary text-navy-dark font-semibold shadow-sm' : 'text-cream-light/80 hover:bg-navy-card hover:text-gold-primary' }}">
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        <div class="border-t border-gold-primary/15 p-4 space-y-2">
            <a href="{{ route('home') }}" target="_blank"
               class="flex w-full items-center justify-center rounded-xl border border-gold-primary/30 px-4 py-2 text-xs font-medium text-gold-primary hover:bg-gold-primary/10 transition">
                View Live Site &rarr;
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full rounded-xl bg-navy-card px-4 py-2 text-xs font-medium text-cream-light/70 hover:text-red-300 transition">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-20 border-b border-gold-primary/15 bg-navy-primary/70 backdrop-blur px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden rounded-lg p-2 text-gold-primary hover:bg-navy-card">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="font-serif text-xl font-semibold text-cream-light">{{ $heading ?? 'CASTLIX Admin' }}</h1>
            </div>
            <div class="flex items-center gap-3 text-xs text-cream-light/75">
                <span class="hidden sm:inline">Signed in as <strong class="text-gold-primary">{{ auth()->user()->name }}</strong></span>
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8 overflow-x-hidden">
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-gold-primary/40 bg-navy-card px-4 py-3 text-sm text-gold-primary">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 rounded-xl border border-red-400/40 bg-red-950/50 px-4 py-3 text-sm text-red-200">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-400/40 bg-red-950/50 px-4 py-3 text-sm text-red-200">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
