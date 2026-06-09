<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::withCount('allItems')->get();
        return view('admin.pages.menus.index', compact('menus'));
    }

    public function show($id)
    {
        $menu = Menu::with(['items' => function($q) {
            $q->with('children')->orderBy('sort_order');
        }])->findOrFail($id);
        
        return view('admin.pages.menus.show', compact('menu'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|unique:menus,location',
            'status' => 'boolean'
        ]);

        Menu::create($data);
        \Cache::forget('menus');

        return response()->json(['success' => true, 'message' => 'Menu created successfully']);
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|unique:menus,location,' . $id,
            'status' => 'boolean'
        ]);

        $menu->update($data);
        \Cache::forget('menus');

        return response()->json(['success' => true, 'message' => 'Menu updated successfully']);
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        \Cache::forget('menus');

        return response()->json(['success' => true, 'message' => 'Menu deleted successfully']);
    }
}
