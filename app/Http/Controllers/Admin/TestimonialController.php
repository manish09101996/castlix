<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Database\Seeders\TestimonialSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $this->ensureTableExists();
        $testimonials = Testimonial::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        $this->ensureTableExists();
        return view('admin.testimonials.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureTableExists();
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'role_company' => ['nullable', 'string', 'max:150'],
            'quote' => ['required', 'string', 'max:1500'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'photo_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $photo = $data['photo_url'] ?? null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('testimonials', 'public');
        }

        Testimonial::create([
            'client_name' => $data['client_name'],
            'role_company' => $data['role_company'] ?? null,
            'quote' => $data['quote'],
            'photo' => $photo,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'role_company' => ['nullable', 'string', 'max:150'],
            'quote' => ['required', 'string', 'max:1500'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'photo_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $photo = $testimonial->photo;
        if ($request->boolean('clear_photo')) {
            $this->deleteLocalPhoto($photo);
            $photo = null;
        }

        if ($request->hasFile('photo')) {
            $this->deleteLocalPhoto($photo);
            $photo = $request->file('photo')->store('testimonials', 'public');
        } elseif (! empty($data['photo_url'])) {
            $this->deleteLocalPhoto($photo);
            $photo = $data['photo_url'];
        }

        $testimonial->update([
            'client_name' => $data['client_name'],
            'role_company' => $data['role_company'] ?? null,
            'quote' => $data['quote'],
            'photo' => $photo,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }

    public function toggleActive(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_active' => ! $testimonial->is_active]);
        return back()->with('success', 'Testimonial visibility updated.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->deleteLocalPhoto($testimonial->photo);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }

    private function ensureTableExists(): void
    {
        if (! Schema::hasTable('testimonials')) {
            Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_01_01_000012_create_testimonials_table.php',
                '--force' => true,
            ]);

            if (Testimonial::count() === 0) {
                (new TestimonialSeeder())->run();
            }
        }
    }

    private function deleteLocalPhoto(?string $photo): void
    {
        if ($photo && ! str_starts_with($photo, 'http') && ! str_starts_with($photo, 'images/')) {
            Storage::disk('public')->delete($photo);
        }
    }
}
