<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function index(): View
    {
        $permissions = Permission::orderBy('group')->orderBy('label')->get()->groupBy('group');

        return view('permissions.index', compact('permissions'));
    }

    public function update(Request $request): RedirectResponse
    {
        $allowedKeys = Permission::pluck('key')->toArray();

        // Checkbox yang dicentang akan ada di request, yang tidak dicentang tidak dikirim
        $checkedKeys = $request->input('permissions', []);

        foreach ($allowedKeys as $key) {
            Permission::where('key', $key)->update([
                'staff_allowed' => in_array($key, $checkedKeys, true),
            ]);
        }

        return redirect()->route('permissions.index')->with('status', 'Pengaturan izin berhasil disimpan.');
    }
}
