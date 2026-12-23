---
description: Find OctoberCMS logs and fix missing BlogHub menus, blank lists, broken forms and archive errors.
---

# Troubleshooting

## Start here

Reproduce the problem once. Note the time, the page URL and whether you
were signed in. If the problem started after an update, note which plugin
or theme changed. Run the commands below from the OctoberCMS project root,
the directory that contains `artisan`.

### Check the logs

Open **Settings** in the backend and search for **Event Log**. Find the
first error at the time of your test. The message and the first file it
mentions are usually more useful than the last line of the stack trace.

- **The backend will not open.** Check `storage/logs/system.log`. If the
  file is missing, look for a dated log in the same directory or check
  `LOG_CHANNEL` and `config/logging.php`. If OctoberCMS recorded nothing,
  check the PHP and web server error logs.
- **A URL returns 404.** Check the **Request Log** if request logging is
  enabled. Compare the requested path with the route in your CMS page.
- **A button does nothing.** Open your browser’s developer tools, select
  **Network** and click the button again. If a request fails, check its
  status and response. If no request appears, check **Console** for a
  JavaScript error.

### Check the installed plugins

```sh
php artisan plugin:list
```

Look for `RainLab.Blog` and `RatMD.BlogHub`. Check that both are enabled
and compare their versions with the [compatibility table](./start.md#choose-a-compatible-combination).
On OCv3, use RainLab.Blog 1.x. If either plugin is missing, follow the
[installation guide](./installation.md).

### Clear stale caches

If you still see old settings, templates or routes after a change, clear
the caches on your development site and reload the affected page.

```sh
php artisan optimize:clear
```

This also clears the default application cache. On a live site, check
whether other applications share that cache before running the command.
If you only changed configuration, `php artisan config:clear` is enough
to remove cached configuration.

### Restore missing public assets

If the page loads without styling or the reply button stops working,
look for CSS or JavaScript requests returning 404 in **Network**.

Only run this command if your web server serves a mirrored `public/`
directory. Skip it if the server serves the project root directly.

```sh
php artisan october:mirror
```

This creates links to public files, including plugin assets. If your
deployment uses a different mirror destination, use that destination
instead. Reload the page and check that the missing file now loads.

## The Blog menu is missing

**The entire Blog menu is missing.** Check RainLab.Blog first. It provides
the menu that BlogHub extends. If an administrator can see it but an editor
cannot, check the editor’s role.

**Only Tags or Comments is missing.** Check the account’s
[BlogHub permissions](../reference/permissions.md). Access to posts does
not automatically grant access to tags or the moderation queue.

**The log mentions a missing table or column.** Check whether a migration
failed during installation. Resolve the first error, back up the database
and review pending migrations before running the following command.

```sh
php artisan october:migrate
```

This applies **all pending migrations** on the site, including those from
other plugins. Check the event log again before retrying a failed migration.

## Tags or Comments opens a blank page

Even an empty list should have a toolbar. If the sidebar appears but the
entire list area is blank, check the logs first.

On OCv4, check whether `plugins/ratmd/bloghub` is a symbolic link or a
Windows junction. If its target is outside the CMS project, OctoberCMS
can find the plugin but refuse to render its backend templates.

To confirm, try a copy of the plugin inside a separate development
installation. If the lists appear there, check `restrict_base_dir` in
`config/system.php`. Keep the directory restriction enabled in production.
The public asset mirror does not control access to backend templates.

## A field is missing or blank

**The editor cannot see the field.** Open **Settings → Blog → Custom Meta
Fields**. Check the field name and YAML. Start with a simple text field
and add options one at a time. If BlogHub reports a row number, open that
entry and check its name, type and YAML. Use `label: Subtitle` rather than
a bare word or a list. Older invalid entries are skipped in the post editor.

**The editor sees a value but the article does not.** Check the field key
in Twig. A field named `subtitle` is available as `post.bloghub.meta.subtitle`.
Save a value on the article you are viewing and confirm that the active
theme uses the partial you edited.

If you use a child theme, check the parent and child definitions for the
same key. See [Custom post fields](./fields.md) for a working example or
[Upgrading to 1.5](./upgrade.md) for older Twig expressions.

## The form is missing or rejects a reply

**The entire discussion is missing.** Use a published article. Check that
comments are visible on the post and that the [Comment Section](../reference/comment-section.md)
receives the article’s slug.

**The comments appear but the form is missing.** Check `disableForm` and
the article’s [discussion mode](./discussion.md#choose-a-policy-for-the-post).
Open the same URL in a private window. If only guests are affected, check
**Guest comments** under [Configuration](./usage.md#configuration).

**The submit button does nothing.** Compare your layout with the
[working example](./usage.md#add-a-discussion-to-an-article). Include
`{% framework %}` and `{% scripts %}` once each. Check that `comments.js`
loads successfully.

**The form rejects a reply.** Copy your draft, reload the article and try
again. Complete any CAPTCHA and tick the agreement box if shown. If a
custom form still fails, compare its hidden inputs with the
[original form](./custom-comments.md). Check that a page cache is not
serving an old form to a new visitor.

## A comment is visible only to its author

Open **Blog → Comments** and check the status. A guest may see their own
pending reply while other readers are still waiting for approval.

If the reply is pending, review it and check the article in a second
browser session. **Review guest comments** and **Review member comments**
apply to different groups of readers. Backend users’ replies are approved immediately.
See [Moderating comments](./discussion.md) for the full workflow.

If an approved reply is missing only from a sidebar, check the
[Comment List filters](../reference/comment-list.md). The list may show
only favourites or exclude the article.

## An archive returns 404

Check the CMS page name and the public URL separately. For example, a file
named `pages/blog/author.htm` can have the route `/writers/:slug/:page?`.
Set `archiveAuthor` to `blog/author` and visit `/writers/alex` to test an
author whose public slug is `alex`.

- **Author archive** — with `authorUseSlugOnly` enabled, a login name
  cannot replace a missing public slug.
- **Date archive** — try a month with a published post. An impossible date
  such as `2025-02-29` and a valid month without posts can both return 404.
  [Date settings](../reference/posts-by-date.md) control these cases separately.
- **Tag archive** — try one existing tag slug first. For several tags,
  enable `tagAllowMultiple` on the shared layout.

Compare the layout and route parameters with the [archive examples](./archives.md).

## Still stuck?

Search the [BlogHub issues](https://github.com/RatMD/bloghub-plugin/issues)
for the first error message. If there is no match, [open an issue](https://github.com/RatMD/bloghub-plugin/issues/new)
and include the following details.

- Your OctoberCMS, PHP, database, RainLab.Blog and BlogHub versions.
- The steps to reproduce the problem and whether you were a guest, member or backend user.
- What you expected and what happened instead.
- The smallest relevant page or component example and the first matching log entry.

Remove passwords, tokens, cookies and reader details before posting.
Keep your `.env` and `auth.json` files private.
