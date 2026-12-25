<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'client_name' => 'Rhea Deshmukh',
                'role_company' => 'Creative Producer, Pune Brand Studio',
                'quote' => 'CASTLIX made our casting process seamless and professional.',
                'photo' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=500&q=80',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'client_name' => 'Vikram Malhotra',
                'role_company' => 'Executive Producer, CineWave Studios',
                'quote' => 'From curated digital shortlists to final look tests, the precision and speed of the CASTLIX team elevated our entire OTT series production.',
                'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=500&q=80',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'client_name' => 'Anjali Singhania',
                'role_company' => 'Creative Director, Aurelia Couture',
                'quote' => 'Every model we booked through CASTLIX brought editorial poise and camera readiness to our luxury festive campaign.',
                'photo' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=500&q=80',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                [
                    'client_name' => $testimonial['client_name'],
                    'role_company' => $testimonial['role_company'],
                ],
                $testimonial
            );
        }
    }
}
