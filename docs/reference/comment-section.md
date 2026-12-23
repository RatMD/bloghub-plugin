---
description: Render a discussion and handle replies on a single article.
---

# Comment Section

`[bloghubCommentSection]` — Render a discussion and handle replies on a single article.

## Discussion on a post

Add this section to the configuration of a page that already runs `blogPost`.

```ini
[bloghubCommentSection]
postSlug = "{{ :slug }}"
commentsPerPage = 10
sortOrder = "created_at DESC"
commentHierarchy = 1
formPosition = "below"
```

Place `{% component 'bloghubCommentSection' %}` after the article. The
layout needs October's AJAX framework and the component assets. Include
`{% styles %}` in the head and `{% framework %}` followed by `{% scripts %}`
before the closing body tag.

## Properties

| Property | Default | Behaviour |
| --- | --- | --- |
| `postSlug` | Empty | Falls back to the post component's slug, then the route slug. |
| `pageNumber` | Empty | Reads the `cpage` query parameter when unset. |
| `commentsPerPage` | `10` | Number of entries per page. |
| `sortOrder` | `created_at desc` | Newest first. Use `created_at ASC` for oldest first. |
| `hideOnDislikes` | `0` | Hide comments by dislike count or ratio. See below. |
| `commentHierarchy` | `1` | Nest replies. Set to `0` for a flat conversation. |
| `pinFavorites` | `0` | Place favourites first. |
| `formPosition` | `above` | Move the form `below` the thread if preferred. |
| `disableForm` | `0` | Hide the form. To stop submissions, close the post. |
| `commentsAnchor` | `comments` | ID of the discussion and fragment on pagination links. Use a unique ID such as `replies`. |

## Sorting and filtering

This component accepts `sortOrder` and `hideOnDislikes`. Use `created_at`,
`likes` or `dislikes` followed by `ASC` or `DESC`, for example `likes DESC`.
Unrecognised orders fall back to `created_at DESC`.

Leave `hideOnDislikes` at `0` to show all eligible comments. A value of `5`
keeps comments with fewer than five dislikes. The ratio form `:0.5` compares
dislikes to likes. A comment with no dislikes stays visible. Otherwise it
needs more than twice as many likes as dislikes to pass this example.

## Overriding the thread

Start with `components/commentsection/default.htm` and its partials. Keep
the data attributes the JavaScript uses to identify comments and actions.
Both components use `comments`, so keep each list in its own component scope
when combining them on one page.

| Purpose | Template variables |
| --- | --- |
| Thread | `showComments`, `comments`, `showCommentsHierarchical`, `commentsMode` |
| Form | `showCommentsForm`, `commentsFormPosition`, `showCommentFormTitle`, `allowCommentFormMarkdown` |
| Terms and CAPTCHA | `showCommentFormTos`, `commentFormTosLabel`, `showCommentFormCaptcha`, `captchaImage` |
| Identity | `currentUser`, `isLoggedIn`, `currentUserIsGuest`, `currentUserIsFrontend`, `currentUserIsBackend` |
| Actions | `currentUserCanComment`, `currentUserCanModerate`, `currentUserCanLike`, `currentUserCanDislike`, `currentUserCanFavorite` |

Each comment exposes `display_name`, `avatar`, `published_ago` and
`comment_content`. Use `current_likes` and `current_dislikes` for the
reader's vote, and `likes` and `dislikes` for the totals.

The reply preview returns rendered HTML in `reply` and the selected ID in
`comment.id`. Custom scripts should use the markup for the preview.

The AJAX handlers are `onComment` for submission, `onCreateReply` and
`onCancelReply` for replies, `onReloadCaptcha` for a new challenge,
`onVote` for reactions and `onChangeStatus` for moderation. Check the
[posting policy](../guide/discussion.md) before changing the controls.

Copy the wrapper to `partials/bloghubCommentSection/default.htm` in the
active theme. Keep the form and list inside the wrapper so AJAX updates
can find their targets. Follow the [custom template walkthrough](../guide/custom-comments.md)
for a working override. Try submitting a reply as a guest and reviewing it
in a separate browser session.

[Form](https://github.com/RatMD/bloghub-plugin/blob/next/components/commentsection/_comment-form.htm) · [List](https://github.com/RatMD/bloghub-plugin/blob/next/components/commentsection/_comment-list.htm) · [Single comment](https://github.com/RatMD/bloghub-plugin/blob/next/components/commentsection/_single.htm)

For calling a component handler from a form, see OctoberCMS AJAX handlers
([OCv3](https://docs.octobercms.com/3.x/cms/ajax/handlers.html) · [OCv4](https://docs.octobercms.com/4.x/cms/ajax/handlers.html)).

## Source

[CommentSection.php](https://github.com/RatMD/bloghub-plugin/blob/next/components/CommentSection.php) · [Default partial](https://github.com/RatMD/bloghub-plugin/blob/next/components/commentsection/default.htm)
