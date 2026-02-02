<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class donasi extends Model
{

    public function donatur ():BelongsTo
    {
        return $this->belongsTo(donatur::class, 'donatur_id');
    }

    public function donat (): BelongsTo 
    {
        return $this->belongsTo(kategori_donasi::class, 'kategori_id');
    }
    protected $table = "donasi";

    protected $fillable = [
        "donatur_id",
        "kategori_id",
        "nominal",
        "pesan",
        "tanggal_donasi",
    ];
}
