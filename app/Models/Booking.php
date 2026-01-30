<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Booking extends Model
{
    protected $table = "booking";

    protected $fillable = ['iduser','idvacation'];

    public function vacation() : BelongsTo{
        return $this->BelongsTo(Vacation::class, 'idvacation');
    }

    public function user() : BelongsTo {
    return $this->belongsTo(User::class, 'iduser');
}
}
