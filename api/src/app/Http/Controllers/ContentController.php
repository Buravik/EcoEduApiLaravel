<?php

namespace App\Http\Controllers;

use App\Http\Resources\ContentDetailResource;
use Illuminate\Http\Request;
use App\Models\Content;
use App\Http\Resources\ContentResource;

class ContentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Content::query();
        $sectionId = $request->query('section_id');
        if ($request->has('lang') && $request->input('lang') !== '') {
            $langCode = $request->input('lang');
            $query->whereHas('language', fn($q) => $q->where('code', $langCode));
        }
        if ($sectionId) {
            $query->where('section_id', $sectionId);
        }
        $contents = $query->paginate(20);
        return ContentResource::collection($contents);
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
    public function show(Content $content)
    {
        return new ContentDetailResource($content);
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
