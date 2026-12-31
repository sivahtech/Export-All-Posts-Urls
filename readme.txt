=== Export All Posts/Page URLs ===
Contributors: Sivahtech
Tags: export, csv, page urls, post urls, sitemap
Requires at least: 6.7
Requires PHP: 8.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Development candidate for exporting published post or page titles, URLs and publication dates.

== Description ==
Administrator-only URL inventory for migration and technical SEO QA. Preview 50 results per page and export matching records in batches. Excludes unpublished and password-protected content.

This branch is not a stable release. Target versions are not a claim of tested compatibility. No WordPress.org submission or listing is implied.

== Usage ==
After staging review, open Export Posts/Pages, choose Pages or Posts, preview, and download CSV. CSV can be opened in spreadsheets. Direct XLSX/PDF/copy buttons from the historical implementation are not included.

== Support ==
Open a GitHub issue with a minimal reproducible example, without private site data.

== Changelog ==
= 1.1.0-dev =
Candidate: capability and nonce checks, strict post type validation, paginated preview, streamed CSV, formula-injection mitigation, no bundled scripts loaded.
