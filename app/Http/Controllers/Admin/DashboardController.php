<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the role-aware admin dashboard.
     */
    public function index(Request $request): View
    {
        $isAdmin = $request->user()->isAdmin();

        $postSummary = [
            'berita' => Post::query()->where('type', Post::TYPE_NEWS)->count(),
            'pengumuman' => Post::query()->where('type', Post::TYPE_ANNOUNCEMENT)->count(),
        ];

        $latestPosts = Post::query()
            ->with('user')
            ->latest('updated_at')
            ->take(5)
            ->get();

        $stats = null;

        if ($isAdmin) {
            $stats = [
                ['label' => 'Berita', 'value' => $postSummary['berita']],
                ['label' => 'Pengumuman', 'value' => $postSummary['pengumuman']],
                ['label' => 'Program Studi', 'value' => StudyProgram::query()->count()],
                ['label' => 'Karya', 'value' => Artwork::query()->count()],
                ['label' => 'Pameran', 'value' => Exhibition::query()->count()],
                ['label' => 'Fasilitas', 'value' => Facility::query()->count()],
            ];
        }

        return view('admin.dashboard', [
            'postSummary' => $postSummary,
            'latestPosts' => $latestPosts,
            'stats' => $stats,
        ]);
    }
}
