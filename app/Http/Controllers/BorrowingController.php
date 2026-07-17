<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; 

class BorrowingController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $user = User::findOrFail($request->user_id);

        if ($user->debit > 0) {
            return redirect()->route('books.show', $book)
                ->with('error', 'Usuário possui débitos pendentes (R$ ' . number_format($user->debit, 2, ',', '.') . ') e não pode realizar empréstimos.');
        }

        $activeBorrowings = $user->books()->wherePivotNull('returned_at')->count();
        if ($activeBorrowings >= 5) {
            return redirect()->route('books.show', $book)
                ->with('error', 'Este usuário já atingiu o limite máximo de 5 livros emprestados.');
        }

        $isBookBorrowed = $book->users()->wherePivotNull('returned_at')->exists();
        if ($isBookBorrowed) {
            return redirect()->route('books.show', $book)
                ->with('error', 'Este livro já encontra-se emprestado no momento.');
        }
        $user->books()->attach($book->id, [
            'borrowed_at' => now(),
            'returned_at' => null
        ]);

        return redirect()->route('books.show', $book)->with('success', 'Empréstimo registrado com sucesso.');
    }

    public function returnBook($id)
    {
        $now = now();
        
        $borrowing = DB::table('book_user')->where('id', $id)->first();

        if (!$borrowing) {
            return redirect()->back()->with('error', 'Empréstimo não encontrado.');
        }

        $dueDate = Carbon::parse($borrowing->borrowed_at)->addDays(15);
        $fine = 0;

        if ($now->greaterThan($dueDate)) {
            $daysLate = $dueDate->diffInDays($now);
            $fine = $daysLate * 0.50; 
            User::where('id', $borrowing->user_id)->increment('debit', $fine);
        }

        DB::table('book_user')->where('id', $id)->update(['returned_at' => $now]);

        if ($fine > 0) {
            return redirect()->route('books.show', $borrowing->book_id)
                ->with('warning', 'Devolução com atraso. Multa de R$ ' . number_format($fine, 2, ',', '.') . ' aplicada ao usuário.');
        }

        return redirect()->route('books.show', $borrowing->book_id)->with('success', 'Devolução registrada no prazo.');
    }
}