<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penawaran extends Model
{
    protected $table = 'penawaran';
    protected $guarded = ['id'];

    public function member()
    {
        return $this->belongsTo(User::class, 'id_member');
    }

    public function tawaran()
    {
        return $this->hasMany(TawaranMitra::class, 'id_penawaran')->orderBy('harga');
    }

    public function namaProvinsi(): string
    {
        return config('rumahgue.provinsi')[$this->provinsi] ?? '-';
    }
}
