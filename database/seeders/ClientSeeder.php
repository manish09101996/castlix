<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'name' => 'Reebok',
                'logo' => 'images/clients/reebok.svg',
                'website_url' => 'https://www.reebok.com',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'adidas',
                'logo' => 'images/clients/adidas.svg',
                'website_url' => 'https://www.adidas.co.in',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'SONY',
                'logo' => 'images/clients/sony.svg',
                'website_url' => 'https://www.sony.co.in',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'VIDEOCON',
                'logo' => 'images/clients/videocon.svg',
                'website_url' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Tanishq',
                'logo' => 'images/clients/tanishq.svg',
                'website_url' => 'https://www.tanishq.co.in',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Netflix',
                'logo' => 'images/clients/netflix.svg',
                'website_url' => 'https://www.netflix.com',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(
                ['name' => $client['name']],
                $client
            );
        }
    }
}
