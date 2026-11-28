<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LoginTest extends TestCase
{
    // Setiap test autentikasi menggunakan database uji yang dibersihkan.
    use RefreshDatabase;

    public function test_the_login_url_displays_the_breeze_login_form(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Auth/Login')
                ->where('canResetPassword', true)
                ->where('canRegister', true)
                ->where('demoCredentials', null));
    }

    public function test_the_local_login_form_prefills_demo_credentials(): void
    {
        $this->app['env'] = 'local';

        $this->get('/login')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Auth/Login')
                ->where('demoCredentials.email', config('auth.demo.email'))
                ->where('demoCredentials.password', config('auth.demo.password')));
    }

    public function test_the_local_demo_user_can_sign_in(): void
    {
        $this->app['env'] = 'local';
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        $this->get('/login')->assertOk();

        $this->post('/login', config('auth.demo'))
            ->assertRedirect('/dashboard')
            ->assertSessionHasNoErrors();

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => config('auth.demo.email'),
            'name' => 'RuangKata Demo',
        ]);
    }

    public function test_the_dashboard_displays_the_login_form_to_guests(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Landing/Index')
                ->where('auth.user', null));
    }

    public function test_the_dashboard_shows_the_signed_in_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Landing/Index')
                ->where('auth.user.id', $user->id)
                ->where('auth.user.email', $user->email));
    }

    public function test_authenticated_dashboard_displays_the_full_posts_list(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        foreach (range(1, 7) as $number) {
            \App\Models\Post::create([
                'title' => "Post {$number}",
                'content' => "Konten post {$number}.",
            ]);
        }

        $this->get('/dashboard')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard/Index')
                ->where('postCount', 7)
                ->has('posts', 7)
                ->where('posts.0.title', 'Post 7')
                ->where('posts.6.title', 'Post 1'));
    }

    public function test_a_guest_is_redirected_to_login_before_viewing_posts(): void
    {
        $this->get('/posts')
            ->assertRedirect('/login')
            ->assertSessionHas('url.intended', url('/posts'));
    }

    public function test_a_guest_must_sign_in_before_creating_posts(): void
    {
        $this->get('/posts/create')
            ->assertRedirect('/login')
            ->assertSessionHas('url.intended', url('/posts/create'));
    }

    public function test_a_user_is_redirected_to_the_dashboard_after_login(): void
    {
        $user = User::factory()->create([
            'email' => 'reader@example.com',
            'password' => bcrypt('correct-horse-battery'),
        ]);

        $this->post('/login', [
            'email' => 'reader@example.com',
            'password' => 'correct-horse-battery',
        ])
            ->assertRedirect('/dashboard')
            ->assertSessionHasNoErrors();

        $this->assertAuthenticatedAs($user);
    }

    public function test_a_guest_can_register_and_is_signed_in(): void
    {
        $this->post('/register', [
            'name' => 'New Writer',
            'email' => 'new-writer@example.com',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ])
            ->assertRedirect('/dashboard')
            ->assertSessionHasNoErrors();

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'New Writer',
            'email' => 'new-writer@example.com',
        ]);
    }

    public function test_an_authenticated_user_can_update_profile_details(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => 'Updated Writer',
                'email' => 'updated-writer@example.com',
            ])
            ->assertRedirect('/profile');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Writer',
            'email' => 'updated-writer@example.com',
        ]);
    }

    public function test_an_authenticated_user_can_change_password(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('old-password'),
        ]);

        $this->actingAs($user)
            ->put('/password', [
                'current_password' => 'old-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertRedirect();

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check(
            'new-password',
            $user->fresh()->password
        ));
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'reader@example.com',
            'password' => bcrypt('correct-horse-battery'),
        ]);

        $this->from('/login')
            ->post('/login', [
                'email' => 'reader@example.com',
                'password' => 'incorrect-password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_an_authenticated_user_can_log_out(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }
}
