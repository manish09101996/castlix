<x-layouts.admin heading="Our Team Manager">
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.team.create') }}" class="btn-gold !text-xs">+ Add Team Member</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($members as $member)
            <div class="rounded-2xl border border-gold-primary/20 bg-navy-card overflow-hidden flex flex-col">
                <div class="relative">
                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="h-56 w-full object-cover object-top">
                    <form method="POST" action="{{ route('admin.team.toggle-active', $member) }}" class="absolute top-3 right-3">
                        @csrf @method('PATCH')
                        <button type="submit" class="rounded-full px-3 py-1 text-[10px] font-bold uppercase {{ $member->is_active ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-navy-dark' }}">
                            {{ $member->is_active ? 'Active' : 'Hidden' }}
                        </button>
                    </form>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] uppercase tracking-widest text-gold-primary">Order #{{ $member->sort_order }} &bull; {{ $member->city ?: 'Pan-India' }}</p>
                        <h3 class="mt-1 font-serif text-xl text-cream-light">{{ $member->name }}</h3>
                        <p class="mt-1 text-xs text-cream-light/70">{{ $member->designation }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gold-primary/15 flex justify-between text-xs">
                        <a href="{{ route('admin.team.edit', $member) }}" class="text-gold-primary hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.team.destroy', $member) }}" onsubmit="return confirm('Delete this team member?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-sm text-cream-light/65">No team members yet.</p>
        @endforelse
    </div>
</x-layouts.admin>
