<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Http\Requests\StoreAgendaRequest;
use App\Http\Requests\UpdateAgendaRequest;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    
    public function index(Request $request)
    {
        // Iniciar una consulta base para el modelo Area
        // $categories = Category::included()->get();
        // $categories = Category::included()->filter()->get();
        // $agendas=Agenda::included()->filter()->sort()->getOrPaginate();
        $agendas=Agenda::included()->filter()->get();
        return response()->json($agendas);
    }

   
    public function store(Request $request)
    {
        $agenda = Agenda::create($request->all());
        return response()->json($agenda, 201);
    }

    
    public function show($id)
    {
        return Agenda::with(['business', 'user'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $agenda = Agenda::findOrFail($id);
        $agenda->update($request->all());
        return response()->json($agenda, 200);
    }

    public function destroy($id)
    {
        Agenda::destroy($id);
        return response()->json(null, 204);
    }
}
