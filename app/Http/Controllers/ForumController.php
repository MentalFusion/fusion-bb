<?php

namespace App\Http\Controllers;

use App\Models\Board;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function index()
    {
        $boards = Board::active()
            ->rootBoards()
            ->with(['children' => function ($query) {
                $query->active()->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('forum.index', compact('boards'));
    }
}
