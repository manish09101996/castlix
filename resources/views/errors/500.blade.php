<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 — Temporary Service Issue | CASTLIX</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#070A12] text-cream-light flex items-center justify-center px-4">
    <div class="max-w-lg w-full text-center rounded-3xl border border-gold-primary/25 bg-[#0B111E] p-8 sm:p-12 shadow-2xl">
        <a href="{{ url('/') }}" class="inline-block mb-6">
            <img src="{{ asset('images/castlix-logo.png') }}" alt="CASTLIX" class="h-12 w-auto mx-auto">
        </a>
        <p class="text-xs font-bold uppercase tracking-[0.3em] text-gold-primary">Temporary Interruption</p>
        <h1 class="mt-3 font-serif text-3xl sm:text-4xl font-semibold text-white">We&rsquo;ll Be Right Back</h1>
        <p class="mt-3 text-sm text-cream-light/70 leading-relaxed">
            Something went wrong on our end while loading this page. Please refresh in a moment or reach our Pune casting desk directly.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ url('/') }}" class="btn-gold !text-xs">Return Home &rarr;</a>
            <a href="{{ url('/contact') }}" class="btn-outline-gold !text-xs">Contact CASTLIX</a>
        </div>
    </div>
</body>
</html>
