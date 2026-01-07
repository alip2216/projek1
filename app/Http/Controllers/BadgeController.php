<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Asumsi relasi user_badges sudah ada (kalau belum, nanti aku bantu relasinya)
        $badges = Badge::latest()->get();

        return view('badges.index', compact('badges', 'user'));
    }
}
