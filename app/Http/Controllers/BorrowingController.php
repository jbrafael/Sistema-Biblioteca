<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    // Registra um novo empréstimo
public function store(Request $request, Book $book)
{
    $request->validate(['user_id' => 'required|exists:users,id']);
    $user = User::findOrFail($request->user_id);

    // REGRA 4: Usuário com débitos não pode emprestar
    if ($user->debit > 0) {
        return redirect()->route('books.show', $book)
            ->with('error', 'Usuário possui débitos pendentes (R$ ' . number_format($user->debit, 2, ',', '.') . ') e não pode realizar novos empréstimos.');
    }

    // REGRA 3: Limite de 5 livros simultâneos
    $activeBorrowings = $user->books()->wherePivotNull('returned_at')->count();
    if ($activeBorrowings >= 5) {
        return redirect()->route('books.show', $book)
            ->with('error', 'Este usuário já atingiu o limite máximo de 5 livros emprestados.');
    }

    // REGRA 2: Livro já está emprestado e não devolvido?
    $isBookBorrowed = $book->users()->wherePivotNull('returned_at')->exists();
    if ($isBookBorrowed) {
        return redirect()->route('books.show', $book)
            ->with('error', 'Este livro já encontra-se emprestado no momento.');
    }

    Borrowing::create([
        'user_id' => $user->id,
        'book_id' => $book->id,
        'borrowed_at' => now(),
    ]);

    return redirect()->route('books.show', $book)->with('success', 'Empréstimo registrado com sucesso.');
}

public function returnBook(Borrowing $borrowing)
{
    $now = now();
    
    // REGRA 4: Cálculo da multa (15 dias de prazo)
    $dueDate = Carbon::parse($borrowing->borrowed_at)->addDays(15);
    $fine = 0;

    if ($now->greaterThan($dueDate)) {
        $daysLate = $dueDate->diffInDays($now);
        $fine = $daysLate * 0.50; // R$ 0,50 por dia de atraso
        
        // Adiciona a multa na conta do usuário
        $borrowing->user()->increment('debit', $fine);
    }

    $borrowing->update(['returned_at' => $now]);

    if ($fine > 0) {
        return redirect()->route('books.show', $borrowing->book_id)
            ->with('warning', 'Devolução realizada com atraso. Multa de R$ ' . number_format($fine, 2, ',', '.') . ' aplicada ao usuário.');
    }

    return redirect()->route('books.show', $borrowing->book_id)->with('success', 'Devolução registrada no prazo.');
}
}

