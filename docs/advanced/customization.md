# Customization

The whole site is built from a few Twig templates styled with Tailwind CSS, change them to match the design of your project.

---

## Templates

Templates are in the `templates/` directory:

| Template        | Description                                            |
|-----------------|--------------------------------------------------------|
| `layout.twig`   | Header, footer and everything common for all pages     |
| `home.twig`     | Homepage                                               |
| `page.twig`     | Page with the sidebar and table of contents            |
| `category.twig` | Category page, used only if `category_page` is enabled |
| `404.twig`      | Page that is displayed when the address does not exist |

Besides [Twig functions](https://twig.symfony.com/doc/3.x/functions/index.html), these are also available:

| Function                      | Description                                                                               |
|-------------------------------|-------------------------------------------------------------------------------------------|
| `config(key)`                 | Value from `config.php`                                                                   |
| `path(path)`                  | Path relative to the current page                                                         |
| `asset(file)`                 | The same as `path()`, with a version that changes when the file is modified               |
| `svg(icon, size, class)`      | Icon from `assets/icons/`, another path, or SVG code                                      |
| `is_active(page, start_with)` | Check whether the page is open. Set `start_with` to true to include pages in the category |

## Styles

Only classes that are used in templates and in `assets/js/scripts.js` are included in the CSS file,
so it has to be built after you add a new one. [Node.js](https://nodejs.org) is required.

```bash
npm install
npm run build
```

Use `npm run watch` to build it automatically after every change.

Edit only `assets/css/src.css`, the `styles.css` file is generated.

## Syntax Highlighting

Code blocks are highlighted by [highlight.js](https://highlightjs.org), its files are in `assets/highlight.js/`.
To change colors, replace the CSS file with another theme and update its name in `page.twig`.
