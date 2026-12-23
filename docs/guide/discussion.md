---
description: Choose who can comment, moderate replies and configure spam controls for a post.
---

# Moderating comments

You can let anyone join a discussion and still review each guest reply
before it appears. Start with a published post that already has a
[comment form](./usage.md#add-a-discussion-to-an-article). This example
keeps the conversation public while you decide what gets published.

## Choose a policy for the post

In the post editor, use the **Comments** tab. Turn visibility off to hide the
entire section. Leave it on and choose a mode to keep earlier replies visible.

| Mode | Who can submit a comment? |
| --- | --- |
| `open` | Guests and signed-in users |
| `restricted` | Signed-in frontend or backend users |
| `private` | Backend users only |
| `closed` | Nobody. Existing comments remain visible. |

For this example, choose **Open** and save the post. Under
**Settings → Blog → BlogHub**, enable **Guest comments** and **Review guest
comments**. The first lets guests submit a reply. The second holds it for
review.

The mode controls who can **write**. Even in `private` mode, readers can see
approved replies while visibility is on. Switch visibility off to hide the
whole thread.

## Review a reply

1. Open the article in a private window and submit a guest reply.
2. Open **Blog → Comments** or the [Comments List widget](../reference/dashboard.md)
   with an account that has [moderation rights](../reference/permissions.md).
3. Approve the reply and reload the article in a different browser. The
   original guest may already see their own pending reply.

For other submissions, **Reject** keeps a reply out of the thread and
**Spam** marks it as unwanted. Deleting a comment needs a separate permission.

## Moderate members separately

With RainLab.User, enable **Review member comments** to hold replies from
signed-in readers too. Backend replies are approved immediately. If you are
signed in to both accounts, the backend session takes precedence.

## Set the house rules

- Enable the honeypot for a check that requires no extra input from readers.
- Enable CAPTCHA if guests need an additional challenge.
- Link your terms to a CMS page or, with RainLab.Pages, a static page.
  Put the linked words in brackets, as in `I agree to the [house rules].`
- Decide whether readers can vote, whether votes require sign-in and whether
  authors can mark favourites. Pinning favourites is a separate display option.

See [Configuration](./usage.md#configuration) for the defaults or
[customise the form](./custom-comments.md) to match your theme.
