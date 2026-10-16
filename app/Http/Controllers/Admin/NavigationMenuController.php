<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, NavigationMenu, NavigationMenuItem, Page};
use App\Services\Website;
use Illuminate\Http\Request;
use Illuminate\Validation\{Rule, ValidationException};

class NavigationMenuController extends Controller
{
    public function index()
    {
        return view('admin.menus.index', ['menus' => NavigationMenu::withCount('allItems')->get()]);
    }

    public function edit(NavigationMenu $menu)
    {
        $menu->load('allItems.parent');
        return view('admin.menus.edit', ['menu' => $menu, 'publishedPages' => Page::published()->orderBy('title')->get()]);
    }

    public function storeItem(Request $request, NavigationMenu $menu)
    {
        $validated = $this->validateItem($request, $menu);
        $validated['menu_id'] = $menu->id;
        $validated['sort_order'] ??= ($menu->allItems()->max('sort_order') ?? 0) + 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        NavigationMenuItem::create($validated);
        AuditLog::record('menu_item_created', 'Added menu item '.$validated['title'], $menu);
        return back()->with('success', 'Menu item added.');
    }

    public function updateItem(Request $request, NavigationMenuItem $item)
    {
        $validated = $this->validateItem($request, $item->menu, $item);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] ??= $item->sort_order;
        $item->update($validated);
        AuditLog::record('menu_item_updated', 'Updated menu item '.$item->title, $item->menu);
        return back()->with('success', 'Menu item updated. The website navigation now uses your changes.');
    }

    private function validateItem(Request $request, NavigationMenu $menu, ?NavigationMenuItem $item = null): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100', 'url' => ['required', 'string', 'max:255', function ($attribute, $value, $fail) {
                if (Website::url($value) === '#' && $value !== '#') $fail('Use a local path or a valid http/https, email, or phone link.');
            }],
            'target' => 'required|in:_self,_blank',
            'parent_id' => ['nullable', Rule::exists('navigation_menu_items', 'id')->where('menu_id', $menu->id)],
            'sort_order' => 'nullable|integer|min:0', 'is_active' => 'sometimes|boolean',
        ]);
        $validated['parent_id'] = $request->has('parent_id') ? ($validated['parent_id'] ?? null) : $item?->parent_id;
        $parent = $validated['parent_id'];
        $seen = $item ? [$item->id] : [];
        $depth = 0;
        while ($parent) {
            if (in_array((int) $parent, $seen, true) || ++$depth > 2) {
                throw ValidationException::withMessages(['parent_id' => 'Choose a parent without cycles. Menus support three levels.']);
            }
            $seen[] = (int) $parent;
            $parent = NavigationMenuItem::findOrFail($parent)->parent_id;
        }
        if ($item) {
            $subtree = function ($id, $level = 0) use (&$subtree) {
                $children = NavigationMenuItem::where('parent_id', $id)->pluck('id');
                return $children->isEmpty() ? $level : $children->map(fn ($child) => $subtree($child, $level + 1))->max();
            };
            if ($depth + $subtree($item->id) > 2) {
                throw ValidationException::withMessages(['parent_id' => 'This move would exceed the three-level menu limit.']);
            }
        }
        return $validated;
    }

    public function destroyItem(NavigationMenuItem $item)
    {
        $menu = $item->menu;
        $title = $item->title;
        $item->delete();
        AuditLog::record('menu_item_deleted', 'Deleted menu item '.$title, $menu);
        return back()->with('success', 'Menu item removed.');
    }
}
