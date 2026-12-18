<x-layouts.admin heading="Testimonials Manager">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <p class="text-xs text-cream-light/70">
            Manage client &amp; agency quotes displayed in the homepage &ldquo;What Our Clients Say&rdquo; slider.
        </p>
        <a href="{{ route('admin.testimonials.create') }}" class="btn-gold !text-xs">+ Add Testimonial</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($testimonials as $testimonial)
            <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <img src="{{ $testimonial->photo_url }}"
                                 alt="{{ $testimonial->client_name }}"
                                 class="h-14 w-14 shrink-0 rounded-full object-cover object-top border-2 border-gold-primary/70">
                            <div class="min-w-0">
                                <p class="text-[10px] uppercase tracking-widest text-gold-primary">Order #{{ $testimonial->sort_order }}</p>
                                <h3 class="font-serif text-lg text-cream-light truncate">{{ $testimonial->client_name }}</h3>
                                @if($testimonial->role_company)
                                    <p class="text-xs text-cream-light/65 truncate">{{ $testimonial->role_company }}</p>
                                @endif
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.testimonials.toggle-active', $testimonial) }}" class="shrink-0">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="rounded-full px-3 py-1 text-[10px] font-bold uppercase {{ $testimonial->is_active ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-navy-dark' }}">
                                {{ $testimonial->is_active ? 'Active' : 'Hidden' }}
                            </button>
                        </form>
                    </div>

                    <blockquote class="mt-4 font-serif italic text-sm text-cream-light/90 leading-relaxed">
                        &ldquo;{{ $testimonial->quote }}&rdquo;
                    </blockquote>
                </div>

                <div class="mt-5 pt-3 border-t border-gold-primary/15 flex justify-between text-xs">
                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="text-gold-primary hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Delete this testimonial?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-400 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-gold-primary/20 bg-navy-card p-10 text-center text-sm text-cream-light/65">
                No testimonials yet. Click &ldquo;+ Add Testimonial&rdquo; to publish one.
            </div>
        @endforelse
    </div>
</x-layouts.admin>
