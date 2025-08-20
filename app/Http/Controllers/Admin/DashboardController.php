<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_boards' => Board::count(),
            'total_topics' => Topic::count(),
            'total_posts' => Post::count(),
        ];

        $recent_users = User::with('role')->latest()->take(5)->get();
        $recent_topics = Topic::with(['board', 'user'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_topics'));
    }
}
