<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class kategori_donasi extends Model
{
    public function donasi()
{
    return $this->hasMany(donasi::class, 'kategori_id');
}

    
    protected $table = "kategori_donasi";

    protected $fillable = [
        "name_kategori",
        "deskripsi",
    ];
}