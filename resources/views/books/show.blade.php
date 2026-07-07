@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Detalhes do Livro</h1>
    
    {{-- Bloco de Alertas Atualizado para as Novas Regras de Negócio --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger fw-bold"><i class="bi bi-exclamation-triangle"></i> {{ session('error') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning text-dark fw-bold"><i class="bi bi-cash-coin"></i> {{ session('warning') }}</div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="text-center mb-3">
                <img src="{{ $book->cover_image ? asset('storage/'.$book->cover_image) : asset('images/default-cover.png') }}" class="img-fluid rounded shadow" alt="Capa do Livro">
            </div>
            <div class="card">
                <div class="card-header"><strong>{{ $book->title }}</strong></div>
                <div class="card-body">
                    <p><strong>Autor:</strong> <a href="{{ route('authors.show', $book->author->id) }}">{{ $book->author->name }}</a></p>
                    <p><strong>Páginas:</strong> {{ $book->pages }}</p>
                    <p><strong>Ano:</strong> {{ $book->published_year ?: 'N/A' }}</p>
                    <p><strong>Editora:</strong> <a href="{{ route('publishers.show', $book->publisher->id) }}">{{ $book->publisher->name }}</a></p>
                    <p><strong>Categoria:</strong> <a href="{{ route('categories.show', $book->category->id) }}">{{ $book->category->name }}</a></p>
                </div>
            </div>
            <a href="{{ route('books.index') }}" class="btn btn-secondary mt-3 w-100"><i class="bi bi-arrow-left"></i> Voltar para Lista</a>
        </div>

        <div class="col-md-8">
            
            {{-- Apenas quem gerencia a biblioteca pode realizar novos empréstimos --}}
            @can('manage-library')
            <div class="card mb-4 border-success">
                <div class="card-header bg-success text-white"><i class="bi bi-bookmark-plus"></i> Registrar Empréstimo</div>
                <div class="card-body">
                    <form action="{{ route('books.borrow', $book) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Selecionar Usuário</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="" selected disabled>Escolha um usuário da lista...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Confirmar Empréstimo</button>
                    </form>
                </div>
            </div>
            @endcan

            <div class="card">
                <div class="card-header"><i class="bi bi-clock-history"></i> Histórico de Empréstimos deste Livro</div>
                <div class="card-body p-0">
                    @if($book->users->isEmpty())
                        <div class="p-3">Nenhum empréstimo registrado.</div>
                    @else
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Usuário</th>
                                    <th>Data Retirada</th>
                                    <th>Data Devolução</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($book->users->sortByDesc('pivot.borrowed_at') as $user)
                                <tr>
                                    <td><a href="{{ route('users.show', $user->id) }}">{{ $user->name }}</a></td>
                                    <td>{{ \Carbon\Carbon::parse($user->pivot->borrowed_at)->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($user->pivot->returned_at)
                                            <span class="badge bg-secondary">{{ \Carbon\Carbon::parse($user->pivot->returned_at)->format('d/m/Y H:i') }}</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Em Aberto</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(is_null($user->pivot->returned_at))
                                            {{-- Somente Bibliotecário/Admin pode dar baixa em devoluções --}}
                                            @can('manage-library')
                                                <form action="{{ route('borrowings.return', $user->pivot->id) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button class="btn btn-sm btn-outline-success"><i class="bi bi-box-arrow-in-down"></i> Devolver</button>
                                                </form>
                                            @else
                                                <span class="text-warning fw-bold">Pendente</span>
                                            @endcan
                                        @else
                                            <span class="text-muted"><i class="bi bi-check2-all"></i> Concluído</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection