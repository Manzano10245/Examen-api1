<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Http\Requests\StoreBusinessRequest;
use App\Http\Requests\UpdateBusinessRequest;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index(Request $request)
    {
        // Iniciar una consulta base para el modelo Area
        // $categories = Category::included()->get();
        $businesses=Business::included()->filter()->get();
        return response()->json($businesses);
    }

   
    public function store(Request $request)
    {
        $business = Business::create($request->all());
        return response()->json($business, 201);
    }

    
    public function show($id)
    {
        return Business::with(['agendas','appointments','services','users','status','plan','customizations','category'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $business = Business::findOrFail($id);
        $business->update($request->all());
        return response()->json($business, 200);
    }

    public function destroy($id)
    {
        Business::destroy($id);
        return response()->json(null, 204);
    }
}
