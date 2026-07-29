<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'label',
        'group',
        'staff_allowed',
    ];

    protected $casts = [
        'staff_allowed' => 'boolean',
    ];

    /**
     * Cek apakah staff diizinkan akses fitur dengan key tertentu.
     * Kalau permission belum ada di database, default-nya false (aman).
     */
    public static function isStaffAllowed(string $key): bool
    {
        return static::where('key', $key)->value('staff_allowed') ?? false;
    }
}
