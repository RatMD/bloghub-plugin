---
description: Configure a discussion on a post or list approved comments across the blog.
---

# Comment components

Use `bloghubCommentSection` for a conversation on one post. Use
`bloghubCommentList` for a sidebar showing activity across the blog.

## Discussion on a post

[Comment Section](./comment-section.md) resolves a single article, renders the thread and handles submissions.

## Recent comments

[Comment List](./comment-list.md) links approved replies back to their articles.

## Sorting and filtering

Both components accept `sortOrder` and `hideOnDislikes`. Use `created_at`,
`likes` or `dislikes` followed by `ASC` or `DESC`, for example `likes DESC`.
Unrecognised orders fall back to `created_at DESC`.

Leave `hideOnDislikes` at `0` to show all eligible comments. A value of `5`
keeps comments with fewer than five dislikes. The ratio form `:0.5` compares
dislikes to likes. A comment with no dislikes stays visible. Otherwise it
needs more than twice as many likes as dislikes to pass this example.

## Overriding the thread

See the [template variables and handlers](./comment-section.md#overriding-the-thread)
and the [custom template walkthrough](../guide/custom-comments.md).
