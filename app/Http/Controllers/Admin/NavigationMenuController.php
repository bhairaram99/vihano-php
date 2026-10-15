<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\NavigationMenu;
use App\Models\NavigationMenuItem;
use App\Models\Page;
use Illuminate\Http\Request;

class NavigationMenuController extends Controller
{
    public function index()
    {
        $menus = NavigationMenu::withCount('allItems')->get();
        return view('admin.menus.index', compact('menus'));
    }

    public function edit(NavigationMenu $menu)
    {
        $menu->load(['allItems.children']);
        $publishedPages = Page::published()->orderBy('title')->get();
        return view('admin.menus.edit', compact('menu', 'publishedPages'));
    }

    public function storeItem(Request $request, NavigationMenu $menu)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'url' => 'required|string|max:255',
            'target' => 'required|in:_self,_blank',
            'parent_id' => 'nullable|exists:navigation_menu_items,id',
            'sort_order' => 'nullable|integer',
        ]);

        $max = $menu->allItems()->max('sort_order') ?? 0;
        $validated['menu_id'] = $menu->id;
        $validated['sort_order'] = $validated['sort_order'] ?? ($max + 1);
        $validated['is_active'] = true;

        $item = NavigationMenuItem::create($validated);

        AuditLog::record('menu_item_created', "Added menu item '{$item->title}' to menu '{$menu->name}'", $menu);

        return back()->with('success', 'Menu item added successfully.');
    }

    public function updateItem(Request $request, NavigationMenuItem $item)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'url' => 'required|string|max:255',
            'target' => 'required|in:_self,_blank',
            'sort_order' => 'required|integer',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $item->update($validated);

        AuditLog::record('menu_item_updated', "Updated menu item '{$item->title}'", $item->menu);

        return back()->with('success', 'Menu item updated.');
    }

    public function destroyItem(NavigationMenuItem $item)
    {
        $menu = $item->menu;
        $title = $item->title;
        $item->delete();

        AuditLog::record('menu_item_deleted', "Deleted menu item '{$title}' from {$menu->name}", $menu);

        return back()->with('success', "Menu item '{$title}' removed.");
    }
}
