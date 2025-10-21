<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchivoAdicional extends Model
{
    protected $table = 'archivos_adicionales';
    protected $primaryKey = 'id_archivos_adicionales';
    
    const CREATED_AT = 'uploaded_at';
    const UPDATED_AT = null;
    
    protected $fillable = [
        'id_solicitud',
        'file_path',
        'file_type',
        'uploaded_by',
        'descripcion_archivo'
    ];
    
    protected $casts = [
        'uploaded_at' => 'datetime'
    ];
    
    /**
     * Reglas de validación para el modelo
     */
    public static function rules()
    {
        return [
            'id_solicitud' => 'required|exists:solicitudes,id_solicitud',
            'file_path' => 'required|string|max:255',
            'file_type' => 'required|string|max:255',
            'uploaded_by' => 'required|exists:usuarios,id_usuario',
            'descripcion_archivo' => 'nullable|string'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'id_solicitud.required' => 'La solicitud es obligatoria',
            'id_solicitud.exists' => 'La solicitud seleccionada no existe',
            'file_path.required' => 'La ruta del archivo es obligatoria',
            'file_type.required' => 'El tipo de archivo es obligatorio',
            'uploaded_by.required' => 'El usuario que sube el archivo es obligatorio',
            'uploaded_by.exists' => 'El usuario seleccionado no existe'
        ];
    }
    
    // Relación N:1 con Solicitud (obligatoria)
    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(Solicitud::class, 'id_solicitud', 'id_solicitud');
    }
    
    // Relación N:1 con Usuario (uploader - obligatoria)
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'uploaded_by', 'id_usuario');
    }
}
