# Writing Pages

Every page is a Markdown file and every category is a directory, there is nothing to register, just create a file and it shows up on the site.

---

## Page

The address of the page is the path to the file without the `.md` extension,
so `docs/getting-started/installation.md` is available at `/getting-started/installation`.

```markdown
# Page Title

Short description of the page.

---

## First Heading

Content...
```

The first three lines are important:

- The first line is the title. It is displayed in the sidebar, search results and the page title.
- The second line is empty.
- The third line is the description. It is used for the meta description and shortened to 158 characters, so write it on a single line.

## Category

A category is a directory with at least one Markdown file. Directories without them, e.g. with images, are not listed.

Add a `README.md` file to set the title and description of the category. They are displayed on the homepage.
The category cannot be opened without this file.

Categories can be nested to any depth.

## Headings

Headings from the second level are added to the table of contents and to the search.

Each of them has its own anchor, which is created from its text: `## First Heading` is available at `#first-heading`.
If the same heading is used more than once, a number is added: `#first-heading-1`.

## Order of Pages

Pages are sorted by file name, uppercase letters are first.
Only the homepage can have a [custom order](configuration.md#reordering-items).
