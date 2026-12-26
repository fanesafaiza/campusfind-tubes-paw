<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Claim;
use App\Models\Category;
use App\Models\Announcement;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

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

    public function exportClaimPdf($id)
    {
        $claim = Claim::findOrFail($id);

        $qrCode = base64_encode(
            QrCode::format('svg')
                ->size(120)
                ->generate("CAMPUSFIND-CLAIM-{$claim->id}")
        );

        $pdf = Pdf::loadView('admin.pdf.bukti-klaim', compact('claim', 'qrCode'));

        return $pdf->stream("bukti-klaim-{$claim->id}.pdf");
    }
}
