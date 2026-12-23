---
description: Configure BlogHub and add a moderated discussion to an existing RainLab.Blog post.
---

# Usage

Let’s add comments to a blog post. All you need is RainLab.Blog,
BlogHub and one published article.

## Set the site defaults

1. Open **Settings → Blog → BlogHub → Comments**.
2. Switch on **Guest comments** and **Review guest comments**. This lets
   visitors reply and gives you a chance to read each comment before it goes live.
3. Open your post in **Blog**, make comments visible, choose **Open** and save.

You can turn comments off for individual posts, even when the site allows them.

## Add a discussion to an article

Keep `[blogPost]` on your article page. Add `[bloghubCommentSection]`
alongside it, then render the discussion just below the article.

Here’s how that looks in `pages/blog/post.htm` with the `default` layout.

```twig
url = "/blog/:slug"
layout = "default"

[blogPost]
slug = "{{ :slug }}"

[bloghubCommentSection]
postSlug = "{{ :slug }}"
commentsPerPage = 10
sortOrder = "created_at DESC"
==
{% if post %}
    <article>
        <h1>{{ post.title }}</h1>
        {{ post.content_html|raw }}
    </article>
    {% component 'bloghubCommentSection' %}
{% endif %}
```

Use `|raw` only for trusted article HTML. Let BlogHub render the comments.

Check your layout has `{% styles %}` in the head and `{% framework %}`
followed by `{% scripts %}` just before `</body>`. Once each is plenty.

## Check the result

1. Open the post in a private window and leave a comment as a guest.
2. In your usual window, open **Blog → Comments** and approve it.
3. Open the post in a different browser to see what other readers see.

Already spotted your reply before approving it? That’s normal. The author
may still see a pending comment.

## Choose what to add next

- [Set moderation rules](./discussion.md) or show recent replies with [Comment List](../reference/comment-list.md).
- [Add a custom field](./fields.md) for a subtitle or another detail.
- Add [Base](../reference/base.md) to your layout, then [build an archive](./archives.md)
  or list [tags](../reference/tags.md) in the sidebar.

You can use fields, tags and archives without enabling comments.

## Configuration

These options live under **Settings → Blog → BlogHub → Comments** and apply
across the site. For a single post, change its [discussion mode](./discussion.md).
For the setting keys, see [Global Settings](../reference/backend.md).

### Reactions

| Option | Default | Effect |
| --- | --- | --- |
| Favourites | On | Authors can mark favourite comments on their own posts. |
| Likes | On | Show the Like button on approved comments. |
| Dislikes | On | Show the Dislike button on approved comments. |
| Members-only votes | Off | Ask readers to sign in to like or dislike a comment. Guests can still reply if allowed. |

To pin favourites at the top, use [Comment Section](../reference/comment-section.md).

### Comment form

| Option | Default | Effect |
| --- | --- | --- |
| Guest comments | On | Let guests reply to open posts. |
| Review guest comments | On | Check guest replies before they go live. |
| Review member comments | Off | Check replies from signed-in members. Backend users skip this step. |
| Comment title | Off | Let readers add a title of up to 128 characters. |
| Markdown | On | Format comments with Markdown. Turning this off also shows older comments as plain text. |
| Honeypot | On | Add a hidden field to catch spam bots. |
| CAPTCHA | Off | Ask guests to solve an image challenge. |

### Terms of service

| Option | Default | Effect |
| --- | --- | --- |
| Require agreement | Off | Ask readers to tick a box before posting. |
| Guests only | On | Show the checkbox only to guests. |
| Checkbox text | Localised | Put the words to link in brackets, e.g. `I accept the [house rules].` |
| Page type | CMS page | Link to a CMS page or a static page. |
| CMS page | No link | Choose a page from your theme. |
| Static page | No link | Choose a page from RainLab.Pages if installed. |

To ask **everyone** to accept the terms, switch **Require agreement** on
and **Guests only** off. If only members can comment, leaving **Guests only**
on means nobody sees the checkbox.

For plain text without a link, leave the page selection empty.
