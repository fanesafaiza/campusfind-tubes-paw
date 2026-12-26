<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Claim;
use App\Models\Category;
use App\Models\Announcement;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalClaims = Claim::count();
        $totalCategories = Category::count();
        $totalAnnouncements = Announcement::count();

        $latestItems = Item::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalItems',
            'totalClaims',
            'totalCategories',
            'totalAnnouncements',
            'latestItems'
        ));
    }
}
