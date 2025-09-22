<?php

namespace App\Http\Controllers;

use App\Models\Customization;
use App\Http\Requests\StoreCustomizationRequest;
use App\Http\Requests\UpdateCustomizationRequest;
use Illuminate\Http\Request;

class CustomizationController extends Controller
{
    public function index(Request $request)
    {
        // Iniciar una consulta base para el modelo Area
        // $categories = Category::included()->get();
        $customizations=Customization::included()->filter()->get();
        return response()->json($customizations);
    }

   
    public function store(Request $request)
    {
        $customization = Customization::create($request->all());
        return response()->json($customization, 201);
    }

    
    public function show($id)
    {
        return Customization::with(['business'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $customization = Customization::findOrFail($id);
        $customization->update($request->all());
        return response()->json($customization, 200);
    }

    public function destroy($id)
    {
        Customization::destroy($id);
        return response()->json(null, 204);
    }
}
