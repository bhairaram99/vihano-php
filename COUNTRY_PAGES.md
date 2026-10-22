# Country page designs

The detailed destination guides are at:

- `/study-abroad/usa`
- `/study-abroad/australia`
- `/study-abroad/poland`

They use the homepage's header, footer, Manrope headings, DM Sans body text, teal/coral colors, and shared consultation form. Country-specific styling is scoped to `.vo-country` in `resources/css/country.css`.

**Content and installation**

`database/content/countries.php` contains the supplied country-specific text, university logos, tables, reviews, and FAQ content. `database/content/website.php` includes these definitions for new installations.

For an existing database, run only the targeted upgrade:

```powershell
php artisan db:seed --class=CountryPagesSeeder
php artisan db:seed --class=CountryFlagPathsSeeder
```

This replaces the content of the three requested pages once, saves revisions of existing content before replacement, and preserves publication states and existing SEO metadata. It does not reset accounts, settings, navigation, or unrelated pages. A system marker prevents later runs from overwriting subsequent admin edits. Avoid using the legacy full database seeder to apply this change.

The changes are now applied to the configured MySQL database used by `http://localhost:8001`. The targeted content upgrade saved a revision of each country page before replacement. The flag-path repair updates existing page JSON, legacy sections, media records, SEO images, and settings to use the current `assets/country/country-flags/` directory while preserving other saved content. It can be run again safely.

**Editing in the admin panel**

Open Pages, select the country page, then Website Content. Visual fields support the section text, image paths, table columns and rows, reviews, and links. Advanced JSON supports adding or reordering entries. Each content save creates a revision.

USA and Australia have three video cards each. They show supplied local artwork and “Video coming soon” until a URL is added. Within the `country_videos` section, expand Items and set each item's Url to a YouTube watch, share, Shorts, or embed link. Saved valid links render a responsive YouTube privacy-enhanced iframe. Non-YouTube URLs are rejected. Poland follows the supplied reference without a video section.

The university logo rails use the existing `usa-university`, `Australia-university`, and `poland-university` asset directories. The country art uses the three supplied `Study-in-*.png` files. Updated installation definitions use `country-flags/` for flags.

Historical ranking years remain visible in their tables: USA 2023 and Australia 2024.

**Verification**

- `php artisan test`: 35 tests passed, including existing-database flag path repair coverage.
- `npm.cmd run build`: passed.
- Headless Chrome checks at 1440px and 390px for all three pages: no page-width overflow and no missing images after loading.
- Checked logo scrolling, review expansion, country-prefilled forms, editable tables, safe video URL handling, and upgrade preservation behavior.

The final browser checks use the actual website on port 8001 with its configured MySQL database. Screenshots and browser results are under ignored `storage/framework/testing/country-live-qa/`. The earlier isolated SQLite preview under `country-qa/` is not the active website.
