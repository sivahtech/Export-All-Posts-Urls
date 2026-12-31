# Export All Posts / Pages URLs

A small historical WordPress administration utility by [Sivah Tech](https://sivahtech.com/) for assembling a page and post URL inventory. The original implementation adds an **Export Posts/Pages** menu and displays a table of selected posts or pages with their URLs. The historical documentation lists copy, print, CSV, Excel and PDF export options.

## Compatibility and scope

This is a legacy repository, not a newly tested release. Its original `readme.txt` records testing up to WordPress 5.8, and the PHP plugin header records version 1.0. Current WordPress/PHP compatibility, the bundled libraries and security have not been independently audited for this release. Do not install it directly on production; use a backed-up staging environment and an up-to-date, reviewed URL-export method instead.

- The checked-in settings screen enables the standard **Pages** and **Posts** selections. The all-types and custom-post-type choices are disabled in this build; do not assume those features are available.
- The menu is registered for WordPress users with `manage_options`.
- Retained historical documentation: [readme.txt](readme.txt).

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

This documentation does not certify the plugin as secure or compatible with a current production environment. No plugin code, version, feature availability, or license terms have been changed.
