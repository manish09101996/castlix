<x-layouts.admin :heading="'Edit User: ' . $user->name">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="rounded-2xl border border-gold-primary/20 bg-navy-card p-6 sm:p-8 space-y-5 max-w-2xl">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input-luxury">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Role *</label>
                <select name="role" class="input-luxury">
                    <option value="talent" @selected(old('role', $user->role) === 'talent')>Talent</option>
                    <option value="casting_director" @selected(old('role', $user->role) === 'casting_director')>Casting Director</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Company Name</label>
                <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" class="input-luxury">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-gold-primary/15">
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Reset Password (leave blank to keep)</label>
                <input type="password" name="password" class="input-luxury">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gold-primary mb-1">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="input-luxury">
            </div>
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-cream-light">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="rounded border-gold-primary/30 bg-navy-dark text-gold-primary">
            <span>Active Account</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-gold">Save User</button>
            <a href="{{ route('admin.users.index') }}" class="btn-outline-gold">Cancel</a>
        </div>
    </form>
</x-layouts.admin>
