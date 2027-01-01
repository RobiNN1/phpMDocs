# Tables and Lists

Wide tables scroll horizontally on small screens instead of breaking the layout, lists can be ordered, unordered and nested.

---

## Simple Table

| Method     | Return | Description                 |
|------------|--------|-----------------------------|
| `exists`   | bool   | Check if the data is cached |
| `set`      | bool   | Save data to cache          |
| `get`      | mixed  | Get data by key             |
| `remember` | mixed  | Get or store data           |
| `delete`   | bool   | Delete data by key          |

## Alignment

| Left aligned | Centered | Right aligned |
|:-------------|:--------:|--------------:|
| apple        |   red    |          1.20 |
| banana       |  yellow  |          0.80 |
| blueberry    |   blue   |          3.50 |

## Table With Inline Formatting

| Feature     | Status        | Note                     |
|-------------|---------------|--------------------------|
| **TOC**     | ✅ done        | Generated from `h2`–`h6` |
| **Anchors** | ✅ done        | Click a heading to jump  |
| *Dark mode* | ❌ not planned | ~~maybe later~~          |

## Lists

Unordered list:

- First item
- Second item
    - Nested item
    - Another nested item
- Third item

Ordered list:

1. Clone the repository
2. Install dependencies
3. Write documentation
