<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inquiry::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($country = $request->input('country')) {
            $query->where('preferred_country', $country);
        }

        $inquiries = $query->latest()->paginate(15)->withQueryString();

        $counts = [
            'total' => Inquiry::count(),
            'new' => Inquiry::where('status', 'new')->count(),
            'in_progress' => Inquiry::where('status', 'in_progress')->count(),
            'contacted' => Inquiry::where('status', 'contacted')->count(),
            'closed' => Inquiry::where('status', 'closed')->count(),
        ];

        return view('admin.inquiries.index', compact('inquiries', 'counts'));
    }

    public function show(Inquiry $inquiry)
    {
        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,contacted,closed',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $inquiry->update($validated);

        AuditLog::record('inquiry_updated', "Updated status of inquiry #{$inquiry->id} ({$inquiry->name}) to {$inquiry->status}", $inquiry);

        return back()->with('success', 'Inquiry updated successfully.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $id = $inquiry->id;
        $name = $inquiry->name;
        $inquiry->delete();

        AuditLog::record('inquiry_deleted', "Deleted inquiry #{$id} ({$name})");

        return redirect()->route('admin.inquiries.index')->with('success', "Inquiry #{$id} deleted.");
    }

    public function export(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="vihaan_inquiries_' . date('Y-m-d_His') . '.csv"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Date', 'Name', 'Email', 'Phone', 'City', 'Preferred Country', 'Education', 'Intake', 'Status', 'Message', 'Source Page', 'Notes']);

            Inquiry::chunk(100, function ($records) use ($handle) {
                foreach ($records as $row) {
                    fputcsv($handle, [
                        $row->id,
                        $row->created_at->format('Y-m-d H:i:s'),
                        $row->name,
                        $row->email,
                        $row->phone,
                        $row->city,
                        $row->preferred_country,
                        $row->latest_education,
                        $row->preferred_intake,
                        $row->status,
                        $row->message,
                        $row->source_page,
                        $row->admin_notes,
                    ]);
                }
            });

            fclose($handle);
        };

        AuditLog::record('inquiries_exported', 'Exported inquiry leads to CSV file.');

        return response()->stream($callback, 200, $headers);
    }
}
