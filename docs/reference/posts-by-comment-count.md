---
description: Rank articles by the number of comments.
---

# Posts by Comment Count

`[bloghubPostsByCommentCount]` — Rank articles by the number of comments.

## CMS page

Create `pages/blog/discussed.htm`. No layout filter is required.

```twig
url = "/discussed/:page?"
layout = "default"

[bloghubPostsByCommentCount]
pageNumber = "{{ :page }}"
postPage = "blog/post"
postsPerPage = 5
==
{% component 'bloghubPostsByCommentCount' %}
```

## Properties

<!-- #region options -->
| Property | Default | Behaviour |
| --- | --- | --- |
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

`[bloghubPostsByCommentCount]` fixes the sort order to descending comment
count. The count uses the post relation, so it can differ from the number
of approved comments visible to readers.

Set `exceptPost` to the current post ID to avoid recommending the article already on screen. Check with two posts that have different comment counts. For a list of individual replies, use [Comment List](./comment-list.md).

For the optional page number in the route above, see OctoberCMS page URLs
([OCv3](https://docs.octobercms.com/3.x/cms/themes/pages.html) · [OCv4](https://docs.octobercms.com/4.x/cms/themes/pages.html)).

## Customise the list

Copy the default partial to `partials/bloghubPostsByCommentCount/default.htm` in your active
theme. If you assigned an alias, use that as the directory name. This compact
version keeps the paginator available on long archives.

```twig
{% set posts = __SELF__.posts %}
{% for article in posts %}
    <a href="{{ article.url }}">{{ article.title }}</a>
    <span>{{ article.ratmd_bloghub_comments_count }}</span>
{% else %}
    <p>{{ __SELF__.noPostsMessage }}</p>
{% endfor %}
{% if posts.lastPage > 1 %}
    {% partial '@pagination' pagination=posts %}
{% endif %}
```

## Source

[PostsByCommentCount.php](https://github.com/RatMD/bloghub-plugin/blob/next/components/PostsByCommentCount.php) · [Default partial](https://github.com/RatMD/bloghub-plugin/blob/next/components/postsbycommentcount/default.htm) · [Pagination](https://github.com/RatMD/bloghub-plugin/blob/next/components/partials/pagination.htm)
