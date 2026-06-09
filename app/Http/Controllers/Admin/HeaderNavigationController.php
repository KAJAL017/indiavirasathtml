<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeaderNavigation;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HeaderNavigationController extends Controller
{
    public function index()
    {
        $items = HeaderNavigation::ordered()->get();
        return view('admin.pages.header_navigations.index', compact('items'));
    }

    public function list(Request $request)
    {
        $query = HeaderNavigation::query();

        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', (bool)(int)$request->status);
        }

        $perPage = $request->get('per_page', 10);
        $items = $query->ordered()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $items->items(),
            'pagination' => [
                'total' => $items->total(),
                'per_page' => $items->perPage(),
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:category,collection,brand,custom_url',
            'title' => 'required|string|max:255',
            'custom_url' => 'nullable|string',
            'image_url' => 'nullable|string',
            'mobile_image_url' => 'nullable|string',
            'badge_text' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
            'status' => 'boolean',
            'open_in_new_tab' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        $item = HeaderNavigation::create($data);

        \App\Models\ActivityLog::log(
            'created',
            'header_navigations',
            "Created header navigation item: {$item->title}",
            ['item_id' => $item->id]
        );

        \Illuminate\Support\Facades\Cache::forget('header_nav_items');

        return response()->json([
            'success' => true,
            'message' => 'Item created successfully',
            'data' => $item
        ]);
    }

    public function show($id)
    {
        $item = HeaderNavigation::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $item
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = HeaderNavigation::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'required|in:category,collection,brand,custom_url',
            'title' => 'required|string|max:255',
            'custom_url' => 'nullable|string',
            'image_url' => 'nullable|string',
            'mobile_image_url' => 'nullable|string',
            'badge_text' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
            'status' => 'boolean',
            'open_in_new_tab' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        $item->update($data);

        \App\Models\ActivityLog::log(
            'updated',
            'header_navigations',
            "Updated header navigation item: {$item->title}",
            ['item_id' => $item->id]
        );

        \Illuminate\Support\Facades\Cache::forget('header_nav_items');

        return response()->json([
            'success' => true,
            'message' => 'Item updated successfully',
            'data' => $item
        ]);
    }

    public function destroy($id)
    {
        $item = HeaderNavigation::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        $title = $item->title;
        $item->delete();

        \App\Models\ActivityLog::log(
            'deleted',
            'header_navigations',
            "Deleted header navigation item: {$title}",
            ['item_id' => $item->id]
        );

        \Illuminate\Support\Facades\Cache::forget('header_nav_items');

        return response()->json([
            'success' => true,
            'message' => 'Item deleted successfully'
        ]);
    }

    public function toggleStatus($id)
    {
        $item = HeaderNavigation::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        $item->status = !$item->status;
        $item->save();

        \Illuminate\Support\Facades\Cache::forget('header_nav_items');

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'data' => $item
        ]);
    }

    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,delete',
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:header_navigations,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $action = $request->action;
        $ids = $request->ids;

        if ($action === 'delete') {
            HeaderNavigation::whereIn('id', $ids)->delete();
        } else {
            HeaderNavigation::whereIn('id', $ids)->update([
                'status' => $action === 'activate'
            ]);
        }

        \Illuminate\Support\Facades\Cache::forget('header_nav_items');

        return response()->json([
            'success' => true,
            'message' => 'Bulk action completed successfully'
        ]);
    }
}
