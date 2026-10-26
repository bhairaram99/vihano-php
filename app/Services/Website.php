<?php

namespace App\Services;

use App\Models\{NavigationMenu, Page, SiteSetting};
use Illuminate\Support\Collection;

class Website
{
    public const BLOCKS = ['hero', 'banner', 'pathways', 'intro', 'destinations', 'consultation', 'stats', 'cards', 'features', 'coaching', 'reviews', 'cta', 'faqs', 'story', 'founder', 'contact', 'country_hero', 'country_intro', 'country_facts', 'country_courses', 'university_logos', 'country_tables', 'admission_steps', 'country_cta', 'country_documents', 'country_reviews', 'country_videos', 'country_university', 'country_scholarships', 'coaching_detail', 'spoken_hero', 'spoken_features', 'spoken_method', 'spoken_curriculum', 'spoken_skills', 'spoken_enrollment', 'medical_hero', 'medical_destinations', 'medical_support', 'service_hero', 'service_intro', 'service_options', 'service_cta', 'knowledge_document', 'knowledge_stats', 'home_services'];

    public static function youtubeEmbedUrl(?string $url): ?string
    {
        $parts = parse_url($url ?? '');
        if (!$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) return null;
        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');
        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $id = $path;
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $id = $path === 'watch' ? ($query['v'] ?? '') : (preg_match('~^(?:embed|shorts)/([^/]+)$~', $path, $match) ? $match[1] : '');
        } else {
            return null;
        }
        return is_string($id) && preg_match('/^[a-zA-Z0-9_-]{11}$/D', $id) ? 'https://www.youtube-nocookie.com/embed/'.$id : null;
    }

    public static function url(?string $value): string
    {
        if (preg_match('~^/coaching/online(?:/|#|$)~', $value ?? '')) {
            return 'https://coaching.vihaaneducation.com/';
        }
        if (!$value || !preg_match('~^(?:/(?!/)|\#|https?://|mailto:|tel:)~i', $value)) {
            return '#';
        }
        return str_starts_with($value, '/') ? url($value) : $value;
    }

    public static function image(?string $path): string
    {
        if (!$path || (!preg_match('~^(?:assets/|storage/|https?://)~i', $path))) {
            return '';
        }
        return preg_match('~^https?://~i', $path) ? $path : asset($path);
    }

    public static function viewData(): array
    {
        $pages = Page::published()->get(['slug', 'title', 'content_json']);
        $published = $pages->keyBy(fn ($p) => $p->slug === 'home' ? '/' : '/'.$p->slug);
        $menus = NavigationMenu::with('allItems')->get()->keyBy('location');
        $filter = function (Collection $items) use (&$filter, $published) {
            return $items->filter(function ($item) use ($filter, $published) {
                $path = parse_url($item->url, PHP_URL_PATH);
                if (str_starts_with($item->url, '/') && !$published->has($path)) {
                    return false;
                }
                $item->setRelation('children', $filter($item->children));
                return true;
            });
        };
        foreach ($menus as $menu) {
            $groups = $menu->allItems->where('is_active', true)->groupBy(fn ($item) => $item->parent_id ?? 0);
            $build = function ($parent = 0, $depth = 0) use (&$build, $groups) {
                if ($depth > 2) return collect();
                return ($groups->get($parent) ?? collect())->map(function ($item) use ($build, $depth) {
                    $item->setRelation('children', $build($item->id, $depth + 1));
                    return $item;
                });
            };
            $menu->setRelation('items', $filter($build()));
        }
        return [
            'site' => SiteSetting::pluck('value', 'key')->all(),
            'headerItems' => $menus->get('header_main')?->items ?? collect(),
            'footerMenus' => $menus,
            'websitePages' => $published,
        ];
    }
}
