<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class donatur extends Model
{
      public function donasi()
    {
        return $this->hasMany(donasi::class, 'donatur_id');
    }
        
    protected $table = "donatur";

    protected $fillable = [
        "nama_donatur",
        "email",
        "no_hp",
    ];
}
