# Configuration

All configuration options live in a single file, this page describes every available option so you can tune the site exactly to your needs.

---

## Available Options

Open `config.php` in the project root.

| Option             | Type   | Description                                                                            |
|--------------------|--------|----------------------------------------------------------------------------------------|
| `site_title`       | string | Displayed on the homepage and in the page title                                        |
| `site_description` | string | Displayed on the homepage and used as the default meta description, can contain HTML   |
| `site_path`        | string | Subdirectory with slashes on both sides, e.g. `/docs/`, or `/` for the root directory  |
| `site_url`         | string | URL without `site_path` and a trailing slash, detected automatically, without the port |
| `site_url_sitemap` | string | URL for the [sitemap generator](../advanced/sitemap.md), without a trailing slash      |
| `keywords`         | array  | Meta keywords                                                                          |
| `docs_path`        | string | Absolute path to the Markdown files                                                    |
| `ignore_files`     | array  | Names of files and directories that are not listed and cannot be found                 |
| `logo`             | string | Text or HTML in the header, `{site_title}` is replaced with the site title             |
| `nav_links`        | array  | [Links](#navigation-links) in the header                                               |
| `category_page`    | bool   | Show a page with the list of pages in the category, otherwise the first page is opened |
| `reorder_items`    | array  | [Order](#reordering-items) of items on the homepage                                    |
| `cache`            | array  | [Cache](#cache) options                                                                |
| `twig_debug`       | bool   | Enable `dump()` in templates and recompile them after a change                         |

> Ignored files are only hidden, they can still be opened if someone knows the address.

## Cache

Caching is enabled by default and uses the [robinn/cache](https://github.com/RobiNN1/Cache) package,
so any storage and option that it supports can be used.

```php
'cache' => [
    'enabled'    => true,
    'expiration' => 3600, // In seconds
    'storage'    => 'file',
    'file'       => ['path' => __DIR__.'/cache/data', 'secret' => 'phpmdocs_cache'],
],
```

> **Tip:** During local development, you can set `enabled` to `false`
> so that content changes show up immediately.

More information is on the [caching](../advanced/caching.md) page.

## Navigation Links

Add custom links to the header. `{site_url}` is replaced with the URL of the site, including `site_path`:

```php
'nav_links' => [
    ['link' => '{site_url}', 'title' => 'Home'],
    ['link' => '{site_url}getting-started', 'title' => 'Docs'],
    ['link' => 'https://github.com/RobiNN1/phpMDocs', 'title' => 'GitHub'],
],
```

The link is highlighted on that page and, if it is a category, on all its pages.

## Reordering Items

Items on the homepage are sorted by file name. Use `reorder_items` to set a custom order.
Items that are not listed will not be displayed:

```php
'reorder_items' => [
    'home' => ['getting-started', 'markdown-syntax'],
],
```
