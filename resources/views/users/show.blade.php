@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Painel do Usuário</h1>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-person-circle"></i> {{ $user->name }}
        </div>
        <div class="card-body">
            <p class="mb-0"><strong>Email de contato:</strong> {{ $user->email }}</p>
            <p class="mb-0 text-muted"><small>Membro desde {{ $user->created_at->format('d/m/Y') }}</small></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-book"></i> Livros Emprestados por este Usuário</div>
        <div class="card-body p-0">
            @if($user->books->isEmpty())
                <div class="p-3">Este usuário não possui empréstimos registrados no histórico.</div>
            @else
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Livro</th>
                            <th>Data Retirada</th>
                            <th>Data Devolução</th>
                            <th>Status / Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->books->sortByDesc('pivot.borrowed_at') as $book)
                        <tr>
                            <td><a href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a></td>
                            <td>{{ \Carbon\Carbon::parse($book->pivot->borrowed_at)->format('d/m/Y') }}</td>
                            <td>
                                @if($book->pivot->returned_at)
                                    {{ \Carbon\Carbon::parse($book->pivot->returned_at)->format('d/m/Y') }}
                                @else
                                    <span class="text-danger">Pendente</span>
                                @endif
                            </td>
                            <td>
                                @if(is_null($book->pivot->returned_at))
                                    <form action="{{ route('borrowings.return', $book->pivot->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-warning btn-sm"><i class="bi bi-arrow-return-left"></i> Realizar Devolução</button>
                                    </form>
                                @else
                                    <span class="badge bg-success">Devolvido</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <a href="{{ route('users.index') }}" class="btn btn-secondary mt-4">
        <i class="bi bi-arrow-left"></i> Voltar para a Lista de Usuários
    </a>
</div>
@endsection