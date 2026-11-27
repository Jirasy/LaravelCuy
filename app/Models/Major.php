<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Major extends Model
{
    protected $table = 'majors';

    protected $guarded = ['id'];

    public function classes(): HasMany
    {
        return $this->hasMany(Kelas::class, 'cls_major_id');
    }
}
