---
description: Link a sidebar of popular topics to a tag archive.
---

# Tags

`[bloghubTags]` — Link a sidebar of popular topics to a tag archive.

## Add a topic list

```twig
[bloghubTags highlights]
tagPage = "blog/tag"
onlyPromoted = 1
amount = 5
==
{% component 'highlights' %}
```

## Properties

| Property | Default | Behaviour |
| --- | --- | --- |
| `tagPage` | `blog/tag` | CMS page for the [tag archive](./posts-by-tag.md). |
| `onlyPromoted` | `0` | Set to `1` to list promoted tags only. |
| `amount` | `5` | Maximum number of tags. Set to `0` for an empty list. |

The component exposes `tags` and `tagPage`. Tags with the most published
posts come first, with ties sorted by slug. For all tags on one article
use [`post.bloghub.tags`](./posts.md#article-details).
If the list is empty, check both the promotion flag and whether the
tag belongs to at least one published post.

## Customise the partial

For the alias above, create `partials/highlights/default.htm`. Use the
component collection so an archive on the same page can also use `tags`.

```twig
{% for topic in __SELF__.tags %}
    <a href="{{ topic.url }}">{{ topic.title|default(topic.slug) }} ({{ topic.post_count }})</a>
{% else %}
    <p>No featured topics yet.</p>
{% endfor %}
```

For the rules behind aliases and partial overrides, see OctoberCMS components
([OCv3](https://docs.octobercms.com/3.x/cms/themes/components.html) · [OCv4](https://docs.octobercms.com/4.x/cms/themes/components.html)).

## Source

[Tags.php](https://github.com/RatMD/bloghub-plugin/blob/next/components/Tags.php) · [Default partial](https://github.com/RatMD/bloghub-plugin/blob/next/components/tags/default.htm)
