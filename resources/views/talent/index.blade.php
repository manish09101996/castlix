<x-layouts.app
    :title="$pageTitle . ' — CASTLIX Pune Talent Directory'"
    :metaDescription="($pageSubtitle ? $pageSubtitle . ' ' : '') . 'Filter verified ' . strtolower($pageTitle) . ' by age, city, and skills with CASTLIX.'"
>
    @php
        $selectedCities = array_map('strval', (array) ($filters['cities'] ?? []));
        $initialMinAge = (int) ($filters['min_age'] ?? $minAgeLimit);
        $initialMaxAge = (int) ($filters['max_age'] ?? $maxAgeLimit);
    @endphp

    <!-- Directory Header -->
    <section class="bg-navy-dark border-b border-gold-primary/15 py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold-primary">CASTLIX Roster</p>
                    <h1 class="mt-2 font-serif text-3xl sm:text-5xl font-semibold text-cream-light">{{ $pageTitle }}</h1>
                    <p class="mt-2 text-sm sm:text-base text-cream-light/70 max-w-2xl">{{ $pageSubtitle }}</p>
                </div>
                <div class="rounded-full border border-gold-primary/35 bg-navy-card px-5 py-2 text-xs font-semibold text-gold-primary">
                    {{ $talents->total() }} {{ Str::plural('Matching Profile', $talents->total()) }}
                </div>
            </div>

            <!-- Category Navigation Pills -->
            <div class="mt-8 flex flex-wrap gap-2">
                <a href="{{ route('talent.index') }}"
                   class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request()->routeIs('talent.index') ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                    All Talent
                </a>
                <a href="{{ route('talent.male-actors') }}"
                   class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request()->routeIs('talent.male-actors') ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                    Male Actors
                </a>
                <a href="{{ route('talent.female-actors') }}"
                   class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request()->routeIs('talent.female-actors') ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                    Female Actors
                </a>
                <a href="{{ route('talent.models') }}"
                   class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request()->routeIs('talent.models') ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                    All Models
                </a>
                <a href="{{ route('talent.male-models') }}"
                   class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request()->routeIs('talent.male-models') ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                    Male Models
                </a>
                <a href="{{ route('talent.female-models') }}"
                   class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request()->routeIs('talent.female-models') ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                    Female Models
                </a>
                <a href="{{ route('talent.child-artists') }}"
                   class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request()->routeIs('talent.child-artists') ? 'bg-gold-primary text-navy-dark' : 'border border-gold-primary/25 text-cream-light/80 hover:border-gold-primary' }}">
                    Child Artists
                </a>
            </div>
        </div>
    </section>

    <!-- Interactive Alpine.js Filter Bar & Directory Grid -->
    <section class="bg-navy-primary py-10"
             x-data="{
                 minLimit: {{ $minAgeLimit }},
                 maxLimit: {{ $maxAgeLimit }},
                 minAge: {{ $initialMinAge }},
                 maxAge: {{ $initialMaxAge }},
                 selectedAgeGroup: @js($filters['age_group'] ?? ''),
                 selectedCities: @js($selectedCities),
                 agePopupOpen: false,
                 cityPopupOpen: false,
                 selectAgeGroup(label, min, max) {
                     this.selectedAgeGroup = label;
                     this.minAge = min;
                     this.maxAge = max;
                     this.agePopupOpen = false;
                 },
                 clearAgeGroup() {
                     this.selectedAgeGroup = '';
                 },
                 toggleCity(id) {
                     const strId = String(id);
                     if (this.selectedCities.includes(strId)) {
                         this.selectedCities = this.selectedCities.filter(c => c !== strId);
                     } else {
                         this.selectedCities.push(strId);
                     }
                 },
                 get minPercent() {
                     return ((this.minAge - this.minLimit) / (this.maxLimit - this.minLimit)) * 100;
                 },
                 get maxPercent() {
                     return ((this.maxAge - this.minLimit) / (this.maxLimit - this.minLimit)) * 100;
                 }
             }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Filter Panel -->
            <form method="GET" action="{{ url()->current() }}"
                  class="rounded-2xl border border-gold-primary/20 bg-navy-card p-5 sm:p-6 shadow-xl mb-10">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-end">

                    <!-- Search by Name -->
                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-semibold uppercase tracking-widest text-gold-primary mb-2">
                            Search Artist
                        </label>
                        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                               placeholder="Search by name, skill, or bio..."
                               class="input-luxury">
                    </div>

                    <!-- Dual-Range Age Slider + Age Group Popup -->
                    <div class="md:col-span-4 relative">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-[11px] font-semibold uppercase tracking-widest text-gold-primary">
                                Age Range: <span class="text-cream-light" x-text="minAge + ' – ' + maxAge + ' yrs'"></span>
                            </label>
                            <button type="button" @click="agePopupOpen = true"
                                    class="text-[11px] font-semibold text-gold-primary underline hover:text-gold-hover">
                                <span x-text="selectedAgeGroup ? 'Bracket: ' + selectedAgeGroup : 'Age Groups'"></span>
                            </button>
                        </div>

                        <input type="hidden" name="min_age" :value="minAge">
                        <input type="hidden" name="max_age" :value="maxAge">
                        <input type="hidden" name="age_group" :value="selectedAgeGroup">

                        <!-- Dual Range Slider Track -->
                        <div class="relative h-9 flex items-center">
                            <div class="relative h-1.5 w-full rounded-full bg-navy-dark">
                                <div class="absolute h-1.5 rounded-full bg-gold-primary"
                                     :style="`left: ${minPercent}%; right: ${100 - maxPercent}%;`"></div>
                            </div>
                            <input type="range"
                                   :min="minLimit" :max="maxLimit"
                                   x-model.number="minAge"
                                   @input="clearAgeGroup(); if (minAge > maxAge) minAge = maxAge;"
                                   class="castlix-range absolute inset-0 w-full">
                            <input type="range"
                                   :min="minLimit" :max="maxLimit"
                                   x-model.number="maxAge"
                                   @input="clearAgeGroup(); if (maxAge < minAge) maxAge = minAge;"
                                   class="castlix-range absolute inset-0 w-full">
                        </div>
                    </div>

                    <!-- City Selection Popup Trigger -->
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-semibold uppercase tracking-widest text-gold-primary mb-2">
                            Locations
                        </label>
                        <button type="button" @click="cityPopupOpen = true"
                                class="flex w-full items-center justify-between rounded-xl border border-gold-primary/25 bg-navy-dark/80 px-4 py-2.5 text-sm text-cream-light hover:border-gold-primary transition">
                            <span x-text="selectedCities.length ? selectedCities.length + ' Selected' : 'All Cities'"></span>
                            <svg class="h-4 w-4 text-gold-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                        <template x-for="cityId in selectedCities" :key="cityId">
                            <input type="hidden" name="cities[]" :value="cityId">
                        </template>
                    </div>

                    <!-- Apply & Reset Buttons -->
                    <div class="md:col-span-2 flex items-center gap-2">
                        <button type="submit" class="btn-gold flex-1 !px-4 !py-2.5 !text-xs">
                            Apply Filters
                        </button>
                        <a href="{{ url()->current() }}"
                           class="rounded-full border border-cream-light/25 px-3.5 py-2.5 text-xs font-medium text-cream-light/80 hover:border-gold-primary hover:text-gold-primary transition">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <!-- Age Group Selection Popup Modal -->
            <div x-show="agePopupOpen" x-transition.opacity x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-navy-dark/80 backdrop-blur-sm p-4"
                 @keydown.escape.window="agePopupOpen = false">
                <div @click.outside="agePopupOpen = false"
                     class="w-full max-w-md rounded-2xl border border-gold-primary/30 bg-navy-card p-6 shadow-2xl">
                    <div class="flex items-center justify-between border-b border-gold-primary/15 pb-3">
                        <h3 class="font-serif text-xl font-semibold text-gold-primary">Select Age Group</h3>
                        <button type="button" @click="agePopupOpen = false" class="text-cream-light/60 hover:text-cream-light text-xl">&times;</button>
                    </div>
                    <p class="mt-3 text-xs text-cream-light/70">Pick a curated casting age bracket or adjust the custom slider.</p>

                    <div class="mt-5 grid grid-cols-2 gap-3">
                        @foreach($ageGroups as $group)
                            <button type="button"
                                    @click="selectAgeGroup('{{ $group->label }}', {{ $group->min_age }}, {{ $group->max_age }})"
                                    :class="selectedAgeGroup === '{{ $group->label }}' ? 'bg-gold-primary text-navy-dark border-gold-primary font-bold' : 'bg-navy-dark/70 text-cream-light border-gold-primary/25 hover:border-gold-primary'"
                                    class="rounded-xl border px-4 py-3 text-sm transition">
                                {{ $group->label }} yrs
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-6 flex justify-between items-center">
                        <button type="button" @click="selectedAgeGroup = ''; minAge = minLimit; maxAge = maxLimit; agePopupOpen = false"
                                class="text-xs text-cream-light/65 hover:text-gold-primary">Clear Bracket</button>
                        <button type="button" @click="agePopupOpen = false" class="btn-gold !text-xs !py-2">Done</button>
                    </div>
                </div>
            </div>

            <!-- Interactive City Selection Popup Modal -->
            <div x-show="cityPopupOpen" x-transition.opacity x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-navy-dark/80 backdrop-blur-sm p-4"
                 @keydown.escape.window="cityPopupOpen = false">
                <div @click.outside="cityPopupOpen = false"
                     class="w-full max-w-lg rounded-2xl border border-gold-primary/30 bg-navy-card p-6 shadow-2xl">
                    <div class="flex items-center justify-between border-b border-gold-primary/15 pb-3">
                        <h3 class="font-serif text-xl font-semibold text-gold-primary">Select Talent Cities</h3>
                        <button type="button" @click="cityPopupOpen = false" class="text-cream-light/60 hover:text-cream-light text-xl">&times;</button>
                    </div>
                    <p class="mt-3 text-xs text-cream-light/70">Choose one or more production hubs across India.</p>

                    <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($cities as $city)
                            <button type="button"
                                    @click="toggleCity({{ $city->id }})"
                                    :class="selectedCities.includes('{{ $city->id }}') ? 'bg-gold-primary text-navy-dark border-gold-primary font-semibold' : 'bg-navy-dark/70 text-cream-light border-gold-primary/25 hover:border-gold-primary'"
                                    class="flex items-center justify-between rounded-xl border px-3.5 py-2.5 text-xs transition">
                                <span>{{ $city->name }}</span>
                                <span x-show="selectedCities.includes('{{ $city->id }}')">&#10003;</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-6 flex justify-between items-center">
                        <button type="button" @click="selectedCities = []" class="text-xs text-cream-light/65 hover:text-gold-primary">Clear All</button>
                        <button type="button" @click="cityPopupOpen = false" class="btn-gold !text-xs !py-2">Confirm Cities</button>
                    </div>
                </div>
            </div>

            <!-- Talent Cards Grid -->
            @if($talents->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($talents as $talent)
                        <x-talent-card :talent="$talent" />
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $talents->links() }}
                </div>
            @else
                <div class="rounded-2xl border border-gold-primary/20 bg-navy-card p-12 text-center">
                    <h3 class="font-serif text-2xl text-gold-primary">No Matching Talent Found</h3>
                    <p class="mt-2 text-sm text-cream-light/70">Try expanding your age slider or clearing city filters.</p>
                    <a href="{{ url()->current() }}" class="btn-outline-gold mt-6">Reset All Filters</a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
