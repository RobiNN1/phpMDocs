# Installation

Learn how to install phpMDocs and prepare the environment for your documentation site.

---

## Requirements

Before installing, make sure your server meets these requirements:

- PHP 8.5 or higher
- Composer
- Apache with `mod_rewrite` (or an equivalent Nginx config)

## Getting the Files

Clone the repository and install dependencies:

```bash
git clone https://github.com/RobiNN1/phpMDocs.git
cd phpMDocs
composer install --no-dev
```

## Directory Structure

After installation, you should see the following structure:

```text
phpMDocs/
├── assets/     # CSS, JS and icons
├── bin/        # Sitemap generator
├── cache/      # Twig and data cache, created automatically
├── docs/       # Your Markdown documentation
├── src/        # Application source code
├── templates/  # Twig templates
└── config.php  # Configuration
```

## Web Server

All requests that are not existing files must be handled by `index.php`.

For Apache, the rules are already in the `.htaccess` file. For Nginx, use:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

For local development, you can use the built-in PHP server:

```bash
php -S localhost:8000
```

In this case, set `site_url` in `config.php` to `http://localhost:8000`, because the port is not detected automatically.

### Subdirectory

If the site runs in a subdirectory, set its name in `config.php`, with slashes on both sides:

```php
'site_path' => '/docs/',
```

## First Run

Open the site in a browser. You should see the homepage with a list of categories from the `docs/` directory.

### Troubleshooting

- If pages do not load or changes are not saved to the cache, check that the web server can write to the `cache/` directory.
- If only the homepage works, check that `mod_rewrite` is enabled and `.htaccess` files are allowed.
- If links lead to a different address, set the full URL in the `site_url` option.

### Next Steps

Continue with the [configuration](configuration.md) page to customize your site,
or learn how to [write pages](writing-pages.md).
