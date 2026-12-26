<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['category', 'user'])
            ->where('type', 'temuan')
            ->latest()
            ->get();

        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'location' => 'required|string|max:150',
            'incident_date' => 'required|date',
            'contact_phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        Item::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'type' => 'temuan',
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'incident_date' => $request->incident_date,
            'contact_phone' => $request->contact_phone ?? 'Bagian Logistik Tel-U Surabaya',
            'photo_path' => $photoPath,
            'status' => 'open',
        ]);

        return redirect()->route('admin.items.index')
            ->with('swal_success', 'Barang temuan berhasil ditambahkan ke katalog!');
    }

    public function updateStatus(Request $request, Item $item)
    {
        $request->validate([
            'status' => 'required|in:open,claimed,closed',
        ]);

        $item->update(['status' => $request->status]);

        return back()->with('swal_success', 'Status barang berhasil diperbarui!');
    }

    public function destroy(Item $item)
    {
        if ($item->photo_path) {
            Storage::disk('public')->delete($item->photo_path);
        }

        $item->delete();

        return redirect()->route('admin.items.index')
            ->with('swal_success', 'Data barang temuan berhasil dihapus!');
    }
}
