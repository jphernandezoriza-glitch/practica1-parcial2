<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Iniciar sesión y generar un token de API dinámico basado en habilidades.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'      => 'required|email',
            'password'   => 'required',
            'tipo_token' => 'required|string', // Validamos que se especifique el tipo de token deseado
        ]);

        $user = User::where('email', $request->email)->first();

        // Verificar la existencia del usuario y la contraseña cifrada
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'mensaje' => 'Credenciales incorrectas'
            ], 401);
        }

        // Definimos los permisos (abilities) según la actividad de la práctica
        $abilities = [];
        $nombreToken = 'token-generico';

        if ($request->tipo_token === 'lectura') {
            $abilities = ['ver'];
            $nombreToken = 'token-solo-lectura';
        } elseif ($request->tipo_token === 'escritura') {
            $abilities = ['ver', 'crear', 'editar', 'eliminar'];
            $nombreToken = 'token-escritura-total';
        } else {
            // Un tercer token personalizado (Por ejemplo: Solo Gestión sin eliminar)
            $abilities = ['ver', 'crear', 'editar'];
            $nombreToken = 'token-gestion-moderador';
        }

        // Creamos el token con las habilidades correspondientes asignadas
        $token = $user->createToken($nombreToken, $abilities)->plainTextToken;

        return response()->json([
            'usuario'     => $user,
            'tipo_creado' => $nombreToken,
            'permisos'    => $abilities,
            'token'       => $token
        ], 200);
    }

    /**
     * Revocar el token actual del usuario (Cerrar sesión).
     */
    public function logout(Request $request)
    {
        // Elimina únicamente el token que se está usando en esta petición
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'mensaje' => 'Sesión cerrada con éxito'
        ], 200);
    }

    /**
     * Obtener el perfil del usuario autenticado a través de la API.
     */
    public function perfil(Request $request)
    {
        return response()->json($request->user(), 200);
    }
}