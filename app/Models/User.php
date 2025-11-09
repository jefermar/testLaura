<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class User extends Model
{
    public function proveedors(){
        return $this->hasMany(Proveedor::class);
    }
    public function solicitudes(){
        return $this->hasMany(Solicitude::class);
    }   
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
