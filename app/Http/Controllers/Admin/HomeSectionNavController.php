<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSectionNav;
use App\Models\Category;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeSectionNavController extends Controller
{
    public function index()
    {
        $items = HomeSectionNav::ordered()->get();
        $categories = Category::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $collections = Collection::active()->orderBy('name')->get(['id', 'name']);
        $brands = \App\Models\Brand::active()->orderBy('name')->get(['id', 'name']);
        
        return view('admin.pages.home_section_nav.index', compact('items', 'categories', 'collections', 'brands'));
    }

    public function list(Request $request)
    {
        $query = HomeSectionNav::with(['category', 'collection', 'brand']);

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', (bool)(int)$request->status);
        }

        // Pagination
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
            'type' => 'required|in:category,collection,brand,featured_products,bestseller,sale,new_arrivals,custom_url',
            'title' => 'nullable|string|max:255',
            'linked_id' => 'nullable|integer',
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

        if (empty($data['title'])) {
            if ($data['type'] === 'category' && !empty($data['linked_id'])) {
                $data['title'] = \App\Models\Category::find($data['linked_id'])?->name ?? 'Category';
            } elseif ($data['type'] === 'collection' && !empty($data['linked_id'])) {
                $data['title'] = \App\Models\Collection::find($data['linked_id'])?->name ?? 'Collection';
            } elseif ($data['type'] === 'brand' && !empty($data['linked_id'])) {
                $data['title'] = \App\Models\Brand::find($data['linked_id'])?->name ?? 'Brand';
            } elseif ($data['type'] === 'custom_url') {
                return response()->json(['success' => false, 'errors' => ['title' => ['Title is required for custom links']]], 422);
            } else {
                $data['title'] = ucwords(str_replace('_', ' ', $data['type']));
            }
        }

        $item = HomeSectionNav::create($data);

        // Log activity
        \App\Models\ActivityLog::log(
            'created',
            'home_section_navs',
            "Created home navigation item: {$item->title}",
            ['item_id' => $item->id]
        );

        \Illuminate\Support\Facades\Cache::forget('home_nav_items');

        return response()->json([
            'success' => true,
            'message' => 'Item created successfully',
            'data' => $item->load(['category', 'collection', 'brand'])
        ]);
    }

    public function show($id)
    {
        $item = HomeSectionNav::with(['category', 'collection'])->find($id);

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
        $item = HomeSectionNav::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'required|in:category,collection,brand,featured_products,bestseller,sale,new_arrivals,custom_url',
            'title' => 'nullable|string|max:255',
            'linked_id' => 'nullable|integer',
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

        if (empty($data['title'])) {
            if ($data['type'] === 'category' && !empty($data['linked_id'])) {
                $data['title'] = \App\Models\Category::find($data['linked_id'])?->name ?? 'Category';
            } elseif ($data['type'] === 'collection' && !empty($data['linked_id'])) {
                $data['title'] = \App\Models\Collection::find($data['linked_id'])?->name ?? 'Collection';
            } elseif ($data['type'] === 'brand' && !empty($data['linked_id'])) {
                $data['title'] = \App\Models\Brand::find($data['linked_id'])?->name ?? 'Brand';
            } elseif ($data['type'] === 'custom_url') {
                return response()->json(['success' => false, 'errors' => ['title' => ['Title is required for custom links']]], 422);
            } else {
                $data['title'] = ucwords(str_replace('_', ' ', $data['type']));
            }
        }

        $item->update($data);

        // Log activity
        \App\Models\ActivityLog::log(
            'updated',
            'home_section_navs',
            "Updated home navigation item: {$item->title}",
            ['item_id' => $item->id]
        );

        \Illuminate\Support\Facades\Cache::forget('home_nav_items');

        return response()->json([
            'success' => true,
            'message' => 'Item updated successfully',
            'data' => $item->load(['category', 'collection', 'brand'])
        ]);
    }

    public function destroy($id)
    {
        $item = HomeSectionNav::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        // Log activity before deletion
        \App\Models\ActivityLog::log(
            'deleted',
            'home_section_navs',
            "Deleted home navigation item: {$item->title}",
            ['item_id' => $item->id]
        );

        $item->delete();

        \Illuminate\Support\Facades\Cache::forget('home_nav_items');

        return response()->json([
            'success' => true,
            'message' => 'Item deleted successfully'
        ]);
    }

    public function toggleStatus($id)
    {
        $item = HomeSectionNav::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        $item->status = !$item->status;
        $item->save();

        \Illuminate\Support\Facades\Cache::forget('home_nav_items');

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
            'ids.*' => 'exists:home_section_navs,id'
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
            HomeSectionNav::whereIn('id', $ids)->delete();
        } else {
            HomeSectionNav::whereIn('id', $ids)->update([
                'status' => $action === 'activate'
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bulk action completed successfully'
        ]);
    }
}
