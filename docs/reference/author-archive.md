---
description: Migrate bloghubAuthorArchive to bloghubPostsByAuthor without changing public URLs.
---

# Author Archive

`[bloghubAuthorArchive]` is deprecated. Its [compatibility class](https://github.com/RatMD/bloghub-plugin/blob/next/components/DeprecatedAuthors.php)
extends [Posts by Author](./posts-by-author.md). Use the current registration for new pages.

## Properties

The legacy registration uses the same properties and defaults as its replacement.

<!--@include: ./posts-by-author.md#options-->

## Migrate a page

Keep the existing URL and layout. Replace `[bloghubAuthorArchive]` and its component
call together. For a route containing `:slug` the new pair looks like this.

```twig
[bloghubPostsByAuthor]
authorFilter = "{{ :slug }}"
pageNumber = "{{ :page }}"
postPage = "blog/post"
==
{% component 'bloghubPostsByAuthor' %}
```

If the original registration used a custom alias, keep that alias in both
places and keep its partial directory. Otherwise copy your overrides from
`partials/bloghubAuthorArchive/` to `partials/bloghubPostsByAuthor/`. Retain the original
page size and filters. Check an existing bookmark and the second page of
results before [finishing the upgrade](../guide/upgrade.md).
