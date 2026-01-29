<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{

    public function index(Request $request)
    {
        $query = Usuario::query();

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        $usuarios = $query->get();

        return response()->json($usuarios, 200);
    }

    public function store(Request $request)
    {

        $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:usuarios,email', 
            'password' => 'required|string|min:6',
        ]);

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'estado' => 1, 
            'fecha_creacion' => now()
        ]);

        return response()->json($usuario, 201); 
    }
    public function update(Request $request, $id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['mensaje' => 'Usuario no encontrado'], 404);
        }

        $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'estado' => 'sometimes|integer|in:0,1',
        ]);

        $usuario->update($request->only(['nombre', 'estado']));

        return response()->json($usuario, 200);
    }

    public function destroy($id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['mensaje' => 'Usuario no encontrado'], 404);
        }

        $usuario->estado = 0; 
        $usuario->save();

        return response()->json(['mensaje' => 'Usuario desactivado correctamente (Borrado Lógico)'], 200);
    }
}
