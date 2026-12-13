<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
        Notification::fake();
    }

    private function user(string $role = 'member', string $status = 'approved'): User
    {
        $user = User::create(['name' => 'Test Person', 'email' => uniqid().'@example.org', 'password' => 'a-long-password']);
        $user->forceFill(['role' => $role, 'status' => $status])->save();

        return $user;
    }

    public function test_every_public_page_loads(): void
    {
        $paths = ['/', '/about', '/about/our-story', '/about/vision-and-mission', '/about/values', '/about/who-we-work-with', '/about/team',
            '/faqs', '/our-work', '/our-work/peer-support', '/programmes', '/programmes/chiyanjano-on-campus', '/services',
            '/services/introductory-consultation', '/products', '/news', '/news/introducing-chiyanjano', '/get-involved', '/contact',
            '/urgent-help', '/privacy', '/terms', '/safeguarding', '/register', '/login', '/forgot-password', '/sitemap.xml'];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
        $this->get('/services/not-a-service')->assertNotFound();
    }

    public function test_every_admin_page_loads(): void
    {
        $this->actingAs($this->user('super_admin'));
        $paths = ['/admin', '/admin/signups', '/admin/users', '/admin/requests', '/admin/messages', '/admin/subscribers', '/admin/settings', '/admin/logs'];
        foreach (array_keys(config('admin.resources')) as $resource) {
            $paths[] = "/admin/content/{$resource}";
            if (config("admin.resources.{$resource}.can_create") !== false) {
                $paths[] = "/admin/content/{$resource}/create";
            }
        }
        $paths[] = '/admin/content/services/1/edit';

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
        foreach (['users', 'subscribers', 'requests', 'messages', 'logs'] as $type) {
            $this->get("/admin/export/{$type}")->assertOk()->assertDownload();
        }
    }

    public function test_sign_up_needs_email_confirmation_then_approval(): void
    {
        $this->post('/register', ['name' => 'New Person', 'email' => 'new@example.org', 'password' => 'a-long-password',
            'password_confirmation' => 'a-long-password', 'adult' => '1', 'consent' => '1'])->assertRedirect('/login');
        $user = User::where('email', 'new@example.org')->firstOrFail();
        $this->assertSame('pending_email', $user->status);

        $this->post('/login', ['email' => $user->email, 'password' => 'a-long-password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->get(URL::temporarySignedRoute('verification.confirm', now()->addHour(), ['user' => $user->id, 'hash' => sha1($user->email)]))->assertOk();
        $this->assertSame('pending_approval', $user->refresh()->status);

        $this->actingAs($this->user('admin'))->post("/admin/users/{$user->id}/approve")->assertRedirect();
        $this->assertSame('approved', $user->refresh()->status);
    }

    public function test_member_can_request_a_service_and_cannot_open_admin(): void
    {
        $member = $this->user();
        $this->actingAs($member)->get('/admin')->assertForbidden();
        $this->post('/account/requests', ['service_id' => 1, 'preferred_contact' => 'email', 'message' => 'Hello'])->assertSessionHasNoErrors();
        $this->get('/account')->assertOk();
        $this->assertDatabaseCount('service_requests', 1);
        $this->assertDatabaseMissing('service_requests', ['message' => 'Hello']); // encrypted at rest

        $this->actingAs($this->user('admin'))->get('/admin/requests/1')->assertOk()->assertSee('Hello');
        $this->put('/admin/requests/1', ['status' => 'scheduled'])->assertSessionHasNoErrors();
    }

    public function test_only_a_super_admin_reaches_system_pages_and_staff_accounts(): void
    {
        $super = $this->user('super_admin');
        $this->actingAs($this->user('admin'));
        $this->get('/admin/settings')->assertForbidden();
        $this->get('/admin/logs')->assertForbidden();
        $this->get("/admin/users/{$super->id}/edit")->assertForbidden();
    }

    public function test_contact_and_subscription_forms(): void
    {
        $this->post('/contact', ['name' => 'A', 'email' => 'a@example.org', 'subject' => 'Hi', 'message' => 'Hello'])->assertSessionHas('status');
        $this->postJson('/subscribe', ['email' => 'a@example.org'])->assertOk();
        $this->assertDatabaseCount('subscribers', 1);
        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_admin_can_create_content(): void
    {
        $this->actingAs($this->user('admin'))->post('/admin/content/products', ['title' => 'Wellness Guide', 'icon' => 'book-open', 'summary' => 'A guide.', 'is_published' => '1'])
            ->assertSessionHasNoErrors();
        $this->get('/products/wellness-guide')->assertOk();
    }

    public function test_admin_can_edit_a_main_page_header_and_text(): void
    {
        $page = \App\Models\Page::where('slug', 'contact')->where('kind', 'main')->firstOrFail();
        $this->actingAs($this->user('admin'))->put("/admin/content/main-pages/{$page->id}", [
            'title' => 'Reach Chiyanjano', 'intro' => 'We reply within two days.',
            'body' => "Hello there.\n\n![Our office](/uploads/content/office.jpg)",
        ])->assertSessionHasNoErrors();

        $this->get('/contact')->assertOk()->assertSee('Reach Chiyanjano')->assertSee('We reply within two days.')
            ->assertSee('Hello there.')->assertSee('/uploads/content/office.jpg', false);
        $this->assertSame('contact', $page->fresh()->slug);
    }

    public function test_main_pages_cannot_be_added_or_deleted_and_are_not_served_as_custom_pages(): void
    {
        $page = \App\Models\Page::where('slug', 'about')->where('kind', 'main')->firstOrFail();
        $this->actingAs($this->user('admin'));
        $this->delete("/admin/content/main-pages/{$page->id}")->assertNotFound();
        $this->get('/admin/content/main-pages/create')->assertNotFound();
        $this->get('/page/about')->assertNotFound();
        $this->get('/admin/content/pages/'.$page->id.'/edit')->assertNotFound();
    }

    public function test_branches_are_listed_by_country_on_the_contact_page(): void
    {
        $this->actingAs($this->user('admin'))->post('/admin/content/branches', [
            'name' => 'Lilongwe Office', 'country' => 'Malawi', 'city' => 'Lilongwe', 'phone' => '+265 999 000 111',
            'latitude' => '-13.9626', 'longitude' => '33.7741', 'sort' => '1', 'is_published' => '1',
        ])->assertSessionHasNoErrors();
        $this->post('/admin/content/branches', ['name' => 'Harare Hub', 'country' => 'Zimbabwe', 'sort' => '2', 'is_published' => '1'])->assertSessionHasNoErrors();
        $this->post('/admin/content/branches', ['name' => 'Hidden Desk', 'country' => 'Zambia', 'sort' => '3', 'is_published' => '0'])->assertSessionHasNoErrors();

        $this->get('/contact')->assertOk()->assertSee('Our branches')->assertSee('Malawi')->assertSee('Lilongwe Office')
            ->assertSee('Zimbabwe')->assertSee('Harare Hub')->assertSee('mlat=-13.9626', false)->assertDontSee('Hidden Desk');
    }

    public function test_staff_can_upload_an_image_for_page_text(): void
    {
        $file = \Illuminate\Http\UploadedFile::fake()->image('team photo.jpg', 600, 400);
        $response = $this->actingAs($this->user('admin'))->post('/admin/uploads', ['image' => $file], ['Accept' => 'application/json'])->assertOk();
        $url = $response->json('url');
        $this->assertStringStartsWith('/uploads/content/', $url);
        $this->assertFileExists(public_path(ltrim($url, '/')));
        @unlink(public_path(ltrim($url, '/')));

        $this->post('/admin/uploads', ['image' => \Illuminate\Http\UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')], ['Accept' => 'application/json'])->assertStatus(422);
        auth()->logout();
        $this->actingAs($this->user('member'))->post('/admin/uploads', ['image' => $file])->assertForbidden();
    }
}
