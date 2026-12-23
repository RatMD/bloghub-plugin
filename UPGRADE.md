# Upgrading to BlogHub 1.5

[Upgrade guide](https://docs.rat.md/bloghub-plugin/guide/upgrade.html) ·
[Release history](https://docs.rat.md/bloghub-plugin/changelog/overview.html) ·
[Live demo](https://themes.rat.md/newshub)

BlogHub 1.5 is the final release series for OCv3. BlogHub 2 will require OCv4. You can update your
theme's Twig calls now while the older names still work.

## Prepare a staging copy

Back up the database, media, theme overrides and Composer lock file. Check PHP 8.0+ within PHP 8 and
October CMS 3.1+ within OCv3 or OCv4. Use the higher PHP minimum required by the CMS.

Keep RainLab.Blog on 1.x for OCv3. On OCv4.2+ you can also use Blog 2.x starting at 2.0.2.
If you have 2.0.0 or 2.0.1, update Blog before installing BlogHub 1.5. Compare the
[tested combinations](https://docs.rat.md/bloghub-plugin/guide/start.html) before changing both
plugins together.

Update through the October CMS plugin manager or your existing Composer workflow. Check migrations
before reopening the site. New installations match post foreign keys to the Blog table. Existing
tables are not rewritten by those creation migrations.

## Check changed behaviour

- Review **Guest comments**. Disabling it now restricts open posts to signed-in users.
- Check custom author links. The layout's `archiveAuthor` takes precedence over the old view bag
  value.
- Check tag lists that relied on a fixed five entries. The configured `amount` now applies.
- Update custom discussion wrappers to use `commentsAnchor` as their HTML ID. Test page two.
- Check date links for invalid dates and ISO weeks. Week headings now use the ISO week-year.
- Review global, parent and child field definitions. Options now merge recursively in that order.

## Retire older names

Replace `post.ratmd_bloghub_meta_data` with `post.bloghub.meta` and `comment.render_content` with
`comment.comment_content`. Use `user.bloghub.display` and `user.bloghub.slug` for backend authors.

Use `post.bloghub.related(3)` and `post.bloghub.random(3)` to preserve a three-article list. Both
methods default to five. For neighbouring posts use `next()` and `previous()` on `post.bloghub`.

Replace `bloghubAuthorArchive`, `bloghubDateArchive` and `bloghubTagArchive` with
`bloghubPostsByAuthor`, `bloghubPostsByDate` and `bloghubPostsByTag`. Update the component call and
any partial overrides together. The
[complete replacement table](https://docs.rat.md/bloghub-plugin/guide/upgrade.html) includes
category-specific navigation.

## Check the result

Open an older article, save a tag, test a guest reply and compare a valid and invalid archive date.
Coming from 1.3 or earlier? If global metadata is missing, verify your field settings before
clearing the application cache with `php artisan cache:clear`.

For unexpected results, see
[Troubleshooting](https://docs.rat.md/bloghub-plugin/guide/troubleshooting.html) and
[GitHub issues](https://github.com/RatMD/bloghub-plugin/issues).
