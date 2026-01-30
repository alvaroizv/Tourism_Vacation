<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Vacation extends Model
{
    protected $table = "vacation";

    protected $fillable = ['title','desc','price','country','idtype'];

    public function type() : BelongsTo{
        return $this->belongsTo(Type::class, 'idtype');
    }

    // Relación con Imágenes
    public function images(): HasMany
    {
        return $this->hasMany(Image::class, 'idvacation');
    }

    // Relación con Comentarios
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'idvacation');
    }

    // Relación con Reservas
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'idvacation');
    }

}
