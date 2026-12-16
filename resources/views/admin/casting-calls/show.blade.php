<x-layouts.admin :heading="'Applicants: ' . $castingCall->title">
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-cream-light/70">{{ $castingCall->category }} &bull; {{ $castingCall->city?->name }} &bull; {{ $castingCall->applications->count() }} Applicants</p>
        <a href="{{ route('admin.casting-calls.index') }}" class="btn-outline-gold !text-xs">&larr; All Casting Calls</a>
    </div>

    <div class="space-y-4">
        @forelse($castingCall->applications as $app)
            <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <h3 class="font-serif text-xl text-cream-light">{{ $app->applicant_name }} ({{ $app->age }} yrs, {{ $app->city }})</h3>
                    <p class="text-xs text-cream-light/75">{{ $app->email }} &bull; {{ $app->phone }}</p>
                    <div class="flex flex-wrap gap-4 pt-1 text-xs">
                        @if($app->portfolio_link)
                            <a href="{{ $app->portfolio_link }}" target="_blank" class="text-gold-primary hover:underline">Portfolio Link &rarr;</a>
                        @endif
                        @if($app->audition_video_url)
                            <a href="{{ $app->audition_video_url }}" target="_blank" class="text-gold-primary hover:underline">Watch Self-Tape &rarr;</a>
                        @endif
                    </div>
                    @if($app->notes)
                        <p class="text-xs text-cream-light/65 pt-1">{{ $app->notes }}</p>
                    @endif
                </div>

                <form method="POST" action="{{ route('admin.applications.status', $app) }}" class="flex items-center gap-2 shrink-0">
                    @csrf @method('PATCH')
                    <select name="status" class="input-luxury !w-36 !py-1.5 text-xs">
                        <option value="pending" @selected($app->status === 'pending')>Pending</option>
                        <option value="shortlisted" @selected($app->status === 'shortlisted')>Shortlisted</option>
                        <option value="rejected" @selected($app->status === 'rejected')>Rejected</option>
                    </select>
                    <button type="submit" class="btn-gold !px-4 !py-1.5 !text-xs">Save</button>
                </form>
            </div>
        @empty
            <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-10 text-center text-sm text-cream-light/65">
                No applicants for this casting call yet.
            </div>
        @endforelse
    </div>
</x-layouts.admin>
