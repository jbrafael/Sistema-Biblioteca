<?php

namespace App\Providers;


use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // Adicione esta linha
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

public function boot(): void
{
    \Illuminate\Pagination\Paginator::useBootstrap();

    // Permissão para gerenciar o acervo (Admin e Bibliotecario)
    Gate::define('manage-library', function (User $user) {
        return $user->isAdmin() || $user->isLibrarian();
    });

    // Permissão para gerenciar usuários e papéis (Apenas Admin)
    Gate::define('manage-users', function (User $user) {
        return $user->isAdmin();
    });
}
}