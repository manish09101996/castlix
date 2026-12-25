<?php

namespace Tests\Feature;

use App\Mail\AuditionApplicationReceivedMail;
use App\Mail\EnquiryReceivedMail;
use App\Models\CastingCall;
use App\Models\City;
use App\Models\Enquiry;
use App\Models\Shortlist;
use App\Models\TalentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CastlixPlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_public_frontend_pages_render_successfully(): void
    {
        $talent = TalentProfile::published()->firstOrFail();
        $castingCall = CastingCall::open()->firstOrFail();

        $routes = [
            '/',
            '/about',
            '/casting-directors',
            '/our-team',
            '/success-stories',
            '/faqs',
            '/contact',
            '/privacy-policy',
            '/terms-and-conditions',
            '/talent',
            '/talent/male-actors',
            '/talent/female-actors',
            '/talent/models',
            '/talent/male-models',
            '/talent/female-models',
            '/talent/child-artists',
            '/talent/profile/' . $talent->slug,
            '/my-shortlist',
            '/casting-calls',
            '/casting-calls/' . $castingCall->slug,
            '/login',
            '/register',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }
    }

    public function test_talent_directory_filters_by_search_age_group_and_cities(): void
    {
        $mumbai = City::where('name', 'Mumbai')->firstOrFail();

        $response = $this->get('/talent?search=Ananya&age_group=24-26&cities[]=' . $mumbai->id);
        $response->assertStatus(200);
        $response->assertSee('Ananya Sharma');
        $response->assertDontSee('Kabir Malhotra');
    }

    public function test_shortlist_toggle_works_for_guest_migrates_on_login_and_books_enquiry(): void
    {
        Mail::fake();
        $talent = TalentProfile::published()->firstOrFail();

        // Guest toggle
        $toggleResponse = $this->postJson(route('shortlist.toggle', $talent));
        $toggleResponse->assertStatus(200)->assertJson([
            'shortlisted' => true,
            'count' => 1,
        ]);

        $sessionCookieName = config('session.cookie');
        $rawCookie = $toggleResponse->getCookie($sessionCookieName, false);
        $this->assertNotNull($rawCookie);
        $decrypted = \Illuminate\Support\Facades\Crypt::decrypt($rawCookie->getValue(), false);
        $sessionId = \Illuminate\Cookie\CookieValuePrefix::remove($decrypted, \Illuminate\Support\Facades\Crypt::getKey());

        // Login as Casting Director with the same browser session cookie migrates guest shortlist
        $director = User::where('email', 'director@castlix.com')->firstOrFail();
        $this->withCookie($sessionCookieName, $sessionId)
            ->post(route('login.store'), [
                'email' => $director->email,
                'password' => 'password',
            ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('shortlists', [
            'user_id' => $director->id,
            'talent_profile_id' => $talent->id,
        ]);

        // Submit consolidated shortlist booking
        $bookResponse = $this->post(route('shortlist.book'), [
            'name' => 'Rohan Deshmukh',
            'email' => 'director@castlix.com',
            'phone' => '+91 98200 22222',
            'message' => 'Requesting self-tapes for upcoming OTT series.',
        ]);

        $bookResponse->assertRedirect(route('shortlist.index'));
        $this->assertDatabaseHas('enquiries', [
            'enquiry_type' => 'shortlist_booking',
            'email' => 'director@castlix.com',
        ]);
        $this->assertSame(0, Shortlist::where('user_id', $director->id)->count());
        Mail::assertSent(EnquiryReceivedMail::class);
    }

    public function test_contact_form_and_audition_application_send_emails(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Priya Menon',
            'email' => 'priya@example.com',
            'phone' => '+91 98111 44444',
            'enquiry_type' => 'general',
            'message' => 'Looking for 5 commercial models in Mumbai.',
        ])->assertRedirect();

        $this->assertDatabaseHas('enquiries', [
            'email' => 'priya@example.com',
            'enquiry_type' => 'general',
        ]);
        Mail::assertSent(EnquiryReceivedMail::class);

        $call = CastingCall::open()->firstOrFail();
        $this->post(route('casting-calls.apply', $call->slug), [
            'applicant_name' => 'Karan Verma',
            'age' => 25,
            'city' => 'Mumbai',
            'phone' => '+91 98999 55555',
            'email' => 'karan@example.com',
            'portfolio_link' => 'https://example.com/portfolio',
            'audition_video_url' => 'https://youtube.com/watch?v=dQw4w9WgXcQ',
            'notes' => 'Available immediately.',
        ])->assertRedirect();

        $this->assertDatabaseHas('audition_applications', [
            'casting_call_id' => $call->id,
            'email' => 'karan@example.com',
        ]);
        Mail::assertSent(AuditionApplicationReceivedMail::class);
    }

    public function test_talent_registration_auto_creates_draft_profile_and_admin_middleware_enforces_roles(): void
    {
        $mumbai = City::where('name', 'Mumbai')->firstOrFail();

        $this->post(route('register.store'), [
            'name' => 'Ishaan Kapoor',
            'email' => 'ishaan@example.com',
            'phone' => '+91 98765 43210',
            'role' => 'talent',
            'category' => 'male_actor',
            'gender' => 'male',
            'age' => 24,
            'city_id' => $mumbai->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'ishaan@example.com')->firstOrFail();
        $this->assertDatabaseHas('talent_profiles', [
            'user_id' => $user->id,
            'full_name' => 'Ishaan Kapoor',
            'is_published' => 0,
        ]);

        // Non-admin blocked from /admin
        $this->actingAs($user)->get(route('admin.dashboard'))->assertStatus(403);

        // Admin allowed
        $admin = User::where('email', 'admin@castlix.com')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.talent.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.casting-calls.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.enquiries.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.cities.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.age-groups.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.success-stories.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.users.index'))->assertStatus(200);
    }

    public function test_talent_and_director_dashboards_and_admin_crud_work(): void
    {
        $talentUser = User::where('email', 'talent@castlix.com')->firstOrFail();
        $directorUser = User::where('email', 'director@castlix.com')->firstOrFail();
        $adminUser = User::where('email', 'admin@castlix.com')->firstOrFail();
        $mumbai = City::where('name', 'Mumbai')->firstOrFail();

        $this->actingAs($talentUser)->get(route('dashboard'))->assertStatus(200);
        $this->actingAs($talentUser)->put(route('dashboard.talent-profile.update'), [
            'full_name' => 'Ananya Sharma Updated',
            'gender' => 'female',
            'category' => 'female_actor',
            'age' => 25,
            'city_id' => $mumbai->id,
            'height' => "5'7\"",
            'languages' => 'Hindi, English',
            'skills' => 'Acting, Kathak',
            'bio' => 'Updated portfolio bio.',
        ])->assertRedirect();

        $this->assertDatabaseHas('talent_profiles', [
            'user_id' => $talentUser->id,
            'full_name' => 'Ananya Sharma Updated',
            'age' => 25,
        ]);

        $this->actingAs($directorUser)->get(route('dashboard'))->assertStatus(200);

        $this->actingAs($adminUser)->post(route('admin.talent.store'), [
            'full_name' => 'Karanvir Gill',
            'gender' => 'male',
            'category' => 'male_model',
            'age' => 27,
            'city_id' => $mumbai->id,
            'is_published' => 1,
        ])->assertRedirect(route('admin.talent.index'));

        $this->assertDatabaseHas('talent_profiles', [
            'full_name' => 'Karanvir Gill',
            'category' => 'male_model',
        ]);
    }

    public function test_full_cms_admin_panel_updates_frontend_pages_settings_team_and_faqs(): void
    {
        $admin = User::where('email', 'admin@castlix.com')->firstOrFail();

        // 1. Settings CMS updates homepage & footer dynamically
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'tab' => 'homepage',
            'settings' => [
                'hero_title' => 'Dynamic Spotlight Headline.',
                'footer_tagline' => 'Lights. Camera. Castlix.',
            ],
        ])->assertRedirect();

        $this->get('/')->assertStatus(200)
            ->assertSee('Dynamic Spotlight Headline.')
            ->assertSee('Lights. Camera. Castlix.');

        // 2. Pages CMS updates /about dynamically
        $aboutPage = \App\Models\Page::findBySlug('about');
        $this->assertNotNull($aboutPage);

        $this->actingAs($admin)->put(route('admin.pages.update', $aboutPage), [
            'eyebrow_text' => 'CMS Eyebrow',
            'page_title' => 'Dynamic About Title',
            'subtitle' => 'Updated about subtitle.',
            'section_1_title' => 'Section One Dynamic',
            'section_1_body' => 'Dynamic body content from admin.',
            'is_published' => 1,
        ])->assertRedirect(route('admin.pages.index'));

        $this->get('/about')->assertStatus(200)
            ->assertSee('Dynamic About Title')
            ->assertSee('Dynamic body content from admin.');

        // 3. Team CRUD updates /our-team dynamically
        $this->actingAs($admin)->post(route('admin.team.store'), [
            'name' => 'Meenakshi Verma',
            'designation' => 'Senior Casting Associate',
            'city' => 'Delhi',
            'sort_order' => 5,
            'is_active' => 1,
        ])->assertRedirect(route('admin.team.index'));

        $this->get('/our-team')->assertStatus(200)->assertSee('Meenakshi Verma');

        // 4. FAQ CRUD updates /faqs dynamically
        $this->actingAs($admin)->post(route('admin.faqs.store'), [
            'category' => 'talent_models',
            'question' => 'Is there a registration fee?',
            'answer' => 'No registration fee is charged to create a profile.',
            'sort_order' => 10,
            'is_active' => 1,
        ])->assertRedirect();

        $this->get('/faqs')->assertStatus(200)->assertSee('Is there a registration fee?');

        // 5. Admin Users & Enquiries full management
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Test Producer',
            'email' => 'producer@castlix.com',
            'phone' => '+91 98000 00000',
            'role' => 'casting_director',
            'company_name' => 'Studio X',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_active' => 1,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'producer@castlix.com', 'role' => 'casting_director']);

        $enquiry = Enquiry::create([
            'name' => 'Lead Inquiry',
            'email' => 'lead@example.com',
            'phone' => '+91 98111 22222',
            'enquiry_type' => 'general',
            'message' => 'Need 3 actors.',
            'status' => 'new',
        ]);

        $this->actingAs($admin)->patch(route('admin.enquiries.status', $enquiry), [
            'status' => 'contacted',
            'admin_notes' => 'Called and shared deck.',
        ])->assertRedirect();

        $this->assertDatabaseHas('enquiries', [
            'id' => $enquiry->id,
            'status' => 'contacted',
            'admin_notes' => 'Called and shared deck.',
        ]);
    }

    public function test_homepage_sections_and_featured_talent_band_render_correctly(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Has a Story.')
            ->assertSee('Every Talent Has a')
            ->assertSee('Where Talent Meets Opportunity.')
            ->assertSee('For Talent')
            ->assertSee('Join CASTLIX')
            ->assertSee('For Brands &amp; Casting', false)
            ->assertSee('Work With Us')
            ->assertSee('Comprehensive solutions for talent and brands')
            ->assertSee('Portfolio Packages')
            ->assertSee('Digital Casting')
            ->assertSee('Talent Discovery')
            ->assertSee('Production Services')
            ->assertSee('Casting Calls')
            ->assertSee('Brand Partnerships')
            // Section 1: Featured Talent & Casting Calls Band
            ->assertSee('Featured Talent')
            ->assertSee('Discover exceptional talent from our growing community.')
            ->assertSee('Explore Talent')
            ->assertSee('Exciting opportunities for fresh talent.')
            ->assertSee('View Casting Calls')
            // Section 2: Studio & Why Choose Us
            ->assertSee('Our Studio')
            ->assertSee('State-of-the-art studio for portfolios, auditions and productions.')
            ->assertSee('Know More')
            ->assertSee('Why Choose CASTLIX?')
            ->assertSee('Professional &amp; Trusted Platform', false)
            ->assertSee('Equal Focus on Talent &amp; Brands', false)
            ->assertSee('Secure &amp; Transparent Process', false)
            ->assertSee('Premium Production Support', false)
            // Section 6: What Our Clients Say
            ->assertSee('What Our Clients Say')
            ->assertSee('CASTLIX made our casting process seamless and professional.')
            // Must NOT include old Our Work split section CTA
            ->assertDontSee('View Portfolio')
            ->assertDontSee('Talent Onboarding');

        // Verify 5 featured talent cards are passed to the homepage
        $featuredTalents = $response->viewData('featuredTalents');
        $this->assertCount(5, $featuredTalents);

        // Verify mobile navigation drawer matches desktop structure with closed accordions
        $response->assertDontSee('Our Work &amp; Success Stories', false);
        $this->assertStringContainsString('<!-- Explore Talent Accordion (Closed by default) -->', $response->getContent());
        $this->assertStringContainsString('<!-- Our Services Accordion (Closed by default) -->', $response->getContent());
    }

    public function test_testimonials_admin_crud_works(): void
    {
        $admin = User::where('email', 'admin@castlix.com')->firstOrFail();
        $talentUser = User::where('email', 'talent@castlix.com')->firstOrFail();

        $this->actingAs($talentUser)->get(route('admin.testimonials.index'))->assertStatus(403);

        $this->actingAs($admin)->get(route('admin.testimonials.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.testimonials.create'))->assertStatus(200);

        $this->actingAs($admin)->post(route('admin.testimonials.store'), [
            'client_name' => 'Karan Kapoor',
            'role_company' => 'Spotlight Productions',
            'quote' => 'Outstanding talent roster and rapid turnaround.',
            'sort_order' => 4,
            'is_active' => 1,
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial = \App\Models\Testimonial::where('client_name', 'Karan Kapoor')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.testimonials.edit', $testimonial))->assertStatus(200);

        $this->actingAs($admin)->put(route('admin.testimonials.update', $testimonial), [
            'client_name' => 'Karan Kapoor Updated',
            'role_company' => 'Spotlight Films',
            'quote' => 'Updated client testimonial quote.',
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.testimonials.index'));

        $this->actingAs($admin)->patch(route('admin.testimonials.toggle-active', $testimonial))->assertRedirect();
        $this->assertFalse($testimonial->fresh()->is_active);

        $this->actingAs($admin)->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));
        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
    }

    public function test_our_clients_carousel_and_admin_crud_works(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = User::where('email', 'admin@castlix.com')->firstOrFail();
        $talentUser = User::where('email', 'talent@castlix.com')->firstOrFail();

        // Non-admin blocked
        $this->actingAs($talentUser)->get(route('admin.clients.index'))->assertStatus(403);

        // Homepage shows seeded clients (Reebok, adidas, SONY, VIDEOCON)
        $this->get('/')->assertStatus(200)
            ->assertSee('Our Clients')
            ->assertSee('Reebok')
            ->assertSee('adidas')
            ->assertSee('SONY')
            ->assertSee('VIDEOCON');

        // Admin views
        $this->actingAs($admin)->get(route('admin.clients.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.clients.create'))->assertStatus(200);

        // Create new client with uploaded logo
        $logoFile = \Illuminate\Http\UploadedFile::fake()->image('puma.png', 300, 120);
        $this->actingAs($admin)->post(route('admin.clients.store'), [
            'name' => 'Puma India',
            'logo' => $logoFile,
            'website_url' => 'https://in.puma.com',
            'sort_order' => 10,
            'is_active' => 1,
        ])->assertRedirect(route('admin.clients.index'));

        $client = \App\Models\Client::where('name', 'Puma India')->firstOrFail();
        $this->assertTrue($client->is_active);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($client->logo);

        // Edit & Update client
        $this->actingAs($admin)->get(route('admin.clients.edit', $client))->assertStatus(200);
        $this->actingAs($admin)->put(route('admin.clients.update', $client), [
            'name' => 'Puma Global',
            'website_url' => 'https://puma.com',
            'sort_order' => 2,
            'is_active' => 1,
        ])->assertRedirect(route('admin.clients.index'));
        $this->assertSame('Puma Global', $client->fresh()->name);

        // Toggle active -> Inactive should hide from homepage
        $this->actingAs($admin)->patch(route('admin.clients.toggle-active', $client))->assertRedirect();
        $this->assertFalse($client->fresh()->is_active);
        $this->get('/')->assertStatus(200)->assertDontSee('Puma Global');

        // Update carousel settings
        $this->actingAs($admin)->put(route('admin.clients.settings'), [
            'clients_heading' => 'Trusted Brand Partners',
            'clients_interval' => 4500,
            'clients_per_view' => 3,
            'clients_autoplay' => 1,
        ])->assertRedirect(route('admin.clients.index'));

        $this->get('/')->assertStatus(200)->assertSee('Trusted Brand Partners');

        // Delete client cleans up file & record
        $storedPath = $client->logo;
        $this->actingAs($admin)->delete(route('admin.clients.destroy', $client))
            ->assertRedirect(route('admin.clients.index'));
        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_blogs_homepage_section_listing_detail_and_admin_crud_work(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = User::where('email', 'admin@castlix.com')->firstOrFail();
        $talentUser = User::where('email', 'talent@castlix.com')->firstOrFail();

        // Homepage renders "Latest from Our Blog" & "View All Articles"
        $this->get('/')->assertStatus(200)
            ->assertSee('Latest from Our Blog')
            ->assertSee('View All Articles')
            ->assertSee('How to Record a Standout Self-Tape Audition at Home');

        // Blog listing & category filter & search
        $this->get('/blog')->assertStatus(200)
            ->assertSee('Latest Blogs &amp; Insights', false);
        $this->get('/blog?category=Audition+Guide')->assertStatus(200)
            ->assertSee('How to Record a Standout Self-Tape Audition at Home')
            ->assertDontSee('5 Essential Looks Every Model Portfolio Needs in 2026');
        $this->get('/blog?search=Self-Tape')->assertStatus(200)
            ->assertSee('How to Record a Standout Self-Tape Audition at Home');

        // Single blog post + related articles
        $this->get('/blog/how-to-record-standout-self-tape-audition')->assertStatus(200)
            ->assertSee('Related Articles')
            ->assertSee('Share Article');

        // Non-admin blocked from /admin/blogs
        $this->actingAs($talentUser)->get(route('admin.blogs.index'))->assertStatus(403);

        // Admin CRUD
        $this->actingAs($admin)->get(route('admin.blogs.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.blogs.create'))->assertStatus(200);

        $cover = \Illuminate\Http\UploadedFile::fake()->image('blog-cover.jpg', 1200, 675);
        $this->actingAs($admin)->post(route('admin.blogs.store'), [
            'title' => 'Mumbai Audition Etiquette 2026',
            'slug' => 'mumbai-audition-etiquette-2026',
            'category' => 'Casting Tips',
            'featured_image' => $cover,
            'excerpt' => 'Essential etiquette for in-person casting calls.',
            'content' => '<p>Always arrive 15 minutes early and carry clean digitals.</p>',
            'author_name' => 'Aarav Mehra',
            'published_at' => now()->toDateString(),
            'meta_title' => 'Mumbai Audition Etiquette',
            'meta_description' => 'Etiquette tips for actors.',
            'status' => 'published',
        ])->assertRedirect(route('admin.blogs.index'));

        $blog = \App\Models\Blog::where('slug', 'mumbai-audition-etiquette-2026')->firstOrFail();
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($blog->featured_image);
        $this->get('/blog/mumbai-audition-etiquette-2026')->assertStatus(200)->assertSee('Mumbai Audition Etiquette 2026');

        // Toggle status -> draft hides from frontend
        $this->actingAs($admin)->patch(route('admin.blogs.toggle-status', $blog))->assertRedirect();
        $this->assertSame('draft', $blog->fresh()->status);
        $this->get('/blog/mumbai-audition-etiquette-2026')->assertStatus(404);

        // Edit & republish
        $this->actingAs($admin)->get(route('admin.blogs.edit', $blog))->assertStatus(200);
        $this->actingAs($admin)->put(route('admin.blogs.update', $blog), [
            'title' => 'Mumbai & Pune Audition Etiquette',
            'slug' => 'mumbai-pune-audition-etiquette',
            'category' => 'Audition Guide',
            'excerpt' => 'Updated etiquette guide.',
            'content' => '<p>Updated article body.</p>',
            'author_name' => 'Aarav Mehra',
            'published_at' => now()->toDateString(),
            'status' => 'published',
        ])->assertRedirect(route('admin.blogs.index'));
        $this->get('/blog/mumbai-pune-audition-etiquette')->assertStatus(200)->assertSee('Mumbai &amp; Pune Audition Etiquette', false);

        // Delete cleans up file & record
        $imagePath = $blog->fresh()->featured_image;
        $this->actingAs($admin)->delete(route('admin.blogs.destroy', $blog))
            ->assertRedirect(route('admin.blogs.index'));
        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_default_city_selection_is_pune_across_forms(): void
    {
        $pune = City::where('slug', 'pune')->firstOrFail();
        $admin = User::where('email', 'admin@castlix.com')->firstOrFail();

        $registerHtml = $this->get(route('register'))->assertStatus(200)->getContent();
        $this->assertMatchesRegularExpression('/<option[^>]*value="' . $pune->id . '"[^>]*selected/i', $registerHtml);

        $adminTalentHtml = $this->actingAs($admin)->get(route('admin.talent.create'))->assertStatus(200)->getContent();
        $this->assertMatchesRegularExpression('/<option[^>]*value="' . $pune->id . '"[^>]*selected/i', $adminTalentHtml);

        $adminCallHtml = $this->actingAs($admin)->get(route('admin.casting-calls.create'))->assertStatus(200)->getContent();
        $this->assertMatchesRegularExpression('/<option[^>]*value="' . $pune->id . '"[^>]*selected/i', $adminCallHtml);
    }

    public function test_pune_service_pages_sitemap_seo_schema_and_distinct_photos(): void
    {
        $serviceUrls = [
            '/services/modelling-portfolio-shoots-pune' => 'Modelling Portfolio Shoots in Pune',
            '/services/casting-for-brands-pune' => 'Casting for Brands in Pune',
            '/services/child-artists-pune' => 'Child Artists Casting in Pune',
            '/services/actors-and-models-pune' => 'Actors and Models in Pune',
        ];

        $metaDescriptions = [];
        foreach ($serviceUrls as $url => $heading) {
            $html = $this->get($url)
                ->assertStatus(200)
                ->assertSee($heading)
                ->assertSee('<link rel="canonical"', false)
                ->getContent();

            preg_match('/<meta name="description" content="([^"]*)"/i', $html, $match);
            $this->assertNotEmpty($match[1] ?? '', "Missing meta description on {$url}");
            $metaDescriptions[] = $match[1];
        }
        $this->assertCount(4, array_unique($metaDescriptions));

        $this->get('/services/portfolio-packages')->assertStatus(301);
        $this->get('/services/brand-partnerships')->assertStatus(301);

        // Sitemap XML includes services, blogs, and talent
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('/services/modelling-portfolio-shoots-pune', false)
            ->assertSee('/services/actors-and-models-pune', false)
            ->assertSee('/blog', false);

        // Schema.org LocalBusiness JSON-LD with Pune address & hidden placeholder social homepages
        $homeResponse = $this->get('/')->assertStatus(200);
        $homeResponse->assertSee('LocalBusiness', false)
            ->assertSee('Pimple Saudagar', false)
            ->assertSee('+91 9005004840', false)
            ->assertDontSee('href="https://instagram.com"', false)
            ->assertDontSee('href="https://youtube.com"', false)
            ->assertDontSee('href="https://linkedin.com"', false);

        // Custom dark & gold 404 page
        $this->get('/non-existent-pune-route-404')
            ->assertStatus(404)
            ->assertSee('Error 404')
            ->assertSee('Page Not Found');

        // Testimonials & Team Members & Talent Profiles have no shared stock portraits
        $teamPhotos = \App\Models\TeamMember::pluck('photo')->filter()->all();
        $testimonialPhotos = \App\Models\Testimonial::pluck('photo')->filter()->all();
        $talentPhotos = TalentProfile::pluck('cover_photo')->filter()->all();
        $this->assertEmpty(array_intersect($teamPhotos, $testimonialPhotos));
        $this->assertEmpty(array_intersect($teamPhotos, $talentPhotos));
        $this->assertEmpty(array_intersect($testimonialPhotos, $talentPhotos));
    }
}
