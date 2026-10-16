@if(is_array($value))
    @foreach($value as $key => $child)
        @php
            $inputName = $fieldName.'['.$key.']';
            $label = is_numeric($key) ? (is_array($child) ? ($child['data']['heading'] ?? $child['data']['title'] ?? $child['title'] ?? $child['name'] ?? 'Item '.($key + 1)) : 'Paragraph '.($key + 1)) : ucfirst(str_replace('_', ' ', $key));
        @endphp
        @if(is_array($child))
            <details class="bg-white border border-slate-200 rounded-xl p-4 my-3" @if($level < 1) open @endif><summary class="font-bold text-sm cursor-pointer text-slate-800">{{ $label }} @if(isset($child['type']))<span class="text-xs text-slate-400 font-normal ml-2">{{ $child['type'] }}</span>@endif</summary><div class="mt-4 pl-2 space-y-4">@include('admin.pages.content-fields', ['value' => $child, 'fieldName' => $inputName, 'level' => $level + 1])</div></details>
        @elseif($key === 'enabled')
            <label class="flex gap-2 items-center text-sm"><input type="hidden" name="{{ $inputName }}" value="0"><input type="checkbox" name="{{ $inputName }}" value="1" @checked($child)> Display this section</label>
        @elseif($key === 'type')
            <input type="hidden" name="{{ $inputName }}" value="{{ $child }}">
        @else
            <label class="block text-xs font-semibold text-slate-600">{{ $label }}
            @if(in_array($key, ['description', 'review', 'answer', 'heading', 'subtitle', 'subheading', 'closing', 'trust']) || is_numeric($key) || mb_strlen((string) $child) > 160)
                <textarea name="{{ $inputName }}" rows="{{ mb_strlen((string) $child) > 300 ? 5 : 2 }}" class="block w-full mt-2 p-3 border border-slate-200 rounded-lg text-sm font-normal text-slate-800">{{ $child }}</textarea>
            @else
                <input name="{{ $inputName }}" type="text" value="{{ $child }}" class="block w-full mt-2 p-3 border border-slate-200 rounded-lg text-sm font-normal text-slate-800">
            @endif
            </label>
        @endif
    @endforeach
@endif
