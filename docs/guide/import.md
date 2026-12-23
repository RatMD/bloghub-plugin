---
description: Ship demo articles, local featured images and BlogHub metadata with an October CMS theme.
---

# Importing demo posts

A magazine demo feels rather empty without an article. This recipe
imports one published post with a featured image, a category and a
subtitle. BlogHub’s `PostImport` reads the files bundled with your theme,
so the demo does not depend on an external image service.

Use a development site. The seed writes to the database and attaches
the photograph to the post.

## Prepare the theme

In a theme directory called `my-journal`, create these files. Supply your own
JPEG and use the [subtitle field](./fields.md) from the previous example.

```text
themes/my-journal/
  seeds/
    data.yaml
    data/posts.json
    media/pier.jpg
```

## Register the importer

Add this entry to `seeds/data.yaml`.

```yaml
- name: Journal articles
  class: RatMD\BlogHub\Classes\PostImport
  file: seeds/data/posts.json
  attributes:
      file_format: json
      auto_create_categories: true
      theme_seed: true
```

Keep the JSON in `seeds/data/` and images directly in `seeds/media/`.
The importer looks for images by file name. It requires the media directory
even if you import a post without an image.

## Describe the article

Put this array in `seeds/data/posts.json`. Replace the email with an existing
backend author's address and use a publication time in the past.

```json
[
  {
    "title": "A morning on the pier",
    "slug": "a-morning-on-the-pier",
    "author_email": "alex@example.com",
    "categories": ["Field notes"],
    "content": "The last ferry left at six.",
    "content_html": "<p>The last ferry left at six.</p>",
    "published": 1,
    "published_at": "2025-03-18 09:00:00",
    "featured_image_urls": ["pier.jpg"],
    "bloghub_meta": { "subtitle": "A quiet start on the coast" }
  }
]
```

- Supply a unique `slug` for each article. Rows without a title are skipped.
- With `auto_create_categories` enabled the data needs a `categories` column.
- `author_email` looks up an author. It does not create an account.
- Despite its name, `featured_image_urls` accepts local files here. A missing
  file stops the seed. Use an empty array for an article without photographs.
- `bloghub_meta` maps field names to values. Define the editor fields separately.

## Run the seed

From the CMS root, pass the directory containing the seeds, even if a child
theme is active. For NewsHub that directory is `ratmd-newshub`.

```sh
php artisan theme:seed my-journal
```

## Check the result

Open **Blog → Posts** and find *A morning on the pier*. Check the featured
image, the **Field notes** category and the subtitle. If the subtitle is
missing, check that the active theme defines the `subtitle` field.

Run the seed again. There should still be one article with that slug.
BlogHub skips existing slugs, even if you changed the JSON. Edit an
imported article in the backend to update it.

For a regular import without `theme_seed`, image paths are relative to
`storage/app/media`. The theme-specific duplicate check and metadata import
only apply to theme seeds.
