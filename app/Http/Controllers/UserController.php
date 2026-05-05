<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Muestra la lista de todos los usuarios
    public function index()
    {
        // Los ordenamos para que los más nuevos salgan primero
        $usuarios = User::orderBy('created_at', 'desc')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    // Un botón rápido para promover a un cliente a administrador (o viceversa)
    public function toggleRol($id)
    {
        $usuario = User::findOrFail($id);
        
        // Cambia de admin a cliente, o de cliente a admin
        $usuario->rol = ($usuario->rol === 'admin') ? 'cliente' : 'admin';
        $usuario->save();

        return redirect()->back()->with('success', 'El rol del usuario ha sido actualizado.');
    }
}