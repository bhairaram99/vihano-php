@extends('layouts.admin')

@section('title', 'Inquiry from ' . $inquiry->name)
@section('page_title', 'Inquiry Details: ' . $inquiry->name)

@section('content')
<div class="space-y-6 max-w-4xl">

    <div class="flex items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center gap-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                {{ $inquiry->status === 'new' ? 'bg-rose-100 text-rose-700' : ($inquiry->status === 'in_progress' ? 'bg-amber-100 text-amber-700' : ($inquiry->status === 'contacted' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700')) }}">
                Status: {{ str_replace('_', ' ', $inquiry->status) }}
            </span>
            <span class="text-xs text-slate-400">Received {{ $inquiry->created_at->format('M d, Y H:i:s') }} ({{ $inquiry->created_at->diffForHumans() }})</span>
        </div>

        <a href="{{ route('admin.inquiries.index') }}" class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
            &larr; Back to Inquiries
        </a>
    </div>

    <!-- Student Profile & Submission Data -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Personal Contact Info -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Student Information</h2>
            
            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-slate-400 uppercase font-bold text-[10px] block">Full Name</span>
                    <span class="font-bold text-slate-900 text-sm">{{ $inquiry->name }}</span>
                </div>
                <div>
                    <span class="text-slate-400 uppercase font-bold text-[10px] block">Email Address</span>
                    <a href="mailto:{{ $inquiry->email }}" class="text-sky-600 font-semibold hover:underline">{{ $inquiry->email }}</a>
                </div>
                <div>
                    <span class="text-slate-400 uppercase font-bold text-[10px] block">Phone Number</span>
                    <a href="tel:{{ $inquiry->phone }}" class="text-sky-600 font-bold hover:underline">{{ $inquiry->phone }}</a>
                </div>
                <div>
                    <span class="text-slate-400 uppercase font-bold text-[10px] block">City</span>
                    <span class="font-medium text-slate-700">{{ $inquiry->city ?: 'Not provided' }}</span>
                </div>
            </div>
        </div>

        <!-- Academic & Destination Preferences -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Academic & Study Abroad Preference</h2>
            
            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-slate-400 uppercase font-bold text-[10px] block">Preferred Country</span>
                    <span class="font-bold text-sky-700 text-sm">{{ $inquiry->preferred_country ?: 'General Guidance' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 uppercase font-bold text-[10px] block">Latest Education Level</span>
                    <span class="font-medium text-slate-700">{{ $inquiry->latest_education ?: 'Not provided' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 uppercase font-bold text-[10px] block">Preferred Intake</span>
                    <span class="font-medium text-slate-700">{{ $inquiry->preferred_intake ?: 'Not provided' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 uppercase font-bold text-[10px] block">Source Page</span>
                    <span class="font-mono text-slate-500 truncate block">{{ $inquiry->source_page ?: 'Homepage' }}</span>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($inquiry->message))
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-2">
            <h2 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Student's Message / Notes</h2>
            <p class="text-slate-700 text-sm leading-relaxed p-4 bg-slate-50 rounded-xl border border-slate-100">
                {{ $inquiry->message }}
            </p>
        </div>
    @endif

    <!-- Counselor Status Update & Internal Notes -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Counselor Follow-up & Status Update</h2>

        <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Follow-up Status *</label>
                    <select name="status" id="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs bg-white focus:border-sky-500 outline-none">
                        <option value="new" {{ old('status', $inquiry->status) === 'new' ? 'selected' : '' }}>New (Pending Action)</option>
                        <option value="in_progress" {{ old('status', $inquiry->status) === 'in_progress' ? 'selected' : '' }}>In Progress (Under Review)</option>
                        <option value="contacted" {{ old('status', $inquiry->status) === 'contacted' ? 'selected' : '' }}>Contacted (Called / WhatsApp sent)</option>
                        <option value="closed" {{ old('status', $inquiry->status) === 'closed' ? 'selected' : '' }}>Closed (Enrolled / Completed)</option>
                    </select>
                </div>

                <div class="text-xs text-slate-400 flex items-center pt-5">
                    <span>Updating status keeps team members aligned on follow-up progression.</span>
                </div>
            </div>

            <div>
                <label for="admin_notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Internal Counselor Notes</label>
                <textarea name="admin_notes" id="admin_notes" rows="4" placeholder="Record student profile summary, phone conversation notes, target universities, or follow-up schedule..." class="w-full p-4 rounded-xl border border-slate-200 text-xs focus:border-sky-500 outline-none">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-sky-600 hover:bg-sky-500 text-white font-bold py-2.5 px-6 rounded-xl text-xs shadow-sm">
                    Save Notes & Update Status
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
