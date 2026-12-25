<x-layouts.app
    title="Member Login — CASTLIX Pune"
    metaDescription="Sign in to your CASTLIX account to manage your artist portfolio, audition applications, or casting director shortlists."
>
    <section class="bg-navy-dark bg-navy-radial py-16 lg:py-24">
        <div class="mx-auto max-w-md px-4">
            <div class="rounded-3xl border border-gold-primary/25 bg-navy-card p-8 shadow-2xl">
                <div class="text-center mb-6">
                    <x-brand-logo size="lg" class="mx-auto justify-center" />
                    <h1 class="mt-5 font-serif text-3xl font-semibold text-cream-light">Welcome Back</h1>
                    <p class="mt-1 text-xs text-cream-light/70">Sign in to manage your portfolio, shortlists, or casting desk.</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gold-primary mb-1.5">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus class="input-luxury">
                        @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gold-primary mb-1.5">Password</label>
                        <input type="password" name="password" required class="input-luxury">
                        @error('password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 text-cream-light/75">
                            <input type="checkbox" name="remember" class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary focus:ring-gold-primary">
                            <span>Keep me signed in</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-gold w-full">Sign In &rarr;</button>
                </form>

                <p class="mt-6 text-center text-xs text-cream-light/65">
                    New to CASTLIX?
                    <a href="{{ route('register') }}" class="font-semibold text-gold-primary hover:underline">Register as Talent or Casting Director</a>
                </p>
            </div>
        </div>
    </section>
</x-layouts.app>
