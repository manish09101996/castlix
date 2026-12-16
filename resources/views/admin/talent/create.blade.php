<x-layouts.admin heading="Add Talent Profile">
    <form method="POST" action="{{ route('admin.talent.store') }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-6 max-w-5xl">
        @csrf
        @include('admin.talent._form')
        <div class="flex gap-3 pt-4">
            <button type="submit" class="btn-gold">Create Talent Profile</button>
            <a href="{{ route('admin.talent.index') }}" class="btn-outline-gold">Cancel</a>
        </div>
    </form>
</x-layouts.admin>
