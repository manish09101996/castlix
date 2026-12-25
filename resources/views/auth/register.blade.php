<x-layouts.app
    title="Register as Talent or Casting Director — CASTLIX Pune"
    metaDescription="Join CASTLIX Pune as an actor, model, child artist, or casting director to showcase portfolios and book auditions."
>
    <section class="bg-navy-dark bg-navy-radial py-14 lg:py-20"
             x-data="{ role: @js(old('role', 'talent')) }">
        <div class="mx-auto max-w-xl px-4">
            <div class="rounded-3xl border border-gold-primary/25 bg-navy-card p-8 shadow-2xl">
                <div class="text-center mb-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-gold-primary">Join CASTLIX</p>
                    <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-cream-light">Create Your Account</h1>
                    <p class="mt-1 text-xs text-cream-light/70">Select your account type to get started.</p>
                </div>

                <!-- Role Switcher Tabs -->
                <div class="grid grid-cols-2 gap-3 mb-6 rounded-2xl bg-navy-dark p-1.5 border border-gold-primary/20">
                    <button type="button" @click="role = 'talent'"
                            :class="role === 'talent' ? 'bg-gold-primary text-navy-dark font-bold' : 'text-cream-light/75 hover:text-gold-primary'"
                            class="rounded-xl py-2.5 text-xs transition">
                        Talent / Actor / Model
                    </button>
                    <button type="button" @click="role = 'casting_director'"
                            :class="role === 'casting_director' ? 'bg-gold-primary text-navy-dark font-bold' : 'text-cream-light/75 hover:text-gold-primary'"
                            class="rounded-xl py-2.5 text-xs transition">
                        Casting Director / Brand
                    </button>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="role" :value="role">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1.5">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="input-luxury">
                            @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1.5">Phone / WhatsApp *</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required class="input-luxury">
                            @error('phone')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gold-primary mb-1.5">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="input-luxury">
                        @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <!-- Casting Director Specific -->
                    <div x-show="role === 'casting_director'" x-cloak>
                        <label class="block text-xs font-semibold text-gold-primary mb-1.5">Production House / Brand / Agency Name *</label>
                        <input type="text" name="company_name" value="{{ old('company_name') }}" :required="role === 'casting_director'" class="input-luxury">
                        @error('company_name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <!-- Talent Specific -->
                    <div x-show="role === 'talent'" x-cloak class="space-y-4 pt-2 border-t border-gold-primary/15">
                        <p class="text-[11px] uppercase tracking-widest text-gold-primary">Draft Portfolio Details</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gold-primary mb-1.5">Primary Category *</label>
                                <select name="category" :required="role === 'talent'" class="input-luxury">
                                    @foreach(\App\Models\TalentProfile::CATEGORIES as $val => $label)
                                        <option value="{{ $val }}" @selected(old('category') === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('category')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gold-primary mb-1.5">Gender *</label>
                                <select name="gender" :required="role === 'talent'" class="input-luxury">
                                    <option value="female" @selected(old('gender') === 'female')>Female</option>
                                    <option value="male" @selected(old('gender') === 'male')>Male</option>
                                    <option value="other" @selected(old('gender') === 'other')>Other</option>
                                </select>
                                @error('gender')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gold-primary mb-1.5">Age *</label>
                                <input type="number" name="age" value="{{ old('age', 22) }}" min="1" max="95" :required="role === 'talent'" class="input-luxury">
                                @error('age')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gold-primary mb-1.5">City *</label>
                                @php $defaultCityId = $cities->firstWhere('slug', 'pune')?->id ?? $cities->first()?->id; @endphp
                                <select name="city_id" :required="role === 'talent'" class="input-luxury">
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}" @selected(old('city_id', $defaultCityId) == $city->id)>{{ $city->name }}</option>
                                    @endforeach
                                </select>
                                @error('city_id')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1.5">Password (min 8 chars) *</label>
                            <input type="password" name="password" required class="input-luxury">
                            @error('password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gold-primary mb-1.5">Confirm Password *</label>
                            <input type="password" name="password_confirmation" required class="input-luxury">
                        </div>
                    </div>

                    <button type="submit" class="btn-gold w-full">Create Account &rarr;</button>
                </form>

                <p class="mt-6 text-center text-xs text-cream-light/65">
                    Already registered?
                    <a href="{{ route('login') }}" class="font-semibold text-gold-primary hover:underline">Sign In</a>
                </p>
            </div>
        </div>
    </section>
</x-layouts.app>
