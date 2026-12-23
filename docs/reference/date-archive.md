---
description: Migrate bloghubDateArchive to bloghubPostsByDate without changing public URLs.
---

# Date Archive

`[bloghubDateArchive]` is deprecated. Its [compatibility class](https://github.com/RatMD/bloghub-plugin/blob/next/components/DeprecatedDates.php)
extends [Posts by Date](./posts-by-date.md). Use the current registration for new pages.

## Properties

The legacy registration uses the same properties and defaults as its replacement.

<!--@include: ./posts-by-date.md#options-->

## Migrate a page

Keep the existing URL and layout. Replace `[bloghubDateArchive]` and its component
call together. For a route containing `:date` the new pair looks like this.

```twig
[bloghubPostsByDate]
dateFilter = "{{ :date }}"
pageNumber = "{{ :page }}"
postPage = "blog/post"
==
{% component 'bloghubPostsByDate' %}
```

If the original registration used a custom alias, keep that alias in both
places and keep its partial directory. Otherwise copy your overrides from
`partials/bloghubDateArchive/` to `partials/bloghubPostsByDate/`. Retain the original
page size and filters. Check an existing bookmark and the second page of
results before [finishing the upgrade](../guide/upgrade.md).
