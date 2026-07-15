<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReserveDetailResource;
use Illuminate\Http\Request;
use App\Models\Reserve;
use App\Http\Resources\ReserveResource;
class ReserveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reserves = Reserve::with('translations')->get();
        return ReserveResource::collection($reserves);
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
    public function show(Reserve $reserve)
    {
        return new ReserveDetailResource($reserve);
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
