<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudHistorial extends Model
{
    protected $table = 'solicitud_historials';
    protected $primaryKey = 'id_solicitud_historial';
    
    public $timestamps = false;
    
    protected $fillable = [
        'id_solicitud',
        'estado_solicitud',
        'comentario_historial',
        'estado_resultante'
    ];
    
    // Relación N:1 con Solicitud (obligatoria)
    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(Solicitud::class, 'id_solicitud', 'id_solicitud');
    }
}
