<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Claim;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $lostReports = Item::with('category')
            ->where('user_id', Auth::id())
            ->where('type', 'hilang')
            ->latest()
            ->get();

        $claims = Claim::with(['item.category'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('history.index', compact('lostReports', 'claims'));
    }

    public function announcements()
    {
        $announcements = Announcement::with('item')
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('announcements.index', compact('announcements'));
    }
}
