<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;

class PageSectionController extends Controller
{
    public function index(Page $page)
    {
        if ($page->template === 'managed') {
            return redirect()->route('admin.pages.content.edit', $page);
        }
        $sections = $page->sections()->orderBy('sort_order')->get();
        return view('admin.pages.sections', compact('page', 'sections'));
    }

    public function store(Request $request, Page $page)
    {
        $validated = $request->validate([
            'section_type' => 'required|string|max:50',
            'section_title' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $maxOrder = $page->sections()->max('sort_order') ?? 0;
        $order = $validated['sort_order'] ?? ($maxOrder + 1);

        $defaultData = match ($validated['section_type']) {
            'hero' => [
                'tagline' => 'Go Beyond the Dreams!',
                'heading' => 'Leading Study-abroad Consultant',
                'description' => 'Comprehensive education consulting and test prep.',
                'button_text' => 'Get Started',
                'button_url' => '#consultation-form',
                'bg_image' => 'assets/home/Slider-BG.jpg',
            ],
            'text_image' => [
                'heading' => 'Section Heading',
                'subheading' => 'Subtitle',
                'content' => 'Enter content description here.',
                'image' => 'assets/home/Study-abroad-min.png',
                'image_position' => 'right',
            ],
            'cta_banner' => [
                'heading' => 'Ready to Start Your Journey?',
                'subheading' => 'Book your free consultation session today.',
                'button_text' => 'Contact Us Now',
                'button_url' => '#consultation-form',
            ],
            'stats_counter' => [
                'stats' => [
                    ['number' => '5200+', 'label' => 'Visa Approvals', 'icon' => 'passport'],
                    ['number' => '10+', 'label' => 'Years of Experience', 'icon' => 'calendar'],
                    ['number' => '14200+', 'label' => 'Students Success', 'icon' => 'academic-cap'],
                    ['number' => '97%', 'label' => 'Success Rate', 'icon' => 'chart-bar'],
                ],
            ],
            'faqs' => [
                'heading' => 'Frequently Asked Questions',
                'faqs' => [
                    ['question' => 'Sample Question?', 'answer' => 'Sample Answer.'],
                ],
            ],
            default => [],
        };

        $section = $page->sections()->create([
            'section_type' => $validated['section_type'],
            'section_title' => $validated['section_title'] ?: ucfirst(str_replace('_', ' ', $validated['section_type'])),
            'sort_order' => $order,
            'is_active' => true,
            'data' => $defaultData,
        ]);

        AuditLog::record('section_created', "Added {$section->section_type} section to page {$page->title}", $page);

        return redirect()->route('admin.pages.sections.index', $page)->with('success', 'New section added.');
    }

    public function update(Request $request, PageSection $section)
    {
        $validated = $request->validate([
            'section_title' => 'required|string|max:255',
            'is_active' => 'boolean',
            'data' => 'nullable|array',
        ]);

        $section->update([
            'section_title' => $validated['section_title'],
            'is_active' => $request->boolean('is_active'),
            'data' => $validated['data'] ?? $section->data,
        ]);

        AuditLog::record('section_updated', "Updated section: {$section->section_title} on page {$section->page->title}", $section->page);

        return back()->with('success', 'Section updated successfully.');
    }

    public function reorder(Request $request, Page $page)
    {
        $order = $request->validate([
            'orders' => 'required|array',
            'orders.*' => 'integer',
        ])['orders'];

        foreach ($order as $id => $pos) {
            $page->sections()->where('id', $id)->update(['sort_order' => $pos]);
        }

        return response()->json(['success' => true]);
    }

    public function destroy(PageSection $section)
    {
        $page = $section->page;
        $title = $section->section_title;
        $section->delete();

        AuditLog::record('section_deleted', "Deleted section {$title} from page {$page->title}", $page);

        return back()->with('success', 'Section removed.');
    }
}
