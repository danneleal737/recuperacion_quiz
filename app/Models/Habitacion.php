<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
        public function hotel()
        {
            return $this->belongsTo(Hotel::class);
        }
    
        public function agencia()
        {
            return $this->belongsToMany(Agencia::class)
                ->withPivot('fecha_ini', 'fecha_fin')
                ->withTimestamps();
        }

        public function particulares()
    {
        return $this->belongsToMany(Particular::class)
            ->withPivot('fecha_ini', 'fecha_fin')
            ->withTimestamps();
    }
}
