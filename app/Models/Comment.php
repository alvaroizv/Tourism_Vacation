<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Comment extends Model
{
    protected $table = "comment";

    protected $fillable = ['iduser','idvacation','review'];

    public function vacation() : BelongsTo{
        return $this->belongsTo(Vacation::class, 'idvacation');
    }
    
    public function user() : BelongsTo {
    return $this->belongsTo(User::class, 'iduser');
}
}
