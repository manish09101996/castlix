<x-layouts.admin heading="Create Casting Call">
    <form method="POST" action="{{ route('admin.casting-calls.store') }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-4xl">
        @csrf
        @include('admin.casting-calls._form')
        <div class="flex gap-3 pt-4">
            <button type="submit" class="btn-gold">Publish Casting Call</button>
            <a href="{{ route('admin.casting-calls.index') }}" class="btn-outline-gold">Cancel</a>
        </div>
    </form>
</x-layouts.admin>
