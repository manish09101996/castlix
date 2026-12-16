<x-layouts.admin heading="Edit FAQ">
    <form method="POST" action="{{ route('admin.faqs.update', $faq) }}" class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-3xl">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Category Tab *</label>
                <select name="category" class="input-luxury">
                    @foreach(\App\Models\Faq::CATEGORIES as $key => $label)
                        <option value="{{ $key }}" @selected(old('category', $faq->category) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $faq->sort_order) }}" min="0" class="input-luxury">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Question *</label>
            <input type="text" name="question" value="{{ old('question', $faq->question) }}" required class="input-luxury">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gold-primary mb-1">Answer *</label>
            <textarea name="answer" rows="4" required class="input-luxury">{{ old('answer', $faq->answer) }}</textarea>
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-cream-light">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->is_active)) class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
            <span>Active on /faqs</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Update FAQ</button>
            <a href="{{ route('admin.faqs.index') }}" class="btn-outline-gold">Back</a>
        </div>
    </form>
</x-layouts.admin>
