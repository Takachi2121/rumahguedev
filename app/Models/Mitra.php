<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Mitra extends Model
{
    protected $table = 'mitra';
    protected $guarded = ['id'];
    public $timestamps = false;

    public function member()
    {
        return $this->belongsTo(User::class, 'id_member');
    }

    public function logo(): ?string
    {
        return $this->logo_url ? Storage::disk('public')->url('mitra/' . $this->logo_url) : null;
    }
}
