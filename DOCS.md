# Getting started with BlogHub

[Full documentation](https://docs.rat.md/bloghub-plugin/) ·
[Live demo](https://themes.rat.md/newshub) · [Source code](https://github.com/RatMD/bloghub-plugin)

Already publishing with RainLab.Blog? Pick an article you would like readers to discuss. By the end
of this guide it will have a comment section, a queue for guest replies and a little more room for
your editors to work.

BlogHub extends your existing RainLab.Blog posts. Categories, articles and publishing dates stay
where they are. You can add fields, tags and author profiles without rebuilding the blog.

## Before you start

BlogHub 1.5 is the final release series supporting OCv3. Use PHP 8.0 or later within PHP 8, subject
to your CMS requirements, and October CMS 3.1 or later within OCv3 or OCv4.

- Use RainLab.Blog 1.x on OCv3.
- On OCv4.2+ you can also use RainLab.Blog 2.x starting at 2.0.2.
- RainLab.User 3.x adds frontend member accounts. RainLab.Pages can supply a static terms page.
  RainLab.Translate 2.x supports multilingual sites.

Already running BlogHub? Read the [upgrade guide](https://docs.rat.md/bloghub-plugin/guide/upgrade.html) 
first.

## Install BlogHub

Choose one installation method.

### Marketplace installation

Add RainLab.Blog and BlogHub to the same Marketplace project, connect your site and install both
plugins through the backend plugin manager.

### Manual installation

**Install and enable RainLab.Blog first.** If it is already active, check its version.
Then run the following commands from the directory containing Artisan.

```sh
php artisan plugin:install RatMD.BlogHub --want=1.5
php artisan plugin:list
```

### Verify the installation

Check the installed versions and open **Blog** in the backend. You should see **Tags** and
**Comments**. For version-specific commands and local development, follow the
[installation guide](https://docs.rat.md/bloghub-plugin/guide/installation.html).

## Give readers a place to reply

Open the CMS page that displays a single post. Keep its existing `blogPost` component and add the
following above the `==` separator.

```ini
[bloghubCommentSection]
postSlug = "{{ :slug }}"
commentsPerPage = 10
formPosition = "below"
```

Use the slug parameter from your own route. Below the article, render the component.

```twig
{% component 'bloghubCommentSection' %}
```

Include `{% styles %}` in the layout head and `{% framework %}` followed by `{% scripts %}` before
the closing body tag. If your theme already includes them, once is plenty.

In the post editor, enable comments and choose **Open**. Allow guest comments in **Settings → Blog →
BlogHub**. Open the published article while signed out and submit a reply. By default, guest replies
wait in **Blog → Comments** for approval. Approve yours and check the article from another session.

See [Moderating comments](https://docs.rat.md/bloghub-plugin/guide/discussion.html) and
[Custom comment templates](https://docs.rat.md/bloghub-plugin/guide/custom-comments.html) for the
next steps.

## Give editors a subtitle

Open **Settings → Blog → Custom Meta Fields**. Add a field called `subtitle`, choose **Text** and
enter this configuration.

```yaml
label: Subtitle
tab: Editorial
span: full
```

Save the settings. Edit your article and enter a subtitle under **Editorial**. Place this below the
article heading.

```twig
{% if post.bloghub.meta.subtitle|default('') %}
    <p class="lead">{{ post.bloghub.meta.subtitle|e }}</p>
{% endif %}
```

A subtitle is a good start. For a photo credit or a list of downloads, try
[nested forms and repeaters](https://docs.rat.md/bloghub-plugin/guide/fields.html).

## Explore the demo

The [NewsHub magazine](https://themes.rat.md/newshub) shows how a theme can combine BlogHub
features. Open an article, follow its author and try a tag. NewsHub is optional.

- [Build author, date and tag archives](https://docs.rat.md/bloghub-plugin/guide/archives.html)
- [Related posts and reading time](https://docs.rat.md/bloghub-plugin/reference/posts.html)
- [Understand views and visitors](https://docs.rat.md/bloghub-plugin/guide/visitors.html)
- [Configure dashboard widgets](https://docs.rat.md/bloghub-plugin/reference/dashboard.html)
- [Import demo posts with images](https://docs.rat.md/bloghub-plugin/guide/import.html)

## Need a little help?

Try [Troubleshooting](https://docs.rat.md/bloghub-plugin/guide/troubleshooting.html) or search
[GitHub issues](https://github.com/RatMD/bloghub-plugin/issues). Include your CMS, PHP, database and
plugin versions and a small example. Please leave credentials and reader details out of the report.
