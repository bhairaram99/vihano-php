<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Page, PageRevision};
use App\Services\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Validator};
use Illuminate\Validation\{Rule, ValidationException};

class PageContentController extends Controller
{
    public function edit(Page $page)
    {
        return view('admin.pages.content', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate(['mode' => 'required|in:fields,json', 'content_raw' => 'nullable|string|max:500000']);
        $content = $request->input('mode') === 'json'
            ? json_decode($request->input('content_raw', ''), true)
            : $request->input('content', []);
        if (!is_array($content)) {
            throw ValidationException::withMessages(['content_raw' => 'Enter a valid JSON content object.']);
        }
        Validator::make(['content' => $content], [
            'content' => 'required|array', 'content.blocks' => 'required|array|max:40',
            'content.blocks.*.type' => ['required', Rule::in(Website::BLOCKS)],
            'content.blocks.*.enabled' => 'required|boolean', 'content.blocks.*.data' => 'required|array',
        ])->validate();
        foreach ($content['blocks'] as $index => &$block) {
            $rules = ['paragraphs' => 'sometimes|array', 'paragraphs.*' => 'string|max:20000', 'items' => 'sometimes|array|max:100', 'items.*' => 'array', 'courses' => 'sometimes|array|max:20', 'courses.*.title' => 'required|string|max:255', 'courses.*.items' => 'required|array', 'courses.*.items.*' => 'string|max:1000'];
            foreach (['title', 'heading', 'subheading', 'eyebrow', 'description', 'image', 'image_position', 'button_text', 'button_url', 'trust', 'subtitle', 'form_title', 'form_subtitle', 'closing', 'badge_image', 'name', 'role'] as $field) {
                $rules[$field] = 'sometimes|nullable|string|max:20000';
            }
            foreach (['title', 'url', 'image', 'flag', 'description', 'icon', 'name', 'review', 'question', 'answer', 'setting', 'number', 'label'] as $field) {
                $rules['items.*.'.$field] = 'sometimes|nullable|string|max:20000';
            }
            $rules['items.*.stars'] = 'sometimes|integer|between:0,5';
            if ($block['type'] === 'country_tables') {
                $rules += [
                    'tables' => 'required|array|min:1|max:2',
                    'tables.*' => 'required|array',
                    'tables.*.heading' => 'required|string|max:500',
                    'tables.*.columns' => 'required|array|min:2|max:5',
                    'tables.*.columns.*' => 'required|string|max:500',
                    'tables.*.rows' => 'required|array|min:1|max:100',
                    'tables.*.rows.*' => 'required|array|min:2|max:5',
                    'tables.*.rows.*.*' => 'required|string|max:2000',
                    'tables.*.note' => 'sometimes|nullable|string|max:2000',
                ];
            }
            $required = match ($block['type']) {
                'cards', 'pathways', 'destinations', 'country_facts', 'country_courses', 'university_logos', 'admission_steps', 'country_documents', 'country_videos', 'country_scholarships' => ['title'],
                'reviews', 'country_reviews' => ['name', 'review'], 'faqs' => ['question', 'answer'], default => [],
            };
            foreach ($required as $field) $rules['items.*.'.$field] = 'required|string|max:20000';
            $validator = Validator::make($block['data'], $rules);
            if ($validator->fails()) {
                throw ValidationException::withMessages(['content' => 'Section '.($index + 1).': '.$validator->errors()->first()]);
            }
            if ($block['type'] === 'country_tables') {
                foreach ($block['data']['tables'] as $table) {
                    foreach ($table['rows'] as $row) {
                        if (count($row) !== count($table['columns'])) {
                            throw ValidationException::withMessages(['content' => 'Each table row must have one value for each column.']);
                        }
                    }
                }
            }
            if ($block['type'] === 'country_videos') {
                foreach ($block['data']['items'] ?? [] as $video) {
                    if (!empty($video['url']) && Website::youtubeEmbedUrl($video['url']) === null) {
                        throw ValidationException::withMessages(['content' => 'Video links must be valid YouTube watch, share, Shorts, or embed URLs. Leave the URL empty to show a coming-soon card.']);
                    }
                }
            }
            $block['enabled'] = filter_var($block['enabled'], FILTER_VALIDATE_BOOLEAN);
        }
        unset($block);
        $this->validateLinks($content);

        DB::transaction(function () use ($page, $content) {
            $page->load(['seo', 'sections']);
            PageRevision::create([
                'page_id' => $page->id, 'user_id' => Auth::id(), 'title' => 'Before website content edit '.now()->format('Y-m-d H:i:s'),
                'snapshot' => ['page' => $page->toArray(), 'seo' => $page->seo?->toArray(), 'sections' => $page->sections->toArray()], 'created_at' => now(),
            ]);
            $page->update(['template' => 'managed', 'content_json' => $content]);
            AuditLog::record('page_content_updated', 'Updated website content for '.$page->title, $page);
        });
        return back()->with('success', 'Website content saved. Published pages show your changes immediately.');
    }

    private function validateLinks(array $data): void
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) { $this->validateLinks($value); continue; }
            if ($value === null || $value === '') continue;
            if (in_array($key, ['url', 'button_url'], true) && Website::url((string) $value) === '#' && $value !== '#') {
                throw ValidationException::withMessages(['content' => 'Links must use a local path, a fragment, or an http/https, email, or phone URL.']);
            }
            if (in_array($key, ['image', 'flag', 'badge_image'], true) && Website::image((string) $value) === '') {
                throw ValidationException::withMessages(['content' => 'Images must use an assets/ or storage/ path, or an http/https URL.']);
            }
        }
    }
}
