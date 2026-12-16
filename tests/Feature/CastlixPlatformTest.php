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
}
