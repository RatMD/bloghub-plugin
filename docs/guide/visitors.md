---
description: Understand post views, visitor records and the effect of caching on BlogHub counters.
---

# Views and visitors

How often was an article opened, and how many different visitors read it? BlogHub keeps two counters per article. Three
uncached visits from the same new visitor add **three views** and
**one unique view**.

## Show the counters on a post

Put this snippet below the headline on a page using RainLab.Blog’s
`blogPost` component.

```twig
<p>Views: {{ post.bloghub.views }} · Unique views: {{ post.bloghub.unique_views }}</p>
```

The count updates after the page renders. The number on screen can be one
view behind the backend.

## Where the numbers come from

At `cms.page.end` BlogHub looks for a `post` page variable. A custom page
that only exposes `story` will miss this step. The counters increase for
requests without a backend session, including signed-in frontend readers.
Backend visits can still mark an article as seen in the visitor record.

The visitor identifier is derived from the remote address and browser user
agent. When the latter is absent, the fallback changes daily. Visitor records
keep lists of seen post IDs and liked or disliked comment IDs. The identifier
is separate from a guest comment's author name and email address.

A shared proxy can combine readers. Switching browser can split one reader
into two. Review which data you retain and explain the behaviour in your
site's privacy information. Clearing a browser cookie alone does not reset
the server-side record.

## Check the counters

1. Publish a new article. Avoid the backend preview so your first visit
   has not already been marked as seen.
2. Open its public URL twice in the same signed-out browser with full-page
   caching disabled. A cached response may never reach OctoberCMS.
3. Refresh the **Blog** post list. With a fresh visitor record, expect
   two views and one unique view. If both counters stay at zero, check
   the backend session and the `post` variable first.

To compare articles, see [Dashboard widgets](../reference/dashboard.md).
