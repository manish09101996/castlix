<x-layouts.admin heading="Enquiries & Shortlist Bookings">
    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <select name="status" class="input-luxury !w-44">
            <option value="">All Statuses</option>
            <option value="new" @selected(request('status') === 'new')>New</option>
            <option value="contacted" @selected(request('status') === 'contacted')>Contacted</option>
            <option value="closed" @selected(request('status') === 'closed')>Closed</option>
        </select>
        <select name="type" class="input-luxury !w-52">
            <option value="">All Types</option>
            <option value="general" @selected(request('type') === 'general')>General</option>
            <option value="talent_booking" @selected(request('type') === 'talent_booking')>Talent Booking</option>
            <option value="shortlist_booking" @selected(request('type') === 'shortlist_booking')>Shortlist Booking</option>
            <option value="portfolio_shoot" @selected(request('type') === 'portfolio_shoot')>Portfolio Shoot</option>
        </select>
        <button type="submit" class="btn-outline-gold !text-xs">Filter</button>
    </form>

    <div class="space-y-4">
        @forelse($enquiries as $enquiry)
            <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                    <div class="space-y-2 flex-1">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="rounded-full bg-gold-primary/20 px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-gold-primary">
                                {{ str_replace('_', ' ', $enquiry->enquiry_type) }}
                            </span>
                            <span class="text-xs text-cream-light/55">{{ $enquiry->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <h3 class="font-serif text-xl text-cream-light">{{ $enquiry->name }} &bull; <span class="text-sm font-sans text-cream-light/70">{{ $enquiry->email }} | {{ $enquiry->phone }}</span></h3>
                        <p class="text-sm text-cream-light/85 whitespace-pre-line">{{ $enquiry->message }}</p>

                        @if(!empty($enquiry->talent_profile_ids))
                            <div class="pt-2 flex flex-wrap gap-2">
                                @foreach($enquiry->shortlisted_talents as $talent)
                                    <a href="{{ route('talent.show', $talent->slug) }}" target="_blank"
                                       class="rounded-full border border-gold-primary/35 bg-navy-dark px-3 py-1 text-xs text-gold-primary hover:bg-gold-primary hover:text-navy-dark transition">
                                        {{ $talent->full_name }} ({{ $talent->category_label }})
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this enquiry?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-400 hover:underline">Delete</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('admin.enquiries.status', $enquiry) }}"
                      class="pt-4 border-t border-gold-primary/15 grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    @csrf @method('PATCH')
                    <div class="md:col-span-3">
                        <select name="status" class="input-luxury !py-2 text-xs">
                            <option value="new" @selected($enquiry->status === 'new')>New</option>
                            <option value="contacted" @selected($enquiry->status === 'contacted')>Contacted</option>
                            <option value="closed" @selected($enquiry->status === 'closed')>Closed</option>
                        </select>
                    </div>
                    <div class="md:col-span-7">
                        <input type="text" name="admin_notes" value="{{ $enquiry->admin_notes }}" placeholder="Add internal admin notes..." class="input-luxury !py-2 text-xs">
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="btn-gold w-full !px-4 !py-2 !text-xs">Save</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-10 text-center text-sm text-cream-light/65">
                No enquiries found.
            </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $enquiries->links() }}</div>
</x-layouts.admin>
