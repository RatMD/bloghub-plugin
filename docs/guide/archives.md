---
description: Give each author, date and tag a shareable archive URL in an October CMS theme.
---

# Building archives

Give readers three ways to find another story. They can follow an author,
browse a month or pick a topic. Each archive uses its own CMS page and a
shared layout. You can build just the one you need.

The examples assume a layout named `default` and an article page named
`blog/post`. Substitute your own names if they differ.

## Configure the layout

Add the following to the configuration section of the layout used by your
post and archive pages. These are CMS page names relative to `pages/`.

```ini
[bloghubBase]
archiveAuthor = "blog/author"
archiveDate = "blog/date"
archiveTag = "blog/tag"
authorUseSlugOnly = 1
tagAllowMultiple = 1
```

[Base](../reference/base.md) supplies settings and needs no Twig tag.
For example, `blog/author` points to `pages/blog/author.htm`. The page itself
decides that readers visit `/writers/alex`.

## Give an author a public URL

Set **Author Slug** on the backend user account, for example `alex`.
Set a display name as well. Without a public slug the URL helper falls back
to the login name, even if the archive only accepts slugs.

Create `pages/blog/author.htm` and use the same layout as the post page.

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

Visit `/writers/alex`. With `authorUseSlugOnly = 1` the archive returns 404
for an unknown public slug. When linking to the archive, check that the
author and the public slug both exist.

```twig
{% if post.user and post.user.ratmd_bloghub_author_slug %}
    <a href="{{ post.user.bloghub.url }}">{{ post.user.bloghub.display }}</a>
{% endif %}
```

## Browse by date

Create `pages/blog/date.htm`. If you published an article in March 2025,
open `/archive/2025-03` after saving the page.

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

The filter recognises years (`2025`), months (`2025-03`), days
(`2025-03-18`) and ISO week numbers (`2025_12`). An empty archive returns
404 by default. See [date options](../reference/posts-by-date.md)
before changing that policy.

## Follow a tag

Under **Blog → Tags**, give each tag a slug, title and optional description
and colour. Assign tags to posts in the categories tab. Promote a tag to
highlight it in your theme.

Create `pages/blog/tag.htm`.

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

To link each article to its topics, add this to the single-post template.
Use the same page name you chose for `archiveTag`.

```twig
{% for topic in post.bloghub.tags %}
    <a href="{{ 'blog/tag'|page({ slug: topic.slug }) }}">{{ topic.title|default(topic.slug) }}</a>
{% endfor %}
```

With `tagAllowMultiple = 1`, try two existing tags.

| URL | Result |
| --- | --- |
| `/topics/coffee` | Posts tagged coffee |
| `/topics/coffee+travel` | Posts tagged with both |
| `/topics/coffee,travel` | Posts tagged with either |

Use a single separator per URL. Multiple slugs are resolved before filtering,
so an unknown slug can leave fewer tags in the query than you requested.

If a link returns 404, [check the page name, route and filter](./troubleshooting.md#an-archive-returns-404).
