<x-layouts.admin :heading="'Edit Casting Call: ' . $castingCall->title">
    <form method="POST" action="{{ route('admin.casting-calls.update', $castingCall) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-4xl">
        @csrf @method('PUT')
        @include('admin.casting-calls._form', ['castingCall' => $castingCall])
        <div class="flex gap-3 pt-4">
            <button type="submit" class="btn-gold">Update Casting Call</button>
            <a href="{{ route('admin.casting-calls.index') }}" class="btn-outline-gold">Back</a>
        </div>
    </form>
</x-layouts.admin>
