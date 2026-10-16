# Database-driven website and navigation

Public site: http://127.0.0.1:8001

Admin login: http://127.0.0.1:8001/admin/login

## Editing the website

- **Pages → Edit → Edit Website Content** controls page headings, paragraphs,
  photos, links, cards, programme lists, reviews, FAQs, and section visibility.
  Visual fields edit existing content. Advanced JSON can add/remove list entries
  and sections, or change their order. Saves validate the content, create a page
  revision, and immediately update a published page.
- **Pages → Edit** controls publishing, URL, template, SEO metadata, and social
  metadata. Nested page URLs such as `coaching/online/ielts` are preserved.
- **Menus** controls the shared public header/footer links. Set the parent,
  position, target, and visibility for each item. Three levels support Coaching
  → Online/Offline Coaching → Programme. Country uses a flag-based mega menu.
  Links to unpublished CMS pages are omitted from the navigation.
- **Settings** controls branding, contact details, social URLs, WhatsApp,
  review information, statistics, header CTA, menu image, and footer headings.
- **Media Library** provides uploaded image paths. Image fields accept a public
  `assets/` or `storage/` path, or an HTTP/HTTPS image URL.
- **Revisions** can restore earlier page content. The first upgrade also saves
  a snapshot of each existing page before converting it to the managed layout.

Content and menu management retain the existing role restrictions. Editors can
edit page content; administrators manage menus/settings. SEO managers retain
their SEO tools. Existing accounts and passwords are preserved by the upgrade.

## Pages and menus

The header contains About Us, Country, Coaching, Medical, Services, and Knowledge
Center, plus the enquiry CTA and a working page search.

- Country: USA, Australia, Poland, Canada, New Zealand, Germany, UK, France,
  Malta, Ireland, and Finland.
- Online Coaching: IELTS, PTE, GRE, SAT, and TOEFL.
- Offline Coaching: IELTS, PTE, and Spoken English.
- Medical: medical study planning pages for Poland, Georgia, Kazakhstan, and
  Vietnam, with the existing `/study-mbbs-abroad` landing URL.
- Services: career counselling, student accommodation, pre-departure support,
  health insurance, visa assistance, university admission, and financial aid.
- Knowledge Center: study abroad guide, FAQs, and student resources.
- About Us: supplied introduction, story, counselling form, statistics, saved
  reviews, and founder biography/photo at `assets/About/Dipalkumar-Chavelikar.png`.

Enquiry forms retain validation, CSRF protection, rate limiting, captcha refresh,
and database persistence. Country pages preselect their country in the form.
Search returns published pages; unpublished content remains restricted.

## Implementation and installation

`pages.content_json.blocks` is the source for managed page content. Rendering
uses `pages/managed.blade.php` and the allowed `website/blocks` templates.
`Website::viewData()` loads settings and navigation from the database for the
shared `layouts/home.blade.php`. Legacy public templates share the same header
and footer through `layouts/public.blade.php`.

`database/content/website.php` supplies installation content only. Public requests
read saved database values. The upgrade can be applied to an existing database:

```sh
php artisan db:seed --class=WebsiteContentSeeder
```

This command creates missing pages/settings, upgrades legacy requested pages with
revision snapshots, and installs the reference navigation once. Repeating it
preserves managed content edits, menu edits, settings, and existing accounts.
Do not use `migrate:fresh` to apply this update to a populated database.

The normal DatabaseSeeder also includes the website seeder for new installations.
The older CmsSeeder resets its original starter data and accounts, so use the
targeted command above when updating an existing site.

## Validation

All 45 published local pages returned HTTP 200. The test suite passes 30 tests
with 214 assertions. Browser checks covered desktop/tablet/mobile layouts,
country and coaching dropdowns, keyboard dismissal, enquiry captcha, country
prefilling, mobile navigation, and the supplied founder image.

Feature coverage includes requested page rendering, content changes appearing
publicly, visual/JSON editing, revisions, section visibility, menu/settings edits,
invalid menu parents and links, role restrictions, search, draft visibility,
nested URLs, and repeatable installation without losing edits or accounts.
