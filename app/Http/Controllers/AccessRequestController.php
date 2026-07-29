<?php

namespace App\Http\Controllers;

use App\Models\AccessRequest;
use Illuminate\Http\Request;

class AccessRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $requests = AccessRequest::with(['user', 'handledBy'])->latest()->paginate(10);
        } else {
            $requests = AccessRequest::with('handledBy')
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        return view('access-requests.index', compact('requests'));
    }

    public function create()
    {
        $permissionOptions = [
            'categories.manage' => 'Kelola Kategori (tambah/edit/hapus)',
            'items.create' => 'Tambah Barang',
            'items.edit' => 'Edit Barang',
            'items.delete' => 'Hapus Barang',
            'transactions.edit' => 'Edit Transaksi',
            'transactions.delete' => 'Hapus Transaksi',
            'reports.view' => 'Lihat & Export Laporan',
        ];

        return view('access-requests.create', compact('permissionOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'permission_key' => 'required|string',
            'message' => 'nullable|string|max:1000',
        ]);

        AccessRequest::create([
            'user_id' => $request->user()->id,
            'permission_key' => $request->permission_key,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return redirect()->route('access-requests.index')
            ->with('success', 'Permintaan akses berhasil dikirim. Tunggu persetujuan Admin.');
    }

    public function approve(Request $request, AccessRequest $accessRequest)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $accessRequest->update([
            'status' => 'approved',
            'admin_note' => $request->admin_note,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ]);

        // Otomatis aktifkan permission untuk staff (global toggle di tabel permissions)
        \App\Models\Permission::updateOrCreate(
            ['key' => $accessRequest->permission_key],
            ['staff_allowed' => true]
        );

        return back()->with('success', 'Permintaan disetujui dan akses telah diaktifkan.');
    }

    public function reject(Request $request, AccessRequest $accessRequest)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $accessRequest->update([
            'status' => 'rejected',
            'admin_note' => $request->admin_note,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ]);

        return back()->with('success', 'Permintaan ditolak.');
    }
}
