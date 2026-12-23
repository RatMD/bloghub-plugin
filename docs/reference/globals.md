---
description: Trace Twig variables to their components and avoid name collisions in October CMS layouts.
---

# Template Variables

BlogHub supplies these variables when the corresponding component runs.
A page without that component cannot assume the value exists.

| Source | Page variables |
| --- | --- |
| [Base](./base.md) | `bloghub_config` holds layout properties. |
| [Posts by Author](./posts-by-author.md) | `author` and `posts` |
| [Posts by Date](./posts-by-date.md) | `date`, `dateType`, `dateFormat` and `posts` |
| [Posts by Tag](./posts-by-tag.md) | `tag` or `tags`, plus `posts` |
| [Posts by Comment Count](./posts-by-comment-count.md) | `posts` |
| [Tags](./tags.md) | `tags` and `tagPage` |
| [Comment List](./comment-list.md) | `comments` |
| [Comment Section](./comment-section.md#overriding-the-thread) | `comments`, visibility flags, reader identity and form state |

For Twig expressions, filters and loops, see OctoberCMS templating
([OCv3](https://docs.octobercms.com/3.x/markup/templating.html) · [OCv4](https://docs.octobercms.com/4.x/markup/templating.html)).

## Avoid collisions

A multi-tag archive and a topic sidebar can both set `tags`. Name the sidebar
and use its public collection directly. Inside its own component partial,
use `__SELF__.tags` instead.

```twig
[bloghubTags sidebarTopics]
tagPage = "blog/tag"
amount = 3
==
{% for topic in sidebarTopics.tags %}
    <a href="{{ topic.url }}">{{ topic.title|default(topic.slug) }}</a>
{% endfor %}
```

An alias does not rename a page variable. In particular, both comment
components write `comments`. Keep them on separate pages when you rely
on that shared value. For a single article, access [post helpers](./posts.md)
through `post.bloghub` on the RainLab.Blog model.
