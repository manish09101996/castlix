<x-layouts.admin heading="Casting Calls">
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.casting-calls.create') }}" class="btn-gold !text-xs">+ New Casting Call</a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-gold-primary/20 bg-navy-card">
        <table class="min-w-full divide-y divide-gold-primary/15 text-sm">
            <thead class="bg-navy-dark/70 text-left text-xs uppercase tracking-wider text-gold-primary">
                <tr>
                    <th class="px-5 py-3.5">Title</th>
                    <th class="px-5 py-3.5">Category / City</th>
                    <th class="px-5 py-3.5">Deadline</th>
                    <th class="px-5 py-3.5">Applicants</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gold-primary/10">
                @foreach($castingCalls as $call)
                    <tr class="hover:bg-navy-dark/40">
                        <td class="px-5 py-3.5 font-semibold text-cream-light">{{ $call->title }}</td>
                        <td class="px-5 py-3.5 text-xs text-cream-light/75">{{ $call->category }} &bull; {{ $call->city?->name }}</td>
                        <td class="px-5 py-3.5 text-xs text-cream-light/75">{{ $call->audition_deadline->format('d M Y') }}</td>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('admin.casting-calls.show', $call) }}" class="text-xs font-semibold text-gold-primary hover:underline">
                                {{ $call->applications_count }} Applicants &rarr;
                            </a>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-full px-3 py-1 text-[10px] font-semibold uppercase {{ $call->status === 'open' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-red-500/20 text-red-300' }}">
                                {{ $call->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-3 text-xs">
                            <a href="{{ route('admin.casting-calls.edit', $call) }}" class="text-gold-primary hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.casting-calls.destroy', $call) }}" class="inline" onsubmit="return confirm('Delete this casting call?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $castingCalls->links() }}</div>
</x-layouts.admin>
