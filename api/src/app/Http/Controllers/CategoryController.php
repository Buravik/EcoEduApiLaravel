<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Resources\CategoryResource;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
//    public function index()
//    {
//        $categories = Category::with('translations')->get();
//        return CategoryResource::collection($categories);
//    }

    public function index(Request $request)
    {
        $section_id = $request->query('section_id');
        $query = Category::with('translations');
        if ($section_id) {
            $query->where('section_id', $section_id);
        }
        $categories = $query->get();
        return CategoryResource::collection($categories);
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
    public function show(string $id)
    {
        //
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
