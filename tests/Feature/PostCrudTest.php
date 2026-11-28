<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PostCrudTest extends TestCase
{
    // Reset database setiap test dan gunakan satu pengguna login.
    use RefreshDatabase;

    private User $user;

    // Menyiapkan database dan login sebagai pengguna uji.
    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_the_posts_page_displays_existing_posts(): void
    {
        $post = Post::create([
            'title' => 'Tutorial Laravel',
            'content' => 'Belajar membuat post.',
        ]);

        $this->get('/posts')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Post/Index')
                ->has('posts', 1)
                ->where('posts.0.id', $post->id)
                ->where('posts.0.title', 'Tutorial Laravel'));
    }

    public function test_a_post_can_be_created(): void
    {
        $this->from('/posts/create')
            ->post('/posts', [
                'title' => 'Post baru',
                'content' => 'Isi post.',
            ])
            ->assertRedirect('/posts');

        $this->assertDatabaseHas('posts', [
            'title' => 'Post baru',
            'content' => 'Isi post.',
        ]);
    }

    public function test_post_fields_are_required(): void
    {
        $this->from('/posts/create')
            ->post('/posts', [
                'title' => '',
                'content' => '',
            ])
            ->assertRedirect('/posts/create')
            ->assertSessionHasErrors(['title', 'content']);

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_a_post_can_be_updated(): void
    {
        $post = Post::create([
            'title' => 'Judul lama',
            'content' => 'Konten lama.',
        ]);

        $this->put("/posts/{$post->id}", [
            'title' => 'Judul baru',
            'content' => 'Konten baru.',
        ])->assertRedirect('/posts');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Judul baru',
            'content' => 'Konten baru.',
        ]);
    }

    public function test_a_post_can_be_deleted(): void
    {
        $post = Post::create([
            'title' => 'Hapus saya',
            'content' => 'Konten.',
        ]);

        $this->delete("/posts/{$post->id}")->assertRedirect('/posts');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }
}
    // Memastikan halaman daftar menampilkan post dari database.
