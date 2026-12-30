<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TawaranMitra extends Model
{
    protected $table = 'tawaran_mitra';
    protected $guarded = ['id'];
    protected $casts = ['dipilih' => 'boolean'];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra');
    }

    public function penawaran()
    {
        return $this->belongsTo(Penawaran::class, 'id_penawaran');
    }
}
