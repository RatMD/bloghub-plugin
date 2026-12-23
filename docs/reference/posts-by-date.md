---
description: Browse posts by year, month, day or ISO week.
---

# Posts by Date

`[bloghubPostsByDate]` — Browse posts by year, month, day or ISO week.

## CMS page

Create `pages/blog/date.htm`. Try `/archive/2025-03` with an article published that month.

```twig
url = "/archive/:date/:page?"
layout = "default"

[bloghubPostsByDate]
dateFilter = "{{ :date }}"
pageNumber = "{{ :page }}"
postPage = "blog/post"
==
<h1>{{ dateFormat }}</h1>
{% component 'bloghubPostsByDate' %}
```

## Properties

<!-- #region options -->
| Property | Default | Behaviour |
| --- | --- | --- |
| `dateFilter` | <code v-pre>{{ :date }}</code> | Year, month, day or ISO week, e.g. `2025_03`. |
| `sortOrder` | `published_at desc` | [Sort posts](./components.md#sorting-posts) by date, title, views or comments. |
| `pageNumber` | <code v-pre>{{ :page }}</code> | Read the current page from the route. |
| `postsPerPage` | `10` | Maximum number of posts per page. |
| `categoryFilter` | Empty | Inherited but ignored by the date archive. |
| `exceptPost` | Empty | Exclude posts by ID or slug, separated by commas. |
| `exceptCategories` | Empty | Exclude posts in these comma-separated category slugs. |
| `postPage` | `blog/post` | CMS page used for article links. |
| `categoryPage` | `blog/category` | CMS page used for category links. |
| `noPostsMessage` | RainLab.Blog translation | Message available to the partial when the list is empty. |
<!-- #endregion options -->

## Results {#properties-and-results}

`[bloghubPostsByDate]` reads `dateFilter` from the `:date` route parameter. The page receives
`date` (the parsed parts), `dateType` (`year`, `month`, `week` or `day`) and
`dateFormat` (the formatted heading). Years run from 1970 to the current year.

Set `date404OnInvalid = 0` to return an empty paginator for malformed dates.
For valid periods with no posts, `date404OnEmpty` controls the response.
For example, `2020_53` is a valid ISO week, while `2021_53` is not.

Use `dateFormat` for the heading. When invalid periods are allowed, guard it with `{% if dateFormat %}` and show a useful empty state. Test an impossible day such as `2025-02-29` separately from a valid month without articles.

For the date parameter in the route above, see OctoberCMS page URLs
([OCv3](https://docs.octobercms.com/3.x/cms/themes/pages.html) · [OCv4](https://docs.octobercms.com/4.x/cms/themes/pages.html)).

## Customise the list

Copy the default partial to `partials/bloghubPostsByDate/default.htm` in your active
theme. If you assigned an alias, use that as the directory name. This compact
version keeps the paginator available on long archives.

```twig
{% set posts = __SELF__.posts %}
{% for article in posts %}
    <a href="{{ article.url }}">{{ article.title }}</a>
    <time>{{ article.published_at|date("j M Y") }}</time>
{% else %}
    <p>{{ __SELF__.noPostsMessage }}</p>
{% endfor %}
{% if posts.lastPage > 1 %}
    {% partial '@pagination' pagination=posts %}
{% endif %}
```

## Source

[PostsByDate.php](https://github.com/RatMD/bloghub-plugin/blob/next/components/PostsByDate.php) · [Default partial](https://github.com/RatMD/bloghub-plugin/blob/next/components/postsbydate/default.htm) · [Pagination](https://github.com/RatMD/bloghub-plugin/blob/next/components/partials/pagination.htm)
