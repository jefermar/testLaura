<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function stock(){
        return $this->hasMany(Stock::class);
    }
    public function proveedor(){
        return $this->belongsToMany(Proveedor::class);
    }
    
}
