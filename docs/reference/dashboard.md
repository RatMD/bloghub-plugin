---
description: Configure the BlogHub dashboard for a morning moderation round or an editorial review.
---

# Dashboard widgets

Open the backend dashboard, customise it and add the BlogHub widgets.
For an editor, put the pending queue first. For a planning meeting, put
the publication chart beside the most read posts.

## Comments List

Choose the article page in `postPage`, typically `blog/post`. Set `defaultTab`
to `pending`, `approved`, `rejected` or `spam`. Each tab shows the six newest
comments in that state. Use **Blog → Comments** for the full queue.
Changing the initial tab does not change the site's moderation policy.

## Posts List

Select `postPage` for article links. Choose `defaultOrder` for up to ten
published posts. Drafts and scheduled posts appear only in the totals.

| Order | Editorial question |
| --- | --- |
| `by_published` | What did we publish most recently? |
| `by_views` | Which posts attracted the most page views? |
| `by_visitors` | Which posts reached the most distinct visitor records? |

View-based orders use publication time to break ties. Compare
[views and visitors](../guide/visitors.md) before declaring a runaway hit.

## Posts Statistics

Set `defaultDateRange` to `7 days`, `14 days`, `31 days`, `3 months`,
`6 months` or `12 months`. The widget starts at 14 days. The date range
groups articles by publication date. An older article that goes viral today
does not become a new publication.

The chart splits the selected period into seven intervals, including today.
Views and visitors are lifetime totals for posts published in each interval.
A reader who visits two posts can count once for each post.

If a widget or action is missing, check [editorial permissions](./permissions.md#editorial-roles).

To build a dashboard widget of your own, see OctoberCMS report widgets
([OCv3](https://docs.octobercms.com/3.x/extend/backend/report-widgets.html) · [OCv4](https://docs.octobercms.com/4.x/extend/backend/report-widgets.html)).
