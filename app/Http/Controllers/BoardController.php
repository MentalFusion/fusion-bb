<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Topic;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function show(Board $board)
    {
        $topics = $board->topics()
            ->with(['user', 'lastPost.user'])
            ->orderBy('is_pinned', 'desc')
            ->orderBy('last_post_at', 'desc')
            ->paginate(20);

        return view('forum.board', compact('board', 'topics'));
    }
}
