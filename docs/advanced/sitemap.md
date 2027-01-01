# Sitemap

Generate sitemap.xml with all pages and robots.txt for search engines with a single command.

---

## Usage

Set the URL of your site in `config.php`:

```php
'site_url_sitemap' => 'https://example.com',
```

Then run the generator:

```bash
composer sitemap
```

It creates `sitemap.xml` and `robots.txt` in the project root. Existing files are overwritten.

Run it again after you add, rename or delete a page.
