<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Image extends Model
{
    protected $table = "image";

    protected $fillable = ['idvacation','route'];

    public function vacation() : BelongsTo{
        return $this->BelongsTo(Vacation::class, 'idvacation');
    } 
}
