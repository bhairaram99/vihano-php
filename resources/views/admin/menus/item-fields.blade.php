<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <label class="text-xs font-semibold">Label<input type="text" name="title" value="{{ $item?->title }}" maxlength="100" required class="w-full block mt-2 p-3 border rounded-lg text-sm"></label>
    <label class="text-xs font-semibold">Link URL<input type="text" name="url" value="{{ $item?->url }}" maxlength="255" required placeholder="/about-us" class="w-full block mt-2 p-3 border rounded-lg text-sm"></label>
    <label class="text-xs font-semibold">Parent group<select name="parent_id" class="w-full block mt-2 p-3 border rounded-lg text-sm"><option value="">Top-level item</option>@foreach($menu->allItems as $parent)@if($parent->id !== $item?->id)<option value="{{ $parent->id }}" @selected($item?->parent_id === $parent->id)>{{ $parent->title }}{{ $parent->parent ? ' ('.$parent->parent->title.')' : '' }}</option>@endif @endforeach</select></label>
    <label class="text-xs font-semibold">Order<input type="number" name="sort_order" min="0" value="{{ $item?->sort_order ?? 0 }}" class="w-full block mt-2 p-3 border rounded-lg text-sm"></label>
    <label class="text-xs font-semibold">Open link<select name="target" class="w-full block mt-2 p-3 border rounded-lg text-sm"><option value="_self">Same tab</option><option value="_blank" @selected($item?->target === '_blank')>New tab</option></select></label>
    <label class="text-sm flex items-center gap-2"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked($item?->is_active ?? true)> Visible on the website</label>
</div>
