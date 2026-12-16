<x-layouts.admin heading="Enquiries & Shortlist Bookings">
    <form method="GET" class="flex gap-3 mb-6">
        <select name="status" class="input-luxury !w-44">
            <option value="">All Statuses</option>
            <option value="new" @selected(request('status') === 'new')>New</option>
            <option value="contacted" @selected(request('status') === 'contacted')>Contacted</option>
            <option value="closed" @selected(request('status') === 'closed')>Closed</option>
        </select>
        <button type="submit" class="btn-outline-gold !text-xs">Filter</button>
    </form>

    <div class="space-y-4">
        @forelse($enquiries as $enquiry)
            <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-full bg-gold-primary/20 px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-gold-primary">
                            {{ str_replace('_', ' ', $enquiry->enquiry_type) }}
                        </span>
                        <span class="text-xs text-cream-light/55">{{ $enquiry->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <h3 class="font-serif text-xl text-cream-light">{{ $enquiry->name }} &bull; <span class="text-sm font-sans text-cream-light/70">{{ $enquiry->email }} | {{ $enquiry->phone }}</span></h3>
                    <p class="text-sm text-cream-light/85">{{ $enquiry->message }}</p>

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

                <form method="POST" action="{{ route('admin.enquiries.status', $enquiry) }}" class="flex items-center gap-2 shrink-0">
                    @csrf @method('PATCH')
                    <select name="status" class="input-luxury !w-36 !py-1.5 text-xs">
                        <option value="new" @selected($enquiry->status === 'new')>New</option>
                        <option value="contacted" @selected($enquiry->status === 'contacted')>Contacted</option>
                        <option value="closed" @selected($enquiry->status === 'closed')>Closed</option>
                    </select>
                    <button type="submit" class="btn-gold !px-4 !py-1.5 !text-xs">Update</button>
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
