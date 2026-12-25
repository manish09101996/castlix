@php
    $contactAddress = (! empty($settings['address']) && ! str_contains($settings['address'], 'Andheri West'))
        ? $settings['address']
        : '3rd Floor 308, 21 Vantage, PK Chowk near Life Ville, Pimple Saudagar, Pune';
    $contactEmail = (! empty($settings['contact_email']) && $settings['contact_email'] !== 'casting@castlix.com')
        ? $settings['contact_email']
        : 'contact.castlix@gmail.com';
    $contactPhone = (! empty($settings['contact_phone']) && $settings['contact_phone'] !== '+91 98200 12345')
        ? $settings['contact_phone']
        : '+91 9005004840';
    $rawWa = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '');
    if ($rawWa === '' || $rawWa === '919820012345') {
        $rawWa = '919005004840';
    } elseif (strlen($rawWa) === 10) {
        $rawWa = '91' . $rawWa;
    }
    $waMsg = urlencode($settings['whatsapp_message'] ?? 'Hello CASTLIX, I would like to enquire about casting and talent.');
@endphp

<x-layouts.app
    title="Contact CASTLIX Pune — Casting & Portfolio Studio"
    metaDescription="Visit or contact CASTLIX at 3rd Floor 308, 21 Vantage, PK Chowk, Pimple Saudagar, Pune. Call +91 9005004840 for casting, talent booking, or portfolio shoots."
>
    <section class="bg-navy-dark py-16 border-b border-gold-primary/15">
        <div class="mx-auto max-w-4xl px-4 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">Pimple Saudagar, Pune &bull; Casting Desk</p>
            <h1 class="mt-3 font-serif text-4xl sm:text-5xl font-semibold text-cream-light">Enquire With CASTLIX Pune</h1>
            <p class="mt-4 text-sm sm:text-base text-cream-light/75">
                Whether you are casting a brand campaign, booking a modelling portfolio shoot in Pune, or seeking representation, our team responds within 24 hours.
            </p>
        </div>
    </section>

    <section class="bg-cream-light text-charcoal-text py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-2xl bg-navy-primary text-cream-light p-8 shadow-xl space-y-6">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gold-primary font-semibold">Pune Studio</p>
                        <p class="mt-2 text-sm text-cream-light/85">{{ $contactAddress }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gold-primary font-semibold">Direct Email</p>
                        <a href="mailto:{{ $contactEmail }}" class="mt-2 inline-block text-sm text-cream-light/85 hover:text-gold-primary transition">{{ $contactEmail }}</a>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gold-primary font-semibold">Casting Hotline &amp; WhatsApp</p>
                        <div class="mt-2 flex flex-wrap items-center gap-3">
                            <a href="tel:+{{ ltrim(preg_replace('/\D+/', '', $contactPhone), '+') }}" class="text-sm text-cream-light/85 hover:text-gold-primary transition">{{ $contactPhone }}</a>
                            <a href="https://wa.me/{{ $rawWa }}?text={{ $waMsg }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center rounded-full bg-emerald-500 px-3.5 py-1 text-xs font-semibold text-white hover:bg-emerald-400 transition">
                                WhatsApp &rarr;
                            </a>
                        </div>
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
