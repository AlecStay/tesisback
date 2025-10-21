# 📚 Manual de Modelos, Migraciones y Relaciones

**Fecha de actualización:** 1 de Septiembre, 2025  
**Versión:** 1.1  
**Framework:** Laravel 11  
**Base de datos:** PostgreSQL

---

## 📋 Índice

1. [Arquitectura de la Base de Datos](#arquitectura-de-la-base-de-datos)
2. [Modelos y Migraciones](#modelos-y-migraciones)
3. [Relaciones entre Modelos](#relaciones-entre-modelos)
4. [Campos JSON y Especiales](#campos-json-y-especiales)

---

## 🏗️ Arquitectura de la Base de Datos

### Estructura del Sistema
El sistema está diseñado para gestionar espacios universitarios, sus mobiliarios, usuarios y solicitudes de reserva.

### Tecnologías de Base de Datos
- **Base de datos:** PostgreSQL  
- **ORM:** Eloquent (Laravel)
- **Soft Deletes:** Implementado en modelos principales
- **Timestamps personalizados:** fecha_creacion, fecha_actualizacion, fecha_eliminacion

---

## 🗄️ Modelos y Migraciones

### 1. **Usuarios** (`usuarios`)

**Migración:** `2025_09_01_191138_create_usuarios_table.php`

| Campo | Tipo | Descripción | Constraints |
|-------|------|-------------|-------------|
| `id_usuario` | `integer` | Clave primaria | AUTO_INCREMENT, PRIMARY |
| `nombres_completos` | `string` | Nombre completo del usuario | NOT NULL |
| `email` | `string` | Correo electrónico | UNIQUE, NOT NULL |
| `tipo_identificacion` | `string` | Tipo de documento | NOT NULL |
| `identificacion` | `string` | Número de documento | UNIQUE, NOT NULL |
| `telefono` | `string` | Número telefónico | NULLABLE |
| `contraseña` | `string` | Contraseña hasheada | NOT NULL |
| `activo` | `boolean` | Estado del usuario | DEFAULT TRUE |
| `rol` | `enum` | Rol del usuario | 'administrador', 'interno', 'externo' |
| `remember_token` | `string` | Token de sesión | NULLABLE |
| `fecha_creacion` | `timestamp` | Fecha de creación | DEFAULT CURRENT |
| `fecha_actualizacion` | `timestamp` | Última actualización | NULLABLE |
| `fecha_eliminacion` | `timestamp` | Fecha de eliminación lógica | NULLABLE |

**Modelo:** `Usuario.php`
- Extiende `Authenticatable`
- Traits: `HasApiTokens`, `Notifiable`, `SoftDeletes`
- Oculta campo `contraseña` en serialización
- Hash automático de contraseña

### 2. **Información Usuario Interno** (`info_usuario_internos`)

**Migración:** `2025_09_01_191145_create_info_usuario_internos_table.php`

| Campo | Tipo | Descripción | Constraints |
|-------|------|-------------|-------------|
| `id_info_usuario_interno` | `bigint` | Clave primaria | AUTO_INCREMENT, PRIMARY |
| `id_usuario` | `integer` | FK a usuarios | NOT NULL, UNIQUE |
| `facultad` | `string` | Facultad del usuario | NOT NULL |
| `programa` | `string` | Programa académico | NOT NULL |
| `codigo_estudiante` | `string` | Código estudiantil | UNIQUE, NULLABLE |
| `fecha_ingreso` | `date` | Fecha de ingreso | NOT NULL |
| `semestre_actual` | `integer` | Semestre actual | NULLABLE |
| `fecha_creacion` | `timestamp` | Fecha de creación | DEFAULT CURRENT |
| `fecha_actualizacion` | `timestamp` | Última actualización | NULLABLE |
| `fecha_eliminacion` | `timestamp` | Fecha de eliminación lógica | NULLABLE |

**Modelo:** `InfoUsuarioInterno.php`
- Trait: `SoftDeletes`
- Relación 1:1 con Usuario

### 3. **Espacios** (`espacios`)

**Migración:** `2025_09_01_191149_create_espacios_table.php`

| Campo | Tipo | Descripción | Constraints |
|-------|------|-------------|-------------|
| `id_espacio` | `integer` | Clave primaria | AUTO_INCREMENT, PRIMARY |
| `nombre_espacio` | `string` | Nombre del espacio | NOT NULL |
| `nombre_salon` | `string` | Nombre específico del salón | NULLABLE |
| `capacidad` | `integer` | Capacidad de personas | NOT NULL |
| `descripcion` | `string` | Descripción del espacio | NULLABLE |
| `dimensiones` | `json` | Dimensiones físicas | NULLABLE |
| `atributos_adicionales` | `json` | Atributos extras | NULLABLE |
| `fecha_creacion` | `timestamp` | Fecha de creación | DEFAULT CURRENT |
| `fecha_actualizacion` | `timestamp` | Última actualización | NULLABLE |
| `fecha_eliminacion` | `timestamp` | Fecha de eliminación lógica | NULLABLE |

**Modelo:** `Espacio.php`
- Trait: `SoftDeletes`
- Campos JSON: `dimensiones`, `atributos_adicionales`

### 4. **Mobiliarios** (`mobiliarios`)

**Migración:** `2025_09_01_191155_create_mobiliarios_table.php`

| Campo | Tipo | Descripción | Constraints |
|-------|------|-------------|-------------|
| `id_mobiliario` | `bigint` | Clave primaria | AUTO_INCREMENT, PRIMARY |
| `id_espacio` | `integer` | FK a espacios | NOT NULL |
| `categoria` | `string` | Categoría del mobiliario | NOT NULL |
| `nombre_mobiliario` | `string` | Nombre del mobiliario | NOT NULL |
| `descripcion` | `string` | Descripción | NULLABLE |
| `detalle_tecnico` | `json` | Detalles técnicos | NULLABLE |
| `disponible` | `boolean` | Estado de disponibilidad | DEFAULT TRUE |
| `fecha_creacion` | `timestamp` | Fecha de creación | DEFAULT CURRENT |
| `fecha_actualizacion` | `timestamp` | Última actualización | NULLABLE |
| `fecha_eliminacion` | `timestamp` | Fecha de eliminación lógica | NULLABLE |

**Modelo:** `Mobiliario.php`
- Relación N:1 con Espacio
- Campo JSON: `detalle_tecnico`

### 5. **Solicitudes** (`solicitudes`)

**Migración:** `2025_09_01_191212_create_solicitudes_table.php`

| Campo | Tipo | Descripción | Constraints |
|-------|------|-------------|-------------|
| `id_solicitud` | `bigint` | Clave primaria | AUTO_INCREMENT, PRIMARY |
| `id_usuario` | `integer` | FK a usuarios | NOT NULL |
| `id_espacio` | `integer` | FK a espacios | NOT NULL |
| `fecha_inicio` | `datetime` | Inicio de la reserva | NOT NULL |
| `fecha_fin` | `datetime` | Fin de la reserva | NOT NULL |
| `estado` | `enum` | Estado de la solicitud | 'pendiente', 'aprobada', 'rechazada', 'cancelada' |
| `motivo_solicitud` | `text` | Razón de la solicitud | NOT NULL |
| `observaciones` | `text` | Observaciones adicionales | NULLABLE |
| `fecha_creacion` | `timestamp` | Fecha de creación | DEFAULT CURRENT |
| `fecha_actualizacion` | `timestamp` | Última actualización | NULLABLE |
| `fecha_eliminacion` | `timestamp` | Fecha de eliminación lógica | NULLABLE |

**Modelo:** `Solicitud.php`
- Relaciones: N:1 con Usuario y Espacio

### 6. **Historial de Solicitudes** (`solicitud_historials`)

**Migración:** `2025_09_01_191218_create_solicitud_historials_table.php`

| Campo | Tipo | Descripción | Constraints |
|-------|------|-------------|-------------|
| `id_historial` | `bigint` | Clave primaria | AUTO_INCREMENT, PRIMARY |
| `id_solicitud` | `bigint` | FK a solicitudes | NOT NULL |
| `id_usuario` | `integer` | FK a usuarios (quien modifica) | NOT NULL |
| `estado_anterior` | `enum` | Estado previo | NOT NULL |
| `estado_nuevo` | `enum` | Estado nuevo | NOT NULL |
| `comentario` | `text` | Comentario del cambio | NULLABLE |
| `fecha_creacion` | `timestamp` | Fecha del cambio | DEFAULT CURRENT |

### 7. **Horarios** (`horarios`)

**Migración:** `2025_09_01_191202_create_horarios_table.php`

| Campo | Tipo | Descripción | Constraints |
|-------|------|-------------|-------------|
| `id_horario` | `bigint` | Clave primaria | AUTO_INCREMENT, PRIMARY |
| `fecha_inicio` | `date` | Fecha de inicio | NOT NULL |
| `fecha_fin` | `date` | Fecha de fin | NOT NULL |
| `hora_inicio` | `time` | Hora de inicio | NOT NULL |
| `hora_fin` | `time` | Hora de fin | NOT NULL |
| `id_evento_interno` | `bigint` | FK a eventos_internos | NOT NULL |
| `dia_semana` | `string` | Día de la semana | NULLABLE |
| `disponible` | `boolean` | Disponibilidad | DEFAULT TRUE |
| `observaciones` | `text` | Observaciones | NULLABLE |
| `fecha_creacion` | `timestamp` | Fecha de creación | DEFAULT CURRENT |
| `fecha_actualizacion` | `timestamp` | Última actualización | NULLABLE |
| `fecha_eliminacion` | `timestamp` | Eliminación lógica | NULLABLE |

### 8. **Archivos Adicionales** (`archivos_adicionales`)

**Migración:** `2025_09_01_191208_create_archivos_adicionales_table.php`

| Campo | Tipo | Descripción | Constraints |
|-------|------|-------------|-------------|
| `id_archivo` | `bigint` | Clave primaria | AUTO_INCREMENT, PRIMARY |
| `id_solicitud` | `bigint` | FK a solicitudes | NOT NULL |
| `nombre_archivo` | `string` | Nombre del archivo | NOT NULL |
| `ruta_archivo` | `string` | Ruta del archivo | NOT NULL |
| `tipo_archivo` | `string` | Tipo/extensión | NOT NULL |
| `tamaño_archivo` | `bigint` | Tamaño en bytes | NOT NULL |
| `fecha_creacion` | `timestamp` | Fecha de subida | DEFAULT CURRENT |

### 9. **Servicios** (`servicios`)

**Migración:** `2025_09_01_191224_create_servicios_table.php`

| Campo | Tipo | Descripción | Constraints |
|-------|------|-------------|-------------|
| `id_servicio` | `bigint` | Clave primaria | AUTO_INCREMENT, PRIMARY |
| `nombre_servicio` | `string` | Nombre del servicio | NOT NULL |
| `descripcion` | `text` | Descripción del servicio | NULLABLE |
| `activo` | `boolean` | Estado del servicio | DEFAULT TRUE |
| `fecha_creacion` | `timestamp` | Fecha de creación | DEFAULT CURRENT |
| `fecha_actualizacion` | `timestamp` | Última actualización | NULLABLE |

### 10. **Eventos Internos** (`eventos_internos`)

**Migración:** `2025_09_01_191244_create_eventos_internos_table.php`

| Campo | Tipo | Descripción | Constraints |
|-------|------|-------------|-------------|
| `id_evento` | `bigint` | Clave primaria | AUTO_INCREMENT, PRIMARY |
| `id_usuario` | `integer` | FK a usuarios (organizador) | NOT NULL |
| `id_espacio` | `integer` | FK a espacios | NOT NULL |
| `nombre_evento` | `string` | Nombre del evento | NOT NULL |
| `descripcion` | `text` | Descripción del evento | NULLABLE |
| `fecha_inicio` | `datetime` | Inicio del evento | NOT NULL |
| `fecha_fin` | `datetime` | Fin del evento | NOT NULL |
| `publico` | `boolean` | Evento público/privado | DEFAULT FALSE |
| `capacidad_maxima` | `integer` | Capacidad máxima | NULLABLE |
| `fecha_creacion` | `timestamp` | Fecha de creación | DEFAULT CURRENT |
| `fecha_actualizacion` | `timestamp` | Última actualización | NULLABLE |

---

## � Relaciones entre Modelos

### Diagrama de Relaciones Completo

```
Usuario (1) ──────── (1) InfoUsuarioInterno
   │
   │ (1:N)
   ├── Solicitud ──── (N:1) ──── Espacio ──── (1:N) ──── Mobiliario
   │      │                       │
   │      │ (1:N)                 │ (1:N)
   │      │                       │
   │      └── ArchivoAdicional    ├── Horario
   │                              │
   │ (1:N)                        │ (1:N)
   ├── SolicitudHistorial         └── EventoInterno
   │
   └── EventoInterno (1:N)
```

### Detalle de Relaciones por Modelo

#### **Usuario**
- **1:1** con `InfoUsuarioInterno` (opcional, solo usuarios internos)
- **1:N** con `Solicitud` (un usuario puede hacer muchas solicitudes)
- **1:N** con `SolicitudHistorial` (un usuario puede modificar muchas solicitudes)
- **1:N** con `EventoInterno` (un usuario puede organizar muchos eventos)

#### **InfoUsuarioInterno**
- **1:1** con `Usuario` (información adicional para usuarios internos)

#### **Espacio**
- **1:N** con `Mobiliario` (un espacio tiene muchos mobiliarios)
- **1:N** con `Solicitud` (un espacio puede ser solicitado muchas veces)
- **1:N** con `EventoInterno` (un espacio puede tener muchos eventos)

#### **Solicitud**
- **N:1** con `Usuario` (muchas solicitudes pertenecen a un usuario)
- **N:1** con `Espacio` (muchas solicitudes para un espacio)
- **1:N** con `SolicitudHistorial` (una solicitud tiene muchos cambios de estado)
- **1:N** con `ArchivoAdicional` (una solicitud puede tener muchos archivos)

#### **Mobiliario**
- **N:1** con `Espacio` (muchos mobiliarios pertenecen a un espacio)

#### **SolicitudHistorial**
- **N:1** con `Solicitud` (muchos históricos de una solicitud)
- **N:1** con `Usuario` (muchos históricos modificados por un usuario)

#### **Horario**
- **N:1** con `EventoInterno` (muchos horarios pertenecen a un evento interno)
- **1:1** con `Solicitud` (un horario puede tener una solicitud asociada)

#### **ArchivoAdicional**
- **N:1** con `Solicitud` (muchos archivos de una solicitud)

#### **EventoInterno**
- **N:1** con `Usuario` (muchos eventos organizados por un usuario)
- **N:1** con `Espacio` (muchos eventos en un espacio)
- **1:N** con `Horario` (un evento interno puede tener muchos horarios)

---

## 📊 Campos JSON y Especiales

### **Espacios - Campo `dimensiones`**
Estructura sugerida:
```json
{
  "largo": "15m",
  "ancho": "12m", 
  "alto": "4m",
  "area_total": "180m²"
}
```

### **Espacios - Campo `atributos_adicionales`**
Estructura sugerida:
```json
{
  "equipamiento": ["Proyector 4K", "Sistema de sonido", "Aire acondicionado"],
  "ubicacion": "Edificio Principal - Piso 1",
  "tipo": "auditorio",
  "accesibilidad": true,
  "wifi": true
}
```

### **Mobiliarios - Campo `detalle_tecnico`**
Estructura sugerida:
```json
{
  "material": "Plástico resistente",
  "color": "Azul",
  "peso": "3.5kg",
  "garantia": "2 años",
  "cantidad": 50,
  "estado": "excelente",
  "fecha_compra": "2024-01-15",
  "proveedor": "Muebles Universitarios SA"
}
```

---

## 📝 Notas Técnicas

### Soft Deletes
Los siguientes modelos implementan eliminación lógica:
- `Usuario`
- `InfoUsuarioInterno` 
- `Espacio`
- `Solicitud`

### Timestamps Personalizados
Todos los modelos usan:
- `fecha_creacion` (CREATED_AT)
- `fecha_actualizacion` (UPDATED_AT)
- `fecha_eliminacion` (DELETED_AT) - Solo en modelos con soft delete

### Campos Únicos
- `usuarios.email`
- `usuarios.identificacion`
- `info_usuario_internos.codigo_estudiante`
- `info_usuario_internos.id_usuario` (relación 1:1)

### Enums Definidos
- **usuarios.rol:** 'administrador', 'interno', 'externo'
- **solicitudes.estado:** 'pendiente', 'aprobada', 'rechazada', 'cancelada'
- **horarios.dia_semana:** 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'

---

**📞 Contacto de Desarrollo**  
*Manual de Base de Datos - Sistema de Gestión Universitaria v1.1*
