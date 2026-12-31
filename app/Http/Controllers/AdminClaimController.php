<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminClaimController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $claims = Claim::with(['item.category', 'user'])
            ->when($status && in_array($status, ['pending', 'approved', 'rejected']), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

        return view('admin.claims.index', compact('claims', 'status'));
    }

    public function show(Claim $claim)
    {
        $claim->load(['item.category', 'user']);
        return view('admin.claims.show', compact('claim'));
    }

    public function approve(Request $request, Claim $claim)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:500',
        ]);

        if ($claim->status !== 'pending') {
            return back()->with('swal_error', 'Klaim ini sudah diproses sebelumnya.');
        }

        $ticketCode = 'CF-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        $claim->update([
            'status'      => 'approved',
            'ticket_code' => $ticketCode,
            'admin_note'  => $request->admin_note,
        ]);

        if ($claim->item) {
            $claim->item->update(['status' => 'claimed']);
        }

        return redirect()->route('admin.claims.show', $claim->id)
            ->with('swal_success', "Klaim berhasil disetujui! Kode tiket: {$ticketCode}");
    }

    public function reject(Request $request, Claim $claim)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500',
        ], [
            'admin_note.required' => 'Alasan penolakan wajib diisi di catatan admin.',
        ]);

        if ($claim->status !== 'pending') {
            return back()->with('swal_error', 'Klaim ini sudah diproses sebelumnya.');
        }

        $claim->update([
            'status'     => 'rejected',
            'admin_note' => $request->admin_note,
        ]);

        return redirect()->route('admin.claims.show', $claim->id)
            ->with('swal_success', 'Pengajuan klaim telah ditolak.');
    }
}
