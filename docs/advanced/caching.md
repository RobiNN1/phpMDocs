# Caching

Parsed pages, tables of contents and page lists are cached, so Markdown files are parsed only once and changes show up after the cache expires or is flushed.

---

## How It Works

Every parsed page is stored as a single cache entry containing the HTML,
title, description and table of contents. The whole entry is built in one pass
and expires after the configured `expiration` time, which is one hour by default.

If the cache is not available, the site works without it and the error is written to the PHP error log.

## What Is Cached

| Key                | Contents                                         |
|--------------------|--------------------------------------------------|
| `page:*`           | HTML, title, description and table of contents   |
| `category:*`       | HTML, title and description of the category page |
| `get_pages`        | List of items on the homepage                    |
| `get_pages:*`      | Page lists for sidebars                          |
| `search:all_pages` | Search index with titles and headings            |

Compiled Twig templates are stored separately in `cache/twig`.

## Flushing the Cache

Delete the cache files manually:

```bash
rm cache/data/*.cache
```

Or use [phpCacheAdmin](https://github.com/RobiNN1/phpCacheAdmin) with the
FileCache dashboard to browse and delete individual keys. Since the keys
are stored inside the files, you will see the original key names even though
the file names are hashed with a secret.

If `twig_debug` is disabled, delete also `cache/twig` after you change a template.
