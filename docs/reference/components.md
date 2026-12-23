---
description: Configure BlogHub archive pages, comment rankings and tag lists in October CMS layouts.
---

# Archive components

Register a component above `==` in a CMS page or layout. Render its alias
below the separator. The [archive guide](../guide/archives.md) includes
complete pages. This reference lists the settings you can vary.

## Layout defaults

[Base](./base.md) defines the destination pages and the rules shared by archives.

## Common post options

The four post lists extend RainLab.Blog's posts component. Set `pageNumber`
to a route parameter, `postsPerPage` to the page size and `postPage` and
`categoryPage` to CMS page names. Use `categoryFilter` to narrow the results,
`exceptPost` and `exceptCategories` to exclude entries, and `noPostsMessage`
for an empty list. Use `sortOrder` except on the comment ranking.

Give each list an alias when using several on one page. Read the paginator
from that component to avoid relying on a shared `posts` variable.

```twig
[bloghubPostsByCommentCount discussed]
postsPerPage = 5
postPage = "blog/post"
==
{% for article in discussed.posts %}
    <a href="{{ article.url }}">{{ article.title }}</a>
{% endfor %}
```

For aliases and component properties, see OctoberCMS components
([OCv3](https://docs.octobercms.com/3.x/cms/themes/components.html) · [OCv4](https://docs.octobercms.com/4.x/cms/themes/components.html)).

### Sorting posts

Use `title`, `created_at`, `updated_at` or `published_at` followed by `asc` or
`desc`. Use `random` on its own to shuffle the list. BlogHub adds three more
fields, each with the same two directions.

| Example | First in the list |
| --- | --- |
| `ratmd_bloghub_views desc` | Most views |
| `ratmd_bloghub_unique_views desc` | Most unique visitors per post |
| `ratmd_bloghub_comments_count desc` | Most comments |

[Posts by Comment Count](./posts-by-comment-count.md) always uses the last
order and does not expose `sortOrder`.

## Author archives

Use [Posts by Author](./posts-by-author.md) with `authorFilter` and a public author slug.

## Date archives

Use [Posts by Date](./posts-by-date.md) with `dateFilter` and a calendar period or ISO week.

## Tag archives

Use [Posts by Tag](./posts-by-tag.md) with `tagFilter` for one or more topics.

## Most discussed posts

[Posts by Comment Count](./posts-by-comment-count.md) always sorts by descending comment count.

## Tag lists

[Tags](./tags.md) lists topics instead of articles. Set `onlyPromoted` for a curated list.
