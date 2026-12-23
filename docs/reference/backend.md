---
description: Set site-wide rules for guest comments, moderation, reactions and terms.
---

# Global Settings

Use **Settings → Blog → BlogHub** for site-wide discussion options and
**Custom Meta Fields** for [post fields](../guide/fields.md). Both settings
pages require `rainlab.blog.manage_settings`.

## Discussion defaults

The following keys correspond to the [controls in the backend](../guide/usage.md#configuration).
A post can limit who comments further. [Discussion modes](../guide/discussion.md)
do not change voting permissions.

| Setting | Default | Purpose |
| --- | --- | --- |
| `author_favorites` | On | Let backend authors mark favourites on their own articles. |
| `like_comment`, `dislike_comment` | On | Enable each vote button independently. |
| `restrict_to_users` | Off | Require sign-in to vote. |
| `guest_comments` | On | Allow guests. Use the post's [restricted mode](../guide/discussion.md) for members-only threads. |
| `moderate_guest_comments` | On | Hold guest comments for review. |
| `moderate_user_comments` | Off | Hold frontend members' replies for review. Backend replies bypass this queue. |
| `form_comment_title` | Off | Accept and show titles up to 128 characters in the thread. |
| `form_comment_markdown` | On | Render Markdown. When off, display escaped plain text. |
| `form_comment_honeypot` | On | Add a hidden spam trap. |
| `form_comment_captcha` | Off | Require a CAPTCHA response from guests. |
| `form_tos_checkbox` | Off | Require acceptance of the terms. |
| `form_tos_hide_on_user` | On | Hide the checkbox for signed-in users. |

The terms label defaults to the translated agreement text. The default source
is `cms_page`. Both page selectors start empty. If a target is missing or
RainLab.Pages is disabled, readers see the text without a link.

For a terms link, put the clickable words in square brackets in
`form_tos_label`. Choose `cms_page` in `form_tos_type` and select a page in
`form_tos_cms_page`. With RainLab.Pages you can use `static_page` and
`form_tos_static_page` instead.

For reading and saving these values in PHP, see OctoberCMS model settings
([OCv3](https://docs.octobercms.com/3.x/extend/settings/model-settings.html) · [OCv4](https://docs.octobercms.com/4.x/extend/settings/model-settings.html)).

## Editorial roles

See [Permissions](./permissions.md) for individual capabilities and reviewer access.

## Dashboard widgets

See [Dashboard Widgets](./dashboard.md) for report options and visibility.
