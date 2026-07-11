<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documentos extends Model
{
    use HasFactory;

    protected $table = 'documentos';

    protected $fillable = ['id', 'user_id', 'nombre', 'nombre_archivo', 'ruta_archivo', 'tamano', 'Procesado'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
