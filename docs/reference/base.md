---
description: Set archive page names and lookup rules once per layout.
---

# Base

`[bloghubBase]` — Set archive page names and lookup rules once per layout.

## Configure the layout

Add the following to the configuration section of the layout used by your
post and archive pages. These are CMS page names relative to `pages/`.

```ini
[bloghubBase]
archiveAuthor = "blog/author"
archiveDate = "blog/date"
archiveTag = "blog/tag"
authorUseSlugOnly = 1
tagAllowMultiple = 1
```

For the layout file structure and the `{% page %}` tag, see OctoberCMS layouts
([OCv3](https://docs.octobercms.com/3.x/cms/themes/layouts.html) · [OCv4](https://docs.octobercms.com/4.x/cms/themes/layouts.html)).

## Properties

`[bloghubBase]` belongs on the layout. It exposes `bloghub_config` and has
no default markup. Do not render it with a component tag.

| Property | Default | Purpose |
| --- | --- | --- |
| `archiveAuthor` | `blog/author` | Author page name |
| `archiveDate` | `blog/date` | Date page name |
| `archiveTag` | `blog/tag` | Tag page name |
| `authorUseSlugOnly` | `0` | Require a public slug when finding an author |
| `date404OnInvalid` | `1` | Return a 404 for an invalid period |
| `date404OnEmpty` | `1` | Return a 404 for an empty period |
| `tagAllowMultiple` | `0` | Accept several tags in one filter |

For older layouts, link helpers can also read `bloghubAuthorPage`,
`bloghubDatePage` and `bloghubTagPage` from `[viewBag]`. Keep these in sync
with the archive pages if you use both approaches.

## Read a setting in Twig

```twig
{% if bloghub_config.tagAllowMultiple == '1' %}
    <p>Separate topics with a comma to match any of them.</p>
{% endif %}
```

Create the [archive pages](../guide/archives.md) before publishing links.
The value `blog/tag` refers to `pages/blog/tag.htm`, even when the public URL
starts with `/topics/`. Base supplies configuration during `init()` and has
no default partial. Put the hint above in a layout or theme partial.

## Source

[Base.php](https://github.com/RatMD/bloghub-plugin/blob/next/components/Base.php)
