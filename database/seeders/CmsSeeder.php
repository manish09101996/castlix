<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Site Settings (Grouped Key-Value Store)
        $settings = [
            // Hero
            ['group' => 'hero', 'key' => 'hero_eyebrow', 'label' => 'Hero Eyebrow Text', 'type' => 'text', 'value' => 'CASTING • CREATIVITY • PRODUCTION'],
            ['group' => 'hero', 'key' => 'hero_title', 'label' => 'Hero Title (Line 1)', 'type' => 'text', 'value' => 'Every Face Has a Story.'],
            ['group' => 'hero', 'key' => 'hero_title_highlight', 'label' => 'Hero Title (Line 2)', 'type' => 'text', 'value' => 'Every Talent Has a Future.'],
            ['group' => 'hero', 'key' => 'hero_tagline', 'label' => 'Hero Subheading (Gold Italic)', 'type' => 'text', 'value' => 'Where Talent Meets Opportunity.'],
            ['group' => 'hero', 'key' => 'hero_subtitle', 'label' => 'Hero Subtitle', 'type' => 'textarea', 'value' => 'Discover talent. Create possibilities. Produce extraordinary work across feature films, OTT originals, luxury fashion campaigns, and commercials.'],
            ['group' => 'hero', 'key' => 'hero_image', 'label' => 'Hero Portrait Image', 'type' => 'image', 'value' => 'images/hero-collage.jpg'],
            ['group' => 'hero', 'key' => 'hero_primary_btn_text', 'label' => 'Primary Button Text', 'type' => 'text', 'value' => 'Explore Talent'],
            ['group' => 'hero', 'key' => 'hero_primary_btn_link', 'label' => 'Primary Button Link', 'type' => 'url', 'value' => '/talent'],
            ['group' => 'hero', 'key' => 'hero_secondary_btn_text', 'label' => 'Secondary Button Text', 'type' => 'text', 'value' => 'Our Work'],
            ['group' => 'hero', 'key' => 'hero_secondary_btn_link', 'label' => 'Secondary Button Link', 'type' => 'url', 'value' => '/success-stories'],

            // Discover Talent Section
            ['group' => 'hero', 'key' => 'discover_heading', 'label' => 'Discover Section Heading', 'type' => 'text', 'value' => 'Discover Our Talent'],
            ['group' => 'hero', 'key' => 'discover_subtitle', 'label' => 'Discover Section Subtitle', 'type' => 'text', 'value' => 'A world of diverse faces, unique personalities and exceptional talent.'],
            ['group' => 'hero', 'key' => 'discover_women_image', 'label' => 'Women Category Cover Image', 'type' => 'image', 'value' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=900&q=85'],
            ['group' => 'hero', 'key' => 'discover_men_image', 'label' => 'Men Category Cover Image', 'type' => 'image', 'value' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=900&q=85'],
            ['group' => 'hero', 'key' => 'discover_kids_image', 'label' => 'Kids Category Cover Image', 'type' => 'image', 'value' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=900&q=85'],

            // Services & Work & Join CTA
            ['group' => 'services', 'key' => 'services_heading', 'label' => 'Services Heading', 'type' => 'text', 'value' => 'Our Services'],
            ['group' => 'services', 'key' => 'services_subtitle', 'label' => 'Services Subtitle', 'type' => 'text', 'value' => 'From casting to production – we bring your vision to life.'],
            ['group' => 'services', 'key' => 'service_1_title', 'label' => 'Service 1 Title', 'type' => 'text', 'value' => 'Casting (Kids & Adults)'],
            ['group' => 'services', 'key' => 'service_1_description', 'label' => 'Service 1 Description', 'type' => 'text', 'value' => 'Feature films, OTT series, TVCs & digital campaigns.'],
            ['group' => 'services', 'key' => 'service_1_icon', 'label' => 'Service 1 Custom Icon/Image (Optional)', 'type' => 'image', 'value' => ''],
            ['group' => 'services', 'key' => 'service_2_title', 'label' => 'Service 2 Title', 'type' => 'text', 'value' => 'Model Portfolios'],
            ['group' => 'services', 'key' => 'service_2_description', 'label' => 'Service 2 Description', 'type' => 'text', 'value' => 'Editorial studio shoots & curated lookbooks.'],
            ['group' => 'services', 'key' => 'service_2_icon', 'label' => 'Service 2 Custom Icon/Image (Optional)', 'type' => 'image', 'value' => ''],
            ['group' => 'services', 'key' => 'service_3_title', 'label' => 'Service 3 Title', 'type' => 'text', 'value' => 'Digital Casting'],
            ['group' => 'services', 'key' => 'service_3_description', 'label' => 'Service 3 Description', 'type' => 'text', 'value' => 'Instant self-tape shortlists & remote auditions.'],
            ['group' => 'services', 'key' => 'service_3_icon', 'label' => 'Service 3 Custom Icon/Image (Optional)', 'type' => 'image', 'value' => ''],
            ['group' => 'services', 'key' => 'service_4_title', 'label' => 'Service 4 Title', 'type' => 'text', 'value' => 'Productions'],
            ['group' => 'services', 'key' => 'service_4_description', 'label' => 'Service 4 Description', 'type' => 'text', 'value' => 'End-to-end commercial & visual production.'],
            ['group' => 'services', 'key' => 'service_4_icon', 'label' => 'Service 4 Custom Icon/Image (Optional)', 'type' => 'image', 'value' => ''],
            ['group' => 'services', 'key' => 'services_studio_image', 'label' => 'Studio Director Chair Image', 'type' => 'image', 'value' => 'images/castlix-studio.jpg'],
            ['group' => 'services', 'key' => 'our_work_heading', 'label' => 'Our Work Heading', 'type' => 'text', 'value' => 'Our Work'],
            ['group' => 'services', 'key' => 'our_work_subtitle', 'label' => 'Our Work Subtitle', 'type' => 'textarea', 'value' => 'Campaigns, films and featured talent projects we’re proud of across India.'],
            ['group' => 'services', 'key' => 'join_cta_eyebrow', 'label' => 'Join CTA Eyebrow', 'type' => 'text', 'value' => 'Talent Onboarding'],
            ['group' => 'services', 'key' => 'join_cta_title', 'label' => 'Join CTA Title', 'type' => 'text', 'value' => 'Join CASTLIX'],
            ['group' => 'services', 'key' => 'join_cta_subtitle', 'label' => 'Join CTA Subtitle', 'type' => 'textarea', 'value' => 'For Models, Actors, Child Artists & Fresh Faces ready for the spotlight.'],
            ['group' => 'services', 'key' => 'join_cta_btn_text', 'label' => 'Join CTA Button Text', 'type' => 'text', 'value' => 'Register Now'],

            // Branding & Contact & Social
            ['group' => 'branding', 'key' => 'site_logo', 'label' => 'Site Logo', 'type' => 'image', 'value' => 'images/castlix-logo.png'],
            ['group' => 'branding', 'key' => 'footer_tagline', 'label' => 'Footer Tagline', 'type' => 'text', 'value' => 'Talent. Vision. Production.'],
            ['group' => 'contact', 'key' => 'whatsapp_number', 'label' => 'Primary WhatsApp Number (digits with country code)', 'type' => 'text', 'value' => '919005004840'],
            ['group' => 'contact', 'key' => 'whatsapp_message', 'label' => 'Pre-filled WhatsApp Message', 'type' => 'textarea', 'value' => 'Hello CASTLIX, I would like to enquire about casting and talent.'],
            ['group' => 'contact', 'key' => 'contact_email', 'label' => 'Contact Email', 'type' => 'text', 'value' => 'contact.castlix@gmail.com'],
            ['group' => 'contact', 'key' => 'contact_phone', 'label' => 'Phone Number', 'type' => 'text', 'value' => '+91 9005004840'],
            ['group' => 'contact', 'key' => 'address', 'label' => 'Studio Address', 'type' => 'textarea', 'value' => '3rd Floor 308, 21 Vantage, PK Chowk near Life Ville, Pimple Saudagar, Pune'],
            ['group' => 'contact', 'key' => 'operating_hours', 'label' => 'Operating Hours', 'type' => 'text', 'value' => 'Mon – Sat, 10:00 AM – 7:30 PM IST'],
            ['group' => 'social', 'key' => 'social_instagram', 'label' => 'Instagram URL', 'type' => 'url', 'value' => ''],
            ['group' => 'social', 'key' => 'social_youtube', 'label' => 'YouTube URL', 'type' => 'url', 'value' => ''],
            ['group' => 'social', 'key' => 'social_facebook', 'label' => 'Facebook URL', 'type' => 'url', 'value' => 'https://www.facebook.com/share/p/1NZkhdXvyQ/'],
            ['group' => 'social', 'key' => 'social_linkedin', 'label' => 'LinkedIn URL', 'type' => 'url', 'value' => ''],

            // SEO & Analytics
            ['group' => 'seo', 'key' => 'seo_meta_title', 'label' => 'Global Meta Title', 'type' => 'text', 'value' => 'CASTLIX — Digital Casting Agency & Portfolio Studio in Pune'],
            ['group' => 'seo', 'key' => 'seo_meta_description', 'label' => 'Global Meta Description', 'type' => 'textarea', 'value' => 'CASTLIX is Pune’s luxury digital casting agency and portfolio studio at Pimple Saudagar. Your talent. Our spotlight.'],
            ['group' => 'seo', 'key' => 'google_site_verification', 'label' => 'Google Search Console Verification Code', 'type' => 'text', 'value' => ''],
            ['group' => 'seo', 'key' => 'google_analytics_id', 'label' => 'Google Analytics (GA4) Measurement ID', 'type' => 'text', 'value' => ''],

            // Clients Carousel Settings
            ['group' => 'clients', 'key' => 'clients_heading', 'label' => 'Clients Section Heading', 'type' => 'text', 'value' => 'Our Clients'],
            ['group' => 'clients', 'key' => 'clients_autoplay', 'label' => 'Enable Clients Autoplay', 'type' => 'boolean', 'value' => '1'],
            ['group' => 'clients', 'key' => 'clients_interval', 'label' => 'Clients Slide Interval (ms)', 'type' => 'text', 'value' => '3500'],
            ['group' => 'clients', 'key' => 'clients_per_view', 'label' => 'Clients Slides Per View (Desktop)', 'type' => 'text', 'value' => '4'],
        ];

        foreach ($settings as $item) {
            SiteSetting::updateOrCreate(
                ['key' => $item['key']],
                [
                    'group' => $item['group'],
                    'label' => $item['label'],
                    'type' => $item['type'],
                    'value' => $item['value'],
                ]
            );
        }

        // 2. Dynamic Pages CMS
        $pages = [
            [
                'slug' => 'about',
                'eyebrow_text' => 'Our Story & Vision — Pune',
                'page_title' => 'Where Extraordinary Faces Meet Iconic Productions',
                'subtitle' => 'Headquartered in Pimple Saudagar, Pune with talent hubs across 8 major Indian cities, CASTLIX bridges emerging performers and seasoned screen artists with leading filmmakers, OTT platforms, and luxury fashion houses.',
                'section_1_title' => 'Digital Precision. Pune Studio Representation.',
                'section_1_body' => 'Traditional casting slows down creative teams. From our casting and portfolio studio at 21 Vantage, Pimple Saudagar, Pune, CASTLIX combines curated artist scouting, verified high-resolution portfolios, and real-time digital shortlisting so casting directors can discover the exact face, age profile, language fluency, and city availability in seconds.',
                'section_1_image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1000&q=85',
                'section_2_title' => 'Pune Base with Pan-India Scouting Network',
                'section_2_body' => 'Anchored in Pimple Saudagar, Pune and connected across Mumbai, Delhi, Bangalore, Chennai, Hyderabad, Ahmedabad, and Kolkata, our casting directors discover, mentor, and represent diverse talent for cinema, commercials, and brands.',
                'extra_blocks' => [
                    'stat_1_value' => '500+', 'stat_1_label' => 'Curated Profiles',
                    'stat_2_value' => 'Pune', 'stat_2_label' => 'Studio Headquarters',
                    'stat_3_value' => '120+', 'stat_3_label' => 'Campaigns Cast',
                ],
                'meta_title' => 'About Us — CASTLIX Pune Casting & Production Agency',
                'meta_description' => 'Learn about CASTLIX in Pimple Saudagar, Pune — connecting actors, models, and child artists with leading Indian filmmakers and commercial brands.',
                'is_published' => true,
            ],
            [
                'slug' => 'casting-directors',
                'eyebrow_text' => 'Built for Filmmakers & Brand Producers',
                'page_title' => 'Cast Faster with Curated Precision',
                'subtitle' => 'Browse verified actors, models, and child artists in Pune and across India. Filter by age group, city, and category — shortlist your favourites and book auditions in one click.',
                'section_1_title' => 'Precision Search & Instant Shortlists',
                'section_1_body' => "01 / Smart Filtering: Narrow down candidates instantly using our dual-range age slider, curated age brackets, multi-city popup selector (defaulting to Pune), and category views.\n\n02 / Live Shortlisting: Heart profiles as you browse — even before signing in — and submit one consolidated booking or audition brief to our Pune coordinators.",
                'section_2_title' => 'Self-Tapes, Look Tests & Production Coordination',
                'section_2_body' => 'Need custom self-tapes, look tests, or studio space in Pune? Our Pimple Saudagar and pan-India casting teams manage scheduling, contracts, and shoot logistics end to end.',
                'meta_title' => 'For Casting Directors — CASTLIX Pune Talent Agency',
                'meta_description' => 'Tools and curated artist decks designed in Pune for casting directors, ad agencies, and production houses.',
                'is_published' => true,
            ],
            [
                'slug' => 'modelling-portfolio-shoots-pune',
                'eyebrow_text' => 'Pune Studio • Portfolios & Lookbooks',
                'page_title' => 'Modelling Portfolio Shoots in Pune',
                'subtitle' => 'Editorial headshots, commercial lookbooks, and casting-ready digital portfolios shot at our Pimple Saudagar studio in Pune.',
                'section_1_title' => 'Studio Sessions Designed for Working Casting Briefs',
                'section_1_body' => "Every frame in a CASTLIX portfolio is lit and styled for real casting directors—never overly airbrushed snapshots.\n\nPackages cover natural-light digitals, commercial expressions, high-fashion editorial lighting, and curated outfit transitions guided by our creative team in Pune.",
                'section_2_title' => 'From Shoot Day to Live Roster Visibility',
                'section_2_body' => "After your shoot at 21 Vantage, Pimple Saudagar, we sequence your strongest portraits, calibrate your vital stats, and publish your profile directly to our searchable CASTLIX talent directory for brand producers and ad agencies.",
                'extra_blocks' => [
                    'cta_route' => 'contact',
                    'cta_label' => 'Book Portfolio Shoot in Pune',
                    'highlights' => [
                        'Studio lighting setup at Pimple Saudagar, Pune',
                        'Multiple wardrobe & look changes with posing direction',
                        'Unedited casting digitals + colour-graded portfolio stills',
                        'Direct profile onboarding to the CASTLIX roster',
                    ],
                ],
                'meta_title' => 'Modelling Portfolio Shoots in Pune — CASTLIX Studio',
                'meta_description' => 'Book a modelling portfolio shoot in Pune with CASTLIX at Pimple Saudagar. Studio headshots, lookbooks, posing direction, and direct roster onboarding.',
                'is_published' => true,
            ],
            [
                'slug' => 'casting-for-brands-pune',
                'eyebrow_text' => 'Commercial & Brand Production • Pune',
                'page_title' => 'Casting for Brands in Pune',
                'subtitle' => 'Fast, curated shortlists of commercial faces, lifestyle models, and regional performers for TVCs, digital ads, and fashion campaigns.',
                'section_1_title' => 'End-to-End Commercial & D2C Casting',
                'section_1_body' => "Whether you are shooting a festive jewellery film in Koregaon Park, an automotive TVC around Pune, or a D2C skincare launch, CASTLIX delivers pre-vetted talent decks matched to your brief within hours.\n\nManage shortlists online, request custom self-tapes, and coordinate studio look tests with a dedicated producer.",
                'section_2_title' => 'Brand Partnerships & Campaign Coordination',
                'section_2_body' => "We partner with advertising agencies, creative directors, and in-house brand teams on talent sourcing, usage buyouts, call sheets, and on-set artist coordination across Pune and West India.",
                'extra_blocks' => [
                    'cta_route' => 'talent.index',
                    'cta_label' => 'Browse Verified Talent',
                    'highlights' => [
                        'Same-day digital casting decks tailored to brand briefs',
                        'Verified Pune & pan-India commercial models and actors',
                        'Custom self-tape auditions & look-test coordination',
                        'Transparent scheduling and production desk support',
                    ],
                ],
                'meta_title' => 'Casting for Brands in Pune — CASTLIX Productions',
                'meta_description' => 'Hire commercial models and actors for brand shoots, TVCs, and digital ads in Pune with CASTLIX. Curated shortlists and audition coordination.',
                'is_published' => true,
            ],
            [
                'slug' => 'child-artists-pune',
                'eyebrow_text' => 'Parent-Supervised Kid Casting • Pune',
                'page_title' => 'Child Artists Casting in Pune',
                'subtitle' => 'Safe, camera-confident young performers (ages 0–17) in Pune for family commercials, ed-tech films, print campaigns, and OTT stories.',
                'section_1_title' => 'Expressive Young Talent with Guardian-First Safety',
                'section_1_body' => "Casting child artists requires warmth, patience, and strict compliance. Every minor profile on CASTLIX is onboarded with verified parent or legal guardian consent.\n\nOur Pune team evaluates natural camera comfort across 0–5, 6–12, and 13–17 age groups so brands and filmmakers cast authentic performances effortlessly.",
                'section_2_title' => 'Supportive Auditions & School-Friendly Schedules',
                'section_2_body' => "Auditions at our Pimple Saudagar studio are scheduled around school hours with guardian supervision, clear call times, and playful workshops that help kids shine naturally on camera.",
                'extra_blocks' => [
                    'cta_route' => 'talent.child-artists',
                    'cta_label' => 'Explore Child Artists',
                    'highlights' => [
                        'Strict guardian consent & safe studio protocols',
                        'Dedicated 0–5, 6–12, and 13–17 age brackets',
                        'Experienced in FMCG TVCs, school/ed-tech & kids apparel shoots',
                        'Friendly on-camera coaching at our Pune studio',
                    ],
                ],
                'meta_title' => 'Child Artists Casting in Pune — CASTLIX Kids Roster',
                'meta_description' => 'Discover trained child artists in Pune for TV commercials, print shoots, and web series. Safe, parent-supervised casting by CASTLIX.',
                'is_published' => true,
            ],
            [
                'slug' => 'actors-and-models-pune',
                'eyebrow_text' => 'Screen & Runway Roster • Pune',
                'page_title' => 'Actors and Models in Pune',
                'subtitle' => 'Discover trained Marathi, Hindi, and English screen actors, commercial talent, and editorial runway models based in Pune.',
                'section_1_title' => 'Curated Screen Actors & Editorial Models',
                'section_1_body' => "Pune is home to exceptional theatre talent, FTII-inspired storytellers, and fresh fashion faces. Our directory brings together male and female actors, commercial print models, and multi-lingual performers ready for feature films, web series, and music videos.\n\nFilter seamlessly by age slider, category, and city availability.",
                'section_2_title' => 'Join CASTLIX or Shortlist for Your Next Production',
                'section_2_body' => "Talent based in Pune can register to build a verified CASTLIX profile, while casting directors can shortlist multiple artists in one click and request consolidated auditions.",
                'extra_blocks' => [
                    'cta_route' => 'register',
                    'cta_label' => 'Register as Pune Talent',
                    'highlights' => [
                        'Fluent Marathi, Hindi & English screen performers',
                        'Verified heights, portfolios, skills & showreels',
                        'Instant Shortlist tool for casting directors & agencies',
                        'Regular open casting calls for Pune & nearby shoots',
                    ],
                ],
                'meta_title' => 'Actors and Models in Pune — CASTLIX Talent Directory',
                'meta_description' => 'Browse verified actors and models in Pune on CASTLIX. Filter by age, look, and language fluency for films, OTT series, and fashion campaigns.',
                'is_published' => true,
            ],
            [
                'slug' => 'privacy-policy',
                'eyebrow_text' => 'Legal & Compliance',
                'page_title' => 'Privacy Policy',
                'subtitle' => 'How CASTLIX collects, protects, and uses artist portfolios and casting client data.',
                'section_1_title' => '1. Information We Collect & How We Use It',
                'section_1_body' => "CASTLIX Digital Casting & Productions respects the privacy of every actor, model, parent/guardian of child artists, and casting director using our platform.\n\nWe collect account details (name, email, phone number, city), talent portfolio media (headshots, galleries, showreels, measurements), and project enquiry details submitted voluntarily.\n\nTalent profiles marked as published are showcased to verified casting directors and production houses for legitimate casting, commercial, and production opportunities. Contact details are never publicly exposed without consent.",
                'section_2_title' => '2. Child Artist Protection',
                'section_2_body' => 'Profiles for minors under 18 require parent or legal guardian consent and supervision for all auditions and shoots.',
                'meta_title' => 'Privacy Policy — CASTLIX',
                'meta_description' => 'Read the CASTLIX Digital Casting & Productions privacy policy.',
                'is_published' => true,
            ],
            [
                'slug' => 'terms-and-conditions',
                'eyebrow_text' => 'Legal & Compliance',
                'page_title' => 'Terms & Conditions',
                'subtitle' => 'Guidelines governing talent representation, audition submissions, and casting bookings on CASTLIX.',
                'section_1_title' => '1. Authenticity of Portfolios',
                'section_1_body' => "By accessing or registering on CASTLIX, you agree to abide by these Terms & Conditions governing talent representation, audition applications, and digital casting tools.\n\nAll talent registrants warrant that uploaded photographs, showreels, age, and vital statistics are accurate and free of third-party copyright infringement.",
                'section_2_title' => '2. Casting Bookings & Conduct',
                'section_2_body' => 'Casting directors and production clients agree to use shortlisted talent data solely for bona fide production evaluations and bookings coordinated via CASTLIX.',
                'meta_title' => 'Terms & Conditions — CASTLIX',
                'meta_description' => 'Terms and conditions for using the CASTLIX platform.',
                'is_published' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }

        // 3. Team Members
        $team = [
            [
                'name' => 'Aarav Mehra',
                'designation' => 'Founder & Chief Casting Director',
                'city' => 'Pune',
                'bio' => 'Leads feature film, OTT original, and flagship brand casting from our Pimple Saudagar, Pune studio with over 14 years of casting direction experience.',
                'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=700&q=80',
                'linkedin_url' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Nandini Kapoor',
                'designation' => 'Head of Fashion & Model Division',
                'city' => 'Pune / Mumbai',
                'bio' => 'Curates editorial, runway, and luxury couture campaigns for India’s foremost fashion houses and magazines.',
                'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=80',
                'linkedin_url' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Vikramaditya Rao',
                'designation' => 'Executive Producer — TVCs & OTT',
                'city' => 'Pune / Bangalore',
                'bio' => 'Oversees national commercial productions, regional talent scouting, and look-test operations.',
                'photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=700&q=80',
                'linkedin_url' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Simran Sethi',
                'designation' => 'Child Talent & Workshop Lead',
                'city' => 'Pune',
                'bio' => 'Directs on-camera confidence workshops and safe, parent-supervised auditions for child artists at our Pune studio.',
                'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=700&q=80',
                'linkedin_url' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($team as $member) {
            TeamMember::updateOrCreate(
                ['name' => $member['name']],
                $member
            );
        }

        // 4. FAQs
        $faqs = [
            ['category' => 'talent_models', 'question' => 'How do I get my CASTLIX profile published after registering?', 'answer' => 'Once you register as Talent, complete your portfolio stats, add clear natural-light headshots, and save your profile. Our casting team reviews new profiles within 48 hours before publishing them to the live directory.', 'sort_order' => 1],
            ['category' => 'talent_models', 'question' => 'Do I need a professional portfolio shoot before joining?', 'answer' => 'No. Clear, unedited natural-light portraits and a short smartphone intro video are enough to start. You can also book a studio portfolio shoot through CASTLIX.', 'sort_order' => 2],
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

        // 5. Client Testimonials
        $this->call(TestimonialSeeder::class);
    }
}
