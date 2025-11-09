<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    //
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function proveedors()
    {
        return $this->hasMany(related: Proveedor::class);
    }
    public function solicitudes()
    {
        return $this->hasMany(Solicitude::class);
    }
    public function WareHouses()
    {
        return $this->hasMany(WareHouse::class);
    }
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function stock(){
        return $this->hasMany(Stock::class);
    }
}
