<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Article;
use App\Models\Video;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $limits = [
            'A' => 3,
            'B' => 10,
            'C' => null,
        ];

        $limit = $limits[$user->membership_type];

        $articles = Article::latest()
            ->when($limit, fn ($q) => $q->limit($limit))
            ->get();

        $videos = Video::latest()
            ->when($limit, fn ($q) => $q->limit($limit))
            ->get();

        return view('dashboard', compact('articles', 'videos'));
    }
}
