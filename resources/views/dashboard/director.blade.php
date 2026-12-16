<x-layouts.app title="Casting Director Dashboard — CASTLIX">
    <section class="bg-navy-dark border-b border-gold-primary/15 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-gold-primary">Casting Director Suite</p>
                <h1 class="mt-1 font-serif text-3xl sm:text-4xl font-semibold text-cream-light">{{ $user->name }}</h1>
                @if($user->company_name)
                    <p class="mt-1 text-xs text-cream-light/70">{{ $user->company_name }}</p>
                @endif
            </div>
            <div class="flex gap-3">
                <a href="{{ route('talent.index') }}" class="btn-gold !text-xs">Discover Talent &rarr;</a>
                <a href="{{ route('shortlist.index') }}" class="btn-outline-gold !text-xs">My Shortlist ({{ $shortlistedTalents->count() }})</a>
            </div>
        </div>
    </section>

    <section class="bg-navy-primary py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-8">
                <!-- Saved Shortlist -->
                <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="font-serif text-2xl text-gold-primary">Saved Casting Shortlist</h2>
                        <a href="{{ route('shortlist.index') }}" class="text-xs text-gold-primary hover:underline">Manage &amp; Book &rarr;</a>
                    </div>
                    @if($shortlistedTalents->count())
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($shortlistedTalents as $talent)
                                <x-talent-card :talent="$talent" />
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-cream-light/65">You have not shortlisted any profiles yet.</p>
                    @endif
                </div>

                <!-- Enquiry History -->
                <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6">
                    <h2 class="font-serif text-2xl text-gold-primary mb-4">Booking &amp; Enquiry History</h2>
                    <div class="space-y-3">
                        @forelse($enquiries as $enquiry)
                            <div class="rounded-xl bg-navy-dark/70 border border-gold-primary/15 p-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-gold-primary">
                                        {{ str_replace('_', ' ', $enquiry->enquiry_type) }}
                                    </span>
                                    <span class="rounded-full bg-gold-primary/15 px-3 py-0.5 text-[10px] font-semibold uppercase text-gold-primary">
                                        {{ $enquiry->status }}
                                    </span>
                                </div>
                                <p class="mt-2 text-sm text-cream-light/85">{{ $enquiry->message }}</p>
                                <p class="mt-2 text-[11px] text-cream-light/50">Submitted {{ $enquiry->created_at->format('d M Y, h:i A') }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-cream-light/65">No booking enquiries sent yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Account & Password -->
            <div class="lg:col-span-4">
                <form method="POST" action="{{ route('dashboard.account.update') }}"
                      class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <h3 class="font-serif text-xl text-gold-primary">Account Settings</h3>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Company / Production House</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Current Password (only to change)</label>
                        <input type="password" name="current_password" class="input-luxury">
                        @error('current_password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">New Password</label>
                        <input type="password" name="password" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs text-gold-primary mb-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="input-luxury">
                    </div>
                    <button type="submit" class="btn-outline-gold w-full !text-xs">Save Settings</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
