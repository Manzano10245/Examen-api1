<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Http\Requests\StorePlanRequest;
use App\Http\Requests\UpdatePlanRequest;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        // Iniciar una consulta base para el modelo Area
        // $categories = Category::included()->get();
        $plans=Plan::included()->filter()->get();
        return response()->json($plans);
    }

   
    public function store(Request $request)
    {
        $plan = Plan::create($request->all());
        return response()->json($plan, 201);
    }

    
    public function show($id)
    {
        return Plan::with(['status','businesses'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);
        $plan->update($request->all());
        return response()->json($plan, 200);
    }

    public function destroy($id)
    {
        Plan::destroy($id);
        return response()->json(null, 204);
    }
}
