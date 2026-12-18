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
            ['group' => 'hero', 'key' => 'hero_image', 'label' => 'Hero Portrait Image', 'type' => 'image', 'value' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=1000&q=85'],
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
            ['group' => 'services', 'key' => 'services_studio_image', 'label' => 'Studio Director Chair Image', 'type' => 'image', 'value' => 'https://images.unsplash.com/photo-1598899134739-24c46f58b8c0?auto=format&fit=crop&w=1000&q=80'],
            ['group' => 'services', 'key' => 'our_work_heading', 'label' => 'Our Work Heading', 'type' => 'text', 'value' => 'Our Work'],
            ['group' => 'services', 'key' => 'our_work_subtitle', 'label' => 'Our Work Subtitle', 'type' => 'textarea', 'value' => 'Campaigns, films and featured talent projects we’re proud of across India.'],
            ['group' => 'services', 'key' => 'join_cta_eyebrow', 'label' => 'Join CTA Eyebrow', 'type' => 'text', 'value' => 'Talent Onboarding'],
            ['group' => 'services', 'key' => 'join_cta_title', 'label' => 'Join CTA Title', 'type' => 'text', 'value' => 'Join CASTLIX'],
            ['group' => 'services', 'key' => 'join_cta_subtitle', 'label' => 'Join CTA Subtitle', 'type' => 'textarea', 'value' => 'For Models, Actors, Child Artists & Fresh Faces ready for the spotlight.'],
            ['group' => 'services', 'key' => 'join_cta_btn_text', 'label' => 'Join CTA Button Text', 'type' => 'text', 'value' => 'Register Now'],

            // Branding & Contact & Social
            ['group' => 'branding', 'key' => 'site_logo', 'label' => 'Site Logo', 'type' => 'image', 'value' => 'images/castlix-logo.png'],
            ['group' => 'branding', 'key' => 'footer_tagline', 'label' => 'Footer Tagline', 'type' => 'text', 'value' => 'Talent. Vision. Production.'],
            ['group' => 'contact', 'key' => 'whatsapp_number', 'label' => 'Primary WhatsApp Number (digits with country code)', 'type' => 'text', 'value' => '919820012345'],
            ['group' => 'contact', 'key' => 'whatsapp_message', 'label' => 'Pre-filled WhatsApp Message', 'type' => 'textarea', 'value' => 'Hello CASTLIX, I would like to enquire about casting and talent.'],
            ['group' => 'contact', 'key' => 'contact_email', 'label' => 'Contact Email', 'type' => 'text', 'value' => 'casting@castlix.com'],
            ['group' => 'contact', 'key' => 'contact_phone', 'label' => 'Phone Number', 'type' => 'text', 'value' => '+91 98200 12345'],
            ['group' => 'contact', 'key' => 'address', 'label' => 'Studio Address', 'type' => 'textarea', 'value' => 'Andheri West, Off Link Road, Mumbai 400053, India'],
            ['group' => 'contact', 'key' => 'operating_hours', 'label' => 'Operating Hours', 'type' => 'text', 'value' => 'Mon – Sat, 10:00 AM – 7:30 PM IST'],
            ['group' => 'social', 'key' => 'social_instagram', 'label' => 'Instagram URL', 'type' => 'url', 'value' => 'https://instagram.com'],
            ['group' => 'social', 'key' => 'social_youtube', 'label' => 'YouTube URL', 'type' => 'url', 'value' => 'https://youtube.com'],
            ['group' => 'social', 'key' => 'social_facebook', 'label' => 'Facebook URL', 'type' => 'url', 'value' => 'https://facebook.com'],
            ['group' => 'social', 'key' => 'social_linkedin', 'label' => 'LinkedIn URL', 'type' => 'url', 'value' => 'https://linkedin.com'],

            // SEO & Analytics
            ['group' => 'seo', 'key' => 'seo_meta_title', 'label' => 'Global Meta Title', 'type' => 'text', 'value' => 'CASTLIX — Digital Casting & Productions'],
            ['group' => 'seo', 'key' => 'seo_meta_description', 'label' => 'Global Meta Description', 'type' => 'textarea', 'value' => 'CASTLIX is India’s luxury digital casting agency and production platform. Your talent. Our spotlight.'],
            ['group' => 'seo', 'key' => 'google_analytics_id', 'label' => 'Google Analytics (GA4) Measurement ID', 'type' => 'text', 'value' => ''],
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
                'eyebrow_text' => 'Our Story & Vision',
                'page_title' => 'Where Extraordinary Faces Meet Iconic Productions',
                'subtitle' => 'Headquartered in Mumbai with talent hubs across 8 major Indian cities, CASTLIX bridges emerging performers and seasoned screen artists with leading filmmakers, OTT platforms, and luxury fashion houses.',
                'section_1_title' => 'Digital Precision. Boutique Representation.',
                'section_1_body' => 'Traditional casting slows down creative teams. CASTLIX combines curated artist scouting, verified high-resolution portfolios, and real-time digital shortlisting so casting directors can discover the exact face, age profile, language fluency, and city availability in seconds.',
                'section_1_image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1000&q=85',
                'section_2_title' => 'Pan-India Scouting Network',
                'section_2_body' => 'From Mumbai and Delhi to Bangalore, Chennai, Hyderabad, Pune, Ahmedabad, and Kolkata, our regional casting directors discover, mentor, and represent diverse talent for cinema and brands.',
                'extra_blocks' => [
                    'stat_1_value' => '500+', 'stat_1_label' => 'Curated Profiles',
                    'stat_2_value' => '8', 'stat_2_label' => 'Metro Talent Hubs',
                    'stat_3_value' => '120+', 'stat_3_label' => 'Campaigns Cast',
                ],
                'meta_title' => 'About Us — CASTLIX',
                'meta_description' => 'Discover how CASTLIX connects extraordinary talent with India’s top productions and luxury brands.',
                'is_published' => true,
            ],
            [
                'slug' => 'casting-directors',
                'eyebrow_text' => 'Built for Filmmakers & Brand Producers',
                'page_title' => 'Cast Faster with Curated Precision',
                'subtitle' => 'Browse verified actors, models, and child artists across India. Filter by age group, city, and category — shortlist your favourites and book auditions in one click.',
                'section_1_title' => 'Precision Search & Instant Shortlists',
                'section_1_body' => "01 / Smart Filtering: Narrow down candidates instantly using our dual-range age slider, curated age brackets, multi-city popup selector, and category views.\n\n02 / Live Shortlisting: Heart profiles as you browse — even before signing in — and submit one consolidated booking or audition brief to our coordinators.",
                'section_2_title' => 'Self-Tapes, Look Tests & Production Coordination',
                'section_2_body' => 'Need custom self-tapes, look tests, or studio space? Our Mumbai and regional casting teams manage scheduling, contracts, and shoot logistics end to end.',
                'meta_title' => 'For Casting Directors — CASTLIX',
                'meta_description' => 'Tools and curated artist decks designed for casting directors, ad agencies, and production houses.',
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
                'city' => 'Mumbai',
                'bio' => 'Leads feature film, OTT original, and flagship brand casting across India with over 14 years of casting direction experience.',
                'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=700&q=80',
                'linkedin_url' => 'https://linkedin.com',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Nandini Kapoor',
                'designation' => 'Head of Fashion & Model Division',
                'city' => 'Mumbai / Delhi',
                'bio' => 'Curates editorial, runway, and luxury couture campaigns for India’s foremost fashion houses and magazines.',
                'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=80',
                'linkedin_url' => 'https://linkedin.com',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Vikramaditya Rao',
                'designation' => 'Executive Producer — TVCs & OTT',
                'city' => 'Bangalore',
                'bio' => 'Oversees national commercial productions, South-to-Pan-India talent scouting, and look-test operations.',
                'photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=700&q=80',
                'linkedin_url' => 'https://linkedin.com',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Simran Sethi',
                'designation' => 'Child Talent & Workshop Lead',
                'city' => 'Mumbai',
                'bio' => 'Directs on-camera confidence workshops and safe, parent-supervised auditions for child artists.',
                'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=700&q=80',
                'linkedin_url' => 'https://linkedin.com',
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
        $testimonials = [
            [
                'client_name' => 'Rhea Deshmukh',
                'role_company' => 'Leading Advertising Agency',
                'quote' => 'CASTLIX made our casting process seamless and professional.',
                'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'client_name' => 'Vikram Malhotra',
                'role_company' => 'Executive Producer, CineWave Studios',
                'quote' => 'From curated digital shortlists to final look tests, the precision and speed of the CASTLIX team elevated our entire OTT series production.',
                'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=500&q=80',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'client_name' => 'Anjali Singhania',
                'role_company' => 'Creative Director, Aurelia Couture',
                'quote' => 'Every model we booked through CASTLIX brought editorial poise and camera readiness to our luxury festive campaign.',
                'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=500&q=80',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['client_name' => $testimonial['client_name'], 'role_company' => $testimonial['role_company']],
                $testimonial
            );
        }
    }
}
