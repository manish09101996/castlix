<x-layouts.admin heading="Dashboard Overview">
    <!-- KPI Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5">
            <p class="text-[11px] uppercase tracking-widest text-gold-primary">Total Talent</p>
            <p class="mt-2 font-serif text-3xl font-bold text-cream-light">{{ $stats['total_talent'] }}</p>
            <p class="mt-1 text-xs text-cream-light/65">{{ $stats['published_talent'] }} Published &bull; {{ $stats['draft_talent'] }} Draft</p>
        </div>
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5">
            <p class="text-[11px] uppercase tracking-widest text-gold-primary">Open Calls</p>
            <p class="mt-2 font-serif text-3xl font-bold text-cream-light">{{ $stats['open_casting_calls'] }}</p>
            <a href="{{ route('admin.casting-calls.index') }}" class="mt-1 inline-block text-xs text-gold-primary hover:underline">Manage Calls &rarr;</a>
        </div>
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5">
            <p class="text-[11px] uppercase tracking-widest text-gold-primary">Applications</p>
            <p class="mt-2 font-serif text-3xl font-bold text-cream-light">{{ $stats['total_applications'] }}</p>
            <p class="mt-1 text-xs text-cream-light/65">Audition submissions</p>
        </div>
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5">
            <p class="text-[11px] uppercase tracking-widest text-gold-primary">New Enquiries</p>
            <p class="mt-2 font-serif text-3xl font-bold text-cream-light">{{ $stats['new_enquiries'] }}</p>
            <a href="{{ route('admin.enquiries.index') }}" class="mt-1 inline-block text-xs text-gold-primary hover:underline">View Inbox &rarr;</a>
        </div>
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5">
            <p class="text-[11px] uppercase tracking-widest text-gold-primary">Registered Users</p>
            <p class="mt-2 font-serif text-3xl font-bold text-cream-light">{{ $stats['total_users'] }}</p>
            <a href="{{ route('admin.users.index') }}" class="mt-1 inline-block text-xs text-gold-primary hover:underline">Manage Users &rarr;</a>
        </div>
    </div>

    <!-- Quick CMS Shortcuts -->
    <div class="mb-8 rounded-2xl border border-gold-primary/20 bg-navy-card p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-widest text-gold-primary font-semibold">Full Site Control</p>
            <p class="text-xs text-cream-light/70 mt-0.5">Edit homepage hero, images, pages, team cards, and FAQs live from one place.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.settings.index') }}" class="btn-gold !px-4 !py-2 !text-xs">Edit Homepage &amp; Settings</a>
            <a href="{{ route('admin.pages.index') }}" class="btn-outline-gold !px-4 !py-2 !text-xs">Pages CMS</a>
            <a href="{{ route('admin.team.index') }}" class="btn-outline-gold !px-4 !py-2 !text-xs">Our Team</a>
            <a href="{{ route('admin.testimonials.index') }}" class="btn-outline-gold !px-4 !py-2 !text-xs">Testimonials</a>
            <a href="{{ route('admin.faqs.index') }}" class="btn-outline-gold !px-4 !py-2 !text-xs">FAQs</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Enquiries -->
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-serif text-xl text-gold-primary">Recent Enquiries &amp; Bookings</h2>
                <a href="{{ route('admin.enquiries.index') }}" class="text-xs text-gold-primary hover:underline">View All &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($recentEnquiries as $enquiry)
                    <div class="rounded-xl bg-navy-dark/70 p-3.5 border border-gold-primary/10">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-cream-light">{{ $enquiry->name }} <span class="text-xs font-normal text-cream-light/60">({{ str_replace('_', ' ', $enquiry->enquiry_type) }})</span></p>
                            <span class="rounded-full bg-gold-primary/15 px-2.5 py-0.5 text-[10px] uppercase text-gold-primary">{{ $enquiry->status }}</span>
                        </div>
                        <p class="mt-1 text-xs text-cream-light/70 line-clamp-2">{{ $enquiry->message }}</p>
                    </div>
                @empty
                    <p class="text-xs text-cream-light/60">No enquiries recorded yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Audition Applications -->
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-serif text-xl text-gold-primary">Recent Audition Applications</h2>
                <a href="{{ route('admin.casting-calls.index') }}" class="text-xs text-gold-primary hover:underline">All Calls &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($recentApplications as $app)
                    <div class="flex items-center justify-between rounded-xl bg-navy-dark/70 p-3.5 border border-gold-primary/10">
                        <div>
                            <p class="text-sm font-semibold text-cream-light">{{ $app->applicant_name }} ({{ $app->age }} yrs)</p>
                            <p class="text-xs text-cream-light/60">{{ $app->castingCall?->title ?? 'Casting Call' }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="rounded-full bg-gold-primary/15 px-2.5 py-0.5 text-[10px] uppercase text-gold-primary">{{ $app->status }}</span>
                            @if($app->castingCall)
                                <a href="{{ route('admin.casting-calls.show', $app->castingCall) }}" class="text-xs text-gold-primary hover:underline">Review</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-cream-light/60">No audition applications yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.admin>
