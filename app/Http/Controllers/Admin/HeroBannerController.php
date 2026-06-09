<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HeroBannerController extends Controller
{
    public function index()
    {
        $banners = HeroBanner::ordered()->get();
        return view('admin.pages.hero_banners.index', compact('banners'));
    }

    public function list()
    {
        $banners = HeroBanner::ordered()->get();
        return response()->json(['success' => true, 'data' => $banners]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image_url' => 'required|string',
            'mobile_image_url' => 'nullable|string',
            'link_url' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $banner = HeroBanner::create($request->all());
        \Illuminate\Support\Facades\Cache::forget('hero_banners');

        return response()->json(['success' => true, 'message' => 'Banner created', 'data' => $banner]);
    }

    public function show($id)
    {
        $banner = HeroBanner::find($id);
        return response()->json(['success' => (bool)$banner, 'data' => $banner]);
    }

    public function update(Request $request, $id)
    {
        $banner = HeroBanner::find($id);
        if (!$banner) return response()->json(['success' => false, 'message' => 'Not found'], 404);

        $banner->update($request->all());
        \Illuminate\Support\Facades\Cache::forget('hero_banners');
        return response()->json(['success' => true, 'message' => 'Banner updated', 'data' => $banner]);
    }

    public function destroy($id)
    {
        HeroBanner::destroy($id);
        \Illuminate\Support\Facades\Cache::forget('hero_banners');
        return response()->json(['success' => true, 'message' => 'Banner deleted']);
    }

    public function toggleStatus($id)
    {
        $banner = HeroBanner::find($id);
        if ($banner) {
            $banner->status = !$banner->status;
            $banner->save();
            \Illuminate\Support\Facades\Cache::forget('hero_banners');
        }
        return response()->json(['success' => true, 'data' => $banner]);
    }
}
