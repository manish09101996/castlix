<?php

namespace Database\Seeders;

use App\Models\AgeGroup;
use App\Models\CastingCall;
use App\Models\City;
use App\Models\Faq;
use App\Models\SiteSetting;
use App\Models\SuccessStory;
use App\Models\TalentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Admin, Casting Director, Talent)
        $admin = User::updateOrCreate(
            ['email' => 'admin@castlix.com'],
            [
                'name' => 'Aarav Mehra (Admin)',
                'phone' => '+91 98200 11111',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'director@castlix.com'],
            [
                'name' => 'Rohan Deshmukh',
                'phone' => '+91 98200 22222',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CASTING_DIRECTOR,
                'company_name' => 'Dharma & Co. Productions',
                'is_active' => true,
            ]
        );

        $talentUser = User::updateOrCreate(
            ['email' => 'talent@castlix.com'],
            [
                'name' => 'Ananya Sharma',
                'phone' => '+91 98200 33333',
                'password' => Hash::make('password'),
                'role' => User::ROLE_TALENT,
                'is_active' => true,
            ]
        );

        // 2. Cities (8 Major Indian Hubs)
        $cityNames = ['Mumbai', 'Bangalore', 'Delhi', 'Ahmedabad', 'Pune', 'Hyderabad', 'Chennai', 'Kolkata'];
        $cities = [];
        foreach ($cityNames as $name) {
            $cities[$name] = City::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true]
            );
        }

        // 3. Age Groups
        $ageGroups = [
            ['label' => '18-20', 'min_age' => 18, 'max_age' => 20, 'is_child_group' => false],
            ['label' => '21-23', 'min_age' => 21, 'max_age' => 23, 'is_child_group' => false],
            ['label' => '24-26', 'min_age' => 24, 'max_age' => 26, 'is_child_group' => false],
            ['label' => '27-30', 'min_age' => 27, 'max_age' => 30, 'is_child_group' => false],
            ['label' => '30+',   'min_age' => 31, 'max_age' => 65, 'is_child_group' => false],
            ['label' => '0-5',   'min_age' => 0,  'max_age' => 5,  'is_child_group' => true],
            ['label' => '6-12',  'min_age' => 6,  'max_age' => 12, 'is_child_group' => true],
            ['label' => '13-17', 'min_age' => 13, 'max_age' => 17, 'is_child_group' => true],
        ];

        foreach ($ageGroups as $group) {
            AgeGroup::updateOrCreate(
                ['label' => $group['label'], 'is_child_group' => $group['is_child_group']],
                array_merge($group, ['is_active' => true])
            );
        }

        // 4. 16 Realistic Indian Talent Profiles across all 5 categories
        $profiles = [
            // Female Actors (4)
            [
                'user_id' => $talentUser->id,
                'full_name' => 'Ananya Sharma',
                'gender' => 'female',
                'category' => 'female_actor',
                'age' => 24,
                'city' => 'Mumbai',
                'height' => "5'7\"",
                'languages' => ['Hindi', 'English', 'Punjabi'],
                'skills' => ['Method Acting', 'Kathak', 'Voice Modulation', 'Drama'],
                'bio' => 'FTII-trained screen actress featured in acclaimed OTT thrillers and national jewellery campaigns. Strong emotional range and fluent Hindi-English diction.',
                'showreel_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'cover_photo' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=800&q=85',
                'is_featured' => true,
            ],
            [
                'full_name' => 'Meera Nair',
                'gender' => 'female',
                'category' => 'female_actor',
                'age' => 28,
                'city' => 'Bangalore',
                'height' => "5'6\"",
                'languages' => ['Malayalam', 'Tamil', 'Hindi', 'English'],
                'skills' => ['Bharatanatyam', 'Theatre', 'Improvisation'],
                'bio' => 'Bilingual leading actress working across South Indian cinema and pan-India web originals with 6 years of stage and screen experience.',
                'cover_photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=85',
                'is_featured' => true,
            ],
            [
                'full_name' => 'Tara Sengupta',
                'gender' => 'female',
                'category' => 'female_actor',
                'age' => 31,
                'city' => 'Kolkata',
                'height' => "5'5\"",
                'languages' => ['Bengali', 'Hindi', 'English'],
                'skills' => ['Classical Singing', 'Character Roles', 'Period Drama'],
                'bio' => 'Critically acclaimed indie feature film actor known for nuanced character portrayals and period drama performances.',
                'cover_photo' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],
            [
                'full_name' => 'Riya Kulkarni',
                'gender' => 'female',
                'category' => 'female_actor',
                'age' => 21,
                'city' => 'Pune',
                'height' => "5'6\"",
                'languages' => ['Marathi', 'Hindi', 'English'],
                'skills' => ['Comedy Timing', 'Contemporary Dance', 'TVCs'],
                'bio' => 'Youthful, expressive performer with 15+ digital commercials and Marathi theatre credits.',
                'cover_photo' => 'https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],

            // Male Actors (4)
            [
                'full_name' => 'Kabir Malhotra',
                'gender' => 'male',
                'category' => 'male_actor',
                'age' => 29,
                'city' => 'Mumbai',
                'height' => "6'0\"",
                'languages' => ['Hindi', 'English', 'Urdu'],
                'skills' => ['Action Choreography', 'Horse Riding', 'Intense Drama'],
                'bio' => 'Leading OTT actor and former Prithvi Theatre regular, specializing in intense thriller leads and action-driven narratives.',
                'showreel_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'cover_photo' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=800&q=85',
                'is_featured' => true,
            ],
            [
                'full_name' => 'Siddharth Iyer',
                'gender' => 'male',
                'category' => 'male_actor',
                'age' => 26,
                'city' => 'Chennai',
                'height' => "5'11\"",
                'languages' => ['Tamil', 'Telugu', 'Hindi', 'English'],
                'skills' => ['Martial Arts', 'Guitar', 'Screenwriting'],
                'bio' => 'Dynamic multi-lingual actor featured in major automotive TVCs and streaming romantic dramas.',
                'cover_photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],
            [
                'full_name' => 'Devansh Joshi',
                'gender' => 'male',
                'category' => 'male_actor',
                'age' => 34,
                'city' => 'Delhi',
                'height' => "5'10\"",
                'languages' => ['Hindi', 'English', 'Haryanvi'],
                'skills' => ['Dialect Coaching', 'NSD Theatre', 'Antagonist Roles'],
                'bio' => 'National School of Drama alumnus recognized for commanding antagonist and investigative officer roles.',
                'cover_photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],
            [
                'full_name' => 'Arjun Reddy',
                'gender' => 'male',
                'category' => 'male_actor',
                'age' => 23,
                'city' => 'Hyderabad',
                'height' => "5'11\"",
                'languages' => ['Telugu', 'Hindi', 'English'],
                'skills' => ['Parkour', 'Freestyle Dance', 'Youth Leads'],
                'bio' => 'Fresh, athletic screen presence suited for college dramas, music videos, and youth lifestyle commercials.',
                'cover_photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],

            // Female Models (3)
            [
                'full_name' => 'Zoya Qureshi',
                'gender' => 'female',
                'category' => 'female_model',
                'age' => 22,
                'city' => 'Mumbai',
                'height' => "5'9\"",
                'languages' => ['Hindi', 'English'],
                'skills' => ['Runway', 'High-Fashion Editorial', 'Beauty Campaigns'],
                'bio' => 'Lakme Fashion Week runway model and face of multiple luxury couture and skincare editorials.',
                'cover_photo' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],
            [
                'full_name' => 'Niharika Verma',
                'gender' => 'female',
                'category' => 'female_model',
                'age' => 25,
                'city' => 'Delhi',
                'height' => "5'8\"",
                'languages' => ['Hindi', 'English', 'Punjabi'],
                'skills' => ['Bridal Couture', 'Jewellery Print', 'E-commerce'],
                'bio' => 'Premier bridal and heritage jewellery campaign model with extensive print and digital lookbook experience.',
                'cover_photo' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],
            [
                'full_name' => 'Kaveri Patel',
                'gender' => 'female',
                'category' => 'female_model',
                'age' => 20,
                'city' => 'Ahmedabad',
                'height' => "5'8\"",
                'languages' => ['Gujarati', 'Hindi', 'English'],
                'skills' => ['Commercial Print', 'Resort Wear', 'Fitness Modeling'],
                'bio' => 'Emerging editorial and resort-wear model bringing effortless elegance to print and lifestyle commercials.',
                'cover_photo' => 'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],

            // Male Models (2)
            [
                'full_name' => 'Vikramaditya Singh',
                'gender' => 'male',
                'category' => 'male_model',
                'age' => 26,
                'city' => 'Delhi',
                'height' => "6'2\"",
                'languages' => ['Hindi', 'English'],
                'skills' => ['Menswear Couture', 'Watch & Luxury Print', 'Runway'],
                'bio' => 'Top menswear editorial and sherwani campaign model featured across GQ India and India Couture Week.',
                'cover_photo' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],
            [
                'full_name' => 'Neil D’Souza',
                'gender' => 'male',
                'category' => 'male_model',
                'age' => 24,
                'city' => 'Mumbai',
                'height' => "6'1\"",
                'languages' => ['English', 'Hindi', 'Konkani'],
                'skills' => ['Athleisure', 'Streetwear', 'TVC Commercials'],
                'bio' => 'Commercial fitness and streetwear model partnered with leading global sportswear brands.',
                'cover_photo' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],

            // Child Artists (3)
            [
                'full_name' => 'Aadhya Kapoor',
                'gender' => 'female',
                'category' => 'child_artist',
                'age' => 7,
                'city' => 'Mumbai',
                'height' => "4'1\"",
                'languages' => ['Hindi', 'English'],
                'skills' => ['Expressive Dialogue', 'Classical Dance', 'Print Shoots'],
                'bio' => 'Spontaneous and camera-friendly child artist seen in 8+ national FMCG and festive jewellery television commercials.',
                'cover_photo' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=800&q=85',
                'is_featured' => true,
            ],
            [
                'full_name' => 'Vivaan Khanna',
                'gender' => 'male',
                'category' => 'child_artist',
                'age' => 10,
                'city' => 'Bangalore',
                'height' => "4'6\"",
                'languages' => ['English', 'Hindi', 'Kannada'],
                'skills' => ['Memory & Monologues', 'Cricket', 'Voiceover'],
                'bio' => 'Confident young performer with strong comedic timing and experience in family web series and ed-tech ads.',
                'cover_photo' => 'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],
            [
                'full_name' => 'Ira Deshpande',
                'gender' => 'female',
                'category' => 'child_artist',
                'age' => 14,
                'city' => 'Pune',
                'height' => "5'1\"",
                'languages' => ['Marathi', 'Hindi', 'English'],
                'skills' => ['Teen Drama', 'Swimming', 'Theatre'],
                'bio' => 'Teen actor experienced in coming-of-age streaming shows and regional feature films.',
                'cover_photo' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=800&q=85',
                'is_featured' => false,
            ],
        ];

        foreach ($profiles as $item) {
            $city = $cities[$item['city']];
            $slug = Str::slug($item['full_name']);

            $profile = TalentProfile::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $item['user_id'] ?? null,
                    'full_name' => $item['full_name'],
                    'gender' => $item['gender'],
                    'category' => $item['category'],
                    'age' => $item['age'],
                    'city_id' => $city->id,
                    'height' => $item['height'],
                    'languages' => $item['languages'],
                    'skills' => $item['skills'],
                    'bio' => $item['bio'],
                    'showreel_url' => $item['showreel_url'] ?? null,
                    'cover_photo' => $item['cover_photo'],
                    'is_published' => true,
                    'is_featured' => $item['is_featured'],
                    'meta_title' => $item['full_name'] . ' — CASTLIX Representation',
                    'meta_description' => Str::limit($item['bio'], 150),
                ]
            );

            if ($profile->galleries()->count() === 0) {
                $profile->galleries()->createMany([
                    ['image_path' => $item['cover_photo'], 'sort_order' => 1],
                    ['image_path' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80', 'sort_order' => 2],
                ]);
            }
        }

        // 5. 4 Open Casting Calls
        $castingCalls = [
            [
                'title' => 'Lead Female Protagonist — Prime OTT Crime Thriller',
                'category' => 'Web Series',
                'city' => 'Mumbai',
                'age_range' => '23-29',
                'gender_requirement' => 'Female',
                'description' => 'Seeking a charismatic, strong-willed female lead to play an investigative journalist in an 8-episode Hindi streaming thriller produced in Mumbai and Goa.',
                'requirements' => 'Fluent Hindi & English, natural screen presence, prior theatre or OTT credits preferred. Submit a 90-second dramatic monologue self-tape.',
                'audition_deadline' => now()->addDays(25),
                'banner_image' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Luxury Festive Jewellery National TVC',
                'category' => 'TVC/Ad',
                'city' => 'Delhi',
                'age_range' => '22-28',
                'gender_requirement' => 'Female & Male Models',
                'description' => 'Pan-India heritage jewellery commercial shooting on 35mm style cinema lenses in Jaipur & Delhi. Looking for regal, expressive faces.',
                'requirements' => 'Fresh commercial faces with expressive eyes and graceful posture. Share 3 unedited daylight portraits and an intro video.',
                'audition_deadline' => now()->addDays(18),
                'banner_image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Expressive Child Artist — Family Beverage Campaign',
                'category' => 'TVC/Ad',
                'city' => 'Bangalore',
                'age_range' => '6-10',
                'gender_requirement' => 'Boy or Girl',
                'description' => 'Warm, high-energy national commercial for a leading family nutrition brand. 2-day studio shoot in Bangalore.',
                'requirements' => 'Comfortable with Hindi and English lines, playful energy, and parent/guardian consent for studio audition.',
                'audition_deadline' => now()->addDays(14),
                'banner_image' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Indie Feature Film — Parallel Male Lead',
                'category' => 'Film',
                'city' => 'Mumbai',
                'age_range' => '26-34',
                'gender_requirement' => 'Male',
                'description' => 'Festival-bound Hindi feature film exploring modern urban relationships. Shooting across Mumbai and Lonavala.',
                'requirements' => 'Strong theatre or indie cinema background. Attach showreel and a brief introduction.',
                'audition_deadline' => now()->addDays(30),
                'banner_image' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        foreach ($castingCalls as $call) {
            CastingCall::updateOrCreate(
                ['slug' => Str::slug($call['title'])],
                [
                    'title' => $call['title'],
                    'category' => $call['category'],
                    'city_id' => $cities[$call['city']]->id,
                    'age_range' => $call['age_range'],
                    'gender_requirement' => $call['gender_requirement'],
                    'description' => $call['description'],
                    'requirements' => $call['requirements'],
                    'audition_deadline' => $call['audition_deadline']->toDateString(),
                    'status' => 'open',
                    'banner_image' => $call['banner_image'],
                ]
            );
        }

        // 6. 4 Success Stories
        $stories = [
            [
                'title' => 'Aurelia Heritage Couture — Autumn Campaign',
                'client_brand' => 'Aurelia Couture',
                'category' => 'Luxury Fashion Print & Film',
                'cover_image' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=1000&q=80',
                'description' => 'CASTLIX cast 12 editorial models across Mumbai and Delhi for a 4-day palace shoot, delivering cohesive luxury visuals featured across Vogue India and flagship billboards.',
            ],
            [
                'title' => 'Monsoon Chronicles — Streaming Original Series',
                'client_brand' => 'CineWave Studios',
                'category' => 'OTT Web Series',
                'cover_image' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1000&q=80',
                'description' => 'Full ensemble casting of 34 principal and supporting characters completed within 21 days using CASTLIX digital shortlists and self-tape auditions.',
            ],
            [
                'title' => 'Sparkle Kids Festive Campaign',
                'client_brand' => 'Kalyan Kids & Festive',
                'category' => 'National TVC',
                'cover_image' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=1000&q=80',
                'description' => 'End-to-end child talent scouting, parent workshops, and on-set coordination resulting in one of the highest-recalled Diwali commercials of the season.',
            ],
            [
                'title' => 'Velocity Pro — Athleisure Launch Film',
                'client_brand' => 'Velocity Active',
                'category' => 'Commercial Production',
                'cover_image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1000&q=80',
                'description' => 'Cast 8 athletic models and parkour performers in Bangalore & Mumbai for a high-octane 60-second launch anthem.',
            ],
        ];

        foreach ($stories as $story) {
            SuccessStory::updateOrCreate(
                ['slug' => Str::slug($story['title'])],
                array_merge($story, ['is_published' => true])
            );
        }

        // 7. FAQs
        $faqs = [
            ['category' => 'talent', 'question' => 'How do I get my CASTLIX profile published after registering?', 'answer' => 'Once you register as Talent, complete your portfolio stats, add clear natural-light headshots, and save your profile. Our casting team reviews new profiles within 48 hours before publishing them to the live directory.', 'sort_order' => 1],
            ['category' => 'talent', 'question' => 'Do I need a professional portfolio shoot before joining?', 'answer' => 'No. Clear, unedited natural-light portraits and a short smartphone intro video are enough to start. You can also book a studio portfolio shoot through CASTLIX.', 'sort_order' => 2],
            ['category' => 'child_artists', 'question' => 'How does CASTLIX ensure safety for child artists?', 'answer' => 'All child artist profiles and auditions require verified parent or legal guardian involvement. Our studio sessions adhere strictly to child-friendly shoot hours and guardian presence.', 'sort_order' => 1],
            ['category' => 'child_artists', 'question' => 'What age groups qualify under Child Artists?', 'answer' => 'Child Artists cover ages 0 to 17 across brackets 0–5, 6–12, and 13–17 years.', 'sort_order' => 2],
            ['category' => 'casting_directors', 'question' => 'Can I shortlist artists without creating an account first?', 'answer' => 'Yes! You can heart and shortlist talent immediately as a guest, and submit a consolidated booking brief from the My Shortlist page. If you register or log in later, your guest shortlist automatically syncs to your account.', 'sort_order' => 1],
            ['category' => 'casting_directors', 'question' => 'Does CASTLIX coordinate self-tapes and look tests?', 'answer' => 'Yes. Share your script sides or campaign moodboard with our casting desk and we arrange custom self-tapes, availability checks, and studio look tests across 8 cities.', 'sort_order' => 2],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                ['category' => $faq['category'], 'question' => $faq['question']],
                array_merge($faq, ['is_active' => true])
            );
        }

        // 8. Site Settings
        SiteSetting::updateOrCreate(['key' => 'contact_email'], ['value' => 'casting@castlix.com', 'group' => 'contact']);
        SiteSetting::updateOrCreate(['key' => 'contact_phone'], ['value' => '+91 98200 12345', 'group' => 'contact']);
        SiteSetting::updateOrCreate(['key' => 'address'], ['value' => 'Andheri West, Off Link Road, Mumbai 400053, India', 'group' => 'contact']);
    }
}
