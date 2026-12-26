<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClaimController extends Controller
{
    public function store(Request $request, Item $item)
    {
        if ($item->type !== 'temuan' || $item->status !== 'open') {
            return back()->with('swal_error', 'Barang ini tidak tersedia untuk diklaim.');
        }

        $alreadyClaimed = Claim::where('item_id', $item->id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($alreadyClaimed) {
            return back()->with('swal_error', 'Anda sudah mengajukan klaim untuk barang ini.');
        }

        $request->validate([
            'proof_description' => 'required|string',
            'proof_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('proof_photo')) {
            $photoPath = $request->file('proof_photo')->store('claims', 'public');
        }

        Claim::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'proof_description' => $request->proof_description,
            'proof_photo' => $photoPath,
            'status' => 'pending',
        ]);

        return redirect()->route('history.index')
            ->with('swal_success', 'Pengajuan klaim berhasil dikirim! Silakan tunggu verifikasi Admin.');
    }
}
