<?php

// app/Models/Kelas.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kelas extends Model
{
    protected $table = 'classes';

    protected $guarded = ['id'];

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class, 'cls_major_id');
    }
}
