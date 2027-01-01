# Links and Images

Relative links to other Markdown pages lose the .md extension automatically, external links open in a new tab and local images are embedded as base64.

---

## Internal Links

Links to other pages can use the `.md` extension, it is removed automatically:

- [Text Formatting](text-formatting.md)
- [Code Blocks](code-blocks.md)
- [Installation guide](../getting-started/installation.md)
- [Cache options](../getting-started/configuration.md#cache)

Thanks to that, links work on the site and also on GitHub.

## External Links

External links open in a new tab automatically:

- [phpMDocs on GitHub](https://github.com/RobiNN1/phpMDocs)
- [Parsedown](https://parsedown.org)

## Local Image

The path is relative to the current page, or to the `docs` directory. Only images inside this directory are embedded:

![Sample image](img/sample.png)

## Missing Image

A missing local image keeps its original `src` untouched:

![Missing image](img/does-not-exist.png)

## External Image

External images are loaded from their original address:

![External badge](https://visitor-badge.laobi.icu/badge?page_id=RobiNN1.phpMDocs)
