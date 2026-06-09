<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'parent_id' => 'nullable|exists:menu_items,id',
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'target' => 'required|string|in:_self,_blank',
            'sort_order' => 'integer',
        ]);

        MenuItem::create($data);
        \Cache::forget('menus');

        return response()->json(['success' => true, 'message' => 'Menu item added successfully']);
    }

    public function update(Request $request, $id)
    {
        $item = MenuItem::findOrFail($id);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'target' => 'required|string|in:_self,_blank',
            'sort_order' => 'integer',
        ]);

        $item->update($data);
        \Cache::forget('menus');

        return response()->json(['success' => true, 'message' => 'Menu item updated successfully']);
    }

    public function destroy($id)
    {
        $item = MenuItem::findOrFail($id);
        $item->delete();
        \Cache::forget('menus');

        return response()->json(['success' => true, 'message' => 'Menu item deleted successfully']);
    }

    public function reorder(Request $request)
    {
        $items = $request->input('items');
        foreach ($items as $item) {
            MenuItem::where('id', $item['id'])->update([
                'sort_order' => $item['sort_order'],
                'parent_id' => $item['parent_id'] ?? null
            ]);
        }
        \Cache::forget('menus');
        return response()->json(['success' => true]);
    }
}
