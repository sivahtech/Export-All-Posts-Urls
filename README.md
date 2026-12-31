# Export All Posts / Pages URLs — development candidate

A WordPress administration utility by [Sivah Tech](https://sivahtech.com/) for assembling a published page and post URL inventory.

**Draft only:** 1.1.0-dev targets WordPress 6.7+ and PHP 8.3+. Compatibility and security are not certified; do not install on production before staging QA. The default branch retains the historical release.

## Proposed changes

- Administrator-only export with POST and WordPress nonce verification.
- Explicit standard Posts/Pages allowlist; excludes drafts, private and password-protected content.
- Paginated native admin preview (50 records per page) and streamed CSV (up to 200 per query). Avoid editing content during an export.
- Escaped HTML output and spreadsheet formula-injection mitigation; always treat CSV as untrusted data.
- No legacy vendor scripts are enqueued. CSV works in spreadsheets; use browser print for current preview. The old direct XLSX, PDF and copy buttons are not included in this candidate.
- No new external requests, tracking or stored settings.

## Validation before release

Review third-party license notices and legacy assets before packaging. Run PHP lint and the mocked smoke checks (PHP 8.3+): php tests/smoke.php. Then test with a backed-up WordPress staging site: published posts and pages; private, draft and password-protected exclusions; administrator vs lower roles; missing/invalid nonce and malformed input; large multi-page CSV, UTF-8, formula-like titles, URLs and date accuracy. Check unrelated admin pages and plugin conflicts. Do not claim WordPress.org listing or compatibility until independently verified.

## URL inventory workflow for migrations and SEO audits

A URL inventory is useful even without installing this plugin. The following workflow is maintained as a practical reference:

1. Start with the XML sitemap and, if authorized, an export of published public pages and posts from the CMS. Use staging rather than production for unfamiliar export tools.
2. Keep the complete original URL, including a meaningful query parameter where it defines a distinct canonical page. Record content type and intended canonical URL separately.
3. Compare old and replacement URLs during redesigns or migrations. Use a relevant, permanent redirect only when an equivalent replacement exists; do not redirect unrelated removed content to the homepage.
4. Validate the final destination, HTTP status, redirect chain, robots meta directives and canonical. Check critical internal links and the sitemap. Separate intentional exclusions (test, duplicate, private or removed URLs) from broken public pages.
5. Inspect actual indexing in the site's authorized Search Console account. A successful HTTP response or sitemap entry does **not** prove that a URL is indexed. Keep a date-stamped status register and recheck real changes rather than repeatedly submitting all URLs.
6. Do not include private previews, tokens, personally identifiable details, login paths, or unpublished customer content in shared exports.

Suggested inventory columns:

| Old URL | Intended destination | Content type | HTTP status | Canonical | Indexing intent | Google index status | Checked date |
| --- | --- | --- | --- | --- | --- | --- | --- |
| `/example-service/` | `/example-service/` | Service | not yet checked | not yet checked | Index | not yet checked | YYYY-MM-DD |

For a broader QA process, see the [technical SEO audit checklist](https://sivahtech.com/technical-seo-audit-services-buyers-checklist/) on Sivah Tech. Also consult the current [WordPress requirements](https://wordpress.org/about/requirements/) before evaluating historical plugin code.

## Contributions and support

If you find an issue in this repository, use GitHub Issues with a minimal reproducible example and WordPress/PHP version. Do not post credentials, private URLs or customer information. The original documentation identifies GPLv2 or later; refer to `readme.txt` for the historical license notice.

This development candidate is not a released or independently certified build.
