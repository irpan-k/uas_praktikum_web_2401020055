<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permintaan extends Model
{
    // user_id, status, catatan_admin hanya diisi server
    protected $fillable = ['kode', 'dataset_id', 'catatan'];

    public function user() { return $this->belongsTo(User::class); }
    public function dataset() { return $this->belongsTo(Dataset::class); }

    public static function kodeBaru(): string
    {
        return 'AK' . str_pad((string) (static::max('id') + 1), 2, '0', STR_PAD_LEFT);
    }
}