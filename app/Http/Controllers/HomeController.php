<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Teacher;
use App\Models\Gallery;
use App\Models\Achievement; // Model Prestasi
use App\Models\Organization; // Model Organisasi

class HomeController extends Controller
{
    /**
     * Halaman Utama (Beranda)
     */
    public function index()
    {
        // 1. Berita Terbaru (3 item) untuk ditampilkan di Home
        $latest_posts = Post::with('category', 'user')
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        // 2. Prestasi Terbaru (3 item)
        $achievements = Achievement::latest()->take(3)->get();

        // 3. Galeri Terbaru (4 item)
        $galleries = Gallery::latest()->take(4)->get();

        // 4. Data Organisasi & Ekskul (Semua)
        $organizations = Organization::all();

        // 5. Statistik Guru (Hitung Otomatis dari database)
        $teachers_count = Teacher::count();

        return view('frontend.home', compact(
            'latest_posts',
            'achievements',
            'galleries',
            'organizations',
            'teachers_count'
        ));
    }

    /**
     * Halaman Profil Sekolah (About)
     */
    public function about()
    {
        return view('frontend.about');
    }

    /**
     * Halaman Direktori Guru
     */
    public function teachers()
    {
        // Ambil semua guru, 12 per halaman (pagination)
        $teachers = Teacher::paginate(12);
        return view('frontend.teachers', compact('teachers'));
    }

    /**
     * Halaman Daftar Berita (Blog)
     */
    public function posts()
    {
        // Ambil berita yang statusnya published, 6 per halaman
        $posts = Post::with('category', 'user')
            ->where('status', 'published')
            ->latest()
            ->paginate(6);

        return view('frontend.posts', compact('posts'));
    }

    /**
     * Halaman Detail Berita (Single Post)
     */
    public function postDetail($slug)
    {
        // Cari berita berdasarkan slug, jika tidak ketemu tampilkan 404
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Tambah jumlah pembaca (views) setiap kali halaman dibuka
        $post->increment('views_count');

        return view('frontend.post_detail', compact('post'));
    }

    /**
     * Halaman Daftar Prestasi Lengkap
     */
    public function achievements()
    {
        // Ambil semua prestasi, 9 per halaman
        $achievements = Achievement::latest()->paginate(9);
        return view('frontend.achievements', compact('achievements'));
    }

    /**
     * Halaman Daftar Organisasi & Ekskul Lengkap
     */
    public function organizations()
    {
        // Ambil semua organisasi
        $organizations = Organization::all();
        return view('frontend.organizations', compact('organizations'));
    }

    /**
     * Halaman Galeri Foto Lengkap
     */
    public function gallery()
    {
        // Ambil data galeri, 12 foto per halaman
        $galleries = Gallery::latest()->paginate(12);
        return view('frontend.gallery', compact('galleries'));
    }
}
