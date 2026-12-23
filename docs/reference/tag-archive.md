---
description: Migrate bloghubTagArchive to bloghubPostsByTag without changing public URLs.
---

# Tag Archive

`[bloghubTagArchive]` is deprecated. Its [compatibility class](https://github.com/RatMD/bloghub-plugin/blob/next/components/DeprecatedTag.php)
extends [Posts by Tag](./posts-by-tag.md). Use the current registration for new pages.

## Properties

The legacy registration uses the same properties and defaults as its replacement.

<!--@include: ./posts-by-tag.md#options-->

## Migrate a page

Keep the existing URL and layout. Replace `[bloghubTagArchive]` and its component
call together. For a route containing `:slug` the new pair looks like this.

```twig
[bloghubPostsByTag]
tagFilter = "{{ :slug }}"
pageNumber = "{{ :page }}"
postPage = "blog/post"
==
{% component 'bloghubPostsByTag' %}
```

If the original registration used a custom alias, keep that alias in both
places and keep its partial directory. Otherwise copy your overrides from
`partials/bloghubTagArchive/` to `partials/bloghubPostsByTag/`. Retain the original
page size and filters. Check an existing bookmark and the second page of
results before [finishing the upgrade](../guide/upgrade.md).
