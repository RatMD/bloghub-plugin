---
description: Filter articles by one tag or a combination of tags.
---

# Posts by Tag

`[bloghubPostsByTag]` — Filter articles by one tag or a combination of tags.

## CMS page

Assign a tag to a published post and create `pages/blog/tag.htm`.

```twig
url = "/topics/:slug/:page?"
layout = "default"

[bloghubPostsByTag]
tagFilter = "{{ :slug }}"
pageNumber = "{{ :page }}"
postPage = "blog/post"
==
{% component 'bloghubPostsByTag' %}
```

## Properties

<!-- #region options -->
| Property | Default | Behaviour |
| --- | --- | --- |
| `tagFilter` | <code v-pre>{{ :slug }}</code> | Tag slug. Enable multiple tags in [Base](./base.md) to use `+` or `,`. |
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

`[bloghubPostsByTag]` reads `tagFilter` from the `:slug` route parameter. A single match
exposes `tag`. A multi-tag query exposes `tags`, with `+` for all and `,` for
any. No resolved tags means a 404. The single-tag lookup uses a translated
slug when the tag model has the translation behaviour. Multi-tag queries
match stored slugs directly.

Enable `tagAllowMultiple` on [Base](./base.md) to compare `/topics/coffee+travel` (both) with `/topics/coffee,travel` (either). With multiple tags, loop over the archive alias’s `tag` array if another component also sets `tags`.

For the tag slug in the route above, see OctoberCMS page URLs
([OCv3](https://docs.octobercms.com/3.x/cms/themes/pages.html) · [OCv4](https://docs.octobercms.com/4.x/cms/themes/pages.html)).

## Customise the list

Copy the default partial to `partials/bloghubPostsByTag/default.htm` in your active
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

[PostsByTag.php](https://github.com/RatMD/bloghub-plugin/blob/next/components/PostsByTag.php) · [Default partial](https://github.com/RatMD/bloghub-plugin/blob/next/components/postsbytag/default.htm) · [Pagination](https://github.com/RatMD/bloghub-plugin/blob/next/components/partials/pagination.htm)
