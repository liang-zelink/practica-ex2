<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $fillable = ['codigo', 'nombre', 'marca', 'fecha_adquisicion', 'estado'];

    protected $casts = ['fecha_adquisicion' => 'date'];
}