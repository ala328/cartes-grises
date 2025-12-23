<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarteGrise extends Model
{
    use HasFactory;

    protected $fillable = ['numero','date_emission','owner_id','vehicle_id'];

  
    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
