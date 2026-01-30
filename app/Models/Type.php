<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Type extends Model
{
    protected $table = "type";

    //Tenemos que poner falso porque no hemos creado tymestamps en la BD
    public $timestamps = false;

    protected $fillable = ['name'];  
    
    public function vacations() : HasMany{
        return $this->hasMany(Vacation::class, 'idtype');
    }   
}
