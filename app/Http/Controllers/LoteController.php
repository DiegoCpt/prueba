<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function recientes()
        {
            $limite = \Carbon\Carbon::now()->subMonths(18);

            $lotes = Lote::all()->filter(function ($lote) use ($limite) {

                $anio = intval('20' . substr($lote->lote, 0, 2));
                $mes = intval(substr($lote->lote, 2, 2));

                if ($mes < 1 || $mes > 12) return false;

                $fechaLote = \Carbon\Carbon::create($anio, $mes, 1);

                return $fechaLote >= $limite;
            });

            return response()->json($lotes->values());
        }
    public function eliminarConComentario(Request $request, $id)
        {
            $lote = Lote::findOrFail($id);

            $lote->comentarios = $request->comentario;
            $lote->eliminado_por = 'admin';
            $lote->save();

            $lote->delete(); // volvemos al estado anterior funcional

            return response()->json(['success' => true]);
        }
        
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Lote $lote)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lote $lote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lote $lote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lote $lote)
    {
        //
    }
}
