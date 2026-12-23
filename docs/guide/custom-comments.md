---
description: Override the comment section in a theme while keeping replies, moderation and validation working.
---

# Custom comment templates

Move the reply box below the discussion and add a “Reader replies” heading.
The component can move the form itself. For the heading, override just the
outer template so BlogHub still handles replies, voting and validation.

## Move the form

On your [single-post page](./usage.md#add-a-discussion-to-an-article), add
these properties to the existing component block above `==`.

```ini
[bloghubCommentSection]
postSlug = "{{ :slug }}"
formPosition = "below"
commentsAnchor = "replies"
```

Keep any other properties you already use. If the form is now where you
want it and you do not need a heading, you can stop here.

## Give the thread a heading

Create `partials/bloghubCommentSection/default.htm` in the active theme.
For an alias such as `[bloghubCommentSection discussion]`, use
`partials/discussion/default.htm` instead.

```twig
{% if showComments %}
    <section id="{{ commentsAnchor|e('html_attr') }}" data-bloghub-comments>
        <h2>Reader replies</h2>
        {% if showCommentsForm and commentsFormPosition == 'above' %}
            {% partial '@_comment-form' %}
        {% endif %}
        {% partial '@_comment-list' %}
        {% if showCommentsForm and commentsFormPosition == 'below' %}
            {% partial '@_comment-form' %}
        {% endif %}
    </section>
{% endif %}
```

## Choose which partial to override

The `@` prefix resolves the component's partials. Start with the wrapper
alone. Copy individual files from `components/commentsection/` only when
the corresponding markup needs to change.

| Partial | What to keep |
| --- | --- |
| `_comment-list.htm` | The recursive renderer for nested replies |
| `_single.htm` | Comment IDs, moderation controls and vote state |
| `_pagination.htm` | The paginator's links, including `cpage` and the fragment |
| `_reply.htm` | The preview of the comment being answered |
| `_comment-form.htm` | The form helper, validation inputs and reply controls |

## Keep AJAX working

In your layout, put `{% styles %}` in the head and `{% framework %}` and
`{% scripts %}` before the closing body tag. The component adds
`assets/js/comments.js` and `assets/css/comments.css`. Load them once.
The script locates `data-bloghub-comments` and uses `data-bloghub-handler`
on the controls. Keep the form inside that wrapper after an AJAX refresh.

- `onComment` submits `comment_comment`. Keep `comment_form_id`,
  `comment_time`, `comment_validation` and the CSRF field from `form_open`.
- `onCreateReply` sets `comment_parent`. `onCancelReply` returns to the
  top-level form. Try both before testing a nested reply.
- Keep the dynamic guest names `honeypotUser` and `honeypotEmail` when
  `showCommentFormHoneypot` is set. Preserve the trap fields and `comment_honey`.
- Keep `comment_tos`, `comment_title` and `comment_captcha` conditional.
  `onReloadCaptcha` replaces the challenge. Never cache a filled-in form.
- Preserve the permission checks for `onVote` and `onChangeStatus`.
  Use the [variable reference](../reference/comment-section.md#overriding-the-thread)
  to decide which actions to display.

For the scripts and markup needed to send a request, see the OctoberCMS
AJAX framework ([OCv3](https://docs.octobercms.com/3.x/cms/ajax/introduction.html) · [OCv4](https://docs.octobercms.com/4.x/cms/ajax/introduction.html)).

## Check the result

1. Reply to an approved comment, cancel, then reply again. The preview
   should follow the selected comment and the heading should appear once.
2. Set `commentsPerPage = 2` and add three approved **top-level** comments.
   Follow page two and check that the URL ends in `#replies`.
3. Close the discussion. Earlier replies should stay visible without a
   working submit button.
