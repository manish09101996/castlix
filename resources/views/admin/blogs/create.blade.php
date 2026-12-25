<x-layouts.admin heading="Create Blog Post">
    <form method="POST" action="{{ route('admin.blogs.store') }}" enctype="multipart/form-data"
          class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-6 max-w-5xl">
        @csrf
        @include('admin.blogs._form')
        <div class="flex gap-3 pt-4">
            <button type="submit" class="btn-gold">Save Blog Post</button>
            <a href="{{ route('admin.blogs.index') }}" class="btn-outline-gold">Cancel</a>
        </div>
    </form>
</x-layouts.admin>
