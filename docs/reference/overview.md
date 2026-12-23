---
description: Find the BlogHub component, Twig variable or backend setting you need.
---

# Overview

Start with what you want to display. The components below are
registered in [Plugin.php](https://github.com/RatMD/bloghub-plugin/blob/next/Plugin.php). Put the component name in square brackets
above `==` in your CMS page or layout. The markup goes below it.

| Component | Purpose |
| --- | --- |
| [`bloghubBase`](./base.md) | Set archive page names and lookup rules once per layout. |
| [`bloghubPostsByAuthor`](./posts-by-author.md) | List articles by a single backend author. |
| [`bloghubPostsByDate`](./posts-by-date.md) | Browse posts by year, month, day or ISO week. |
| [`bloghubPostsByTag`](./posts-by-tag.md) | Filter articles by one tag or a combination of tags. |
| [`bloghubPostsByCommentCount`](./posts-by-comment-count.md) | Rank articles by the number of comments. |
| [`bloghubTags`](./tags.md) | Link a sidebar of popular topics to a tag archive. |
| [`bloghubCommentSection`](./comment-section.md) | Render a discussion and handle replies on a single article. |
| [`bloghubCommentList`](./comment-list.md) | List approved replies across articles or highlight favourites. |

## Choose the right scope

- **Layout** — set archive destinations once with Base. Use a separate alias for each sidebar list.
- **Page** — choose one primary archive or discussion. Bind route parameters such as `:slug` in the component properties.
- **Partial** — use `__SELF__` inside a component override. On a CMS page, use the component alias instead. See [Template Variables](./globals.md) for shared names.

Compare [archive settings](./components.md) or [comment filters](./comments.md).
For a first working page, follow [Usage](../guide/usage.md).

## OctoberCMS documentation

Choose your CMS version for the template syntax behind these examples.

| What you want to do | OCv3 | OCv4 |
| --- | --- | --- |
| Register a component, set an alias or override its markup | [OCv3 components](https://docs.octobercms.com/3.x/cms/themes/components.html) | [OCv4 components](https://docs.octobercms.com/4.x/cms/themes/components.html) |
| Define a page URL and read route parameters | [OCv3 pages](https://docs.octobercms.com/3.x/cms/themes/pages.html) | [OCv4 pages](https://docs.octobercms.com/4.x/cms/themes/pages.html) |
| Share components across pages with a layout | [OCv3 layouts](https://docs.octobercms.com/3.x/cms/themes/layouts.html) | [OCv4 layouts](https://docs.octobercms.com/4.x/cms/themes/layouts.html) |
| Reuse markup and pass variables to a partial | [OCv3 partials](https://docs.octobercms.com/3.x/cms/themes/partials.html) | [OCv4 partials](https://docs.octobercms.com/4.x/cms/themes/partials.html) |

## Data and administration

- [Posts and Authors](./posts.md) covers Twig helpers, related articles and author profiles.
- [Field Types](./fields.md) lists the controls available for custom post metadata.
- [Global Settings](./backend.md) controls site policy. [Permissions](./permissions.md) determines who can change it.
- [Dashboard Widgets](./dashboard.md) covers the three backend reports.

## Maintaining an older theme

The [author](./author-archive.md), [date](./date-archive.md) and
[tag](./tag-archive.md) archive registrations are deprecated. Read the
[upgrade guide](../guide/upgrade.md) and [Changelog](../changelog/overview.md)
before changing an existing layout.
