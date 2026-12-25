<x-layouts.app title="Contact Us — CASTLIX">
    <section class="bg-navy-dark py-16 border-b border-gold-primary/15">
        <div class="mx-auto max-w-4xl px-4 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">Casting &amp; Production Desk</p>
            <h1 class="mt-3 font-serif text-4xl sm:text-5xl font-semibold text-cream-light">Enquire With CASTLIX</h1>
            <p class="mt-4 text-sm sm:text-base text-cream-light/75">
                Whether you are casting a national campaign, booking a portfolio shoot, or seeking representation, our team responds within 24 hours.
            </p>
        </div>
    </section>

    <section class="bg-cream-light text-charcoal-text py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-2xl bg-navy-primary text-cream-light p-8 shadow-xl space-y-6">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gold-primary font-semibold">Pune Studio</p>
                        <p class="mt-2 text-sm text-cream-light/85">{{ $settings['address'] ?? '3rd Floor 308, 21 Vantage, PK Chowk near Life Ville, Pimple Saudagar, Pune' }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gold-primary font-semibold">Direct Email</p>
                        <p class="mt-2 text-sm text-cream-light/85">{{ $settings['contact_email'] ?? 'contact.castlix@gmail.com' }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gold-primary font-semibold">Casting Hotline</p>
                        <p class="mt-2 text-sm text-cream-light/85">{{ $settings['contact_phone'] ?? '+91 9005004840' }}</p>
                    </div>
                    <div class="pt-4 border-t border-gold-primary/20">
                        <p class="text-xs text-cream-light/70">Operating Hours: {{ $settings['operating_hours'] ?? 'Mon – Sat, 10:00 AM – 7:30 PM IST' }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <form method="POST" action="{{ route('contact.store') }}" class="rounded-2xl bg-white p-8 shadow-md border border-charcoal-text/10 space-y-5">
                    @csrf
                    <h2 class="font-serif text-2xl font-semibold text-navy-primary">Send an Enquiry</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-charcoal-text/70 mb-1.5">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="input-cream">
                            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-charcoal-text/70 mb-1.5">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="input-cream">
                            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-charcoal-text/70 mb-1.5">Phone / WhatsApp *</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" required class="input-cream">
                            @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-charcoal-text/70 mb-1.5">Enquiry Type *</label>
                            <select name="enquiry_type" class="input-cream">
                                <option value="general" @selected(old('enquiry_type') === 'general')>General Casting Enquiry</option>
                                <option value="talent_booking" @selected(old('enquiry_type') === 'talent_booking')>Talent Booking</option>
                                <option value="portfolio_shoot" @selected(old('enquiry_type') === 'portfolio_shoot')>Model Portfolio Shoot</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-charcoal-text/70 mb-1.5">Project Brief / Message *</label>
                        <textarea name="message" rows="5" required class="input-cream" placeholder="Tell us about your project, shoot dates, city, or talent requirements...">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-navy w-full sm:w-auto">Submit Enquiry &rarr;</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
