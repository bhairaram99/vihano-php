<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\RedirectRule;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function index()
    {
        $redirects = RedirectRule::latest()->paginate(20);
        return view('admin.redirects.index', compact('redirects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'source_url' => 'required|string|max:255',
            'target_url' => 'required|string|max:255',
            'status_code' => 'required|in:301,302',
        ]);

        $source = '/' . ltrim(trim($validated['source_url']), '/');
        $target = trim($validated['target_url']);

        if ($source === $target || $source === '/' . ltrim($target, '/')) {
            return back()->with('error', 'Redirect loop detected: Source and target URLs cannot be identical.');
        }

        $rule = RedirectRule::create([
            'source_url' => $source,
            'target_url' => $target,
            'status_code' => (int) $validated['status_code'],
            'is_active' => true,
        ]);

        AuditLog::record('redirect_created', "Created redirect rule: {$rule->source_url} -> {$rule->target_url} ({$rule->status_code})", $rule);

        return back()->with('success', 'Redirect rule added.');
    }

    public function update(Request $request, RedirectRule $redirect)
    {
        $validated = $request->validate([
            'source_url' => 'required|string|max:255',
            'target_url' => 'required|string|max:255',
            'status_code' => 'required|in:301,302',
            'is_active' => 'boolean',
        ]);

        $source = '/' . ltrim(trim($validated['source_url']), '/');
        $target = trim($validated['target_url']);

        if ($source === $target || $source === '/' . ltrim($target, '/')) {
            return back()->with('error', 'Redirect loop detected: Source and target URLs cannot be identical.');
        }

        $redirect->update([
            'source_url' => $source,
            'target_url' => $target,
            'status_code' => (int) $validated['status_code'],
            'is_active' => $request->boolean('is_active'),
        ]);

        AuditLog::record('redirect_updated', "Updated redirect: {$redirect->source_url} -> {$redirect->target_url}", $redirect);

        return back()->with('success', 'Redirect rule updated.');
    }

    public function toggle(RedirectRule $redirect)
    {
        $redirect->update(['is_active' => !$redirect->is_active]);
        $status = $redirect->is_active ? 'enabled' : 'disabled';

        AuditLog::record('redirect_toggled', "Redirect rule {$redirect->source_url} was {$status}.", $redirect);

        return back()->with('success', "Redirect rule {$status}.");
    }

    public function destroy(RedirectRule $redirect)
    {
        $source = $redirect->source_url;
        $redirect->delete();

        AuditLog::record('redirect_deleted', "Deleted redirect rule for {$source}");

        return back()->with('success', 'Redirect rule removed.');
    }
}
