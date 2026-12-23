RatMD.BlogHub - Update Notices
==============================

## Upgrade to Version 1.5.0

This is the last feature line for October CMS 3. Use RainLab.Blog 1.7.3 on CMS 3.7.
On CMS 4.2+ use Blog 1.7.3 or 2.0.2. Blog 2.0.1 loads a core translation trait
missing on CMS 3 and Blog 2.0.2 requires october/rain >=4.2.
New installs inspect the existing Blog post key type before adding foreign keys.

### Deprecated until 2.0

| Legacy API | Replacement |
| --- | --- |
| user.bloghub_display(), user.bloghub_slug() | user.bloghub.display, user.bloghub.slug |
| post.ratmd_bloghub_meta_data | post.bloghub.meta |
| post.bloghub_similar_posts(), post.bloghub_random_posts() | post.bloghub.related(3), post.bloghub.random(3) |
| post.bloghub_next_post(), post.bloghub_prev_post() | post.bloghub.next(), post.bloghub.previous() |
| post.bloghub_next_post_in_category(), post.bloghub_prev_post_in_category() | post.bloghub.next(1, true), post.bloghub.previous(1, true) |
| comment.render_content | comment.comment_content |
| bloghubAuthorArchive, bloghubDateArchive, bloghubTagArchive | bloghubPostsByAuthor, bloghubPostsByDate, bloghubPostsByTag |

- Check your OctoberCMS and PHP versions: **OctoberCMS V3.1+** and **PHP 8.0+** is required starting 
with Version 1.5.0.

## Upgrade to Version 1.3.0
- You may need to clear the cache using `php artisan cache:clear` when your global meta data is 
not shown anymore after the upgrade.
