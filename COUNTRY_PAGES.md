# Country page designs

The detailed destination guides are at:

- `/study-abroad/usa`
- `/study-abroad/australia`
- `/study-abroad/poland`
- `/study-abroad/canada`
- `/study-abroad/new-zealand`
- `/study-abroad/germany`
- `/study-abroad/uk`
- `/study-abroad/france`
- `/study-abroad/malta`
- `/study-abroad/ireland`
- `/study-abroad/finland`

They use the homepage's header, footer, Manrope headings, DM Sans body text, teal/coral colors, and shared consultation form. Country-specific styling is scoped to `.vo-country` in `resources/css/country.css`.

**Content and installation**

`database/content/countries.php` and its included `country-guides.php` and `country-europe.php` contain the supplied country-specific text, university logos, tables, reviews, and FAQ content. `database/content/website.php` includes these definitions for new installations.

For an existing database, run only the targeted upgrade:

```powershell
php artisan db:seed --class=CountryPagesSeeder
php artisan db:seed --class=CountryFlagPathsSeeder
```

This replaces destination content once per batch, saves revisions of existing content before replacement, and preserves publication states and existing SEO metadata. The `country_pages_design_v1` marker covers USA, Australia, and Poland; `country_pages_design_v2` covers Canada, New Zealand, Germany, and the UK; `country_pages_design_v3` covers France, Malta, Ireland, and Finland. Later runs preserve admin edits in completed batches. It does not reset accounts, settings, navigation, or unrelated pages. Avoid using the legacy full database seeder to apply this change.

The changes are now applied to the configured MySQL database used by `http://localhost:8001`. The targeted content upgrade saved a revision of each country page before replacement. The flag-path repair updates existing page JSON, legacy sections, media records, SEO images, and settings to use the current `assets/country/country-flags/` directory while preserving other saved content. It can be run again safely.

**Editing in the admin panel**

Open Pages, select the country page, then Website Content. Visual fields support the section text, image paths, table columns and rows, reviews, and links. Advanced JSON supports adding or reordering entries. Each content save creates a revision.

USA, Australia, Canada, and the UK have three video cards each. New Zealand, France, and Malta have one centered featured video card each. They show supplied local artwork and “Video coming soon” until a URL is added. Within the `country_videos` section, expand Items and set each item's Url to a YouTube watch, share, Shorts, or embed link. Saved valid links render a responsive YouTube privacy-enhanced iframe. Non-YouTube URLs are rejected. Poland, Germany, Ireland, and Finland follow the supplied references without video sections.

The university logo rails use the supplied `usa-university`, `Australia-university`, `poland-university`, `Canada`, `New_Zealand-university`, `Germany-university`, `uk-university`, `France`, `Ireland-university`, and `Finland-university` asset directories. Hero art uses each destination's supplied PNG file. Updated installation definitions use `country-flags/` for flags. Canada includes admission steps, a five-column requirements table, costs/intakes, and the document checklist. The admin editor accepts up to five table columns.

Malta has a text-based `country_university` feature for Global College Malta, with no university photo or logo rail. Ireland has a separate editable `country_scholarships` list. Its tuition column is labeled EUR to match the supplied euro fee amounts.

Historical ranking years remain visible in their tables: USA/Canada/Ireland 2023 and Australia/New Zealand/Germany/UK 2024.

**Verification**

- `php artisan test`: 38 tests passed, 692 assertions, including existing-database repair, admin editing, and upgrade preservation coverage.
- `npm.cmd run build`: passed.
- Headless Chrome checks at 1440px and 390px for all eleven pages: no page-width overflow and no missing images after loading.
- Checked logo scrolling, review expansion, country-prefilled forms, editable tables, safe video URL handling, and upgrade preservation behavior.

The final browser checks use the actual website on port 8001 with its configured MySQL database. Screenshots and browser results are under ignored `storage/framework/testing/country-live-qa/`, `country-next-qa/`, and `country-europe-qa/`. The earlier isolated SQLite preview under `country-qa/` is not the active website.
