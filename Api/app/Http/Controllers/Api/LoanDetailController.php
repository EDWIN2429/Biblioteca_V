<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoanDetail;
use Illuminate\Http\Request;

class LoanDetailController extends Controller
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
            $loanDetails = LoanDetail::with(['loan.user', 'book'])
                ->paginate(10);

            return response()->json([
                'success' => true,
                'data' => $loanDetails
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los detalles de préstamos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'loan_id' => 'required|exists:loans,id',
                'book_id' => 'required|exists:books,id',
            ]);

            $loanDetail = LoanDetail::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Detalle de préstamo creado correctamente.',
                'data' => $loanDetail->load(['loan.user', 'book'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el detalle de préstamo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(LoanDetail $loanDetail)
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $loanDetail->load(['loan.user', 'book'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Detalle de préstamo no encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LoanDetail $loanDetail)
    {
        try {
            $request->validate([
                'returned' => 'sometimes|boolean',
                'return_date_actual' => 'nullable|date',
            ]);

            $loanDetail->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Detalle de préstamo actualizado correctamente.',
                'data' => $loanDetail->load(['loan.user', 'book'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el detalle de préstamo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LoanDetail $loanDetail)
    {
        try {
            $loanDetail->delete();

            return response()->json([
                'success' => true,
                'message' => 'Detalle de préstamo eliminado correctamente.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el detalle de préstamo',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
