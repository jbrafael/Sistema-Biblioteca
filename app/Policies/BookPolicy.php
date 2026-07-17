<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function before(User $user, string $ability)
    {
        if ($user->role === 'admin') {
            return true;
        }
        return null;
    }

    public function viewAny(User $user)
    {
        return true; 
    }

    public function view(User $user, Book $book)
    {
        return true;
    }
    
    public function create(User $user)
    {
        return $user->role === 'bibliotecario';
    }

    public function update(User $user, Book $book)
    {
        return $user->role === 'bibliotecario';
    }

    public function delete(User $user, Book $book)
    {
        return $user->role === 'bibliotecario';
    }
}