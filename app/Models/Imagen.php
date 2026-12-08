<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Imagen extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'imagenes';
    protected $fillable = ['url', 'producto_id'];

}
