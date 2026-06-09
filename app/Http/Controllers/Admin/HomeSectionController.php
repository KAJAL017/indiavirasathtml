<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSection;
use App\Models\Collection;
use Illuminate\Http\Request;

class HomeSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sections = HomeSection::with('collection')->ordered()->get();
        $collections = Collection::active()->ordered()->get();
        return view('admin.pages.home_sections.index', compact('sections', 'collections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'type' => 'required|string',
            'collection_id' => 'nullable|exists:collections,id',
            'banner_url' => 'nullable|string',
            'mobile_banner_url' => 'nullable|string',
            'link_url' => 'nullable|string',
            'content' => 'nullable|array',
            'sort_order' => 'integer',
            'status' => 'boolean',
        ]);

        HomeSection::create($data);
        \Illuminate\Support\Facades\Cache::forget('home_sections');

        return response()->json(['success' => true, 'message' => 'Section created successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $section = HomeSection::findOrFail($id);
        return response()->json(['success' => true, 'data' => $section]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $section = HomeSection::findOrFail($id);
        
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'type' => 'required|string',
            'collection_id' => 'nullable|exists:collections,id',
            'banner_url' => 'nullable|string',
            'mobile_banner_url' => 'nullable|string',
            'link_url' => 'nullable|string',
            'content' => 'nullable|array',
            'sort_order' => 'integer',
            'status' => 'boolean',
        ]);

        $section->update($data);
        \Illuminate\Support\Facades\Cache::forget('home_sections');

        return response()->json(['success' => true, 'message' => 'Section updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $section = HomeSection::findOrFail($id);
        $section->delete();
        \Illuminate\Support\Facades\Cache::forget('home_sections');

        return response()->json(['success' => true, 'message' => 'Section deleted successfully']);
    }

    /**
     * Toggle status
     */
    public function toggleStatus($id)
    {
        $section = HomeSection::findOrFail($id);
        $section->status = !$section->status;
        $section->save();
        \Illuminate\Support\Facades\Cache::forget('home_sections');

        return response()->json(['success' => true, 'data' => $section]);
    }
}
