<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Sala extends Model {
    protected $fillable = ['nombre', 'capacidad', 'ubicacion'];
    public $timestamps = false; 
}
