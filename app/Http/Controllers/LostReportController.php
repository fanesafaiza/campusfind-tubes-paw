<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LostReportController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('lost.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'title'         => 'required|string|max:150',
            'description'   => 'required|string',
            'location'      => 'required|string|max:150',
            'incident_date' => 'required|date',
            'contact_phone' => 'required|string|max:20',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        Item::create([
            'user_id'       => Auth::id(),
            'category_id'   => $request->category_id,
            'type'          => 'hilang',
            'title'         => $request->title,
            'description'   => $request->description,
            'location'      => $request->location,
            'incident_date' => $request->incident_date,
            'contact_phone' => $request->contact_phone,
            'photo_path'    => $photoPath,
            'status'        => 'open',
        ]);

        return redirect()->route('lost.create')
            ->with('swal_success', 'Selamat, laporan Anda berhasil terkirim!');
    }

    public function edit(Item $item)
    {
        if ($item->user_id !== Auth::id() || $item->status !== 'open') {
            abort(403, 'Laporan tidak dapat diedit.');
        }

        $categories = Category::all();
        return view('lost.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        if ($item->user_id !== Auth::id() || $item->status !== 'open') {
            abort(403, 'Laporan tidak dapat diubah.');
        }

        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'title'         => 'required|string|max:150',
            'description'   => 'required|string',
            'location'      => 'required|string|max:150',
            'incident_date' => 'required|date',
            'contact_phone' => 'required|string|max:20',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = $item->photo_path;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        $item->update([
            'category_id'   => $request->category_id,
            'title'         => $request->title,
            'description'   => $request->description,
            'location'      => $request->location,
            'incident_date' => $request->incident_date,
            'contact_phone' => $request->contact_phone,
            'photo_path'    => $photoPath,
        ]);

        return redirect()->route('history.index')
            ->with('swal_success', 'Laporan kehilangan berhasil diperbarui!');
    }

    public function destroy(Item $item)
    {
        if ($item->user_id !== Auth::id() || $item->status !== 'open') {
            abort(403, 'Laporan tidak dapat dihapus.');
        }

        if ($item->photo_path) {
            Storage::disk('public')->delete($item->photo_path);
        }

        $item->delete();

        return redirect()->route('history.index')
            ->with('swal_success', 'Laporan kehilangan berhasil dihapus!');
    }
}
