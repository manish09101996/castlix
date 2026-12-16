<x-layouts.admin :heading="'Edit Talent: ' . $talent->full_name">
    <form method="POST" action="{{ route('admin.talent.update', $talent) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-6 max-w-5xl">
        @csrf
        @method('PUT')

        <div class="flex items-center gap-5 pb-5 border-b border-gold-primary/15">
            <img src="{{ $talent->cover_photo_url }}" alt="{{ $talent->full_name }}"
                 class="h-24 w-20 rounded-xl object-cover object-top border border-gold-primary/30">
            <div>
                <p class="text-xs uppercase tracking-widest text-gold-primary font-semibold">Current Cover Photo</p>
                <p class="text-xs text-cream-light/65 mt-1">Upload a new cover photo or paste an image URL below to replace it.</p>
            </div>
        </div>

        @include('admin.talent._form', ['talent' => $talent])

        <div class="flex gap-3 pt-4">
            <button type="submit" class="btn-gold">Save Changes</button>
            <a href="{{ route('admin.talent.index') }}" class="btn-outline-gold">Back</a>
        </div>
    </form>

    @if($talent->galleries->count())
        <div class="mt-8 rounded-2xl border border-gold-primary/20 bg-navy-card p-6 max-w-5xl">
            <h3 class="font-serif text-xl text-gold-primary mb-4">Portfolio Gallery ({{ $talent->galleries->count() }})</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($talent->galleries as $photo)
                    <div class="rounded-xl border border-gold-primary/20 bg-navy-dark/70 overflow-hidden">
                        <div class="relative">
                            <img src="{{ $photo->image_url }}" alt="Gallery" class="h-40 w-full object-cover object-top">
                            <form method="POST" action="{{ route('admin.talent.gallery.destroy', $photo) }}" class="absolute top-2 right-2">
                                @csrf @method('DELETE')
                                <button type="submit" class="rounded-full bg-red-600/90 px-2.5 py-1 text-[10px] font-bold text-white hover:bg-red-500">&times;</button>
                            </form>
                        </div>
                        <form method="POST" action="{{ route('admin.talent.gallery.order', $photo) }}" class="p-2 flex items-center gap-2">
                            @csrf @method('PATCH')
                            <label class="text-[10px] text-cream-light/60">Order:</label>
                            <input type="number" name="sort_order" value="{{ $photo->sort_order }}" min="0" class="input-luxury !py-1 !px-2 !text-xs">
                            <button type="submit" class="text-[11px] font-semibold text-gold-primary hover:underline">Set</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</x-layouts.admin>
