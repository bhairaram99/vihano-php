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
            foreach (['title', 'heading', 'subheading', 'eyebrow', 'description', 'image', 'image_position', 'button_text', 'button_url', 'trust', 'subtitle', 'form_title', 'form_subtitle', 'closing', 'badge_image', 'badge_text', 'name', 'role'] as $field) {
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
                'cards', 'pathways', 'destinations', 'country_facts', 'country_courses', 'university_logos', 'admission_steps', 'country_documents', 'country_videos', 'country_scholarships', 'spoken_features', 'spoken_method', 'spoken_enrollment', 'service_options' => ['title'],
                'reviews', 'country_reviews' => ['name', 'review'], 'faqs' => ['question', 'answer'], default => [],
            };
            foreach ($required as $field) $rules['items.*.'.$field] = 'required|string|max:20000';
            if ($block['type'] === 'home_services') {
                $rules['heading'] = 'required|string|max:20000';
                $rules['heading_accent'] = 'sometimes|nullable|string|max:500';
                $rules['items'] = 'required|array|min:1|max:30';
                $rules['items.*.title'] = 'required|string|max:500';
                $rules['items.*.url'] = 'required|string|max:2000';
            }
            if ($block['type'] === 'knowledge_document') {
                foreach (['title', 'label', 'code', 'image', 'image_alt', 'button_text', 'button_url', 'sample_heading', 'sample_note'] as $field) $rules[$field] = 'required|string|max:20000';
                $rules['paragraphs'] = 'required|array|min:1|max:20';
                $rules['sample_lines'] = 'required|array|min:1|max:50';
                $rules['sample_lines.*'] = 'required|string|max:20000';
            }
            if ($block['type'] === 'knowledge_stats') {
                $rules['heading'] = 'required|string|max:20000';
                $rules['items'] = 'required|array|min:1|max:12';
                foreach (['number', 'label', 'image'] as $field) $rules['items.*.'.$field] = 'required|string|max:2000';
            }
            if ($block['type'] === 'service_hero') {
                foreach (['label', 'heading', 'description', 'image', 'image_alt', 'button_text', 'button_url'] as $field) {
                    $rules[$field] = 'required|string|max:20000';
                }
            }
            if ($block['type'] === 'service_intro') {
                $rules['heading'] = 'required|string|max:20000';
                $rules['paragraphs'] = 'required|array|min:1|max:20';
                $rules['image'] = 'required|string|max:20000';
                $rules['image_alt'] = 'required|string|max:2000';
            }
            if ($block['type'] === 'service_options') {
                $rules['items'] = 'required|array|min:1|max:30';
                $rules['heading'] = 'required|string|max:20000';
            }
            if ($block['type'] === 'service_cta') {
                foreach (['heading', 'button_text', 'button_url'] as $field) $rules[$field] = 'required|string|max:20000';
            }
            if ($block['type'] === 'spoken_curriculum') {
                $rules += ['curriculum' => 'required|array|min:1|max:30', 'curriculum.*' => 'required|string|max:1000', 'skills' => 'required|array|min:1|max:30', 'skills.*' => 'required|string|max:1000', 'duration' => 'required|string|max:100', 'ideal_for' => 'required|string|max:2000'];
            }
            if ($block['type'] === 'spoken_skills') {
                $rules += ['image' => 'required|string|max:20000', 'skills' => 'required|array|min:1|max:30', 'skills.*' => 'required|string|max:1000'];
            }
            if ($block['type'] === 'medical_destinations') {
                $rules += ['items' => 'required|array|min:1|max:20', 'items.*.title' => 'required|string|max:500', 'items.*.country' => 'required|string|max:100', 'items.*.image' => 'required|string|max:20000', 'items.*.description' => 'required|string|max:20000', 'items.*.benefits' => 'required|array|min:1|max:20', 'items.*.benefits.*' => 'required|string|max:1000'];
            }
            if ($block['type'] === 'medical_support') {
                $rules['items'] = 'required|array|min:1|max:20';
                $rules['items.*.title'] = 'required|string|max:500';
                $rules['items.*.image'] = 'required|string|max:20000';
            }
            if ($block['type'] === 'consultation') {
                $rules += ['contact_steps' => 'sometimes|array|max:10', 'contact_steps.*.title' => 'required|string|max:500', 'contact_steps.*.description' => 'required|string|max:2000', 'contact_badge' => 'sometimes|nullable|string|max:500', 'contact_location' => 'sometimes|nullable|string|max:500', 'preferred_country' => 'sometimes|string|max:100'];
            }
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
