<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Catatan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id', // Ini penting untuk relasi!
        'nama',
        'asal',
        'tanggal',
        'tujuan',
        'catatan',
        'status', // tambahin ini
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'catatan';

    /**
     * Get the user that owns the catatan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}