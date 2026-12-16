<x-layouts.admin :heading="'Edit Talent: ' . $talent->full_name">
    <form method="POST" action="{{ route('admin.talent.update', $talent) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-6 max-w-5xl">
        @csrf
        @method('PUT')
        @include('admin.talent._form', ['talent' => $talent])
        <div class="flex gap-3 pt-4">
            <button type="submit" class="btn-gold">Save Changes</button>
            <a href="{{ route('admin.talent.index') }}" class="btn-outline-gold">Back</a>
        </div>
    </form>

    @if($talent->galleries->count())
        <div class="mt-8 rounded-2xl border border-gold-primary/20 bg-navy-card p-6 max-w-5xl">
            <h3 class="font-serif text-xl text-gold-primary mb-4">Portfolio Gallery</h3>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                @foreach($talent->galleries as $photo)
                    <div class="relative overflow-hidden rounded-xl border border-gold-primary/20">
                        <img src="{{ $photo->image_url }}" alt="Gallery" class="h-36 w-full object-cover object-top">
                        <form method="POST" action="{{ route('admin.talent.gallery.destroy', $photo) }}" class="absolute top-2 right-2">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-full bg-red-600 px-2.5 py-1 text-[10px] font-bold text-white">&times;</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</x-layouts.admin>
