<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

public function update(Request $request, User $user)
{
    $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $user->id,
    ];

    // Se for um admin alterando os dados, ele pode enviar o campo 'role'
    if (auth()->user()->isAdmin()) {
        $rules['role'] = 'required|in:admin,bibliotecario,cliente';
    }

    $request->validate($rules);
    $user->update($request->all());

    return redirect()->route('users.index')->with('success', 'Usuário atualizado com sucesso.');
}

public function clearDebit(User $user)
{
    // Apenas Admin ou Bibliotecario podem zerar multa
    if (auth()->user()->role === 'cliente') abort(403);

    $user->update(['debit' => 0]);
    return redirect()->route('users.show', $user)->with('success', 'O débito do usuário foi zerado com sucesso.');
}
}