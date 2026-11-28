<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Satu pesan di Forum Obrolan Umum.
 *
 * Pesan yang dihapus tidak benar-benar hilang: SoftDeletes hanya
 * mengisi kolom deleted_at, dan deleted_by mencatat siapa yang
 * menghapusnya.
 */
class ChatMessage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'body',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
