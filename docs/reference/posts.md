---
description: Use BlogHub's Twig helpers for post metadata, authors, reading time and recommendations.
---

# Posts and authors

BlogHub adds a `bloghub` helper to RainLab.Blog posts and backend users.
In a `blogPosts` loop, use the loop variable in place of `post`.

```twig
{% set story = post.bloghub %}
{% set author = story.author %}
{% if author %}
    <a href="{{ author.bloghub.url }}">{{ author.bloghub.display_name }}</a>
{% endif %}
<span>{{ story.detail_published_ago }} · {{ story.detail_read_time }}</span>
```

Configure the author archive in [bloghubBase](./base.md) before using
the profile link. A post can outlive its author account, hence the guard.

## Article details

| Expression on `post.bloghub` | Result |
| --- | --- |
| `detail_meta_title` | SEO title, falling back to the post title. |
| `detail_meta_description` | SEO description, falling back to text from the excerpt or summary. |
| `detail_published_ago` | Relative publication time. |
| `detail_read_time` | Localised estimate based on 200 words per minute. |
| `detail_read_time(false)` | Separate `minutes` and `seconds` for your own formatting. |
| `meta` | Associative array of [custom fields](../guide/fields.md). |
| `tags`, `promoted_tags` | All assigned tags or the promoted subset. |
| `author` | Backend user, if available. |
| `comments`, `comments_count` | Related comments and their count, including entries awaiting moderation. |

For a public discussion use the [comment components](./comments.md). The raw
relation does not apply the thread's visibility rules.

## What to read next

```twig
{% set suggestions = post.bloghub.related(3) %}
{% if suggestions is empty %}
    {% set suggestions = post.bloghub.random(3) %}
{% endif %}
{% for item in suggestions %}
    <a href="{{ 'blog/post'|page({ slug: item.slug }) }}">{{ item.title }}</a>
{% endfor %}
```

Replace `blog/post` with your CMS page name. Pass IDs you've already shown
as the second argument, for example `random(3, [12, 19])`.

| Method | Selection |
| --- | --- |
| `next(1, false)` | Newer posts. Set the second argument to `true` to restrict categories. |
| `previous(1, false)` | Older posts with the same option. `prev` is an alias. |
| `related(5, [])` | Published posts sharing at least one category **and** one tag. |
| `random(5, [])` | A random selection of published posts. |

With a limit of one, `next` and `previous` return a post or `null`. A larger
limit returns a collection. Both recommendation methods leave out the
current article. If there are no matching tags, even the most closely
related sequel will miss the shortlist.

## Author profiles

On the author archive use `author.bloghub`. In the example above,
`author` comes from `post.bloghub.author`.

| Property | Result |
| --- | --- |
| `slug` | Public profile identifier. |
| `url` | Link to the configured author page using the slug or login. |
| `display_name` or `display` | Author's display name. |
| `about_me` or `about` | Profile biography. |
| `count` | Total posts, including unpublished work. |

## Views

`views` counts views, `unique_views` counts distinct visitor records and
`has_seen` checks the current visitor. BlogHub looks for a `post` variable
at the end of the CMS page lifecycle and skips backend users. Test in a
signed-out window if the counter seems to be taking the afternoon off.

Visitor matching uses the remote address and browser user agent, with a
time-based fallback. Several readers may share an address and one reader
may use several browsers. Treat the figures as estimates.
See [Views and visitors](../guide/visitors.md) for a repeatable test.

## PHP access

In PHP, call the getters on the same helper. For example, with a
RainLab.Blog `$post` model already loaded, `$post->bloghub->getMeta()`
returns the field values and `$post->bloghub->getRelated(3)` fetches
suggestions. The [upgrade guide](../guide/upgrade.md) maps older accessors
to their replacements.
