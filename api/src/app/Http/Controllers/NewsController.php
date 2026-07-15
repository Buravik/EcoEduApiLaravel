<?php

namespace App\Http\Controllers;

use App\Http\Resources\NewsDetailResource;
use App\Http\Resources\NewsResource;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query  = News::query();
        if ($request->has('lang') && $request->input('lang') !== '') {
            $langCode = $request->input('lang');
            $query->whereHas('language', fn($q)=>$q->where('code', $langCode));
        }
        $news = $query->paginate(20);
        return NewsResource::collection($news);
    }

    public function show(News $news)
    {
        return new NewsDetailResource($news);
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
//    public function show(string $id)
//    {
//        //
//    }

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
