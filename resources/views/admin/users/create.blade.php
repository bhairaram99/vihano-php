@extends('layouts.admin')

@section('title', 'Add Administrator')
@section('page_title', 'Create Administrator Account')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 p-8 shadow-sm">
    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Full Name *</label>
            <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="e.g. Foram Patel" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">
            @error('name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Address *</label>
            <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="foram@vihaanoverseas.com" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">
            @error('email') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="role" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Role & Permissions *</label>
            <select name="role" id="role" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-sky-500 outline-none">
                @foreach($roles as $val => $label)
                    <option value="{{ $val }}" {{ old('role') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password *</label>
            <input type="password" name="password" id="password" required placeholder="Minimum 8 characters with numbers, symbols, mixed case" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">
            <span class="text-[11px] text-slate-400 mt-1 block">Password must be at least 8 characters and include uppercase, lowercase, numbers, and symbols.</span>
            @error('password') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_active" id="is_active" value="1" checked class="rounded text-sky-600">
            <label for="is_active" class="text-xs font-bold text-slate-800">Account is Active and permitted to log in</label>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-800">Cancel</a>
            <button type="submit" class="bg-sky-600 hover:bg-sky-500 text-white font-bold py-2.5 px-6 rounded-xl text-xs shadow-sm">
                Create Administrator
            </button>
        </div>
    </form>
</div>
@endsection
