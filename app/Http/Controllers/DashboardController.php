<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    // Mengambil jumlah dan daftar post terbaru untuk ditampilkan pada dashboard.
    public function index(): Response
    {
        return Inertia::render('Dashboard/Index', [
            'postCount' => Post::count(),
            'posts' => Post::latest()->orderByDesc('id')->get(),
        ]);
    }
}
