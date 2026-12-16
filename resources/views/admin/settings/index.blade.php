<x-layouts.admin heading="Homepage & Site Settings">
    <div x-data="{ tab: @js($activeTab) }" class="space-y-6 max-w-5xl">
        <!-- Tab Navigation -->
        <div class="flex flex-wrap gap-2 rounded-2xl border border-gold-primary/20 bg-navy-card p-2">
            <button type="button" @click="tab = 'homepage'"
                    :class="tab === 'homepage' ? 'bg-gold-primary text-navy-dark font-bold' : 'text-cream-light/80 hover:text-gold-primary'"
                    class="rounded-xl px-4 py-2.5 text-xs transition">
                Tab 1: Homepage Hero &amp; Sections
            </button>
            <button type="button" @click="tab = 'branding'"
                    :class="tab === 'branding' ? 'bg-gold-primary text-navy-dark font-bold' : 'text-cream-light/80 hover:text-gold-primary'"
                    class="rounded-xl px-4 py-2.5 text-xs transition">
                Tab 2: Header, Footer &amp; Contact
            </button>
            <button type="button" @click="tab = 'seo'"
                    :class="tab === 'seo' ? 'bg-gold-primary text-navy-dark font-bold' : 'text-cream-light/80 hover:text-gold-primary'"
                    class="rounded-xl px-4 py-2.5 text-xs transition">
                Tab 3: SEO &amp; Analytics
            </button>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data"
              class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="tab" :value="tab">

            @php
                $renderGroup = function ($items) {
                    foreach ($items as $item) {
                        $preview = \App\Models\SiteSetting::getImageUrl($item->key);
                        echo '<div class="space-y-1.5 pb-4 border-b border-gold-primary/10">';
                        echo '<label class="block text-xs font-semibold text-gold-primary">' . e($item->label ?: $item->key) . '</label>';

                        if ($item->type === 'textarea') {
                            echo '<textarea name="settings[' . e($item->key) . ']" rows="3" class="input-luxury">' . e($item->value) . '</textarea>';
                        } elseif ($item->type === 'image') {
                            if ($preview) {
                                echo '<div class="flex items-center gap-4 my-2"><img src="' . e($preview) . '" alt="' . e($item->label) . '" class="h-20 rounded-xl object-cover border border-gold-primary/25 bg-navy-dark p-1">';
                                echo '<label class="inline-flex items-center gap-1.5 text-xs text-red-300"><input type="checkbox" name="clear_images[]" value="' . e($item->key) . '" class="rounded bg-navy-dark border-red-400/40"> Clear image</label></div>';
                            }
                            echo '<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">';
                            echo '<input type="file" name="setting_files[' . e($item->key) . ']" accept="image/*" class="text-xs text-cream-light/80">';
                            echo '<input type="text" name="settings[' . e($item->key) . ']" value="' . e($item->value) . '" placeholder="Or paste image URL / path" class="input-luxury">';
                            echo '</div>';
                        } else {
                            $inputType = $item->type === 'url' ? 'url' : 'text';
                            echo '<input type="' . $inputType . '" name="settings[' . e($item->key) . ']" value="' . e($item->value) . '" class="input-luxury">';
                        }
                        echo '</div>';
                    }
                };
            @endphp

            <!-- Tab 1: Homepage Hero & Sections -->
            <div x-show="tab === 'homepage'" x-cloak class="space-y-5">
                <h2 class="font-serif text-2xl text-gold-primary">Hero &amp; Discover Talent</h2>
                @php $renderGroup($settingsByGroup->get('hero', collect())); @endphp

                <h2 class="font-serif text-2xl text-gold-primary pt-4">Our Services, Studio Image, Work &amp; Join CTA</h2>
                @php $renderGroup($settingsByGroup->get('services', collect())); @endphp
            </div>

            <!-- Tab 2: Header, Footer & Contact -->
            <div x-show="tab === 'branding'" x-cloak class="space-y-5">
                <h2 class="font-serif text-2xl text-gold-primary">Logo &amp; Footer Branding</h2>
                @php $renderGroup($settingsByGroup->get('branding', collect())); @endphp

                <h2 class="font-serif text-2xl text-gold-primary pt-4">WhatsApp, Email &amp; Studio Contact</h2>
                @php $renderGroup($settingsByGroup->get('contact', collect())); @endphp

                <h2 class="font-serif text-2xl text-gold-primary pt-4">Social Links</h2>
                @php $renderGroup($settingsByGroup->get('social', collect())); @endphp
            </div>

            <!-- Tab 3: SEO & Analytics -->
            <div x-show="tab === 'seo'" x-cloak class="space-y-5">
                <h2 class="font-serif text-2xl text-gold-primary">Global SEO &amp; Google Analytics</h2>
                @php $renderGroup($settingsByGroup->get('seo', collect())); @endphp
            </div>

            <div class="pt-4">
                <button type="submit" class="btn-gold">Save &amp; Publish Settings</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
