<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\Usuario;
use App\Models\Cargo;
use App\Models\Departamento;

class AuthController extends Controller
{
    /**
     * Registro de nuevo usuario
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombres_completos' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuarios',
            'tipo_identificacion' => 'required|string|in:cedula,pasaporte,extranjeria',
            'identificacion' => 'required|string|max:50|unique:usuarios',
            'telefono' => 'nullable|string|max:20',
            'contraseña' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Obtener cargo por defecto "Usuario"
            $cargoUsuario = Cargo::where('nombre_cargo', 'Usuario')->first();
            
            if (!$cargoUsuario) {
                // Si no existe, crear el cargo por defecto
                $cargoUsuario = Cargo::create([
                    'nombre_cargo' => 'Usuario',
                    'activo' => true
                ]);
            }

            // Obtener departamento por defecto (el primero disponible)
            $departamento = Departamento::where('activo', true)->first();
            
            if (!$departamento) {
                // Si no hay departamentos activos, crear uno por defecto
                $departamento = Departamento::create([
                    'nombre_departamento' => 'General',
                    'nomenclatura' => 'GEN',
                    'activo' => true
                ]);
            }

            // Crear usuario con cargo y departamento por defecto
            $usuario = Usuario::create([
                'nombres_completos' => $request->nombres_completos,
                'email' => $request->email,
                'tipo_identificacion' => $request->tipo_identificacion,
                'identificacion' => $request->identificacion,
                'telefono' => $request->telefono,
                'contraseña' => $request->contraseña, // Se hashea automáticamente
                'activo' => true,
                'id_cargo' => $cargoUsuario->id_cargo,
                'id_departamento' => $departamento->id_departamento
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Usuario registrado exitosamente. Ahora puedes iniciar sesión.',
                'data' => [
                    'usuario' => [
                        'id_usuario' => $usuario->id_usuario,
                        'nombres_completos' => $usuario->nombres_completos,
                        'email' => $usuario->email,
                        'cargo' => $cargoUsuario->nombre_cargo,
                        'activo' => $usuario->activo,
                    ]
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Login de usuario
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'contraseña' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $usuario = Usuario::where('email', $request->email)->first();

            if (!$usuario || !Hash::check($request->contraseña, $usuario->contraseña)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Credenciales inválidas'
                ], 401);
            }

            if (!$usuario->activo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario inactivo. Contacte al administrador.'
                ], 403);
            }

            $token = $usuario->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login exitoso',
                'data' => [
                    'usuario' => [
                        'id_usuario' => $usuario->id_usuario,
                        'nombres_completos' => $usuario->nombres_completos,
                        'email' => $usuario->email,
                        'rol' => $usuario->rolActivo->nombre_rol ?? 'Usuario',
                        'activo' => $usuario->activo,
                    ],
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al iniciar sesión',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout de usuario
     */
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logout exitoso'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cerrar sesión',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener información del usuario autenticado
     */
    public function me(Request $request)
    {
        try {
            $usuario = $request->user();

            return response()->json([
                'success' => true,
                'data' => [
                    'usuario' => [
                        'id_usuario' => $usuario->id_usuario,
                        'nombres_completos' => $usuario->nombres_completos,
                        'email' => $usuario->email,
                        'tipo_identificacion' => $usuario->tipo_identificacion,
                        'identificacion' => $usuario->identificacion,
                        'telefono' => $usuario->telefono,
                        'rol' => $usuario->rolActivo->nombre_rol ?? 'Usuario',
                        'activo' => $usuario->activo,
                        'fecha_creacion' => $usuario->fecha_creacion,
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener información del usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    
}
