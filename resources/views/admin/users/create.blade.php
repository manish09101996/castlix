<x-layouts.admin heading="Create User">
    <form method="POST" action="{{ route('admin.users.store') }}" class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-2xl">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input-luxury">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Role *</label>
                <select name="role" class="input-luxury">
                    <option value="talent">Talent</option>
                    <option value="casting_director">Casting Director</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Company Name</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" class="input-luxury">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Password *</label>
                <input type="password" name="password" required class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Confirm Password *</label>
                <input type="password" name="password_confirmation" required class="input-luxury">
            </div>
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-cream-light">
            <input type="checkbox" name="is_active" value="1" checked class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
            <span>Active Account</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Create User</button>
            <a href="{{ route('admin.users.index') }}" class="btn-outline-gold">Cancel</a>
        </div>
    </form>
</x-layouts.admin>
