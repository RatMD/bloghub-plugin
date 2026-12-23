---
description: Move to BlogHub 1.5 and replace legacy Twig calls and archive components before 2.0.
---

# Upgrading to 1.5

BlogHub 1.5 is the final 1.x release and the last to support October CMS 3.
BlogHub 2.0 will require October CMS 4. The old names below still work in
1.5, so you can update the plugin and the theme in separate steps.

## Before updating

1. Back up your database and uploaded files. Try the update on a copy first.
2. Check [the version combinations](./start.md#choose-a-compatible-combination).
   PHP 7, October CMS 2 and October CMS 3.0 are outside the 1.5 requirements.
3. Check custom overrides in both parent and child themes. Child options now
   merge recursively with parent and global metadata settings.
4. Update through your usual October CMS package workflow. On new installations
   BlogHub matches its post references to the existing Blog key type. The
   creation migrations do not rewrite existing tables.

## Replace legacy Twig expressions

The short forms use the `bloghub` accessor on the same model. Keep the explicit
limit of three for the older recommendation helpers. The new methods default
to five.

| Legacy expression | Replacement |
| --- | --- |
| `user.bloghub_display()` | `user.bloghub.display` |
| `user.bloghub_slug()` | `user.bloghub.slug` |
| `post.ratmd_bloghub_meta_data` | `post.bloghub.meta` |
| `post.bloghub_similar_posts()` | `post.bloghub.related(3)` |
| `post.bloghub_random_posts()` | `post.bloghub.random(3)` |
| `post.bloghub_next_post()` | `post.bloghub.next()` |
| `post.bloghub_prev_post()` | `post.bloghub.previous()` |
| `post.bloghub_next_post_in_category()` | `post.bloghub.next(1, true)` |
| `post.bloghub_prev_post_in_category()` | `post.bloghub.previous(1, true)` |
| `comment.render_content` | `comment.comment_content` |

Here `user` means the backend author, often `post.user`. A RainLab.User
member is a different model.

## Rename archive components

| Old registration | Current registration |
| --- | --- |
| [`[bloghubAuthorArchive]`](../reference/author-archive.md) | `[bloghubPostsByAuthor]` |
| [`[bloghubDateArchive]`](../reference/date-archive.md) | `[bloghubPostsByDate]` |
| [`[bloghubTagArchive]`](../reference/tag-archive.md) | `[bloghubPostsByTag]` |

Update both the configuration block and its `{% component %}` call. If your
theme overrides a component partial, check the directory name under
`partials/` too. An explicit alias lets you keep the name used by templates.

```twig
[bloghubPostsByAuthor writerPosts]
authorFilter = "{{ :slug }}"
==
{% component 'writerPosts' %}
```

## Review changed behaviour

- **Guest comments** also applies to open posts. With it switched off, only signed-in readers can comment.
- Give your discussion wrapper the HTML ID configured in `commentsAnchor`, without the leading `#`. Check that page two shows the next set of comments without repeating entries.
- Author links use `archiveAuthor` on `bloghubBase` first, then the legacy `bloghubAuthorPage` view bag value, then `blog/author`.
- Tag lists respect `amount`. The default is five. Zero displays no tags.
- Check archive URLs against `YYYY`, `YYYY-MM`, `YYYY-MM-DD` or `YYYY_WW`. Week numbers use the ISO week-year, so `2020_01` starts on 30 December 2019. `date404OnInvalid` handles impossible dates and weeks. `date404OnEmpty` handles valid periods without posts.

## Check the result

- Open a post with no author, then one with a public author slug.
- Compare a post's metadata in the parent and child themes.
- Check related and random posts with a draft in the same category.
- Submit a guest comment and review it from the dashboard.

Coming from 1.3 or earlier? If global fields disappear after the upgrade, run
`php artisan cache:clear` and reopen the editor. See the [release history](../changelog/overview.md)
for changes between versions.
