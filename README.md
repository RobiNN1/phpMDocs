# phpMDocs

Simple but powerful Markdown documentation.

![Visitor Badge](https://visitor-badge.laobi.icu/badge?page_id=RobiNN1.phpMDocs)

## Features

- No database, pages are Markdown files in directories
- Search in page titles and headings
- Automatically generated table of contents and sidebar
- Syntax highlighting
- Customizable Twig templates
- Cache for faster loading
- Sitemap and robots.txt generator

## Requirements

- PHP >= 8.5
- Composer
- Apache with `mod_rewrite`, or another web server with equivalent rules

## Installation

Put the files in the root directory of the website and install dependencies:

```bash
composer install --no-dev
```

If the site runs in a subdirectory, set its name in the `site_path` option in `config.php`, e.g. `/docs/`.

Then put your Markdown files in the `docs` directory, or set a different one in the `docs_path` option.

## Documentation

- [Installation](docs/getting-started/installation.md)
- [Configuration](docs/getting-started/configuration.md)
- [Writing pages](docs/getting-started/writing-pages.md)
- [Customization](docs/advanced/customization.md)
- [Caching](docs/advanced/caching.md)
- [Sitemap](docs/advanced/sitemap.md)
- [Markdown syntax](docs/markdown-syntax/README.md)

These pages are also the example content of the site, so you can see them after installation.
