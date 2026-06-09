<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeReel;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeReelController extends Controller
{
    public function index()
    {
        $reels = HomeReel::with('product')->ordered()->get();
        $products = Product::where('status', 'active')->orderBy('name')->get(['id', 'name']);
        
        return view('admin.pages.home_reels.index', compact('reels', 'products'));
    }

    public function list()
    {
        $reels = HomeReel::with('product')->ordered()->get();
        return response()->json(['success' => true, 'data' => $reels]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'video_url' => 'required|string',
            'product_id' => 'required|integer|exists:products,id',
            'sort_order' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $reel = HomeReel::create($request->all());
        \Illuminate\Support\Facades\Cache::forget('home_reels');

        return response()->json(['success' => true, 'message' => 'Reel created', 'data' => $reel]);
    }

    public function show($id)
    {
        $reel = HomeReel::with('product')->find($id);
        return response()->json(['success' => (bool)$reel, 'data' => $reel]);
    }

    public function update(Request $request, $id)
    {
        $reel = HomeReel::find($id);
        if (!$reel) return response()->json(['success' => false, 'message' => 'Not found'], 404);

        $validator = Validator::make($request->all(), [
            'video_url' => 'required|string',
            'product_id' => 'required|integer|exists:products,id',
            'sort_order' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $reel->update($request->all());
        \Illuminate\Support\Facades\Cache::forget('home_reels');
        return response()->json(['success' => true, 'message' => 'Reel updated', 'data' => $reel]);
    }

    public function destroy($id)
    {
        HomeReel::destroy($id);
        \Illuminate\Support\Facades\Cache::forget('home_reels');
        return response()->json(['success' => true, 'message' => 'Reel deleted']);
    }

    public function toggleStatus($id)
    {
        $reel = HomeReel::find($id);
        if ($reel) {
            $reel->status = !$reel->status;
            $reel->save();
            \Illuminate\Support\Facades\Cache::forget('home_reels');
        }
        return response()->json(['success' => true, 'data' => $reel]);
    }
}
