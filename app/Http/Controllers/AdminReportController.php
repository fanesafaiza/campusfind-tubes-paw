<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $type   = $request->query('type');
        $status = $request->query('status');
        $search = $request->query('search');

        $items = Item::with(['category', 'user'])
            ->when($type && in_array($type, ['hilang', 'temuan']), function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->when($status && in_array($status, ['open', 'claimed', 'closed']), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.reports.index', compact('items', 'type', 'status', 'search'));
    }

    public function updateStatus(Request $request, Item $item)
    {
        $request->validate([
            'status' => 'required|in:open,claimed,closed',
        ]);

        $item->update(['status' => $request->status]);

        return back()->with('swal_success', "Status laporan \"{$item->title}\" berhasil diubah menjadi {$request->status}.");
    }

    public function destroy(Item $item)
    {
        if ($item->photo_path) {
            Storage::disk('public')->delete($item->photo_path);
        }

        $item->delete();

        return back()->with('swal_success', 'Laporan barang berhasil dihapus.');
    }
}
