<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrganismDetailResource;
use Illuminate\Http\Request;
use App\Models\Organism;
use App\Http\Resources\OrganismResource;
class OrganismController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $category_id = $request->query('category_id');
        $query = Organism::with(['translations','criterion']);
        if ($category_id) {
            $query->where('category_id', $category_id);
        }
        $organisms = $query->get();
        return OrganismResource::collection($organisms);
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
    public function show(Organism $organism)
    {
        return new OrganismDetailResource($organism);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
