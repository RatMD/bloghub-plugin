---
description: List approved replies across articles or highlight favourites.
---

# Comment List

`[bloghubCommentList]` — List approved replies across articles or highlight favourites.

## Add a sidebar list

```ini
[bloghubCommentList recentReplies]
postPage = "blog/post"
amount = 5
onlyFavorites = 0
excludePosts = "42,house-rules"
sortOrder = "created_at DESC"
```

Render with `{% component 'recentReplies' %}`. Only approved comments appear.

## Properties

| Property | Default | Behaviour |
| --- | --- | --- |
| `postPage` | Empty | CMS page for article links. Falls back to `blog/post`. |
| `excludePosts` | Empty | Skip comments on these comma-separated post IDs or slugs. |
| `amount` | `5` | Maximum number of comments. There is no pagination. |
| `sortOrder` | `published_at desc` | Falls back to `created_at DESC`, newest comments first. |
| `onlyFavorites` | `0` | Set to `1` to show favourites only. |
| `hideOnDislikes` | `0` | Hide comments by dislike count or ratio. See below. |

## Sorting and filtering

This component accepts `sortOrder` and `hideOnDislikes`. Use `created_at`,
`likes` or `dislikes` followed by `ASC` or `DESC`, for example `likes DESC`.
Unrecognised orders fall back to `created_at DESC`.

Leave `hideOnDislikes` at `0` to show all eligible comments. A value of `5`
keeps comments with fewer than five dislikes. The ratio form `:0.5` compares
dislikes to likes. A comment with no dislikes stays visible. Otherwise it
needs more than twice as many likes as dislikes to pass this example.

## Customise the partial

For the example above, create `partials/recentReplies/default.htm`.
Link to the post page and keep reader input escaped.

```twig
{% for reply in comments %}
    <p>{{ reply.display_name }} on <a href="{{ reply.post.url }}">{{ reply.post.title }}</a></p>
{% else %}
    <p>No replies yet.</p>
{% endfor %}
```

Use `amount` to cap this list. It does not paginate. Test with one pending
reply and one approved reply. Only the approved one should appear. For a
reply form and threaded pagination use [Comment Section](./comment-section.md).

For the rules behind aliases and partial overrides, see OctoberCMS components
([OCv3](https://docs.octobercms.com/3.x/cms/themes/components.html) · [OCv4](https://docs.octobercms.com/4.x/cms/themes/components.html)).

## Source

[CommentList.php](https://github.com/RatMD/bloghub-plugin/blob/next/components/CommentList.php) · [Default partial](https://github.com/RatMD/bloghub-plugin/blob/next/components/commentlist/default.htm)
