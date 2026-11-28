<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    // Menampilkan daftar post; post terbaru ditempatkan paling atas.
    public function index(): Response
    {
        return Inertia::render('Post/Index', [
            'posts' => Post::latest()->get(),
        ]);
    }

    // Menampilkan halaman form untuk membuat post baru.
    public function create(): Response
    {
        return Inertia::render('Post/Create');
    }

    // Memvalidasi dan menyimpan data post baru ke database.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        Post::create($validated);

        return to_route('posts.index')->with('message', 'Post berhasil ditambahkan.');
    }

    // Menampilkan halaman form edit beserta data post yang dipilih.
    public function edit(Post $post): Response
    {
        return Inertia::render('Post/Edit', [
            'post' => $post,
        ]);
    }

    // Memvalidasi dan memperbarui data post yang dipilih.
    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $post->update($validated);

        return to_route('posts.index')->with('message', 'Post berhasil diperbarui.');
    }

    // Menghapus post yang dipilih dari database.
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return to_route('posts.index')->with('message', 'Post berhasil dihapus.');
    }
}
