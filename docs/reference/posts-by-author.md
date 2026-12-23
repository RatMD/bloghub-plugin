---
description: List articles by a single backend author.
---

# Posts by Author

`[bloghubPostsByAuthor]` — List articles by a single backend author.

## CMS page

Give the author a public slug in the backend. Create `pages/blog/author.htm`.

```twig
url = "/writers/:slug/:page?"
layout = "default"

[bloghubPostsByAuthor]
authorFilter = "{{ :slug }}"
pageNumber = "{{ :page }}"
postPage = "blog/post"
postsPerPage = 10
==
<h1>Posts by {{ author.bloghub.display }}</h1>
{% component 'bloghubPostsByAuthor' %}
```

## Properties

<!-- #region options -->
| Property | Default | Behaviour |
| --- | --- | --- |
| `authorFilter` | <code v-pre>{{ :slug }}</code> | Author slug. Login lookup depends on [Base](./base.md). |
| `sortOrder` | `published_at desc` | [Sort posts](./components.md#sorting-posts) by date, title, views or comments. |
| `pageNumber` | <code v-pre>{{ :page }}</code> | Read the current page from the route. |
| `postsPerPage` | `10` | Maximum number of posts per page. |
| `categoryFilter` | Empty | Limit results to a category slug. |
| `exceptPost` | Empty | Exclude posts by ID or slug, separated by commas. |
| `exceptCategories` | Empty | Exclude posts in these comma-separated category slugs. |
| `postPage` | `blog/post` | CMS page used for article links. |
| `categoryPage` | `blog/category` | CMS page used for category links. |
| `noPostsMessage` | RainLab.Blog translation | Message available to the partial when the list is empty. |
<!-- #endregion options -->

## Results {#properties-and-results}

`[bloghubPostsByAuthor]` reads `authorFilter` from the `:slug` route parameter and exposes
`author` alongside the posts. An unknown author produces a 404. Login lookup
is only a fallback for accounts without a public slug, and only when
`authorUseSlugOnly` is off.

Try a known author slug and an invented one. A missing author should never show the entire blog.

For the author slug in the route above, see OctoberCMS page URLs
([OCv3](https://docs.octobercms.com/3.x/cms/themes/pages.html) · [OCv4](https://docs.octobercms.com/4.x/cms/themes/pages.html)).

## Customise the list

Copy the default partial to `partials/bloghubPostsByAuthor/default.htm` in your active
theme. If you assigned an alias, use that as the directory name. This compact
version keeps the paginator available on long archives.

```twig
{% set posts = __SELF__.posts %}
{% for article in posts %}
    <a href="{{ article.url }}">{{ article.title }}</a>
{% else %}
    <p>{{ __SELF__.noPostsMessage }}</p>
{% endfor %}
{% if posts.lastPage > 1 %}
    {% partial '@pagination' pagination=posts %}
{% endif %}
```

## Source

[PostsByAuthor.php](https://github.com/RatMD/bloghub-plugin/blob/next/components/PostsByAuthor.php) · [Default partial](https://github.com/RatMD/bloghub-plugin/blob/next/components/postsbyauthor/default.htm) · [Pagination](https://github.com/RatMD/bloghub-plugin/blob/next/components/partials/pagination.htm)
