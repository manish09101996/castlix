<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\SiteSetting;
use Database\Seeders\ClientSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        $this->ensureReady();

        $clients = Client::orderBy('sort_order')->orderBy('id')->get();
        $carouselSettings = [
            'clients_heading' => SiteSetting::getValue('clients_heading', 'Our Clients'),
            'clients_autoplay' => SiteSetting::getValue('clients_autoplay', '1') === '1',
            'clients_interval' => (int) SiteSetting::getValue('clients_interval', '3500'),
            'clients_per_view' => (int) SiteSetting::getValue('clients_per_view', '4'),
        ];

        return view('admin.clients.index', compact('clients', 'carouselSettings'));
    }

    public function create(): View
    {
        $this->ensureReady();
        return view('admin.clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureReady();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:4096'],
            'logo_url' => ['nullable', 'url', 'max:500'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $logo = $data['logo_url'] ?? null;
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo')->store('clients', 'public');
        }

        if (! $logo) {
            return back()->withErrors(['logo' => 'Please upload a client logo image or provide a valid logo URL.'])->withInput();
        }

        Client::create([
            'name' => $data['name'],
            'logo' => $logo,
            'website_url' => $data['website_url'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.clients.index')->with('success', 'Client added successfully.');
    }

    public function edit(Client $client): View
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:4096'],
            'logo_url' => ['nullable', 'url', 'max:500'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $logo = $client->logo;

        if ($request->hasFile('logo')) {
            $this->deleteLocalLogo($logo);
            $logo = $request->file('logo')->store('clients', 'public');
        } elseif (! empty($data['logo_url'])) {
            $this->deleteLocalLogo($logo);
            $logo = $data['logo_url'];
        }

        $client->update([
            'name' => $data['name'],
            'logo' => $logo,
            'website_url' => $data['website_url'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.clients.index')->with('success', 'Client updated successfully.');
    }

    public function toggleActive(Client $client): RedirectResponse
    {
        $client->update(['is_active' => ! $client->is_active]);
        return back()->with('success', 'Client status updated.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->deleteLocalLogo($client->logo);
        $client->delete();

        return redirect()->route('admin.clients.index')->with('success', 'Client deleted.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'clients_heading' => ['required', 'string', 'max:120'],
            'clients_interval' => ['required', 'integer', 'min:1000', 'max:15000'],
            'clients_per_view' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $settings = [
            ['key' => 'clients_heading', 'label' => 'Clients Section Heading', 'type' => 'text', 'value' => $data['clients_heading']],
            ['key' => 'clients_autoplay', 'label' => 'Enable Clients Autoplay', 'type' => 'boolean', 'value' => $request->boolean('clients_autoplay') ? '1' : '0'],
            ['key' => 'clients_interval', 'label' => 'Clients Slide Interval (ms)', 'type' => 'text', 'value' => (string) $data['clients_interval']],
            ['key' => 'clients_per_view', 'label' => 'Clients Slides Per View (Desktop)', 'type' => 'text', 'value' => (string) $data['clients_per_view']],
        ];

        foreach ($settings as $item) {
            SiteSetting::updateOrCreate(
                ['key' => $item['key']],
                [
                    'group' => 'clients',
                    'label' => $item['label'],
                    'type' => $item['type'],
                    'value' => $item['value'],
                ]
            );
        }

        Cache::forget(SiteSetting::CACHE_KEY);

        return redirect()->route('admin.clients.index')->with('success', 'Clients carousel settings saved.');
    }

    private function ensureReady(): void
    {
        if (! Schema::hasTable('clients')) {
            Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_01_01_000013_create_clients_table.php',
                '--force' => true,
            ]);

            if (Client::count() === 0) {
                (new ClientSeeder())->run();
            }
        }
    }

    private function deleteLocalLogo(?string $logo): void
    {
        if ($logo && ! str_starts_with($logo, 'http') && ! str_starts_with($logo, 'images/')) {
            Storage::disk('public')->delete($logo);
        }
    }
}
