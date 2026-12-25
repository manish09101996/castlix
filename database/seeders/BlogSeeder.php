<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'How to Record a Standout Self-Tape Audition at Home',
                'slug' => 'how-to-record-standout-self-tape-audition',
                'category' => 'Audition Guide',
                'featured_image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=85',
                'excerpt' => 'Master framing, natural lighting, clean audio, and eye-line discipline so casting directors remember your performance in the first ten seconds.',
                'content' => '<p>A great self-tape feels effortless—yet every memorable audition relies on clear technical fundamentals so nothing distracts from your acting.</p><h3>1. Frame and Eye-Line</h3><p>Shoot horizontally in 1080p from mid-chest up. Place your off-camera reader just beside the camera lens so your gaze connects cleanly without staring straight down the barrel.</p><h3>2. Lighting &amp; Sound</h3><p>Face a soft window or ring light with a neutral, uncluttered wall behind you. Record in a quiet room so every vocal nuance lands clearly.</p><h3>3. Slate &amp; Delivery</h3><p>Open with a relaxed, confident slate (name, height, age, city) only if requested, then dive straight into the scene. Keep takes grounded, specific, and true to the brief.</p>',
                'author_name' => 'Aarav Mehra',
                'published_at' => now()->subDays(2)->toDateString(),
                'meta_title' => 'How to Record a Standout Self-Tape Audition — CASTLIX',
                'meta_description' => 'Learn framing, lighting, audio, and delivery tips from CASTLIX casting directors for standout self-tape auditions.',
                'status' => 'published',
            ],
            [
                'title' => '5 Essential Looks Every Model Portfolio Needs in 2026',
                'slug' => '5-essential-looks-model-portfolio-2026',
                'category' => 'Casting Tips',
                'featured_image' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=1200&q=85',
                'excerpt' => 'From raw natural-light digitals to editorial couture and commercial lifestyle frames, discover what agencies look for before booking talent.',
                'content' => '<p>Casting directors and brand creative leads spend less than fifteen seconds scanning a digital comp card. Your portfolio needs range without clutter.</p><h3>The Core Five Frames</h3><ul><li><strong>Clean Digitals:</strong> Unretouched daylight headshot and full-length profile in fitted neutral attire.</li><li><strong>Commercial Smile:</strong> Warm, approachable expression ideal for TVCs and lifestyle brands.</li><li><strong>Editorial Close-Up:</strong> High-contrast studio portrait showcasing bone structure and gaze.</li><li><strong>Runway / Silhouette:</strong> Full-body movement shot demonstrating posture and proportions.</li><li><strong>Character / Athleisure:</strong> Dynamic styling that proves versatility across categories.</li></ul>',
                'author_name' => 'Nandini Kapoor',
                'published_at' => now()->subDays(6)->toDateString(),
                'meta_title' => '5 Essential Looks Every Model Portfolio Needs — CASTLIX',
                'meta_description' => 'Build a versatile modelling portfolio with the five core frames casting directors expect.',
                'status' => 'published',
            ],
            [
                'title' => 'Inside OTT & Brand Casting Trends Across India',
                'slug' => 'ott-and-brand-casting-trends-india',
                'category' => 'Industry News',
                'featured_image' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1200&q=85',
                'excerpt' => 'Regional authenticity, bilingual performers, and hyper-real commercial casting are reshaping how studios discover fresh screen faces from Pune to Mumbai.',
                'content' => '<p>Streaming originals and pan-India ad films have transformed casting briefs. Today, authenticity in dialect, lived-in body language, and multi-city scouting matter more than ever.</p><h3>Regional Hubs Taking Center Stage</h3><p>Talent from Pune, Bangalore, Ahmedabad, and Hyderabad are booking national leads directly via digital auditions and curated shortlist decks—eliminating traditional geography barriers.</p><p>Keep your CASTLIX profile updated with accurate language tags, recent reels, and clean portraits so producers can shortlist you immediately.</p>',
                'author_name' => 'Vikramaditya Rao',
                'published_at' => now()->subDays(12)->toDateString(),
                'meta_title' => 'OTT & Brand Casting Trends Across India — CASTLIX',
                'meta_description' => 'Explore how digital shortlists and regional talent hubs are transforming casting across India.',
                'status' => 'published',
            ],
            [
                'title' => 'Preparing Child Artists for Their First Commercial Shoot',
                'slug' => 'preparing-child-artists-first-commercial-shoot',
                'category' => 'Behind the Scenes',
                'featured_image' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=1200&q=85',
                'excerpt' => 'A parent and guardian guide to keeping young performers relaxed, expressive, and confident during auditions and studio shoot days.',
                'content' => '<p>Child artists shine brightest when a film set feels playful and pressure-free. Preparation starts with turning lines into natural conversation rather than stiff memorization.</p><h3>Tips for Parents</h3><p>Arrive well-rested, pack comfortable clothes and snacks, and let the casting director guide the child directly on camera so expressions stay spontaneous and joyful.</p>',
                'author_name' => 'Simran Sethi',
                'published_at' => now()->subDays(18)->toDateString(),
                'meta_title' => 'Preparing Child Artists for Their First Shoot — CASTLIX',
                'meta_description' => 'Practical parent guidance for confident, stress-free child artist auditions and commercial shoots.',
                'status' => 'published',
            ],
        ];

        foreach ($posts as $post) {
            Blog::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
