<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('item')->latest()->get();
        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        $items = Item::latest()->get();
        return view('admin.announcements.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:150',
            'item_id' => 'nullable|exists:items,id',
            'content' => 'required|string',
            'photo'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('announcements', 'public');
        }

        Announcement::create([
            'item_id'    => $request->item_id,
            'title'      => $request->title,
            'content'    => $request->content,
            'photo_path' => $photoPath,
            'is_active'  => $request->has('is_active'),
        ]);

        return redirect()->route('admin.announcements.index')
            ->with('swal_success', 'Pengumuman berhasil dipublikasikan!');
    }


    public function edit(Announcement $announcement)
    {
        $items = Item::latest()->get();
        return view('admin.announcements.edit', compact('announcement', 'items'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string',
            'item_id' => 'nullable|exists:items,id',
        ]);

        $announcement->update([
            'item_id' => $request->item_id,
            'title' => $request->title,
            'content' => $request->content,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.announcements.index')
            ->with('swal_success', 'Pengumuman berhasil diperbarui!');
    }

    public function destroy(Announcement $announcement)
    {

    if ($announcement->photo_path) {
    Storage::disk('public')->delete($announcement->photo_path);
    }

    $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('swal_success', 'Pengumuman berhasil dihapus!');
    }
}
