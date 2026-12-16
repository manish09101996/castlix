<x-layouts.admin heading="Dashboard Overview">
    <!-- KPI Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5">
            <p class="text-xs uppercase tracking-widest text-gold-primary">Total Talent</p>
            <p class="mt-2 font-serif text-3xl font-bold text-cream-light">{{ $stats['total_talent'] }}</p>
            <p class="mt-1 text-xs text-cream-light/65">{{ $stats['published_talent'] }} Published &bull; {{ $stats['draft_talent'] }} Draft</p>
        </div>
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5">
            <p class="text-xs uppercase tracking-widest text-gold-primary">Open Casting Calls</p>
            <p class="mt-2 font-serif text-3xl font-bold text-cream-light">{{ $stats['open_casting_calls'] }}</p>
            <p class="mt-1 text-xs text-cream-light/65">{{ $stats['total_applications'] }} Total Applications</p>
        </div>
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5">
            <p class="text-xs uppercase tracking-widest text-gold-primary">New Enquiries</p>
            <p class="mt-2 font-serif text-3xl font-bold text-cream-light">{{ $stats['new_enquiries'] }}</p>
            <a href="{{ route('admin.enquiries.index') }}" class="mt-1 inline-block text-xs text-gold-primary hover:underline">View Inbox &rarr;</a>
        </div>
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5">
            <p class="text-xs uppercase tracking-widest text-gold-primary">Registered Users</p>
            <p class="mt-2 font-serif text-3xl font-bold text-cream-light">{{ $stats['total_users'] }}</p>
            <a href="{{ route('admin.users.index') }}" class="mt-1 inline-block text-xs text-gold-primary hover:underline">Manage Accounts &rarr;</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Talent -->
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-serif text-xl text-gold-primary">Latest Talent Profiles</h2>
                <a href="{{ route('admin.talent.create') }}" class="btn-gold !px-4 !py-1.5 !text-xs">+ Add Talent</a>
            </div>
            <div class="space-y-3">
                @foreach($recentTalents as $talent)
                    <div class="flex items-center justify-between rounded-xl bg-navy-dark/70 p-3 border border-gold-primary/10">
                        <div class="flex items-center gap-3">
                            <img src="{{ $talent->cover_photo_url }}" alt="{{ $talent->full_name }}" class="h-11 w-11 rounded-lg object-cover object-top">
                            <div>
                                <p class="text-sm font-semibold text-cream-light">{{ $talent->full_name }}</p>
                                <p class="text-xs text-cream-light/60">{{ $talent->category_label }} &bull; {{ $talent->city?->name }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.talent.edit', $talent) }}" class="text-xs text-gold-primary hover:underline">Edit</a>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Enquiries -->
        <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-serif text-xl text-gold-primary">Recent Enquiries</h2>
                <a href="{{ route('admin.enquiries.index') }}" class="text-xs text-gold-primary hover:underline">View All &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($recentEnquiries as $enquiry)
                    <div class="rounded-xl bg-navy-dark/70 p-3.5 border border-gold-primary/10">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-cream-light">{{ $enquiry->name }}</p>
                            <span class="rounded-full bg-gold-primary/15 px-2.5 py-0.5 text-[10px] uppercase text-gold-primary">{{ $enquiry->status }}</span>
                        </div>
                        <p class="mt-1 text-xs text-cream-light/70 line-clamp-2">{{ $enquiry->message }}</p>
                    </div>
                @empty
                    <p class="text-xs text-cream-light/60">No enquiries recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.admin>
