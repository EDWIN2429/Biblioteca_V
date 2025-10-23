<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Book;

use App\Models\LoanDetail;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $loans = Loan::with(['user', 'loanDetails.book'])
                ->orderByDesc('loan_date')
                ->paginate(10);

            return response()->json([
                'success' => true,
                'data' => $loans
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los préstamos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLoanRequest $request)
    {
        DB::beginTransaction();

        try {
            $books = Book::whereIn('id', $request->book_ids)->get();

            if ($books->count() !== count($request->book_ids)) {
                return response()->json(['message' => 'Algunos libros no existen.'], 404);
            }

            $unavailableBooks = $books->filter(fn($b) => $b->available_copies < 1)->pluck('title')->toArray();

            if (!empty($unavailableBooks)) {
                return response()->json([
                    'message' => 'Algunos libros no están disponibles',
                    'unavailable_books' => $unavailableBooks
                ], 422);
            }

            $loan = Loan::create([
                'user_id' => $request->user_id,
                'loan_date' => $request->loan_date ?? now(),
                'return_date' => $request->return_date ?? now()->addDays(7),
                'status' => Loan::STATUS_ACTIVE
            ]);

            foreach ($books as $book) {
                $loan->loanDetails()->create([
                    'book_id' => $book->id,
                    'returned' => false
                ]);
                $book->decrement('available_copies');
            }

            DB::commit();

            return response()->json([
                'message' => 'Préstamo creado correctamente.',
                'loan' => $loan->load(['user', 'loanDetails.book'])
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al crear el préstamo.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $loan = Loan::with(['user', 'loanDetails.book'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $loan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró el préstamo solicitado',
                'error' => $e->getMessage()
            ], 404);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLoanRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            $loan = Loan::with('loanDetails')->findOrFail($id);

            if ($loan->status !== Loan::STATUS_ACTIVE) {
                return response()->json([
                    'message' => 'Solo se pueden actualizar préstamos activos.'
                ], 422);
            }

            foreach ($request->book_ids as $bookId) {
                $detail = $loan->loanDetails->firstWhere('book_id', $bookId);

                if ($detail && !$detail->returned) {
                    $detail->update([
                        'returned' => true,
                        'return_date_actual' => now()->toDateString(),
                    ]);

                    // Devolver el libro al inventario
                    $book = Book::find($bookId);
                    $book->increment('available_copies');
                }
            }


            

            // Verificar si todos los libros fueron devueltos
            $allReturned = $loan->loanDetails->every(fn($d) => $d->returned);

            if ($allReturned) {
                $loan->update(['status' => Loan::STATUS_RETURNED]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Préstamo actualizado correctamente.',
                'loan' => $loan->fresh(['user', 'loanDetails.book'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al actualizar el préstamo.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        DB::beginTransaction();
        try {
            // Restaurar copias disponibles antes de eliminar
            foreach ($loan->loanDetails as $detail) {
                if (!$detail->returned) {
                    $book = Book::find($detail->book_id);
                    $book->increment('available_copies');
                }
            }


            if ($loan->status === Loan::STATUS_ACTIVE) {
                return response()->json([
                    'message' => 'No puedes eliminar un préstamo activo. Marca todos los libros como devueltos primero.'
                ], 422);
            }

            $loan->delete();

            DB::commit();

            return response()->json([
                'message' => 'Préstamo eliminado correctamente.'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al eliminar el préstamo.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
