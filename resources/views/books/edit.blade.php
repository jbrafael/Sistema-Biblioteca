@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Editar Livro</h1>
    <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $book->title) }}" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="pages" class="form-label">Páginas</label>
                <input type="number" class="form-control" id="pages" name="pages" value="{{ old('pages', $book->pages) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="published_year" class="form-label">Ano de Publicação</label>
                <input type="number" class="form-control" id="published_year" name="published_year" value="{{ old('published_year', $book->published_year) }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="author_id" class="form-label">Autor</label>
            <select class="form-select" id="author_id" name="author_id" required>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}" {{ $author->id == $book->author_id ? 'selected' : '' }}>{{ $author->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Categoria</label>
            <select class="form-select" id="category_id" name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $category->id == $book->category_id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="publisher_id" class="form-label">Editora</label>
            <select class="form-select" id="publisher_id" name="publisher_id" required>
                @foreach($publishers as $publisher)
                    <option value="{{ $publisher->id }}" {{ $publisher->id == $book->publisher_id ? 'selected' : '' }}>{{ $publisher->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="cover_image" class="form-label">Atualizar Capa (Opcional)</label>
            @if($book->cover_image)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$book->cover_image) }}" alt="Capa" style="height: 100px;">
                </div>
            @endif
            <input type="file" class="form-control" id="cover_image" name="cover_image" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Atualizar</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection